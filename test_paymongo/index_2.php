<?php
session_start();

$secret_key = 'sk_test_irXHfFEepnYv52GMFLepbhM6'; // Replace with your Secret Key
// Initialize cURL session
$ch = curl_init();

// Set the URL and other options
curl_setopt($ch, CURLOPT_URL, 'https://api.paymongo.com/v1/sources');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);

// Set the authorization header
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Basic ' . base64_encode($secret_key . ':')
]);

// Set the POST fields
// $data = [
//     'data' => [
//         'attributes' => [
//             'type' => 'maya',
//             'amount' => 2000, // Amount in centavos
//             'currency' => 'PHP',
//             'description' => 'PAYMENT FOR INC FORM',
//             'redirect' => [
//                 'success' => 'http://localhost/test_paymongo/success.php',
//                 'failed' => 'http://localhost/test_paymongo/failed.php'
//             ]
//         ]
//     ]
// ];
$payment_type = 'gcash'; // okay = gcash and grab_pay
// card, gcash, grab_pay, paymaya

$data = [
    'data' => [
        'attributes' => [
            'amount' => 100000, // Amount in centavos
            'currency' => 'PHP',
            'description' => 'PAYMENT FOR INC FORM',
            'redirect' => [
                'success' => 'http://localhost/test_paymongo/success.php',
                'failed' => 'http://localhost/test_paymongo/failed.php'
            ],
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

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

// Execute the request
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
    $error_message = curl_error($ch);
    // Redirect to the failed URL with the error message
    header("Location: http://localhost/test_paymongo/failed.php?error=" . urlencode($error_message));
} else {
   echo 'Response:' . $response;
   // echo 'Response:' . $response['id'];

    $response_data = json_decode($response, true);
    if (isset($response_data['data']['id'])) {
        // if($response_data['data']['attributes']['redirect']['success'] == 'success') {
        //     echo "success";
        // }
        $_SESSION['src_id'] = $response_data['data']['id'];
        $_SESSION['amount'] = $response_data['data']['attributes']['amount'];
        $_SESSION['description'] = $response_data['data']['attributes']['description'];
        // print($response_data['data']);

        // Redirect to the success URL with the ID
        // header("Location:".$response_data['data']['attributes']['redirect']['checkout_url']);
      
  
        // echo '</br>';
        // echo 'Response ID:' . $response_data['data']['id'];
        // echo '</br>';
        // echo 'Response TYPE:' . $response_data['data']['type'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES:' . $response_data['data']['attributes']['amount'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES:' . $response_data['data']['attributes']['billing'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES:' . $response_data['data']['attributes']['currency'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES:' . $response_data['data']['attributes']['description'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES:' . $response_data['data']['attributes']['livemode'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['redirect']['checkout_url'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['redirect']['failed'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['redirect']['success'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['statement_descriptor'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['status'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['type'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['metadata'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['created_at'];
        // echo '</br>';
        // echo 'Response ATTRIBUTES - REDIRECT:' . $response_data['data']['attributes']['updated_at'];
        // echo '</br>';
    } else {
        echo 'Response:' . $response;
    }
}

// Close the cURL session
curl_close($ch);
?>