<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

$client = new Client();

$apiKey = 'sk_test_irXHfFEepnYv52GMFLepbhM6'; // Replace with your actual secret key

//if (isset($_GET['id'])) {
    //$sourceId = $_GET['id'];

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
                        ],
                        'redirect' => [
                            'success' => 'http://localhost/test_paymongo/success.php',
                            'failed' => 'http://localhost/test_paymongo/failed.php'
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
//} else {
  //  echo "No source ID found in the request.";
//}
