<?php
session_start();

require 'vendor/autoload.php'; // Make sure to include Composer's autoload

use GuzzleHttp\Client;

$client = new Client();
$apiKey = 'sk_test_irXHfFEepnYv52GMFLepbhM6'; // Replace with your PayMongo API key
//$apiKey = 'sk_live_6vyisVErtpKCpLK9hkmT3zgn'; // Replace with your Secret Key

// // Step 1: Create a Source
// $sourceEndpoint = 'https://api.paymongo.com/v1/sources';

// try {
//     $response = $client->request('POST', $sourceEndpoint, [
//         'headers' => [
//             'Authorization' => 'Basic ' . base64_encode($apiKey . ':'),
//             'Content-Type'  => 'application/json',
//         ],
//         'json' => [
//             'data' => [
//                 'attributes' => [
//                     'type' => 'gcash', // Payment method type
//                     'amount' => 20000, // Example amount in cents
//                     'currency' => 'PHP',
//                     'description' => 'ADRIAN',
//                     'redirect' => [
//                         'success' => 'http://localhost/test_paymongo/success.php',
//                         'failed' => 'http://localhost/test_paymongo/failed.php'
//                     ]
//                 ],
//                 'type' => 'sources',
//             ],
//         ],
//     ]);

//     $body = $response->getBody();
//     $data = json_decode($body, true);

//     $src_id = $data['data']['id'];
//     echo "Source ID: " . $src_id . "\n";

//     // Check if the source is in a chargeable state
//    echo $sourceStatus = $data['data']['attributes']['status'];
//     if ($sourceStatus === 'pending') {
//         // Handle source confirmation if needed
//         if (isset($data['data']['attributes']['redirect']['checkout'])) {
//             // Redirect the user to the confirmation URL
//             echo "Please complete the payment process by visiting: " . $data['data']['attributes']['redirect']['checkout'] . "\n";
//             exit; // Exit to wait for user completion
//         }
//     } elseif ($sourceStatus !== 'ready') {
//         echo "Source status is not ready or pending. Current status: " . $sourceStatus . "\n";
//         exit; // Exit if source is not ready
//     }

// } catch (Exception $e) {
//     echo 'Error creating source: ' . $e->getMessage();
//     exit; // Exit if source creation fails
//}

// Step 2: Create a Payment

//$_SESSION['src_id'] = $response_data['data']['id'];
//$_SESSION['amount'] = $response_data['data']['attributes']['amount'];
$paymentEndpoint = 'https://api.paymongo.com/v1/payments';

try {
    $response = $client->request('POST', $paymentEndpoint, [
        'headers' => [
            'Authorization' => 'Basic ' . base64_encode($apiKey . ':'),
            'Content-Type'  => 'application/json',
        ],
        'json' => [
            'data' => [
                'attributes' => [
                    'amount' => $_SESSION['amount'], // Amount in cents
                    'currency' => 'PHP',
                    'description' => $_SESSION['description'],
                    'source' => [
                        'id' => $_SESSION['src_id'], 
                        'type' => 'source'
                    ]
                ],
                'type' => 'charges',
            ],
        ],
    ]);

    $body = $response->getBody();
    $data = json_decode($body, true);

    print_r($data);
} catch (Exception $e) {
    echo 'Error creating payment: ' . $e->getMessage();
}
