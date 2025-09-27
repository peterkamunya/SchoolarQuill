<?php
// Start a session to access user data
session_start();

// Check if the user is logged in
if (!isset($_SESSION['client_id'])) {
    // Redirect to the login page if not logged in
    header("Location: scholar.php?action=login");
    exit();
}

// Database connection details
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "scholarquill";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the user's ID from the session
$client_id = intval($_SESSION['client_id']);

// --------- NEW: fetch orders + their uploaded files ---------
// This will return one row per (order, file) so we group them into an array
$sql = "
    SELECT 
        o.id,
        o.title,
        o.status,
        o.created_at,
        f.file_path,
        f.file_name
    FROM orders o
    LEFT JOIN order_files f ON o.id = f.order_id
    WHERE o.client_id = ?
    ORDER BY o.id DESC, f.id ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();

$result = $stmt->get_result();

$orders = []; // keyed by order id
while ($row = $result->fetch_assoc()) {
    $orderId = (int)$row['id'];

    if (!isset($orders[$orderId])) {
        $orders[$orderId] = [
            'id' => $orderId,
            'title' => $row['title'],
            'status' => $row['status'],
            'created_at' => $row['created_at'],
            'files' => []  // will contain arrays: ['path'=>..., 'name'=>...]
        ];
    }

    if (!empty($row['file_path'])) {
        $orders[$orderId]['files'][] = [
            'path' => $row['file_path'],
            'name' => $row['file_name']
        ];
    }
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarquill Project Follow-up Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 20px; }
        .dashboard-container { max-width: 1200px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; vertical-align: top; }
        th { background-color: #644ae3ff; color: white; font-weight: bold; }
        tr:hover { background-color: #f1f1f1; }
        .status-pending { color: #7a6218ff; font-weight: bold; }
        .status-inprogress { color: #2bb1c6ff; font-weight: bold; }
        .status-completed { color: #28a745; font-weight: bold; }
        .download-btn { background-color: #3680cfff; color: white; padding: 8px 12px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 6px; }
        .download-btn:hover { background-color: #074d97ff; }
        .download-btn.disabled { background-color: #695b9dff; cursor: not-allowed; color: #eee; text-decoration: none; }
        .navbar { padding-top: 1rem; padding-bottom: 1rem; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); }
        .navbar-brand { font-weight: 700; font-size: 1.8rem; color: #040111ff; text-decoration: none; }
        .navbar-brand span { color: #544598ff; }
        .navbar-nav { display: flex; list-style: none; padding: 0; }
        .nav-item { margin-left: 20px; }
        .nav-link { text-decoration: none; color: #555; }
        .payment-info {
        background-color: #e6f7ff;
        border: 1px solid #b3d9ff;
        padding: 20px;
        margin-top: 20px;
        border-radius: 8px;
        color: #004085;
    }
    .payment-info h3 {
        color: #020509ff;
        margin-top: 0;
        font-weight: bold;

    }
    .payment-info ul {
        list-style-type: none;
        padding: 0;
    }
    .payment-info li {
        margin-bottom: 10px;
    }
    .payment-info .highlight {
        font-weight: bold;
    }
    </style>
</head>
<body>
    
    <div class="container">
        <nav class="navbar">
            <a class="navbar-brand" href="#">Scholar<span>Quill</span></a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="scholar.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="order.php">Order</a></li>
                <li class="nav-item"><a class="nav-link" href="follow-up.php">Follow-up</a></li>
            </ul>
        </nav>
    </div>

    <div class="dashboard-container">
        <h1>Scholarquill Project Follow-up Dashboard</h1>
        
        <table>
            <thead>
                <tr>
                    <th>Your  submittedProject/Task</th>
                    <th>Status from Admin</th>
                    <th> You Submitted On</th>
                    <th>Work Submitted by client
                        <br> work submitted by Admin
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($orders)) {
                    foreach ($orders as $order) {
                        // Determine the CSS class for the status
                        $status_class = '';
                        switch ($order["status"]) {
                            case 'pending':
                                $status_class = 'status-pending';
                                break;
                            case 'in_progress':
                                $status_class = 'status-inprogress';
                                break;
                            case 'completed':
                                $status_class = 'status-completed';
                                break;
                        }

                        // Build the downloads HTML: list all files (if any)
                        $files_html = '<span class="download-btn disabled">Not Available</span>';
                        if ($order["status"] === 'completed' && !empty($order['files'])) {
                            $parts = [];
                            foreach ($order['files'] as $file) {
                                // Ensure file path and name are safe for output
                                $path = htmlspecialchars($file['path']);
                                $name = htmlspecialchars($file['name']);

                                // Show each file as a download link (download attribute hints to browser to save)
                                $parts[] = "<a href=\"{$path}\" class=\"download-btn\" download=\"{$name}\">Download {$name}</a>";
                            }
                            $files_html = implode("<br>", $parts);
                        } elseif (!empty($order['files'])) {
                            // If files exist but order is not completed, show them but disabled (or you may hide them)
                            $parts = [];
                            foreach ($order['files'] as $file) {
                                $path = htmlspecialchars($file['path']);
                                $name = htmlspecialchars($file['name']);
                                $parts[] = "<a href=\"{$path}\" class=\"download-btn\" download=\"{$name}\">Download {$name}</a>";
                            }
                            $files_html = implode("<br>", $parts);
                        }
                ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order["title"]); ?></td>
                            <td><span class="<?php echo $status_class; ?>"><?php echo htmlspecialchars($order["status"]); ?></span></td>
                            <td><?php echo $order["created_at"] ? htmlspecialchars($order["created_at"]) : '-'; ?></td>
                            <td><?php echo $files_html; ?></td>
                        </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center;'>No projects found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>
    <div class="payment-info">
    <h3>Payment Information</h3>
    <p>Once your submitted project is completed, you may make payment via the following methods:</p>
    <ul>
        <img src="https://cdn.pixabay.com/photo/2015/05/26/09/37/paypal-784404_1280.png" alt="PayPal" height="80"> Email: kamunyapeter92@gmail.com      
  <img src="pesa.png" alt="PayPal" height="80">+254714396925 (Peter Mwangi)
       
    </ul>
    <p class="highlight">
        <span style="color: #d63308;">NOTE:</span> The name on your payment method should reflect your order name for easy tracking.
    </p>
</div>

</body>
</html>
