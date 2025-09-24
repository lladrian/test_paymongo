<?php
require_once('vendor/autoload.php');

// Simulated webhook payload for testing
$payload = '{"data":{"id":"8BZbjac","type":"payment_intent"}}';
$event = json_decode($payload, true);

// Extract the payment_intent_id from the simulated webhook payload
$payment_intent_id = $event['data']['id'] ?? null;

if ($payment_intent_id) {
  $client = new \GuzzleHttp\Client();
  
  // Construct the URL dynamically
  $url = "https://api.paymongo.com/v1/payment_intents/{$payment_intent_id}/capture";
  
  $response = $client->request('POST', $url, [
    'body' => '{"data":{"attributes":{"amount":10000}}}',
    'headers' => [
      'accept' => 'application/json',
      'authorization' => 'Basic c2tfdGVzdF9pclhIZkZFZXBuWXY1MkdNRkxlcGJoTTY6',
      'content-type' => 'application/json',
    ],
  ]);
  
  echo $response->getBody();
} else {
  echo 'Payment intent ID not found in webhook payload.';
}
?>
