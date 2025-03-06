<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission Results</title>
</head>
<body>
    <h1>Form Submission Results</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<p><strong>Full Name:</strong> " . htmlspecialchars($_POST['name']) . "</p>";
        echo "<p><strong>Date:</strong> " . htmlspecialchars($_POST['date']) . "</p>";
        echo "<p><strong>Password:</strong> " . htmlspecialchars($_POST['password']) . "</p>";
        echo "<p><strong>Telephone:</strong> " . htmlspecialchars($_POST['telephone']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($_POST['email']) . "</p>";
        echo "<p><strong>Contact:</strong> " . htmlspecialchars($_POST['contact']) . "</p>";
        echo "<p><strong>Ethnicity:</strong> " . htmlspecialchars($_POST['ethnicity']) . "</p>";
        if (isset($_POST['source'])) {
            echo "<p><strong>How Did You Find Us:</strong> " . implode(", ", array_map('htmlspecialchars', $_POST['source'])) . "</p>";
        } else {
            echo "<p><strong>How Did You Find Us:</strong> No selection made</p>";
        }
        echo "<p><strong>Age:</strong> " . htmlspecialchars($_POST['agerange']) . "</p>";
    } else {
        echo "<p>No data submitted.</p>";
    }
    ?>
</body>
</html>
