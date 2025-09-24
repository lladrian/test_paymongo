<?php
function checkBalance($secret_key) {
    $url = "https://api.paymongo.com/v1/balances";

    $ch = curl_init($url);

    // Set the headers
    $headers = [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($secret_key . ':')
    ];

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        echo 'Error:' . curl_error($ch);
    }

    curl_close($ch);

    if ($http_code == 200) {
        return json_decode($response, true);
    } elseif ($http_code == 403) {
        return "Error: Forbidden. Ensure your API key has the correct permissions.";
    } else {
        return "Error: Unable to retrieve balance. HTTP Status Code: " . $http_code;
    }
}

// Use your PayMongo secret key here
$secret_key = 'sk_test_irXHfFEepnYv52GMFLepbhM6';

$balance = checkBalance($secret_key);

if (is_array($balance)) {
    echo "Available Balance: " . $balance['data']['attributes']['available_balance'];
} else {
    echo $balance;
}
?>
