<?php

use App\Models\Setting;


function GenrateAccesstocanAmazon()
{
    try {
        $setting = Setting::get()->keyBy('option_key');

        if (!isset($setting['refresh_token'], $setting['client_id'], $setting['client_secret'])) {
            return ['status' => 400, 'data' => 'Missing required Amazon API credentials in settings.'];
        }

        $response = Http::asForm()->post('https://api.amazon.com/auth/o2/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $setting['refresh_token']->option_value,
            'client_id' => $setting['client_id']->option_value,
            'client_secret' => $setting['client_secret']->option_value
        ]);

        if ($response->successful()) {
            return ['status' => 200, 'data' => $response->json()];
        } else {
            Log::error('Amazon Token Generation Failed', [
                'response' => $response->json(),
                'status' => $response->status(),
            ]);
            return ['status' => $response->status(), 'data' => $response->json()];
        }
    } catch (\Exception $e) {
        Log::error('Error in Amazon Access Token Generation', [
            'message' => $e->getMessage(),
        ]);
        return ['status' => 500, 'data' => $e->getMessage()];
    }
}
function GenrateRestrictedDataToken($accessToken, $AmazonOrderId)
{
    try {
        // Make the POST request to the Restricted Data Token API
        $response = Http::withHeaders([
            'Authorization' => "Bearer " . $accessToken,
            'x-amz-access-token' => $accessToken,
            'Content-Type' => 'application/json',
        ])->post("https://sellingpartnerapi-na.amazon.com/tokens/2021-03-01/restrictedDataToken", [
                    'restrictedResources' => [
                        [
                            'method' => 'GET',
                            'path' => '/orders/v0/orders/' . $AmazonOrderId,
                            // 'dataElements' => ["buyerInfo", "shippingAddress"],
                            'dataElements' => ["buyerInfo"],
                        ],
                    ],
                    // "targetApplication" => "amzn1.sellerapps.app.target-application"
                ]);
        // Check if the response is successful
        if ($response->successful()) {
            return $response->json()['restrictedDataToken'];
        } else {
            // Handle errors in case of a non-2xx status code
            $error = $response->json();
            throw new Exception("API request failed: " . json_encode($error));
        }
    } catch (\Exception $e) {
        // Handle exceptions and return an error message
        return "Error generating Restricted Data Token: " . $e->getMessage();
    }
}

function getAmazoneItems($accessToken, $marketplaceIds, $next = null)
{
    $url = "https://sellingpartnerapi-na.amazon.com/listings/2021-08-01/items/AGF86JYDVN09V?marketplaceIds=" . $marketplaceIds . "&includedData=attributes,issues&pageSize=15" . (isset($next) ? "&nextToken=" . urlencode($next) : "");
    dump($url);
    return Http::withHeaders([
        'Authorization' => "Bearer " . $accessToken,
        'x-amz-access-token' => $accessToken,
        'Content-Type' => 'application/json',
    ])->get($url);
}
