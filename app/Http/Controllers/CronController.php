<?php

namespace App\Http\Controllers;

use App\Models\AmazonStockMovement;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CronController extends Controller
{
    public function __construct()
    {
        ini_set('max_execution_time', 0);
        ini_set('max_input_vars', 5000);
    }

    public function runMasterCron(): JsonResponse
    {
        $steps = [
            'items' => fn() => $this->getAllItem(),
            'inventory' => fn() => $this->getAllInventory(),
            'orders' => fn() => $this->getOrder(),
            'order_items' => fn() => $this->getOrderItems(),
        ];

        $results = [];

        foreach ($steps as $step => $callback) {
            $result = $this->runCronStep($step, $callback);
            $results[$step] = $result;

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Master cron stopped because one step failed',
                    'failed_step' => $step,
                    'steps' => $results,
                ], 500);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Master cron completed successfully',
            'steps' => $results,
        ]);
    }

    private function runCronStep(string $step, callable $callback): array
    {
        try {
            $response = $callback();

            if ($response instanceof JsonResponse) {
                $payload = $response->getData(true);

                return [
                    'success' => $response->getStatusCode() >= 200
                        && $response->getStatusCode() < 300
                        && ($payload['success'] ?? true),
                    'status_code' => $response->getStatusCode(),
                    'data' => $payload,
                ];
            }

            if ($response instanceof RedirectResponse) {
                Log::error('Master cron step returned redirect response', ['step' => $step]);

                return [
                    'success' => false,
                    'status_code' => 500,
                    'data' => [
                        'message' => 'Unexpected redirect response returned from cron step',
                    ],
                ];
            }

            return [
                'success' => true,
                'status_code' => 200,
                'data' => [
                    'message' => 'Cron step executed',
                ],
            ];
        } catch (\Throwable $e) {
            Log::error('Master cron step failed', [
                'step' => $step,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status_code' => 500,
                'data' => [
                    'message' => $e->getMessage(),
                ],
            ];
        }
    }

    public function getAllItem()
    {
        try {
            $tokenData = GenrateAccesstocanAmazon();

            if ($tokenData['status'] != 200) {
                Log::error('Failed to generate access token', ['response' => $tokenData['data']]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate access token'
                ], 500);
            }

            $accessToken = $tokenData['data']['access_token'];
            $sellerId = 'A1NRB3YNGCPY46';
            $marketplaceId = 'A1F83G8C2ARO7P';

            // We'll keep items in an associative array keyed by unique id to avoid duplicates
            $totalStored = 0;
            $pageToken = null;

            do {
                $params = [
                    'marketplaceIds' => $marketplaceId,
                ];

                // IMPORTANT: pass pagination token as pageToken (not nextToken)
                if ($pageToken) {
                    $params['pageToken'] = $pageToken;
                }

                $response = Http::withHeaders([
                    'x-amz-access-token' => $accessToken,
                ])->get(
                        "https://sellingpartnerapi-eu.amazon.com/listings/2021-08-01/items/{$sellerId}",
                        $params
                    );

                if (!$response->successful()) {
                    Log::error('SP-API listings request failed', ['status' => $response->status(), 'body' => $response->body()]);
                    return response()->json(['success' => false, 'error' => $response->json()], 500);
                }

                $responseData = $response->json();
                // debug dump if you want: dump($data);
                if (!empty($responseData['items'])) {
                    foreach ($responseData['items'] as $item) {
                        $summary = $item['summaries'][0] ?? null;
                        if (!$summary) {
                            continue;
                        }
                        Item::updateOrCreate(
                            [
                                'sku' => $item['sku'], // UNIQUE KEY
                            ],
                            [
                                'name' => $summary['itemName'] ?? null,
                                'marketplaceId' => $summary['marketplaceId'] ?? null,
                                'asin' => $summary['asin'] ?? null,
                                'productType' => $summary['productType'] ?? null,
                                'conditionType' => $summary['conditionType'] ?? null,
                                'mainImage' => $summary['mainImage']['link'] ?? null,
                            ]
                        );
                        $totalStored++;
                    }
                }

                // The API returns the token in pagination.nextToken — send it as pageToken on next request.
                $pageToken = $responseData['pagination']['nextToken'] ?? null;

            } while ($pageToken);

            return response()->json([
                'success' => true,
                'message' => 'All items synced successfully',
                'total_items' => $totalStored
            ]);

        } catch (\Exception $e) {
            Log::error('getAllItem Exception', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function getAllInventory()
    {
        try {
            $data = GenrateAccesstocanAmazon();

            if ($data['status'] != 200) {
                Log::error('Failed to generate access token', ['response' => $data['data']]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate access token'
                ], 500);
            }

            $accessToken = $data['data']['access_token'];

            $allInventory = [];
            $nextToken = null;
            $matchedItems = 0;
            $updatedItems = 0;
            $unmatchedAsinRecords = 0;
            $itemsByAsin = Item::whereNotNull('asin')->get()->keyBy('asin');

            do {

                $queryParams = [
                    'details' => 'true',
                    'granularityType' => 'Marketplace',
                    'granularityId' => 'A1F83G8C2ARO7P',
                    'marketplaceIds' => 'A1F83G8C2ARO7P',
                ];

                if ($nextToken) {
                    $queryParams['nextToken'] = $nextToken;
                }

                $response = Http::withHeaders([
                    'x-amz-access-token' => $accessToken,
                ])->get('https://sellingpartnerapi-eu.amazon.com/fba/inventory/v1/summaries', $queryParams);

                $responseData = $response->json();

                if (isset($responseData['payload']['inventorySummaries'])) {
                    $inventorySummaries = $responseData['payload']['inventorySummaries'];
                    $allInventory = array_merge($allInventory, $inventorySummaries);

                    foreach ($inventorySummaries as $summary) {
                        $asin = $summary['asin'] ?? null;
                        $totalQuantity = (int) ($summary['totalQuantity'] ?? 0);

                        if (empty($asin)) {
                            continue;
                        }

                        $item = $itemsByAsin->get($asin);

                        if (!$item) {
                            $unmatchedAsinRecords++;
                            continue;
                        }

                        $matchedItems++;
                        $stockBefore = (int) ($item->amazon_stock ?? 0);
                        $stockAfter = $totalQuantity;

                        if ($stockBefore !== $stockAfter) {
                            $difference = $stockAfter - $stockBefore;

                            AmazonStockMovement::create([
                                'item_id' => $item->id,
                                'sku' => $item->sku,
                                'asin' => $asin,
                                'movement_direction' => $difference > 0 ? 'in' : 'out',
                                'quantity' => abs($difference),
                                'stock_before' => $stockBefore,
                                'stock_after' => $stockAfter,
                                'source' => 'cron-get-all-inventory',
                                'notes' => 'Amazon inventory sync by ASIN ' . $asin,
                            ]);

                            $item->amazon_stock = $stockAfter;
                            $item->save();
                            $updatedItems++;
                        } elseif ($item->amazon_stock !== $stockAfter) {
                            $item->amazon_stock = $stockAfter;
                            $item->save();
                        }
                    }
                }

                $nextToken = $responseData['pagination']['nextToken'] ?? null;

            } while ($nextToken);

            return response()->json([
                'success' => true,
                'total_records' => count($allInventory),
                'matched_items' => $matchedItems,
                'updated_items' => $updatedItems,
                'unmatched_asin_records' => $unmatchedAsinRecords,
                'data' => $allInventory
            ]);

        } catch (\Exception $e) {
            Log::error("Inventory Fetch Error", ["Exception" => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function getOrder()
    {
        try {

            $data = GenrateAccesstocanAmazon();
            if ($data['status'] == 200) {
                $accessToken = $data['data']['access_token'];

                $endpoint = 'https://sellingpartnerapi-eu.amazon.com/orders/v0/orders';
                $headers = [
                    'x-amz-access-token' => $accessToken,
                    'Accept' => 'application/json',
                ];

                $allOrders = [];
                $nextToken = null;

                do {
                    // First request → normal parameters
                    if ($nextToken === null) {
                        $query = [
                            'MarketplaceIds' => 'A1F83G8C2ARO7P',
                            'CreatedAfter' => Carbon::now()->subDays(16)->utc()->format('Y-m-d\TH:i:s\Z'),
                        ];
                    }
                    // Next requests → ONLY NextToken
                    else {
                        $query = [
                            'NextToken' => $nextToken,
                        ];
                    }

                    $response = Http::withHeaders($headers)->get($endpoint, $query);

                    if (!$response->successful()) {
                        Log::error('Amazon API Error', ['body' => $response->body()]);
                        break;
                    }

                    $data = $response->json();

                    // Store orders
                    if (!empty($data['payload']['Orders'])) {
                        foreach ($data['payload']['Orders'] as $value) {
                            $allOrders[] = [
                                'BuyerEmail' => $value['BuyerInfo']['BuyerEmail'] ?? null,
                                'AmazonOrderId' => $value['AmazonOrderId'] ?? null,
                                'EarliestDeliveryDate' => $value['EarliestDeliveryDate'] ?? null,
                                'EarliestShipDate' => $value['EarliestShipDate'] ?? null,
                                'OrderStatus' => $value['OrderStatus'] ?? null,
                                'NumberOfItemsShipped' => $value['NumberOfItemsShipped'] ?? null,
                                'OrderType' => $value['OrderType'] ?? null,
                                'FulfillmentChannel' => $value['FulfillmentChannel'] ?? null,
                                'NumberOfItemsUnshipped' => $value['NumberOfItemsUnshipped'] ?? null,
                                'LatestShipDate' => $value['LatestShipDate'] ?? null,
                                'ShipServiceLevel' => $value['ShipServiceLevel'] ?? null,
                                'DefaultShipFromLocationAddress_AddressLine1' => $value['DefaultShipFromLocationAddress']['AddressLine1'] ?? null,
                                'DefaultShipFromLocationAddress_AddressLine2' => $value['DefaultShipFromLocationAddress']['AddressLine2'] ?? null,
                                'DefaultShipFromLocationAddress_PostalCode' => $value['DefaultShipFromLocationAddress']['PostalCode'] ?? null,
                                'DefaultShipFromLocationAddress_City' => $value['DefaultShipFromLocationAddress']['City'] ?? null,
                                'DefaultShipFromLocationAddress_CountryCode' => $value['DefaultShipFromLocationAddress']['CountryCode'] ?? null,
                                'DefaultShipFromLocationAddress_Name' => $value['DefaultShipFromLocationAddress']['Name'] ?? null,
                                'MarketplaceId' => $value['MarketplaceId'] ?? null,
                                'LatestDeliveryDate' => $value['LatestDeliveryDate'] ?? null,
                                'PurchaseDate' => $value['PurchaseDate'] ?? null,
                                'ShippingAddress_PostalCode' => $value['ShippingAddress']['PostalCode'] ?? null,
                                'ShippingAddress_City' => $value['ShippingAddress']['City'] ?? null,
                                'ShippingAddress_CountryCode' => $value['ShippingAddress']['CountryCode'] ?? null,
                                'PaymentMethod' => $value['PaymentMethod'] ?? null,
                                'OrderTotal_CurrencyCode' => $value['OrderTotal']['CurrencyCode'] ?? null,
                                'OrderTotal_Amount' => $value['OrderTotal']['Amount'] ?? null,
                                'LastUpdateDate' => $value['LastUpdateDate'] ?? null,
                                'ShipmentServiceLevelCategory' => $value['ShipmentServiceLevelCategory'] ?? null,
                            ];
                        }
                    }

                    // Get next token if exists
                    $nextToken = $data['payload']['NextToken'] ?? null;
                } while ($nextToken !== null);

                Order::upsert($allOrders, ['AmazonOrderId'], [
                    'BuyerEmail',
                    'EarliestDeliveryDate',
                    'EarliestShipDate',
                    'OrderStatus',
                    'NumberOfItemsShipped',
                    'OrderType',
                    'FulfillmentChannel',
                    'NumberOfItemsUnshipped',
                    'LatestShipDate',
                    'ShipServiceLevel',
                    'DefaultShipFromLocationAddress_AddressLine1',
                    'DefaultShipFromLocationAddress_AddressLine2',
                    'DefaultShipFromLocationAddress_PostalCode',
                    'DefaultShipFromLocationAddress_City',
                    'DefaultShipFromLocationAddress_CountryCode',
                    'DefaultShipFromLocationAddress_Name',
                    'MarketplaceId',
                    'LatestDeliveryDate',
                    'PurchaseDate',
                    'ShippingAddress_PostalCode',
                    'ShippingAddress_City',
                    'ShippingAddress_CountryCode',
                    'PaymentMethod',
                    'OrderTotal_CurrencyCode',
                    'OrderTotal_Amount',
                    'LastUpdateDate',
                    'ShipmentServiceLevelCategory',
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Orders fetched successfully'
                ]);
            } else {
                Log::error('Failed to generate access token', ['response' => $data['data']]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate access token'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error("SettingController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getOrderItems()
    {
        try {
            $data = GenrateAccesstocanAmazon();
            if ($data['status'] != 200) {
                Log::error('Failed to generate access token', ['response' => $data['data']]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate access token'
                ], 500);
            }

            $accessToken = $data['data']['access_token'];
            $batchSize = 50;
            $sleepSeconds = 3;
            $processedBatches = 0;
            $syncedOrdersCount = 0;
            $failedOrderIds = [];

            while (true) {
                $orders = Order::where('is_item_sync', '0')
                    ->where('OrderStatus', 'Shipped')
                    ->orderBy('PurchaseDate', 'desc')
                    ->limit($batchSize)
                    ->get();

                if ($orders->isEmpty()) {
                    break;
                }

                $processedBatches++;
                $allOrderItems = [];
                $syncedOrderIds = [];

                foreach ($orders as $order) {
                    $orderId = $order->AmazonOrderId;
                    $response = Http::withHeaders([
                        'x-amz-access-token' => $accessToken,
                    ])->get("https://sellingpartnerapi-eu.amazon.com/orders/v0/orders/{$orderId}/orderItems");

                    if (!$response->successful()) {
                        $failedOrderIds[] = $orderId;
                        Log::warning('Amazon order items sync failed for order', [
                            'AmazonOrderId' => $orderId,
                            'status' => $response->status(),
                            'body' => $response->body(),
                        ]);
                        continue;
                    }

                    $syncedOrderIds[] = $orderId;
                    $responseData = $response->json();
                    $payloadItems = $responseData['payload']['OrderItems'] ?? [];

                    foreach ($payloadItems as $orderItem) {
                        $allOrderItems[] = [
                            'AmazonOrderId' => $orderId ?? null,
                            'OrderItemId' => $orderItem['OrderItemId'] ?? null,
                            'NumberOfItems' => $orderItem['ProductInfo']['NumberOfItems'] ?? null,
                            'ItemTax_CurrencyCode' => $orderItem['ItemTax']['CurrencyCode'] ?? null,
                            'ItemTax_Amount' => $orderItem['ItemTax']['Amount'] ?? null,
                            'QuantityShipped' => $orderItem['QuantityShipped'] ?? null,
                            'ItemPrice_CurrencyCode' => $orderItem['ItemPrice']['CurrencyCode'] ?? null,
                            'ItemPrice_Amount' => $orderItem['ItemPrice']['Amount'] ?? null,
                            'ASIN' => $orderItem['ASIN'] ?? null,
                            'SellerSKU' => $orderItem['SellerSKU'] ?? null,
                            'Title' => $orderItem['Title'] ?? null,
                            'ShippingTax_CurrencyCode' => $orderItem['ShippingTax']['CurrencyCode'] ?? null,
                            'ShippingTax_Amount' => $orderItem['ShippingTax']['Amount'] ?? null,
                            'IsGift' => $orderItem['IsGift'] ?? null,
                            'ShippingPrice_CurrencyCode' => $orderItem['ShippingPrice']['CurrencyCode'] ?? null,
                            'ShippingPrice_Amount' => $orderItem['ShippingPrice']['Amount'] ?? null,
                            'ShippingDiscount_CurrencyCode' => $orderItem['ShippingDiscount']['CurrencyCode'] ?? null,
                            'ShippingDiscount_Amount' => $orderItem['ShippingDiscount']['Amount'] ?? null,
                            'ShippingDiscountTax_CurrencyCode' => $orderItem['ShippingDiscountTax']['CurrencyCode'] ?? null,
                            'ShippingDiscountTax_Amount' => $orderItem['ShippingDiscountTax']['Amount'] ?? null,
                            'ConditionSubtypeId' => $orderItem['ConditionSubtypeId'] ?? null,
                            'IsTransparency' => $orderItem['IsTransparency'] ?? null,
                            'QuantityOrdered' => $orderItem['QuantityOrdered'] ?? null,
                            'PromotionDiscountTax_CurrencyCode' => $orderItem['PromotionDiscountTax']['CurrencyCode'] ?? null,
                            'PromotionDiscountTax_Amount' => $orderItem['PromotionDiscountTax']['Amount'] ?? null,
                            'ConditionId' => $orderItem['ConditionId'] ?? null,
                            'PromotionDiscount_CurrencyCode' => $orderItem['PromotionDiscount']['CurrencyCode'] ?? null,
                            'PromotionDiscount_Amount' => $orderItem['PromotionDiscount']['Amount'] ?? null,
                        ];
                    }
                }

                if (!empty($allOrderItems)) {
                    OrderItem::upsert($allOrderItems, ['OrderItemId'], [
                        'AmazonOrderId',
                        'NumberOfItems',
                        'ItemTax_CurrencyCode',
                        'ItemTax_Amount',
                        'QuantityShipped',
                        'ItemPrice_CurrencyCode',
                        'ItemPrice_Amount',
                        'ASIN',
                        'SellerSKU',
                        'Title',
                        'ShippingTax_CurrencyCode',
                        'ShippingTax_Amount',
                        'IsGift',
                        'ShippingPrice_CurrencyCode',
                        'ShippingPrice_Amount',
                        'ShippingDiscount_CurrencyCode',
                        'ShippingDiscount_Amount',
                        'ShippingDiscountTax_CurrencyCode',
                        'ShippingDiscountTax_Amount',
                        'ConditionSubtypeId',
                        'IsTransparency',
                        'QuantityOrdered',
                        'PromotionDiscountTax_CurrencyCode',
                        'PromotionDiscountTax_Amount',
                        'ConditionId',
                        'PromotionDiscount_CurrencyCode',
                        'PromotionDiscount_Amount',
                    ]);
                }

                if (!empty($syncedOrderIds)) {
                    DB::beginTransaction();
                    try {
                        foreach ($orders as $order) {
                            if (!in_array($order->AmazonOrderId, $syncedOrderIds, true)) {
                                continue;
                            }

                            $orderItems = OrderItem::where('AmazonOrderId', $order->AmazonOrderId)->get();

                            foreach ($orderItems as $orderItem) {
                                $item = Item::where('sku', $orderItem->SellerSKU)->first();

                                if ($item) {
                                    $quantityShipped = (int) ($orderItem->QuantityShipped ?? 0);

                                    if ($quantityShipped > 0) {
                                        $stockBefore = (int) $item->available_stock;
                                        $stockAfter = max(0, $stockBefore - $quantityShipped);

                                        StockMovement::create([
                                            'item_id' => $item->id,
                                            'user_id' => auth()->id(),
                                            'movement_type' => 'sale',
                                            'quantity' => -$quantityShipped,
                                            'stock_before' => $stockBefore,
                                            'stock_after' => $stockAfter,
                                            'amazon_order_id' => $order->AmazonOrderId,
                                            'notes' => 'Amazon Order ' . $order->AmazonOrderId . ' - Item ' . $orderItem->SellerSKU,
                                        ]);

                                        $item->available_stock = $stockAfter;
                                        $item->total_stock = max(0, (int) $item->total_stock - $quantityShipped);
                                        $item->sell_stock = (int) $item->sell_stock + $quantityShipped;
                                        $item->save();
                                    }
                                }
                            }
                        }
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        Log::error("CronController : Stock Movement Processing Error", ["Exception" => $e->getMessage()]);
                    }

                    Order::whereIn('AmazonOrderId', $syncedOrderIds)->update([
                        'is_item_sync' => 1,
                        'item_sync_date' => now()
                    ]);

                    $syncedOrdersCount += count($syncedOrderIds);
                }

                if (empty($syncedOrderIds)) {
                    Log::warning('Stopping order item sync to avoid infinite loop because current batch had no successful sync.', [
                        'batch' => $processedBatches,
                        'batch_size' => $orders->count(),
                    ]);
                    break;
                }

                $remainingOrders = Order::where('is_item_sync', '0')
                    ->where('OrderStatus', 'Shipped')
                    ->count();

                if ($remainingOrders === 0) {
                    break;
                }

                sleep($sleepSeconds);
            }

            return response()->json([
                'success' => true,
                'message' => 'Orders Items fetched successfully',
                'processed_batches' => $processedBatches,
                'synced_orders' => $syncedOrdersCount,
                'failed_orders' => array_values(array_unique($failedOrderIds)),
            ]);
        } catch (\Exception $e) {
            Log::error("SettingController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
