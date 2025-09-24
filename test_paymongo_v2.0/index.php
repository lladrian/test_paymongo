<?php
require_once('vendor/autoload.php');

$client = new \GuzzleHttp\Client();

$response = $client->request('POST', 'https://api.paymongo.com/v1/payment_intents', [
  'body' => '{"data":{"attributes":{"amount":12000,"payment_method_allowed":["qrph","card","dob","paymaya","billease","gcash","grab_pay"],"payment_method_options":{"card":{"request_three_d_secure":"any"}},"currency":"PHP","capture_type":"automatic","description":"INC FORM REQUEST"}}}',
  'headers' => [
    'accept' => 'application/json',
    'authorization' => 'Basic c2tfdGVzdF9pclhIZkZFZXBuWXY1MkdNRkxlcGJoTTY6',
    'content-type' => 'application/json',
  ],
]);

 //$response->getBody();
 $responseBody = $response->getBody()->getContents();
 $responseData = json_decode($responseBody, true);

 $secret_key = "sk_test_irXHfFEepnYv52GMFLepbhM6";
 $intent_id = $responseData['data']['id'];
 $payment_type = 'gcash'; // card, gcash, grab_pay, paymaya

 //http://localhost/test_paymongo_v2.0/
$body = [
    'data' => [
        'attributes' => [
            'details' => [
                'card_number' => '4343434343434345',
                'exp_month' => 6,
                'exp_year' => 25,
                'cvc' => '123'
            ],
            'billing' => [
                'name' => 'TEST C. MANATAD',
                'email' => 'test@gmail.com',
                'phone' => '09123456789'
            ],
            'type' => $payment_type
        ]
    ]
];

$response = $client->request('POST', 'https://api.paymongo.com/v1/payment_methods', [
    'body' => json_encode($body),
    'headers' => [
            'Content-Type' => 'application/json',
            'accept' => 'application/json',
            'authorization' => 'Basic c2tfdGVzdF9pclhIZkZFZXBuWXY1MkdNRkxlcGJoTTY6',
    ],
]);

 // echo $response->getBody();
  $responseBody = $response->getBody()->getContents();
  $responseData = json_decode($responseBody, true);
  $method_id = $responseData['data']['id'];
  
  $return_url = 'https://dashboard.paymongo.com/payments/'; // Replace with your actual return URL



//   $response = $client->request('GET', 'https://api.paymongo.com/v1/payment_intents/' . $intent_id, [
//     'headers' => [
//         'accept' => 'application/json',
//         'authorization' => 'Basic c2tfdGVzdF9pclhIZkZFZXBuWXY1MkdNRkxlcGJoTTY6', // Your actual authorization key
//     ],
// ]);

// //$body = json_decode($response->getBody(), true);
// print_r($responseData = json_decode($response->getBody(), true));



//http://localhost/test_paymongo_v2.0/
  $body = [
    'data' => [
        'attributes' => [
            'payment_method' => $method_id,
            'return_url' => $return_url,
        ]
    ]
  ];

 $response = $client->request('POST', 'https://api.paymongo.com/v1/payment_intents/'.$intent_id.'/attach', [
    'body' => json_encode($body),
    'headers' => [
        'accept' => 'application/json',
        'authorization' => 'Basic c2tfdGVzdF9pclhIZkZFZXBuWXY1MkdNRkxlcGJoTTY6',
        'content-type' => 'application/json',
    ],
 ]);


   $responseBody = $response->getBody()->getContents();
   $responseData = json_decode($responseBody, true);
   $body = json_decode($response->getBody(), true);


  if($payment_type != 'card') {

 //http://localhost/test_paymongo_v2.0/
     // Check if there's next action (authorization required)
     $next_action = $body['data']['attributes']['next_action'];

     if ($next_action) {
         // Handle the authorization
         echo "Authorization required. Please authorize the payment.\n";
         header("Location:".$responseData['data']['attributes']['next_action']['redirect']['url']);

         // Normally you would redirect the user to authorize the payment or handle it accordingly
     } else {
         // No authorization required, retrieve the payment intent again
         $payment_intent_response = $client->get("https://test-sources.paymongo.com/sources?id=src_sjRXmYBLh1HsTKxYxu3adAA6", [
             'auth' => [$secret_key, '']
         ]);
 
         $payment_intent_body = json_decode($payment_intent_response->getBody(), true);
 
         // Retrieve the Payment ID
         $payment_id = $payment_intent_body['data']['attributes']['payments'][0]['id'];
 
         echo "Payment ID: " . $payment_id . "\n";
     }


   //echo $responseData['data']['attributes']['payments'][0]['id'];
   // header("Location:".$responseData['data']['attributes']['next_action']['redirect']['url']);

   // echo $attach_next_action = $responseData['data']['attributes']['next_action']['redirect']['url'];
  } else {
    echo "success via credit card";
  }
