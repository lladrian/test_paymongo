<?php
// URL of the API endpoint
$url = 'https://test-sources.paymongo.com/sources?id=src_jQyaCWFf7pui55VtvhNs3ats';

// Fetch the data from the API
$response = file_get_contents($url);

// Check if the response is valid
if ($response === FALSE) {
    die('Error fetching data');
}

// Decode the JSON response
$data = json_decode($response, true);

// Check if decoding was successful
if (json_last_error() !== JSON_ERROR_NONE) {
    die('Error decoding JSON');
}

// Display only authorized data
foreach ($data['data'] as $item) {
    if (isset($item['authorized']) && $item['authorized']) {
        // Display the authorized item (customize this as needed)
        echo 'ID: ' . htmlspecialchars($item['id']) . '<br>';
        echo 'Name: ' . htmlspecialchars($item['name']) . '<br>';
        // Add more fields as needed
        echo '<hr>';
    }
}
?>
