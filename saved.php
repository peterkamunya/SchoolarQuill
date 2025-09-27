<?php
session_start();
header('Content-Type: application/json');

// Check if the user is authenticated and is a client
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'client') {
    echo json_encode(['error' => 'Unauthorized access.']);
    exit();
}

// --- DATABASE CONNECTION ---
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "scholarquill";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

$client_id = $_SESSION['user_id'];

// --- Fetch orders for the specific client ---
$sql = "
    SELECT 
        o.id, o.title, o.pages, o.price, o.deadline, o.status,
        s.name AS service_name,
        sub.name AS subject_name
    FROM orders o
    LEFT JOIN services s ON o.service_id = s.id
    LEFT JOIN subjects sub ON o.subject_id = sub.id
    WHERE o.client_id = ?
    ORDER BY o.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    // Fetch files for this order
    $files_sql = "SELECT file_name, file_path, created_at FROM order_files WHERE order_id = ?";
    $files_stmt = $conn->prepare($files_sql);
    $files_stmt->bind_param("i", $row['id']);
    $files_stmt->execute();
    $files_result = $files_stmt->get_result();
    
    $files = [];
    while ($file_row = $files_result->fetch_assoc()) {
        $files[] = $file_row;
    }
    $row['files'] = $files;
    $files_stmt->close();

    $orders[] = $row;
}

}

$conn->close();

// --- Output the data as JSON ---
echo json_encode(['orders' => $orders]);
exit();
?>