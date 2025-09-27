<?php
session_start();

// Redirect if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: scholar.php?action=signup");
    exit();
}

// 1. Database Connection Configuration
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

// 2. Data Retrieval and Validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and sanitize data from the POST request
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $academic_level = $conn->real_escape_string($_POST['academicLevel']);
    $paper_type_name = $conn->real_escape_string($_POST['paperType']); // We'll get the ID from this
    $subject_area_name = $conn->real_escape_string($_POST['subject']); // We'll get the ID from this
    $deadline = $conn->real_escape_string($_POST['deadline']);
    $pages = intval($_POST['pageCount']);
    $citation_style = $conn->real_escape_string($_POST['citationStyle']);
    $title = $conn->real_escape_string($_POST['title']);
    $instructions = $conn->real_escape_string($_POST['instructions']);
    $price = floatval($_POST['totalPrice']); // Use the hidden input value

    // Set initial values for other columns
    $client_id = $_SESSION['user_id'];
    $writer_id = NULL; // An order is assigned to a writer later, so this can be NULL
    $status = 'pending';

    // --- NEW: Look up service_id based on the submitted paperType name ---
    $sql_service = "SELECT id FROM services WHERE name = ?";
    $stmt_service = $conn->prepare($sql_service);
    $stmt_service->bind_param("s", $paper_type_name);
    $stmt_service->execute();
    $result_service = $stmt_service->get_result();
    
    if ($result_service->num_rows > 0) {
        $service_id = $result_service->fetch_assoc()['id'];
    } else {
        // Handle case where service does not exist in the database
        die("Error: Invalid paper type submitted.");
    }
    $stmt_service->close();

    // --- NEW: Look up subject_id based on the submitted subject name ---
    $sql_subject = "SELECT id FROM subjects WHERE name = ?";
    $stmt_subject = $conn->prepare($sql_subject);
    $stmt_subject->bind_param("s", $subject_area_name);
    $stmt_subject->execute();
    $result_subject = $stmt_subject->get_result();

    if ($result_subject->num_rows > 0) {
        $subject_id = $result_subject->fetch_assoc()['id'];
    } else {
        // Handle case where subject does not exist in the database
        die("Error: Invalid subject submitted.");
    }
    $stmt_subject->close();

    // 3. Prepare and Execute SQL Statement
    $sql = "INSERT INTO orders (
        client_id, writer_id, service_id, subject_id, title, academic_level, paper_type,
        deadline, pages, citation_style, instructions, status, price
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Note the `subject_id` is now included in the query
    
    // Use a prepared statement to prevent SQL injection
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiiisssssisss", // Note: The data types have been updated
        $client_id, $writer_id, $service_id, $subject_id, $title, $academic_level, $paper_type_name,
        $deadline, $pages, $citation_style, $instructions, $status, $price
    );
    
    // 4. Handle Execution Result
    if ($stmt->execute()) {
        // Success: The data was inserted
        $last_id = $stmt->insert_id;
        echo "New order created successfully: " . $last_id;
        header("Location:scholar.php");
        // You could redirect the user to a confirmation page here
        // header("Location: order_confirmation.php?id=" . $last_id);
    } 
    else 
        {
        // Error: Something went wrong
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
} else {
    // If the request method is not POST, it's an invalid submission
    echo "Invalid request.";
}
$conn->close();
?>
///////////// submit_order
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
    $name            = $conn->real_escape_string($_POST['name']);
    $email           = $conn->real_escape_string($_POST['email']);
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
                        $sql_file = "INSERT INTO order_files (order_id, file_path, file_name) VALUES (?, ?, ?)";
                        $stmt_file = $conn->prepare($sql_file);
                        $stmt_file->bind_param("iss", $order_id, $targetPath, $originalName);
                        $stmt_file->execute();
                        $stmt_file->close();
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

