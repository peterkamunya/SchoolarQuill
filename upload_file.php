<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "scholarquill";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed.']));
}

header('Content-Type: application/json');

// Ensure order_id is provided
if (!isset($_POST['order_id'])) {
    echo json_encode(['success' => false, 'error' => 'Order ID is required.']);
    exit;
}

$order_id = intval($_POST['order_id']);

if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
    $file_name    = $_FILES['file']['name'];
    $file_tmp     = $_FILES['file']['tmp_name'];
    $file_ext     = pathinfo($file_name, PATHINFO_EXTENSION);

    // Generate safe unique filename
    $unique_name  = uniqid('', true) . "." . $file_ext;
    $upload_dir   = "uploads/orders/";

    // Ensure upload folder exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_path = $upload_dir . $unique_name;

    if (move_uploaded_file($file_tmp, $file_path)) {
        // Insert into DB
        $stmt = $conn->prepare("INSERT INTO order_files (order_id, file_name, file_path, uploaded_by) VALUES (?, ?, ?, ?)");
        
        // ⚡ Use user_id instead of "admin" string
        $uploaded_by = 1; // Example: admin user id = 1, adjust according to your users table
        
        $stmt->bind_param("issi", $order_id, $file_name, $file_path, $uploaded_by);

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'File uploaded successfully.',
                'file'    => [
                    'file_name' => $file_name,
                    'file_path' => $file_path
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'DB insert failed: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to move uploaded file.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No file uploaded or upload error.']);
}

$conn->close();
