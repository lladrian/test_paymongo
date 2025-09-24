<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

$client = new Client();

$apiKey = 'sk_test_irXHfFEepnYv52GMFLepbhM6'; // Replace with your actual secret key

try {
    $response = $client->request('POST', 'https://api.paymongo.com/v1/sources', [
        'auth' => [$apiKey, ''],
        'json' => [
            'data' => [
                'attributes' => [
                    'amount' => 10000, // Amount in cents, e.g., 10000 for PHP 100.00
                    'type' => 'gcash', // Or 'grab_pay' for GrabPay
                    'currency' => 'PHP',
                    'redirect' => [
                        'success' => 'https://your-success-url.com',
                        'failed' => 'https://your-failed-url.com'
                    ]
                ]
            ]
        ]
    ]);

    $body = json_decode($response->getBody(), true);

    if (isset($body['data']['id'])) {
        $sourceId = $body['data']['id'];
        echo "Source ID: " . $sourceId . "\n";

        // Proceed to Step 2: Attach the source to a payment
        createPayment($sourceId, $apiKey);

    } else {
        echo "Source ID not found in the response.";
    }

} catch (RequestException $e) {
    echo "Request failed: " . $e->getMessage();
}

function createPayment($sourceId, $apiKey) {
    $client = new Client();

    try {
        $response = $client->request('POST', 'https://api.paymongo.com/v1/payments', [
            'auth' => [$apiKey, ''],
            'json' => [
                'data' => [
                    'attributes' => [
                        'amount' => 10000, // Amount in cents, e.g., 10000 for PHP 100.00
                        'currency' => 'PHP',
                        'source' => [
                            'id' => $sourceId,
                            'type' => 'source'
                        ]
                    ]
                ]
            ]
        ]);

        $body = json_decode($response->getBody(), true);

        if (isset($body['data']['id'])) {
            $paymentId = $body['data']['id'];
            echo "Payment ID: " . $paymentId;
        } else {
            echo "Payment ID not found in the response.";
        }

    } catch (RequestException $e) {
        echo "Request failed: " . $e->getMessage();
    }
}
