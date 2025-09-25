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

// Debugging output
error_log("Accessing response ID: $index");
error_log("Total responses: " . count($responses));

// Validate the index
if ($index < 0 || $index >= count($responses)) {
    echo "Invalid response ID.";
    exit();
}

// Proceed to display the response
$response = $responses[$index];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Response</title>
    
    <style>
        .min-container {
            display: flex;
            width: 90%;
            max-width: 800px;
            background: white;
            justify-content: center;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h2, h3 {
            color: #333;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #009879;
            color: white;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        .action-links {
            display: flex;
            gap: 10px;
        }

        .action-link {
            text-decoration: none;
            color: #009879;
            padding: 5px 10px;
            border: 1px solid #009879;
            border-radius: 4px;
            transition: background-color 0.3s, color 0.3s;
        }

        .action-link:hover {
            background-color: #009879;
            color: white;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #fff;
            background-color: #007bff;
            padding: 10px 15px;
            border-radius: 5px;
            text-align: center;
            transition: background-color 0.3s;
        }

        .back-link:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="min-container">
        <div class="results">
            <h2>Response Details</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo htmlspecialchars($response['name']); ?></td>
                        <td><?php echo htmlspecialchars($response['email']); ?></td>
                        <td><?php echo htmlspecialchars($response['first_computer_age']); ?></td>
                        <td class="action-links">
                            <a class="action-link" href="edit.php?id=<?php echo $index; ?>">EDIT</a>
                            <a class="action-link" href="delete.php?id=<?php echo $index; ?>">DELETE</a>
                        </td>
                    </tr>
                </tbody>
            </table>
            <a class="back-link" href="index.php">Back to survey</a>
            <a class="back-link" href="display.php">Back to Responses</a>
        </div>
    </div>
</body>
</html>