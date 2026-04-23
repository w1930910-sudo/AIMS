<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Invoice</title>
    <style>
        @page {
            margin: 24px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 12px;
        }

        .invoice-wrap {
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            padding: 20px;
        }

        .header-table,
        .meta-table,
        .items-table,
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-left h1 {
            margin: 0;
            color: #0f172a;
            font-size: 28px;
            letter-spacing: 0.5px;
        }

        .header-left p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 12px;
        }

        .header-right {
            text-align: right;
        }

        .invoice-badge {
            display: inline-block;
            background: #16a34a;
            color: #fff;
            padding: 6px 10px;
            border-radius: 14px;
            font-size: 11px;
            text-transform: uppercase;
        }

        .section-title {
            margin: 20px 0 8px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e5e7eb;
            color: #0f172a;
            font-size: 13px;
            font-weight: bold;
        }

        .meta-table td {
            vertical-align: top;
            width: 50%;
            padding-right: 14px;
        }

        .meta-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            min-height: 100px;
        }

        .meta-box p {
            margin: 0 0 6px;
            line-height: 1.4;
        }

        .items-table {
            margin-top: 14px;
        }

        .items-table th {
            background: #0f172a;
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            padding: 8px 6px;
            border: 1px solid #0f172a;
            text-align: left;
        }

        .items-table td {
            border: 1px solid #d1d5db;
            padding: 7px 6px;
            font-size: 11px;
        }

        .text-right {
            text-align: right;
        }

        .summary-wrap {
            margin-top: 16px;
        }

        .summary-table {
            width: 45%;
            margin-left: auto;
        }

        .summary-table td {
            padding: 6px 8px;
            border: 1px solid #d1d5db;
        }

        .summary-label {
            background: #f8fafc;
            font-weight: bold;
            width: 58%;
        }

        .summary-total td {
            background: #0f172a;
            color: #fff;
            font-weight: bold;
        }

        .footer-note {
            margin-top: 18px;
            color: #64748b;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    @php
        $subtotal = 0;
        $shippingTotal = 0;
        $discountTotal = 0;
        $calculatedTotal = 0;
    @endphp

    <div class="invoice-wrap">
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <h1>Order Invoice</h1>
                    <p>Order ID: {{ $order->AmazonOrderId ?? '-' }}</p>
                </td>
                <td class="header-right">
                    <span class="invoice-badge">{{ $order->OrderStatus ?? 'Unknown' }}</span>
                    <p><strong>Purchase Date:</strong>
                        {{ !empty($order->PurchaseDate) && strtotime($order->PurchaseDate) ? date('d/m/Y h:i A', strtotime($order->PurchaseDate)) : '-' }}
                    </p>
                    <p><strong>Latest Ship Date:</strong>
                        {{ !empty($order->LatestShipDate) && strtotime($order->LatestShipDate) ? date('d/m/Y h:i A', strtotime($order->LatestShipDate)) : '-' }}
                    </p>
                </td>
            </tr>
        </table>

        <div class="section-title">Order Details</div>
        <table class="meta-table">
            <tr>
                <td>
                    <div class="meta-box">
                        <p><strong>Payment Method:</strong> {{ $order->PaymentMethod ?? '-' }}</p>
                        <p><strong>Shipment Level:</strong> {{ $order->ShipmentServiceLevelCategory ?? '-' }}</p>
                        <p><strong>Items Shipped:</strong> {{ $order->NumberOfItemsShipped ?? '-' }}</p>
                    </div>
                </td>
                <td>
                    <div class="meta-box">
                        <p><strong>City:</strong> {{ $order->ShippingAddress_City ?? '-' }}</p>
                        <p><strong>Postal Code:</strong> {{ $order->ShippingAddress_PostalCode ?? '-' }}</p>
                        <p><strong>Country:</strong> {{ $order->ShippingAddress_CountryCode ?? '-' }}</p>
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-title">Item Details</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 4%;">#</th>
                    <th style="width: 30%;">Title</th>
                    <th style="width: 11%;">ASIN</th>
                    <th style="width: 11%;">Seller SKU</th>
                    <th style="width: 7%;">Qty</th>
                    <th style="width: 10%;" class="text-right">Item Price</th>
                    <th style="width: 10%;" class="text-right">Shipping</th>
                    <th style="width: 8%;" class="text-right">Discount</th>
                    <th style="width: 9%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($order->items as $key => $item)
                    @php
                        $itemPrice = (float) ($item->ItemPrice_Amount ?? 0);
                        $shipping = (float) ($item->ShippingPrice_Amount ?? 0);
                        $shippingDiscount = (float) ($item->ShippingDiscount_Amount ?? 0);
                        $promotionDiscount = (float) ($item->PromotionDiscount_Amount ?? 0);
                        $discount = $shippingDiscount + $promotionDiscount;
                        $lineTotal = $itemPrice + $shipping - $discount;

                        $subtotal += $itemPrice;
                        $shippingTotal += $shipping;
                        $discountTotal += $discount;
                        $calculatedTotal += $lineTotal;
                    @endphp
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->Title ?? '-' }}</td>
                        <td>{{ $item->ASIN ?? '-' }}</td>
                        <td>{{ $item->SellerSKU ?? '-' }}</td>
                        <td>{{ $item->QuantityShipped ?? 0 }}</td>
                        <td class="text-right">&pound;{{ number_format($itemPrice, 2) }}</td>
                        <td class="text-right">&pound;{{ number_format($shipping, 2) }}</td>
                        <td class="text-right">&pound;{{ number_format($discount, 2) }}</td>
                        <td class="text-right">&pound;{{ number_format($lineTotal, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center;">No items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @php
            $grandTotal = (float) ($order->OrderTotal_Amount ?? $calculatedTotal);
        @endphp

        <div class="summary-wrap">
            <table class="summary-table">
                <tr>
                    <td class="summary-label">Subtotal</td>
                    <td class="text-right">&pound;{{ number_format($subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="summary-label">Shipping</td>
                    <td class="text-right">&pound;{{ number_format($shippingTotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="summary-label">Discount</td>
                    <td class="text-right">-&pound;{{ number_format($discountTotal, 2) }}</td>
                </tr>
                <tr class="summary-total">
                    <td>Total Amount</td>
                    <td class="text-right">&pound;{{ number_format($grandTotal, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="footer-note">
            This is a computer-generated invoice.
        </div>
    </div>
</body>

</html>
