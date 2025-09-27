<?php
session_start();

// Redirect if not logged in or not a client
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: scholar.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - ScholarQuill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 960px; margin-top: 50px; }
        .order-card { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">My Orders</h1>
        <div id="loading-indicator" class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Fetching your orders...</p>
        </div>
        <div id="orders-list" class="row">
            </div>
        <div id="no-orders" class="alert alert-info text-center d-none" role="alert">
            You have not placed any orders yet.
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            fetchClientOrders();
        });

        async function fetchClientOrders() {
            const loadingIndicator = document.getElementById('loading-indicator');
            const ordersList = document.getElementById('orders-list');
            const noOrdersMessage = document.getElementById('no-orders');

            loadingIndicator.classList.remove('d-none');
            ordersList.innerHTML = '';
            noOrdersMessage.classList.add('d-none');

            try {
                const response = await fetch('get_client_orders.php');
                if (!response.ok) throw new Error('Failed to fetch orders.');
                const data = await response.json();

                if (data.error) {
                    throw new Error(data.error);
                }

                if (data.orders.length > 0) {
                    renderClientOrders(data.orders);
                } else {
                    noOrdersMessage.classList.remove('d-none');
                }
            } catch (error) {
                console.error('Error fetching orders:', error);
                noOrdersMessage.textContent = 'Error: ' + error.message;
                noOrdersMessage.classList.remove('d-none');
            } finally {
                loadingIndicator.classList.add('d-none');
            }
        }

        function renderClientOrders(orders) {
            const ordersList = document.getElementById('orders-list');
            orders.forEach(order => {
                const card = document.createElement('div');
                card.className = 'col-md-6 order-card';
                card.innerHTML = `
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Order #${order.id} - ${order.title}</h5>
                            <p><strong>Service:</strong> ${order.service_name}</p>
                            <p><strong>Subject:</strong> ${order.subject_name}</p>
                            <p><strong>Pages:</strong> ${order.pages}</p>
                            <p><strong>Price:</strong> $${order.price}</p>
                            <p><strong>Status:</strong> <span class="badge bg-secondary">${order.status}</span></p>
                            <p><strong>Deadline:</strong> ${new Date(order.deadline).toLocaleDateString()}</p>
                            <p><strong>Files:</strong></p>
                            <ul id="files-list-${order.id}" class="list-group list-group-flush"></ul>
                            <button class="btn btn-primary mt-3" onclick="showUploadModal(${order.id})">Upload File</button>
                        </div>
                    </div>
                `;
                ordersList.appendChild(card);
                renderOrderFiles(order.id, order.files);
            });
        }

        function renderOrderFiles(orderId, files) {
            const filesList = document.getElementById(`files-list-${orderId}`);
            if (files && files.length > 0) {
                files.forEach(file => {
                    const fileItem = document.createElement('li');
                    fileItem.className = 'list-group-item';
                    fileItem.innerHTML = `<a href="${file.path}" target="_blank" download>${file.file_name}</a>`;
                    filesList.appendChild(fileItem);
                });
            } else {
                filesList.innerHTML = '<li class="list-group-item text-muted">No files uploaded yet.</li>';
            }
        }
    </script>
</body>
</html>