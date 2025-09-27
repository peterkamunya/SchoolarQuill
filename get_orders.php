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

$sql = "SELECT 
            o.id,
            u.first_name,
            u.last_name,
            s.name AS service_name,
            sub.name AS subject_name,
            o.title,
            o.academic_level,
            o.paper_type,
            o.subject_area,
            o.deadline,
            o.pages,
            o.citation_style,
            o.instructions,
            o.status,
            o.price,
            o.created_at,
            o.updated_at,
            o.attachment_path,
            f.id AS file_id,
            f.file_name,
            f.file_path,
            f.uploaded_by,
            f.created_at AS file_uploaded_at
        FROM orders o
        LEFT JOIN users u      ON o.client_id = u.id
        LEFT JOIN services s   ON o.service_id = s.id
        LEFT JOIN subjects sub ON o.subject_id = sub.id
        LEFT JOIN order_files f ON o.id = f.order_id
        ORDER BY o.id DESC";

$result = $conn->query($sql);

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orderId = $row['id'];

    if (!isset($orders[$orderId])) {
        $orders[$orderId] = [
            'id'             => $row['id'],
            'first_name'     => $row['first_name'],
            'last_name'      => $row['last_name'],
            'service_name'   => $row['service_name'],
            'subject_name'   => $row['subject_name'],
            'title'          => $row['title'],
            'academic_level' => $row['academic_level'],
            'paper_type'     => $row['paper_type'],
            'subject_area'   => $row['subject_area'],
            'deadline'       => $row['deadline'], // keep as string (e.g. '2days', '6hours')
            'pages'          => $row['pages'],
            'citation_style' => $row['citation_style'],
            'instructions'   => $row['instructions'],
            'status'         => $row['status'],
            'price'          => $row['price'],
            'created_at'     => $row['created_at'],
            'updated_at'     => $row['updated_at'],
            'attachment_path'=> $row['attachment_path'],
            'files'          => []
        ];
    }

    if (!empty($row['file_id'])) {
        $orders[$orderId]['files'][] = [
            'file_id'     => $row['file_id'],
            'file_name'   => $row['file_name'],
            'file_path'   => $row['file_path'],
            'uploaded_by' => $row['uploaded_by'],
            'uploaded_at' => $row['file_uploaded_at']
        ];
    }
}

echo json_encode(['success' => true, 'orders' => array_values($orders)]);
$conn->close();
