<?php
$formData = $_GET; // Retrieve form data from the URL parameters
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Results</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="main-container">
        <div class="results">
            <h2>Thank You for Your Submission!</h2>
            <h3>Your Responses:</h3>
            
            <p><strong>Name:</strong> <?php echo htmlspecialchars($formData["name"]); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($formData["email"]); ?></p>
            <p><strong>1. Coding Journey:</strong> <?php echo htmlspecialchars($formData["coding_journey"]); ?></p>
            <p><strong>2. Career Goals:</strong> <?php echo htmlspecialchars($formData["career_goals"]); ?></p>
            <p><strong>3. Age When Got First Computer:</strong> <?php echo htmlspecialchars($formData["first_computer_age"]); ?></p>
            <p><strong>4. Preferred Learning Method:</strong> <?php echo htmlspecialchars($formData["preferred_learning"]); ?></p>
            
            <p><strong>5. Programming Languages Known:</strong> 
                <?php echo !empty($formData["programming_languages"]) && is_array($formData["programming_languages"]) ? implode(", ", $formData["programming_languages"]) : "None selected"; ?>
            </p>
            
            <p><strong>6. Technology Interests:</strong> 
                <?php echo !empty($formData["tech_interests"]) && is_array($formData["tech_interests"]) ? implode(", ", $formData["tech_interests"]) : "None selected"; ?>
            </p>
            
            <p><strong>7. Study Habits:</strong> 
                <?php echo !empty($formData["study_habits"]) && is_array($formData["study_habits"]) ? implode(", ", $formData["study_habits"]) : "None selected"; ?>
            </p>
            
            <p><strong>8. Childhood Activities:</strong> 
                <?php echo !empty($formData["childhood_activities"]) && is_array($formData["childhood_activities"]) ? implode(", ", $formData["childhood_activities"]) : "None selected"; ?>
            </p>
            
            <p><strong>9. Tech Devices Owned:</strong> 
                <?php echo !empty($formData["tech_devices"]) && is_array($formData["tech_devices"]) ? implode(", ", $formData["tech_devices"]) : "None selected"; ?>
            </p>
            
            <p><strong>10. Career Aspirations:</strong> 
                <?php echo !empty($formData["career_aspirations"]) && is_array($formData["career_aspirations"]) ? implode(", ", $formData["career_aspirations"]) : "None selected"; ?>
            </p>
            
            <p><strong>11. Learning Resources:</strong> 
                <?php echo !empty($formData["learning_resources"]) && is_array($formData["learning_resources"]) ? implode(", ", $formData["learning_resources"]) : "None selected"; ?>
            </p>
            
            <p><strong>12. Childhood Games:</strong> 
                <?php echo !empty($formData["childhood_games"]) && is_array($formData["childhood_games"]) ? implode(", ", $formData["childhood_games"]) : "None selected"; ?>
            </p>
        
            <p><strong>13. Motivation Factors:</strong> 
                <?php echo !empty($formData["motivation_factors"]) && is_array($formData["motivation_factors"]) ? implode(", ", $formData["motivation_factors"]) : "None selected"; ?>
            </p>

            <p><strong>14. Childhood:</strong> 
                <?php echo !empty($formData["childhood"]) ? htmlspecialchars($formData["childhood"]) : "None selected"; ?>
            </p>

            <p><strong>15. Miss Childhood:</strong> 
                <?php echo !empty($formData["miss_childhood"]) ? htmlspecialchars($formData["miss_childhood"]) : "None selected"; ?>
            </p>
        
            <a href="javascript:history.back()">Fill Out Another Response</a>
        </div>
    </div>
</body>
</html>