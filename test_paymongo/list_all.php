<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;

function listPayments($secretKey) {
    $client = new Client();

    try {
        $response = $client->request('GET', 'https://api.paymongo.com/v1/payments', [
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode($secretKey . ':'),
                'Accept' => 'application/json',
            ],
        ]);

        $statusCode = $response->getStatusCode();
        $content = $response->getBody()->getContents();

        if ($statusCode === 200) {
            $payments = json_decode($content, true);
            return $payments;
        } else {
            echo "Error: " . $statusCode . " - " . $content;
            return null;
        }
    } catch (\Exception $e) {
        echo "Exception: " . $e->getMessage();
        return null;
    }
}

// Replace with your PayMongo secret key
$secretKey = 'sk_test_irXHfFEepnYv52GMFLepbhM6';
$payments = listPayments($secretKey);

if ($payments) {
    //  echo "<pre>";
    //  print_r($payments);
    //  echo "</pre>";

    foreach ($payments['data'] as $payment) {
        echo "Payment ID: " . $payment['id'] . "<br>";
        echo "Payment AMOUNT: " . $payment['attributes']['amount'] . " - " . $payment['attributes']['fee']. " = " .  $payment['attributes']['net_amount'] . "<br>";
        echo "Payment FEE: " . $payment['attributes']['fee'] . "<br>";
        echo "Payment DESCRIPTION: " . $payment['attributes']['description'] . "<br>";
        echo "Payment TYPE: " . $payment['attributes']['source']['type'] . "<br>";
        echo "Payment STATUS: " . $payment['attributes']['status']. "<br>";


        echo "<br>";
    }
    // foreach ($payments as $payment) {
    //     echo $payment['data']['id'];
    //     echo "</br>";
    // }
   
}
?>
