<?php
session_start();

// Database Connection Configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "scholarquill";

// Create a new database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve and sanitize form data
$email = $conn->real_escape_string($_POST['email']);
$password = $_POST['password'];

// Prepare SQL statement to find the user by email
$sql = "SELECT id, password, user_type FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Verify the password
    if (password_verify($password, $user['password'])) {
        // Password is correct, set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $user['user_type'];

        // Redirect based on user type
        if ($user['user_type'] === 'admin') {
            header("Location: admin.php");
            exit();
        } else {
            // Redirect regular users to a different page, e.g., their dashboard
            header("Location: user_dashboard.php");
            exit();
        }
    } else {
        // Incorrect password
        $_SESSION['login_error'] = "Invalid email or password.";
        header("Location: login.php");
        exit();
    }
} else 
{
    // User not found
    $_SESSION['login_error'] = "Invalid email or password.";
    header("Location: login.php");
    exit();
}

$stmt->close();

$conn->close();
?>