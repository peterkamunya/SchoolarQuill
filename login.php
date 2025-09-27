<?php
// Start a new session
session_start();

// Database connection details
// ⚠️ IMPORTANT: Replace these placeholder values with your real database credentials.
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "scholarquill";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for a connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and sanitize the form data
    $firstName = $conn->real_escape_string($_POST['firstName']);
    $lastName = $conn->real_escape_string($_POST['lastName']);
    $email = $conn->real_escape_string($_POST['email']);
    $plain_password = $_POST['password'];

    // Hash the password for security before storing it
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

    // Prepare and execute the SQL statement to insert a new user
    // This query now correctly targets the 'first_name' and 'last_name' columns.
    $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "Account created successfully!";
        // Redirect to login page or a success message
        // header("Location: login.html");
    } else {
        // Handle duplicate email or other errors
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>