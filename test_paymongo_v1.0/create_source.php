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
                        'success' => 'http://localhost/test_paymongo_v1.0/handle_redirect.php',
                        'failed' => 'http://localhost/test_paymongo_v1.0//handle_redirect.php',
                    ]
                ]
            ]
        ]
    ]);

    $body = json_decode($response->getBody();, true);
echo $response->getBody();
    // if (isset($body['data']['attributes']['redirect']['checkout_url'])) {
    //     $checkoutUrl = $body['data']['attributes']['redirect']['checkout_url'];
    //     header("Location: $checkoutUrl");
    //     exit(); // Ensure the script stops after redirection
    // } else {
    //     echo "Checkout URL not found in the response.";
    // }

} catch (RequestException $e) {
    echo "Request failed: " . $e->getMessage();
}
