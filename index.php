
<?php
$errors = [];
$formSubmitted = false;
$formData = [];

// Remove the database connection
// include 'db.php'; // Ensure you have a database connection here

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formSubmitted = true;
    
    // Validate and sanitize input fields
    if (empty($_POST["name"])) {
        $errors["name"] = "Name is required";
    } else {
        $formData["name"] = htmlspecialchars($_POST["name"]);
    }
    
    if (empty($_POST["email"])) {
        $errors["email"] = "Email is required";
    } else {
        if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format";
        } else {
            $formData["email"] = htmlspecialchars($_POST["email"]);
        }
    }
    
    if (empty($_POST["coding_journey"])) {
        $errors["coding_journey"] = "Required to fill out";
    } else {
        $formData["coding_journey"] = htmlspecialchars($_POST["coding_journey"]);
    }
    
    if (empty($_POST["career_goals"])) {
        $errors["career_goals"] = "Required to fill out";
    } else {
        $formData["career_goals"] = htmlspecialchars($_POST["career_goals"]);
    }

    if (empty($_POST["first_computer_age"])) {
        $errors["first_computer_age"] = "Please select option";
    } else {
        $formData["first_computer_age"] = htmlspecialchars($_POST["first_computer_age"]);
    }
    
    if (empty($_POST["preferred_learning"])) {
        $errors["preferred_learning"] = "Please select option";
    } else {
        $formData["preferred_learning"] = htmlspecialchars($_POST["preferred_learning"]);
    }
    
    if (empty($_POST["programming_languages"]) || !isset($_POST["programming_languages"])) {
        $errors["programming_languages"] = "Please select at least one option";
    } else {
        $formData["programming_languages"] = $_POST["programming_languages"];
    }

    if (empty($_POST["tech_interests"])) {
        $errors["tech_interests"] = "Please select at least one option";
    } else {
        $formData["tech_interests"] = $_POST["tech_interests"];
    }

    if (empty($_POST["study_habits"])) {
        $errors["study_habits"] = "Please select at least one option";
    } else {
        $formData["study_habits"] = $_POST["study_habits"];
    }

    if (empty($_POST["childhood_activities"])) {
        $errors["childhood_activities"] = "Please select at least one option";
    } else {
        $formData["childhood_activities"] = $_POST["childhood_activities"];
    }

    if (empty($_POST["tech_devices"])) {
        $errors["tech_devices"] = "Please select at least one option";
    } else {
        $formData["tech_devices"] = $_POST["tech_devices"];
    }

    if (empty($_POST["career_aspirations"])) {
        $errors["career_aspirations"] = "Please select at least one option";
    } else {
        $formData["career_aspirations"] = $_POST["career_aspirations"];
    }

    if (empty($_POST["learning_resources"])) {
        $errors["learning_resources"] = "Please select at least one option";
    } else {
        $formData["learning_resources"] = $_POST["learning_resources"];
    }

    if (empty($_POST["childhood_games"])) {
        $errors["childhood_games"] = "Please select at least one option";
    } else {
        $formData["childhood_games"] = $_POST["childhood_games"];
    }

    if (empty($_POST["motivation_factors"])) {
        $errors["motivation_factors"] = "Please select at least one option";
    } else {
        $formData["motivation_factors"] = $_POST["motivation_factors"];
    }

    if (empty($_POST["childhood"])) {
        $errors["childhood"] = "Please select at least one option";
    } else {
        $formData["childhood"] = $_POST["childhood"];
    }

    if (empty($_POST["miss_childhood"])) {
        $errors["miss_childhood"] = "Please select at least one option";
    } else {
        $formData["miss_childhood"] = $_POST["miss_childhood"];
    }

    // If there are no errors, redirect to view.php with the form data
    if (empty($errors)) {
        header("Location: display.php?" . http_build_query($formData));
        exit();
    }
    
    
    // if (empty($errors)) {
    //     $stmt = $pdo->prepare("INSERT INTO responses (name, email, coding_journey, career_goals, first_computer_age, preferred_learning, programming_languages, tech_interests, study_habits, childhood_activities, tech_devices, career_aspirations, learning_resources, childhood_games, motivation_factors, childhood, miss_childhood) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
    //     $stmt->execute([
    //         $formData["name"],
    //         $formData["email"],
    //         $formData["coding_journey"],
    //         $formData["career_goals"],
    //         $formData["first_computer_age"],
    //         $formData["preferred_learning"],
    //         implode(',', $formData["programming_languages"]),
    //         implode(',', $formData["tech_interests"]),
    //         implode(',', $formData["study_habits"]),
    //         implode(',', $formData["childhood_activities"]),
    //         implode(',', $formData[" tech_devices"]),
    //         implode(',', $formData["career_aspirations"]),
    //         implode(',', $formData["learning_resources"]),
    //         implode(',', $formData["childhood_games"]),
    //         implode(',', $formData["motivation_factors"]),
    //         $formData["childhood"],
    //         $formData["miss_childhood"]
    //     ]);

    //     header("Location: display.php");
    //     exit();
    // }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Student Experience Questionnaire</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="main-container">
        <h2>A Thought-Provoking Questionnaire</h2>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group <?php echo isset($errors["name"]) ? 'has-error' : ''; ?>">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo isset($formData["name"]) ? $formData["name"] : ''; ?>">
                <?php if (isset($errors["name"])): ?>
                    <span class="error"><?php echo $errors["name"]; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group <?php echo isset($errors["email"]) ? 'has-error' : ''; ?>">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" value="<?php echo isset($formData["email"]) ? $formData["email"] : ''; ?>">
                <?php if (isset($errors["email"])): ?>
                    <span class="error"><?php echo $errors["email"]; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group <?php echo isset($errors["coding_journey"]) ? 'has-error' : ''; ?>">
                <label for="coding_journey">1. Describe your coding journey so far:</label>
                <textarea id="coding_journey" name="coding_journey" rows="4"><?php echo isset($formData["coding_journey"]) ? $formData["coding_journey"] : ''; ?></textarea>
                <?php if (isset($errors["coding_journey"])): ?>
                    <span class="error"><?php echo $errors["coding_journey"]; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group <?php echo isset($errors["career_goals"]) ? 'has-error' : ''; ?>">
                <label for="career_goals">2. What are your IT career goals for the next 5 years?</label>
                <textarea id="career_goals" name="career_goals" rows="4"><?php echo isset($formData["career_goals"]) ? $formData["career_goals"] : ''; ?></textarea>
                <?php if (isset($errors["career_goals"])): ?>
                    <span class="error"><?php echo $errors["career_goals"]; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group <?php echo isset($errors["first_computer_age"]) ? 'has-error' : ''; ?>">
                <label>3. At what age did you get your first computer?</label>
                <div class="radio-group">
                    <input type="radio" id="age_below_10" name="first_computer_age" value="Below 10 years" <?php echo (isset($formData["first_computer_age"]) && $formData["first_computer_age"] == "Below 10 years") ? 'checked' : ''; ?>>
                    <label for="age_below_10">Below 10 years</label>
                    
                    <input type="radio" id="age_10_13" name="first_computer_age" value="10-13 years" <?php echo (isset($formData["first_computer_age"]) && $formData["first_computer_age"] == "10-13 years") ? 'checked' : ''; ?>>
                    <label for="age_10_13">10-13 years</label>
                    
                    <input type="radio" id="age_14_17" name="first_computer_age" value="14-17 years" <?php echo (isset($formData["first_computer_age"]) && $formData["first_computer_age"] == "14-17 years") ? 'checked' : ''; ?>>
                    <label for="age_14_17">14-17 years</label>
                    
                    <input type="radio" id="age_18_plus" name="first_computer_age" value="18+ years" <?php echo (isset($formData["first_computer_age"]) && $formData["first_computer_age"] == "18+ years") ? 'checked' : ''; ?>>
                    <label for="age_18_plus">18+ years</label>
                
                    <?php if (isset($errors["first_computer_age"])): ?>
                        <span class="error"><?php echo $errors["first_computer_age"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["preferred_learning"]) ? 'has-error' : ''; ?>">
                <label>4. How do you prefer to learn new IT concepts?</label>
                <div class="radio-group">
                    <input type="radio" id="learn_video" name="preferred_learning" value="Video tutorials" <?php echo (isset($formData["preferred_learning"]) && $formData["preferred_learning"] == "Video tutorials") ? 'checked' : ''; ?>>
                    <label for="learn_video">Video tutorials</label>
                    
                    <input type="radio" id="learn_reading" name="preferred_learning" value="Reading documentation" <?php echo (isset($formData["preferred_learning"]) && $formData["preferred_learning"] == "Reading documentation") ? 'checked' : ''; ?>>
                    <label for="learn_reading">Reading documentation</label>
                    
                    <input type="radio" id="learn_practice" name="preferred_learning" value="Practice projects" <?php echo (isset($formData["preferred_learning"]) && $formData["preferred_learning"] == "Practice projects") ? 'checked' : ''; ?>>
                    <label for="learn_practice">Practice projects</label>
                    
                    <input type="radio" id="learn_classroom" name="preferred_learning" value="Classroom instruction" <?php echo (isset($formData["preferred_learning"]) && $formData["preferred_learning"] == "Classroom instruction") ? 'checked' : ''; ?>>
                    <label for="learn_classroom">Classroom instruction</label>

                    <?php if (isset($errors["preferred_learning"])): ?>
                    <span class="error"><?php echo $errors["preferred_learning"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["programming_languages"]) ? 'has-error' : ''; ?>">
                <label>5. Which programming languages do you know? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="lang_python" name="programming_languages[]" value="Python" <?php echo (isset($formData["programming_languages"]) && in_array("Python", $formData["programming_languages"])) ? 'checked' : ''; ?>>
                    <label for="lang_python">Python</label>
                    
                    <input type="checkbox" id="lang_java" name="programming_languages[]" value="Java" <?php echo (isset($formData["programming_languages"]) && in_array("Java", $formData["programming_languages"])) ? 'checked' : ''; ?>>
                    <label for="lang_java">Java</label>
                    
                    <input type="checkbox" id="lang_javascript" name="programming_languages[]" value="JavaScript" <?php echo (isset($formData["programming_languages"]) && in_array("JavaScript", $formData["programming_languages"])) ? 'checked' : ''; ?>>
                    <label for="lang_javascript">JavaScript</label>
                    
                    <input type="checkbox" id="lang_csharp" name="programming_languages[]" value="C#" <?php echo (isset($formData["programming_languages"]) && in_array("C#", $formData["programming_languages"])) ? 'checked' : ''; ?>>
                    <label for="lang_csharp">C#</label>
                    
                    <input type="checkbox" id="lang_cpp" name="programming_languages[]" value="C++" <?php echo (isset($formData["programming_languages"]) && in_array("C++", $formData["programming_languages"])) ? 'checked' : ''; ?>>
                    <label for="lang_cpp">C++</label>
                    
                    <input type="checkbox" id="lang_php" name="programming_languages[]" value="PHP" <?php echo (isset($formData["programming_languages"]) && in_array("PHP", $formData["programming_languages"])) ? 'checked' : ''; ?>>
                    <label for="lang_php">PHP</label>

                    <?php if (isset($errors["programming_languages"])): ?>
                    <span class="error"><?php echo $errors["programming_languages"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["tech_interests"]) ? 'has-error' : ''; ?>">
                <label>6. Which technology areas interest you most? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="interest_web" name="tech_interests[]" value="Web Development" <?php echo (isset($formData["tech_interests"]) && in_array("Web Development", $formData["tech_interests"])) ? 'checked' : ''; ?>>
                    <label for="interest_web">Web Development</label>
                    
                    <input type="checkbox" id="interest_mobile" name="tech_interests[]" value="Mobile App Development" <?php echo (isset($formData["tech_interests"]) && in_array("Mobile App Development", $formData["tech_interests"])) ? 'checked' : ''; ?>>
                    <label for="interest_mobile">Mobile App Development</label>
                    
                    <input type="checkbox" id="interest_ai" name="tech_interests[]" value="AI/Machine Learning" <?php echo (isset($formData["tech_interests"]) && in_array("AI/Machine Learning", $formData["tech_interests"])) ? 'checked' : ''; ?>>
                    <label for="interest_ai">AI/Machine Learning</label>
                    
                    <input type="checkbox" id="interest_cloud" name="tech_interests[]" value="Cloud Computing" <?php echo (isset($formData["tech_interests"]) && in_array("Cloud Computing", $formData["tech_interests"])) ? 'checked' : ''; ?>>
                    <label for="interest_cloud">Cloud Computing</label>
                    
                    <input type="checkbox" id="interest_security" name="tech_interests[]" value="Cybersecurity" <?php echo (isset($formData["tech_interests"]) && in_array("Cybersecurity", $formData["tech_interests"])) ? 'checked' : ''; ?>>
                    <label for="interest_security">Cybersecurity</label>
                    
                    <input type="checkbox" id="interest_database" name="tech_interests[]" value="Database Management" <?php echo (isset($formData["tech_interests"]) && in_array("Database Management", $formData["tech_interests"])) ? 'checked' : ''; ?>>
                    <label for="interest_database">Database Management</label>

                    <?php if (isset($errors["tech_interests"])): ?>
                    <span class="error"><?php echo $errors["tech_interests"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["study_habits"]) ? 'has-error' : ''; ?>">
                <label>7. What are your study habits? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="habit_morning" name="study_habits[]" value="Early morning study" <?php echo (isset($formData["study_habits"]) && in_array("Early morning study", $formData["study_habits"])) ? 'checked' : ''; ?>>
                    <label for="habit_morning">Early morning study</label>
                    
                    <input type="checkbox" id="habit_night" name="study_habits[]" value="Late night study" <?php echo (isset($formData["study_habits"]) && in_array("Late night study", $formData["study_habits"])) ? 'checked' : ''; ?>>
                    <label for="habit_night">Late night study</label>
                    
                    <input type="checkbox" id="habit_group" name="study_habits[]" value="Group study" <?php echo (isset($formData["study_habits"]) && in_array("Group study", $formData["study_habits"])) ? 'checked' : ''; ?>>
                    <label for="habit_group">Group study</label>
                    
                    <input type="checkbox" id="habit_solo" name="study_habits[]" value="Solo study" <?php echo (isset($formData["study_habits"]) && in_array("Solo study", $formData["study_habits"])) ? 'checked' : ''; ?>>
                    <label for="habit_solo">Solo study</label>
                    
                    <input type="checkbox" id="habit_pomodoro" name="study_habits[]" value="Pomodoro technique" <?php echo (isset($formData["study_habits"]) && in_array("Pomodoro technique", $formData["study_habits"])) ? 'checked' : ''; ?>>
                    <label for="habit_pomodoro">Pomodoro technique</label>
                    
                    <input type="checkbox" id="habit_cram" name="study_habits[]" value="Last-minute cramming" <?php echo (isset($formData["study_habits"]) && in_array("Last-minute cramming", $formData["study_habits"])) ? 'checked' : ''; ?>>
                    <label for="habit_cram">Last-minute cramming</label>

                    <?php if (isset($errors["study_habits"])): ?>
                    <span class="error"><?php echo $errors["study_habits"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["childhood_activities"]) ? 'has-error' : ''; ?>">
                <label>8. What activities did you enjoy in childhood? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="child_lego" name="childhood_activities[]" value="Building with LEGO" <?php echo (isset($formData["childhood_activities"]) && in_array("Building with LEGO", $formData["childhood_activities"])) ? 'checked' : ''; ?>>
                    <label for="child_lego">Building with LEGO</label>
                    
                    <input type="checkbox" id="child_puzzles" name="childhood_activities[]" value="Solving puzzles" <?php echo (isset($formData["childhood_activities"]) && in_array("Solving puzzles", $formData["childhood_activities"])) ? 'checked' : ''; ?>>
                    <label for="child_puzzles">Solving puzzles</label>
                    
                    <input type="checkbox" id="child_reading" name="childhood_activities[]" value="Reading books" <?php echo (isset($formData["childhood_activities"]) && in_array("Reading books", $formData["childhood_activities"])) ? 'checked' : ''; ?>>
                    <label for="child_reading">Reading books</label>
                    
                    <input type="checkbox" id="child_sports" name="childhood_activities[]" value="Playing sports" <?php echo (isset($formData["childhood_activities"]) && in_array("Playing sports", $formData["childhood_activities"])) ? 'checked' : ''; ?>>
                    <label for="child_sports">Playing sports</label>
                    
                    <input type="checkbox" id="child_drawing" name="childhood_activities[]" value="Drawing/Art" <?php echo (isset($formData["childhood_activities"]) && in_array("Drawing/Art", $formData["childhood_activities"])) ? 'checked' : ''; ?>>
                    <label for="child_drawing">Drawing/Art</label>
                    
                    <input type="checkbox" id="child_music" name="childhood_activities[]" value="Music/Instruments" <?php echo (isset($formData["childhood_activities"]) && in_array("Music/Instruments", $formData["childhood_activities"])) ? 'checked' : ''; ?>>
                    <label for="child_music">Music/Instruments</label>

                    <?php if (isset($errors["childhood_activities"])): ?>
                    <span class="error"><?php echo $errors["childhood_activities"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["tech_devices"]) ? 'has-error' : ''; ?>">
                <label>9. Which tech devices do you currently own? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="device_laptop" name="tech_devices[]" value="Laptop" <?php echo (isset($formData["tech_devices"]) && in_array("Laptop", $formData["tech_devices"])) ? 'checked' : ''; ?>>
                    <label for="device_laptop">Laptop</label>
                    
                    <input type="checkbox" id="device_desktop" name="tech_devices[]" value="Desktop PC" <?php echo (isset($formData["tech_devices"]) && in_array("Desktop PC", $formData["tech_devices"])) ? 'checked' : ''; ?>>
                    <label for="device_desktop">Desktop PC</label>
                    
                    <input type="checkbox" id="device_tablet" name="tech_devices[]" value="Tablet" <?php echo (isset($formData["tech_devices"]) && in_array("Tablet", $formData["tech_devices"])) ? 'checked' : ''; ?>>
                    <label for="device_tablet">Tablet</label>
                    
                    <input type="checkbox" id="device_smartphone" name="tech_devices[]" value="Smartphone" <?php echo (isset($formData["tech_devices"]) && in_array("Smartphone", $formData["tech_devices"])) ? 'checked' : ''; ?>>
                    <label for="device_smartphone">Smartphone</label>
                    
                    <input type="checkbox" id="device_smartwatch" name="tech_devices[]" value="Smartwatch" <?php echo (isset($formData["tech_devices"]) && in_array("Smartwatch", $formData["tech_devices"])) ? 'checked' : ''; ?>>
                    <label for="device_smartwatch">Smartwatch</label>
                    
                    <input type="checkbox" id="device_gaming" name="tech_devices[]" value="Gaming console" <?php echo (isset($formData["tech_devices"]) && in_array("Gaming console", $formData["tech_devices"])) ? 'checked' : ''; ?>>
                    <label for="device_gaming">Gaming console</label>

                    <?php if (isset($errors["tech_devices"])): ?>
                    <span class="error"><?php echo $errors["tech_devices"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["career_aspirations"]) ? 'has-error' : ''; ?>">
                <label>10. What are your career aspirations? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="career_developer" name="career_aspirations[]" value="Software Developer" <?php echo (isset($formData["career_aspirations"]) && in_array("Software Developer", $formData["career_aspirations"])) ? 'checked' : ''; ?>>
                    <label for="career_developer">Software Developer</label>
                    
                    <input type="checkbox" id="career_sysadmin" name="career_aspirations[]" value="System Administrator" <?php echo (isset($formData["career_aspirations"]) && in_array("System Administrator", $formData["career_aspirations"])) ? 'checked' : ''; ?>>
                    <label for="career_sysadmin">System Administrator</label>
                    
                    <input type="checkbox" id="career_analyst" name="career_aspirations[]" value="Data Analyst/Scientist" <?php echo (isset($formData["career_aspirations"]) && in_array("Data Analyst/Scientist", $formData["career_aspirations"])) ? 'checked' : ''; ?>>
                    <label for="career_analyst">Data Analyst/Scientist</label>
                    
                    <input type="checkbox" id="career_security" name="career_aspirations[]" value="Cybersecurity Specialist" <?php echo (isset($formData["career_aspirations"]) && in_array("Cybersecurity Specialist", $formData["career_aspirations"])) ? 'checked' : ''; ?>>
                    <label for="career_security">Cybersecurity Specialist</label>
                    
                    <input type="checkbox" id="career_product" name="career_aspirations[]" value="Product Manager" <?php echo (isset($formData["career_aspirations"]) && in_array("Product Manager", $formData["career_aspirations"])) ? 'checked' : ''; ?>>
                    <label for="career_product">Product Manager</label>
                    
                    <input type="checkbox" id="career_entrepreneur" name="career_aspirations[]" value="Tech Entrepreneur" <?php echo (isset($formData["career_aspirations"]) && in_array("Tech Entrepreneur", $formData["career_aspirations"])) ? 'checked' : ''; ?>>
                    <label for="career_entrepreneur">Tech Entrepreneur</label>

                    <?php if (isset($errors["career_aspirations"])): ?>
                    <span class="error"><?php echo $errors["career_aspirations"]; ?></span>
                    <?php endif; ?>
                </div> 
            </div>

            <div class="form-group <?php echo isset($errors["learning_resources"]) ? 'has-error' : ''; ?>">
                <label>11. What learning resources do you use? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="resource_youtube" name="learning_resources[]" value="YouTube tutorials" <?php echo (isset($formData["learning_resources"]) && in_array("YouTube tutorials", $formData["learning_resources"])) ? 'checked' : ''; ?>>
                    <label for="resource_youtube">YouTube tutorials</label>
                    
                    <input type="checkbox" id="resource_courses" name="learning_resources[]" value="Online courses" <?php echo (isset($formData["learning_resources"]) && in_array("Online courses", $formData["learning_resources"])) ? 'checked' : ''; ?>>
                    <label for="resource_courses">Online courses</label>
                    
                    <input type="checkbox" id="resource_books" name="learning_resources[]" value="Technical books" <?php echo (isset($formData["learning_resources"]) && in_array("Technical books", $formData["learning_resources"])) ? 'checked' : ''; ?>>
                    <label for ="resource_books">Technical books</label>
                    
                    <input type="checkbox" id="resource_forums" name="learning_resources[]" value="Forums/Communities" <?php echo (isset($formData["learning_resources"]) && in_array("Forums/Communities", $formData["learning_resources"])) ? 'checked' : ''; ?>>
                    <label for="resource_forums">Forums/Communities</label>
                    
                    <input type="checkbox" id="resource_docs" name="learning_resources[]" value="Official documentation" <?php echo (isset($formData["learning_resources"]) && in_array("Official documentation", $formData["learning_resources"])) ? 'checked' : ''; ?>>
                    <label for="resource_docs">Official documentation</label>
                    
                    <input type="checkbox" id="resource_mentors" name="learning_resources[]" value="Mentors/Peers" <?php echo (isset($formData["learning_resources"]) && in_array("Mentors/Peers", $formData["learning_resources"])) ? 'checked' : ''; ?>>
                    <label for="resource_mentors">Mentors/Peers</label>

                    <?php if (isset($errors["learning_resources"])): ?>
                    <span class="error"><?php echo $errors["learning_resources"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["childhood_games"]) ? 'has-error' : ''; ?>">
                <label>12. What games did you play as a child? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="game_computer" name="childhood_games[]" value="Computer games" <?php echo (isset($formData["childhood_games"]) && in_array("Computer games", $formData["childhood_games"])) ? 'checked' : ''; ?>>
                    <label for="game_computer">Computer games</label>
                    
                    <input type="checkbox" id="game_console" name="childhood_games[]" value="Console video games" <?php echo (isset($formData["childhood_games"]) && in_array("Console video games", $formData["childhood_games"])) ? 'checked' : ''; ?>>
                    <label for="game_console">Console video games</label>
                    
                    <input type="checkbox" id="game_board" name="childhood_games[]" value="Board games" <?php echo (isset($formData["childhood_games"]) && in_array("Board games", $formData["childhood_games"])) ? 'checked' : ''; ?>>
                    <label for="game_board">Board games</label>
                    
                    <input type="checkbox" id="game_card" name="childhood_games[]" value="Card games" <?php echo (isset($formData["childhood_games"]) && in_array("Card games", $formData["childhood_games"])) ? 'checked' : ''; ?>>
                    <label for="game_card">Card games</label>
                    
                    <input type="checkbox" id="game_outdoor" name="childhood_games[]" value="Outdoor games" <?php echo (isset($formData["childhood_games"]) && in_array("Outdoor games", $formData["childhood_games"])) ? 'checked' : ''; ?>>
                    <label for="game_outdoor">Outdoor games</label>
                    
                    <input type="checkbox" id="game_role" name="childhood_games[]" value="Role-playing games" <?php echo (isset($formData["childhood_games"]) && in_array("Role-playing games", $formData["childhood_games"])) ? 'checked' : ''; ?>>
                    <label for="game_role">Role-playing games</label>

                    <?php if (isset($errors["childhood_games"])): ?>
                    <span class="error"><?php echo $errors["childhood_games"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["motivation_factors"]) ? 'has-error' : ''; ?>">
                <label>13. What motivates you to study IT? (Select all that apply)</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="motive_salary" name="motivation_factors[]" value="High salary potential" <?php echo (isset($formData["motivation_factors"]) && in_array("High salary potential", $formData["motivation_factors"])) ? 'checked' : ''; ?>>
                    <label for="motive_salary">High salary potential</label>
                    
                    <input type="checkbox" id="motive_passion" name="motivation_factors[]" value="Passion for technology" <?php echo (isset($formData["motivation_factors"]) && in_array("Passion for technology", $formData["motivation_factors"])) ? 'checked' : ''; ?>>
                    <label for="motive_passion">Passion for technology</label>
                    
                    <input type="checkbox" id="motive_challenge" name="motivation_factors[]" value="Intellectual challenge" <?php echo (isset($formData["motivation_factors"]) && in_array("Intellectual challenge", $formData["motivation_factors"])) ? 'checked' : ''; ?>>
                    <label for="motive_challenge">Intellectual challenge</label>
                    
                    <input type="checkbox" id="motive_impact" name="motivation_factors[]" value="Making an impact" <?php echo (isset($formData["motivation_factors"]) && in_array("Making an impact", $formData["motivation_factors"])) ? 'checked' : ''; ?>>
                    <label for="motive_impact">Making an impact</label>
                    
                    <input type="checkbox" id="motive_stability" name="motivation_factors[]" value="Job stability" <?php echo (isset($formData["motivation_factors"]) && in_array("Job stability", $formData["motivation_factors"])) ? 'checked' : ''; ?>>
                    <label for="motive_stability">Job stability</label>
                    
                    <input type="checkbox" id="motive_creativity" name="motivation_factors[]" value="Creative opportunities" <?php echo (isset($formData["motivation_factors"]) && in_array("Creative opportunities", $formData["motivation_factors"])) ? 'checked' : ''; ?>>
                    <label for="motive_creativity">Creative opportunities</label>

                    <?php if (isset($errors["motivation_factors"])): ?>
                    <span class="error"><?php echo $errors["motivation_factors"]; ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group <?php echo isset($errors["childhood"]) ? 'has-error' : ''; ?>">
                <label>14. How would you describe your childhood?</label>
                <textarea id="childhood" name="childhood" rows="4"><?php echo isset($formData["childhood"]) ? $formData["childhood"] : ''; ?></textarea>
                <?php if (isset($errors["childhood"])): ?>
                    <span class="error"><?php echo $errors["childhood"]; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group <?php echo isset($errors["miss_childhood"]) ? 'has-error' : ''; ?>">
                <label>15. Do you miss any aspect of your childhood?</label>
                <textarea id="miss_childhood" name="miss_childhood" rows="4"><?php echo isset($formData["miss_childhood"]) ? $formData["miss_childhood"] : ''; ?></textarea>
                <?php if (isset($errors["miss_childhood"])): ?>
                    <span class="error"><?php echo $errors["miss_childhood"]; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <input type="submit" value="Submit">
            </div>
        </form>
    </div>
    
</body>
</html>