<?php
// Load responses from response.json
$jsonFile = 'response.json';
$responses = [];

// Check if the JSON file exists and is readable
if (file_exists($jsonFile) && is_readable($jsonFile)) {
    $jsonData = file_get_contents($jsonFile);
    $responses = json_decode($jsonData, true); // Decode JSON into an associative array
}

// Get the index from the URL
$index = isset($_GET['id']) ? (int)$_GET['id'] : -1;

// Check if the index is valid
if ($index < 0 || $index >= count($responses)) {
    die("Invalid response ID.");
}

// Remove the response
unset($responses[$index]);

// Re-index the array
$responses = array_values($responses);

// Save the updated responses back to the JSON file
file_put_contents($jsonFile, json_encode($responses, JSON_PRETTY_PRINT));

// Redirect to the display page
header("Location: display.php");
exit();
?>