<?php
// Check if form is submitted using POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve user input safely
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);

    // Simple validation
    if (!empty($name) && !empty($email)) {
        echo "<h2>Received Information</h2>";
        echo "Name: " . $name . "<br>";
        echo "Email: " . $email . "<br>";
    } else {
        echo "Please fill in all fields.";
    }
} else {
    echo "Invalid request method.";
}
?>