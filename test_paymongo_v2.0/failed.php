<?php
// failed.php
// Example logic for handling failed payments

// Retrieve error details from the request
$errorDetails = $_GET['error']; // Adjust according to how PayMongo sends data

// Show an error message to the user
echo "Payment failed! Error: " . htmlspecialchars($errorDetails);

// Optionally, provide a link to retry
echo "<br><a href='/retry-payment'>Retry Payment</a>";
?>
