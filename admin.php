<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: scholar.php");
    exit();
}
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: scholar.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Order Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    
    <style id="app-style">
        /* Custom CSS to style the status badges */
        .status-pending { background-color: #ffc107; color: #000; padding: .25em .5em; border-radius: .25rem; font-weight: bold; }
        .status-assigned { background-color: #0d6efd; color: #fff; padding: .25em .5em; border-radius: .25rem; font-weight: bold; }
        .status-in_progress { background-color: #17a2b8; color: #fff; padding: .25em .5em; border-radius: .25rem; font-weight: bold; }
        .status-completed { background-color: #28a745; color: #fff; padding: .25em .5em; border-radius: .25rem; font-weight: bold; }
        .status-canceled { background-color: #dc3545; color: #fff; padding: .25em .5em; border-radius: .25rem; font-weight: bold; }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .admin-container {
            padding: 2rem;
            max-width: 1400px;
            margin: auto;
        }
        .loading-container, .no-orders-container {
            text-align: center;
            padding: 50px;
        }
        /* */
        .navbar {
    background-color: var(--primary-color);
    padding: 0.5rem 1.5rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
    border-radius: 0.5rem; /* Rounded corners */
    font-family: 'Inter', sans-serif; /* Recommended modern font */
}

/* 2. Style the unordered list container */
.navbar-na {
    list-style: none; /* Remove bullet points */
    padding: 0;
    margin: 0;
    display: flex; /* Use Flexbox to align list items horizontally */
    justify-content: flex-start; /* Align items to the left */
    align-items: center;
}

/* 3. Style individual list items */
.nav-item {
    margin-right: 1.5rem; /* Space between links */
}

/* 4. Style the links (anchors) */
.nav-link {
    text-decoration: none; /* Remove underline from links */
    color: var(--light-text); /* White text color */
    font-size: 1rem;
    font-weight: 500; /* Medium thickness */
    padding: 0.5rem 0.25rem;
    transition: color 0.3s ease, background-color 0.3s ease, border-radius 0.3s ease; /* Smooth transitions for hover effects */
}

/* 5. Add a hover effect for better user experience */
.nav-link:hover {
    color: var(--secondary-color); /* Light gray on hover */
    /* Optional: subtle background change on hover */
    background-color: rgba(255, 255, 255, 0.1); */
     border-radius: 0.25rem; */
}

/* Make sure the last item doesn't have extra margin on the right */
.navbar-na .nav-item:last-child {
    margin-right: 0;
}

/* Optional: Add responsiveness for smaller screens if needed */
@media (max-width: 600px) {
    .navbar-na {
        justify-content: space-around; /* Spread out items */
    }
    .nav-item {
        margin-right: 0;
    }
}

        
    </style>
</head>
<body>
    <div id="admin-app">
        <div id="admin-dashboard" class="admin-container">
            <div class="page-header">
               
                <h1 class="fs-2 fw-bold">Order Management page  Made by ScholarQuill client</h1>
                <button id="refresh-now" class="btn btn-outline-primary">
                    <i class="fas fa-sync-alt me-2"></i> Refresh Now
                </button>
            </div>
            <div class="container">
        <nav class="navbar">
            
            <ul class="navbar-na">
                <li class="nav-item"><a class="nav-link" href="scholar.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="order.php">Order</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

            <div id="loading-indicator" class="loading-container d-none">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Fetching orders, please wait...</p>
            </div>

            <div id="no-orders" class="no-orders-container d-none">
                <h3>No Orders Found</h3>
                <p>There are currently no orders in the database.</p>
            </div>

            <div id="orders-table" class="table-responsive table-view d-none">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Client's Name</th>
                            <th>Service</th>
                            <th>Subject</th>
                            <th>Title</th>
                            <th>Uploadedfiles by Client<br> Uploadedfiles By Admin</th>
                            <th>Academic Level</th>
                            <th>Pages</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Deadline</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="orders-list">
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    
    <div class="modal fade" id="filesModal" tabindex="-1" aria-labelledby="filesModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filesModalLabel">Files for Order #<span id="modal-order-id"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="uploaded-files-list" class="list-group mb-3"></ul>
                    <h6>Upload New File:</h6>
                    <form id="upload-form" enctype="multipart/form-data">
                        <input type="hidden" id="order-id-input" name="order_id">
                        <div class="mb-3">
                            <input type="file" class="form-control" name="file" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </form>
                    <div id="upload-status" class="mt-2"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script id="app-script">
        document.addEventListener('DOMContentLoaded', function() {
            loadOrders();
            document.getElementById('refresh-now').addEventListener('click', loadOrders);
            document.getElementById('upload-form').addEventListener('submit', handleFileUpload);
        });

        function loadOrders() {
            const loadingIndicator = document.getElementById('loading-indicator');
            const ordersTable = document.getElementById('orders-table');
            const noOrders = document.getElementById('no-orders');
            
            loadingIndicator.classList.remove('d-none');
            ordersTable.classList.add('d-none');
            noOrders.classList.add('d-none');
            
            // This is the direct API call to fetch all data without filters
            fetch('get_orders.php')
                .then(response => {
                    // Check if the response is a valid JSON
                    const contentType = response.headers.get("content-type");
                    if (contentType && contentType.includes("application/json")) {
                        return response.json();
                    } else {
                        // This handles the "Unexpected token" error by showing a friendly message
                        throw new Error("Received an unexpected response format. Please check for errors in get_orders.php.");
                    }
                })
                .then(data => {
                    loadingIndicator.classList.add('d-none');
                    if (data.orders && data.orders.length > 0) {
                        renderOrdersTable(data.orders);
                        ordersTable.classList.remove('d-none');
                    } else {
                        noOrders.classList.remove('d-none');
                    }
                })
                .catch(error => {
                    console.error('There was a problem with the fetch operation:', error);
                    loadingIndicator.classList.add('d-none');
                    noOrders.classList.remove('d-none');
                    noOrders.querySelector('h3').textContent = 'Failed to load orders.';
                    noOrders.querySelector('p').textContent = `Error: ${error.message}.`;
                });
        }

        function renderOrdersTable(orders) {
            const ordersList = document.getElementById('orders-list');
            ordersList.innerHTML = '';
            
            orders.forEach(order => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${order.id}</td>
                    <td>${order.first_name} ${order.last_name}</td>
                    <td>${order.service_name}</td>
                    <td>${order.subject_name}</td>
                    <td>${order.title}</td>
                    <td>
    ${order.files && order.files.length > 0 
        ? order.files.map(file => `<a href="${file.file_path}" target="_blank">${file.file_name}</a>`).join('<br>')
        : '-'}
</td>

                    <td>${order.academic_level}</td>
                    <td>${order.pages}</td>
                    <td>$${parseFloat(order.price).toFixed(2)}</td>
                    <td><span class="status-${order.status}">${formatStatus(order.status)}</span></td>
                    <td>${formatDate(order.deadline)}</td>
                    <td>
                        <button class="btn btn-sm btn-info me-2" onclick="showFilesModal(${order.id})">
                            <i class="fas fa-file-alt"></i> Files
                        </button>
                        <select class="form-select form-select-sm status-dropdown" data-order-id="${order.id}">
                            <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                            <option value="assigned" ${order.status === 'assigned' ? 'selected' : ''}>Assigned</option>
                            <option value="in_progress" ${order.status === 'in_progress' ? 'selected' : ''}>In Progress</option>
                            <option value="completed" ${order.status === 'completed' ? 'selected' : ''}>Completed</option>
                            <option value="canceled" ${order.status === 'canceled' ? 'selected' : ''}>Canceled</option>
                        </select>
                    </td>
                `;
                const tdActions = document.createElement('td');
    const filesBtn = document.createElement('button');
    filesBtn.textContent = 'Files';
    filesBtn.onclick = () => showFiles(order);
    tdActions.appendChild(filesBtn);

    
                ordersList.appendChild(row);
            });
            // Add event listeners for status updates
            document.querySelectorAll('.status-dropdown').forEach(dropdown => {
                dropdown.addEventListener('change', (event) => {
                    const orderId = event.target.getAttribute('data-order-id');
                    const newStatus = event.target.value;
                    updateOrderStatus(orderId, newStatus);
                });
            });
        }

        // Functions for file and status updates
  function showFilesModal(orderId)
{
    const filesModal = new bootstrap.Modal(document.getElementById('filesModal'));
    document.getElementById('modal-order-id').textContent = orderId;
    document.getElementById('order-id-input').value = orderId;
    document.getElementById('uploaded-files-list').innerHTML = '';
    document.getElementById('upload-status').textContent = '';

    fetch(`get_order_files.php?order_id=${orderId}`)
    .then(response => response.json())
    .then(data => {
        const filesList = document.getElementById('uploaded-files-list');
        if (data.files && data.files.length > 0) {
            data.files.forEach(file => {
                const fileItem = document.createElement('li');
                fileItem.className = 'list-group-item';
                // The updated line to create a downloadable link
                fileItem.innerHTML = `<a href="${file.file_path}" download="${file.file_name}">${file.file_name}</a><span class="badge bg-secondary ms-2">${file.uploaded_by}</span>`;
                filesList.appendChild(fileItem);
            });
        } else {
            filesList.innerHTML = '<li class="list-group-item text-muted">No files uploaded for this order.</li>';
        }
    })
    .catch(error => console.error('Error fetching files:', error));

    filesModal.show();
}
        function handleFileUpload(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const uploadStatus = document.getElementById('upload-status');
            
            fetch('upload_file.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    uploadStatus.className = 'mt-2 text-success';
                    uploadStatus.textContent = 'File uploaded successfully!';
                    showFilesModal(document.getElementById('order-id-input').value);
                } else {
                    uploadStatus.className = 'mt-2 text-danger';
                    uploadStatus.textContent = data.error || 'Failed to upload file.';
                }
            })
            .catch(error => {
                uploadStatus.className = 'mt-2 text-danger';
                uploadStatus.textContent = 'An error occurred during upload.';
                console.error('Upload Error:', error);
            });
        }

        function updateOrderStatus(orderId, newStatus) {
            const formData = new FormData();
            formData.append('order_id', orderId);
            formData.append('status', newStatus);

            fetch('update_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadOrders();
                    console.log(`Order ${orderId} status updated to ${newStatus}`);
                } else {
                    console.error('Failed to update status:', data.error);
                    alert('Failed to update status: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Status Update Error:', error);
                alert('An error occurred while updating the status.');
            });
        }

        function formatStatus(status) {
            switch (status) {
                case 'pending': return 'Pending';
                case 'assigned': return 'Assigned';
                case 'in_progress': return 'In Progress';
                case 'completed': return 'Completed';
                case 'canceled': return 'Canceled';
                default: return status;
            }
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString();
        }
        
function showFiles(order) {
    if (!order.files || order.files.length === 0) {
        alert("No files uploaded for this order.");
        return;
    }

    let html = "<ul>";
    order.files.forEach(file => {
        html += `<li><a href="${file.file_path}" target="_blank">${file.file_name}</a></li>`;
    });
    html += "</ul>";

    document.getElementById("fileModalContent").innerHTML = html;
    document.getElementById("fileModal").style.display = "block";
}
</script>


    <!-- FILES MODAL (Simple version) -->
<div id="fileModal" style="display:none; position:fixed; top:20%; left:30%; width:40%; padding:20px; background:white; border:1px solid black; z-index:999;">
    <h4>Uploaded Files</h4>
    <div id="fileModalContent"></div>
    <button onclick="document.getElementById('fileModal').style.display='none'">Close</button>
</div>


</body>
</html>