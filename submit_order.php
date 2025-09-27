<?php
session_start();

// Redirect if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: scholar.php?action=signup");
    exit();
}

// 1. Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "scholarquill";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Handle POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize inputs
    $academic_level  = $conn->real_escape_string($_POST['academicLevel']);
    $paper_type_name = $conn->real_escape_string($_POST['paperType']);
    $subject_area    = $conn->real_escape_string($_POST['subject']);
    $deadline        = $conn->real_escape_string($_POST['deadline']);
    $pages           = intval($_POST['pageCount']);
    $citation_style  = $conn->real_escape_string($_POST['citationStyle']);
    $title           = $conn->real_escape_string($_POST['title']);
    $instructions    = $conn->real_escape_string($_POST['instructions']);
    $price           = floatval($_POST['totalPrice']);

    $client_id = $_SESSION['user_id'];
    $writer_id = NULL;
    $status    = 'pending';

    // 🔹 Lookup service_id
    $sql_service = "SELECT id FROM services WHERE name = ?";
    $stmt_service = $conn->prepare($sql_service);
    $stmt_service->bind_param("s", $paper_type_name);
    $stmt_service->execute();
    $result_service = $stmt_service->get_result();

    if ($result_service->num_rows > 0) {
        $service_id = $result_service->fetch_assoc()['id'];
    } else {
        die("Error: Invalid paper type submitted.");
    }
    $stmt_service->close();

    // 🔹 Lookup subject_id
    $sql_subject = "SELECT id FROM subjects WHERE name = ?";
    $stmt_subject = $conn->prepare($sql_subject);
    $stmt_subject->bind_param("s", $subject_area);
    $stmt_subject->execute();
    $result_subject = $stmt_subject->get_result();

    if ($result_subject->num_rows > 0) {
        $subject_id = $result_subject->fetch_assoc()['id'];
    } else {
        die("Error: Invalid subject submitted.");
    }
    $stmt_subject->close();

    // 3. Insert order
    $sql = "INSERT INTO orders (
        client_id, writer_id, service_id, subject_id, title, academic_level,
        paper_type, deadline, pages, citation_style, instructions, status, price, created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiiissssisssd",
        $client_id, $writer_id, $service_id, $subject_id, $title, $academic_level,
        $paper_type_name, $deadline, $pages, $citation_style, $instructions, $status, $price
    );

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // ✅ 4. Handle File Uploads
        if (!empty($_FILES['fileUpload']['name'][0])) {
            $uploadDir = "uploads/orders/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            foreach ($_FILES['fileUpload']['tmp_name'] as $key => $tmpName) {
                if ($_FILES['fileUpload']['error'][$key] === UPLOAD_ERR_OK) {
                    $originalName = basename($_FILES['fileUpload']['name'][$key]);
                    $safeName = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $originalName);
                    $targetPath = $uploadDir . time() . "_" . $safeName;

                    if (move_uploaded_file($tmpName, $targetPath)) {
                        // Save into order_files
                        $sql_file = "INSERT INTO order_files (order_id, file_path, file_name, uploaded_by) VALUES (?, ?, ?, ?)";
$stmt_file = $conn->prepare($sql_file);
$stmt_file->bind_param("issi", $order_id, $targetPath, $originalName, $client_id);
$stmt_file->execute();
$stmt_file->close();


                        // 🔹 Also update orders.attachment_path with the first file
                        $sql_update = "UPDATE orders SET attachment_path = ? WHERE id = ?";
                        $stmt_update = $conn->prepare($sql_update);
                        $stmt_update->bind_param("si", $targetPath, $order_id);
                        $stmt_update->execute();
                        $stmt_update->close();
                    }
                }
            }
        }

        // Redirect to confirmation/admin
        header("Location: scholar.php?success=1");
        exit();

    } else {
        echo "Error inserting order: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}

$conn->close();
?>
