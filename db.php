<?php
// db.php - Database connection
$host = 'localhost';
$db   = 'student_survey';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Data Source Name
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Create a PDO instance
    $pdo = new PDO($dsn, $user, $pass, $options);

    // SQL to create the table
    $sql = "CREATE TABLE IF NOT EXISTS responses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        coding_journey TEXT NOT NULL,
        career_goals TEXT NOT NULL,
        first_computer_age VARCHAR(50) NOT NULL,
        preferred_learning VARCHAR(100) NOT NULL,
        programming_languages TEXT NOT NULL,
        tech_interests TEXT NOT NULL,
        study_habits TEXT NOT NULL,
        childhood_activities TEXT NOT NULL,
        tech_devices TEXT NOT NULL,
        career_aspirations TEXT NOT NULL,
        learning_resources TEXT NOT NULL,
        childhood_games TEXT NOT NULL,
        motivation_factors TEXT NOT NULL,
        childhood TEXT NOT NULL,
        miss_childhood TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    // Execute the query
    $pdo->exec($sql);
    echo "Table 'responses' created successfully";
} catch (\PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>