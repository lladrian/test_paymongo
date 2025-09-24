<?php

require 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

$client = new Client();

try {
    $response = $client->request('GET', 'https://test-sources.paymongo.com/sources?id=src_C3fL4d1AQ4pAPTDaNuExNswi', [
        'headers' => [
            'Authorization' => 'Basic ' . base64_encode('sk_test_irXHfFEepnYv52GMFLepbhM6:')
        ]
    ]);

    $body = $response->getBody();
    $data = json_decode($body, true);

    print_r($data);
    echo 1;

} catch (RequestException $e) {
    echo "Error: " . $e->getMessage();
}
