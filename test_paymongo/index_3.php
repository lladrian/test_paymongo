<?php
header('Content-Type: application/json');

// Retrieve and decode the request payload
$request = file_get_contents('php://input');
$payload = json_decode($request, true);

// Check if JSON decoding was successful
if (json_last_error() !== JSON_ERROR_NONE) {
    $error_message = 'Invalid JSON payload: ' . json_last_error_msg();
    file_put_contents('test.log', $error_message);
    echo json_encode(['status' => 'error', 'message' => $error_message]);
    exit;
}

// Check if the necessary keys exist in the payload
if (!isset($payload['data']['attributes']['type'])) {
    $error_message = 'Missing type in payload';
    file_put_contents('test.log', $error_message);
    echo json_encode(['status' => 'error', 'message' => $error_message]);
    exit;
}

$type = $payload['data']['attributes']['type'];

// If the event type is 'source.chargeable', proceed to create a payment
if ($type == 'source.chargeable') {
    if (!isset($payload['data']['attributes']['data']['attributes']['amount']) ||
        !isset($payload['data']['attributes']['data']['id'])) {
        $error_message = 'Missing amount or id in payload';
        file_put_contents('test.log', $error_message);
        echo json_encode(['status' => 'error', 'message' => $error_message]);
        exit;
    }

    $amount = $payload['data']['attributes']['data']['attributes']['amount'];
    $id = $payload['data']['attributes']['data']['id'];
    $description = "GCash Payment Description";

    // Initialize cURL
    $curl = curl_init();

    // Prepare the fields for the payment creation request
    $fields = array(
        "data" => array(
            "attributes" => array(
                "amount" => $amount,
                "source" => array(
                    "id" => $id,
                    "type" => "source"
                ),
                "currency" => "PHP",
                "description" => $description
            )
        )
    );
    $jsonFields = json_encode($fields);

    // Set cURL options
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.paymongo.com/v1/payments",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => $jsonFields,
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            // Replace 'your_api_key' with your actual PayMongo API key
            "Authorization: Basic " . base64_encode('sk_test_irXHfFEepnYv52GMFLepbhM6:'),
            "Content-Type: application/json"
        ],
    ]);

    // Execute cURL request and handle the response
    $response = curl_exec($curl);
    $err = curl_error($curl);

    // Close cURL session
    curl_close($curl);

    // Log response or error
    if ($err) {
        file_put_contents('test.log', "cURL Error #:" . $err);
        echo json_encode(['status' => 'error', 'message' => "cURL Error #:" . $err]);
    } else {
        file_put_contents('test.log', $response);
        echo $response;
    }
} else {
    echo json_encode(['status' => 'ignored', 'message' => 'Event type not handled']);
}
?>
