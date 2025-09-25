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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update the response
    $responses[$index]['name'] = htmlspecialchars($_POST['name']);
    $responses[$index]['email'] = htmlspecialchars($_POST['email']);
    $responses[$index]['first_computer_age'] = htmlspecialchars($_POST['first_computer_age']);

    // Save the updated responses back to the JSON file
    file_put_contents($jsonFile, json_encode($responses, JSON_PRETTY_PRINT));

    // Redirect to the view page
    header("Location: view.php?id=" . $index);
    exit();
}

$response = $responses[$index];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Response</title>
</head>
<body>
    <h2>Edit Response</h2>
    <form method="post">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($response['name']); ?>" required>
        <br>
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($response['email']); ?>" required>
        <br>
        <label>Age When Got First Computer:</label>
        <input type="text" name="first_computer_age" value="<?php echo htmlspecialchars($response['first_computer_age']); ?>" required>
        <br>
        <input type="submit" value="Update">
    </form>
    <a href="view.php?id=<?php echo $index; ?>">Cancel</a>
</body>
</html>