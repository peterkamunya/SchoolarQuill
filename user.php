<?php
session_start();

// Check if the user is not logged in or is not an admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    // Redirect to login page and exit the script
    header("Location: scholar.php");
    exit();
}
// If the session check passes, the script continues to render the HTML.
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
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .controls-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 500;
        }

        .status-in-progress {
            background-color: #cce5ff;
            color: #004085;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 500;
        }

        .status-completed {
            background-color: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 500;
        }

        .status-canceled {
            background-color: #f8d7da;
            color: #721c24;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 500;
        }

        .loading-spinner {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }

        .no-orders {
            text-align: center;
            padding: 50px 0;
            color: #6c757d;
        }

        .auth-screen {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
            text-align: center;
        }

        .auto-refresh-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .pagination-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
        
        @media (max-width: 767px) {
            .order-table-mobile .card {
                margin-bottom: 15px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }

            .order-table-mobile .card-body {
                padding: 15px;
            }

            .order-table-mobile .card-title {
                margin-bottom: 15px;
                border-bottom: 1px solid #dee2e6;
                padding-bottom: 10px;
            }

            .order-table-mobile .detail-row {
                display: flex;
                margin-bottom: 8px;
            }

            .order-table-mobile .detail-label {
                flex: 0 0 40%;
                font-weight: 600;
            }

            .order-table-mobile .detail-value {
                flex: 0 0 60%;
            }
            
            .table-view {
                display: none;
            }
        }

        @media (min-width: 768px) {
            .order-table-mobile {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div id="admin-app">
        <div id="admin-dashboard" class="admin-container">
            <div class="page-header">
                <h1 class="fs-2 fw-bold">Order Management page</h1>
                <button id="refresh-now" class="btn btn-outline-primary">
                    <i class="fas fa-sync-alt me-2"></i> Refresh Now
                </button>
            </div>

            <div class="controls-row">
                <div class="col-md-2">
                    <select id="status-filter" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="canceled">Canceled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" id="date-range" class="form-control" placeholder="Deadline Range">
                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" id="search-input" class="form-control" placeholder="Search orders...">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="auto-refresh-container">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="auto-refresh">
                            <label class="form-check-label" for="auto-refresh">Auto</label>
                        </div>
                        <select id="refresh-interval" class="form-select form-select-sm">
                            <option value="30">30s</option>
                            <option value="60">1m</option>
                            <option value="300">5m</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="loading-indicator" class="loading-spinner">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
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

            <div id="orders-mobile" class="order-table-mobile d-none">
                </div>

            <div id="no-orders" class="no-orders d-none">
                <i class="fas fa-clipboard-list fa-3x mb-3 text-secondary"></i>
                <h3>No orders found</h3>
                <p>Try adjusting your filters or search criteria</p>
            </div>

            <div class="pagination-controls">
                <button id="prev-page" class="btn btn-outline-secondary" disabled>
                    <i class="fas fa-chevron-left me-1"></i> Previous
                </button>
                <div id="page-indicator">Page <span id="current-page">1</span> of <span id="total-pages">1</span></div>
                <button id="next-page" class="btn btn-outline-secondary" disabled>
                    Next <i class="fas fa-chevron-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script id="app-script">
        document.addEventListener('DOMContentLoaded', function() {
            initDashboard();
        });

        function initDashboard() {
            flatpickr("#date-range", {
                mode: "range",
                dateFormat: "Y-m-d",
                placeholder: "Select deadline range",
            });

            loadOrders();

            document.getElementById('refresh-now').addEventListener('click', loadOrders);
            document.getElementById('status-filter').addEventListener('change', loadOrders);
            document.getElementById('date-range').addEventListener('change', loadOrders);
            document.getElementById('search-input').addEventListener('input', debounce(loadOrders, 500));
            document.getElementById('auto-refresh').addEventListener('change', toggleAutoRefresh);
            document.getElementById('refresh-interval').addEventListener('change', updateRefreshInterval);
            document.getElementById('prev-page').addEventListener('click', () => changePage(-1));
            document.getElementById('next-page').addEventListener('click', () => changePage(1));

            initAutoRefresh();
        }

        let currentPage = 1;
        let totalPages = 1;
        let refreshInterval;

        function debounce(func, wait) {
            let timeout;
            return function() {
                const context = this;
                const args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    func.apply(context, args);
                }, wait);
            };
        }

        function loadOrders() {
            const loadingIndicator = document.getElementById('loading-indicator');
            const ordersTable = document.getElementById('orders-table');
            const ordersMobile = document.getElementById('orders-mobile');
            const noOrders = document.getElementById('no-orders');
            
            loadingIndicator.classList.remove('d-none');
            ordersTable.classList.add('d-none');
            ordersMobile.classList.add('d-none');
            noOrders.classList.add('d-none');
            
            const statusFilter = document.getElementById('status-filter').value;
            const searchQuery = document.getElementById('search-input').value;
            
            // Note: date range logic will need to be added to the PHP backend
            const apiUrl = `get_orders.php?page=${currentPage}&limit=5&status=${statusFilter}&search=${searchQuery}`;
            
            fetch(apiUrl)
                .then(response => {
                    if (!response.ok) {
                        // Throw an error if the response status is not 200 OK
                        return response.json().then(err => {
                            throw new Error(err.error || 'Network response was not ok');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    loadingIndicator.classList.add('d-none');
                    
                    if (data.orders && data.orders.length > 0) {
                        renderOrdersTable(data.orders);
                        renderMobileView(data.orders);
                        ordersTable.classList.remove('d-none');
                        ordersMobile.classList.remove('d-none');
                        totalPages = Math.ceil(data.total / 5);
                    } else {
                        noOrders.classList.remove('d-none');
                        totalPages = 1;
                    }
                    updatePagination();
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
                    <td>${order.academic_level}</td>
                    <td>${order.pages}</td>
                    <td>$${parseFloat(order.price).toFixed(2)}</td>
                    <td><span class="status-${order.status}">${formatStatus(order.status)}</span></td>
                    <td>${formatDate(order.deadline)}</td>
                    <td>
                        <a href="view_order.php?id=${order.id}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </td>
                `;
                ordersList.appendChild(row);
            });
        }

        function renderMobileView(orders) {
            const ordersMobile = document.getElementById('orders-mobile');
            ordersMobile.innerHTML = '';
            
            orders.forEach(order => {
                const card = document.createElement('div');
                card.className = 'card';
                card.innerHTML = `
                    <div class="card-body">
                        <h5 class="card-title d-flex justify-content-between">
                            <span>Order #${order.id}</span>
                            <span class="status-${order.status}">${formatStatus(order.status)}</span>
                        </h5>
                        <div class="detail-row">
                            <div class="detail-label">Client:</div>
                            <div class="detail-value">${order.first_name} ${order.last_name}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Title:</div>
                            <div class="detail-value">${order.title}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Service:</div>
                            <div class="detail-value">${order.service_name}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Subject:</div>
                            <div class="detail-value">${order.subject_name}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Level:</div>
                            <div class="detail-value">${order.academic_level}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Pages:</div>
                            <div class="detail-value">${order.pages}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Price:</div>
                            <div class="detail-value">$${parseFloat(order.price).toFixed(2)}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Deadline:</div>
                            <div class="detail-value">${formatDate(order.deadline)}</div>
                        </div>
                        <div class="mt-3 text-center">
                            <a href="view_order.php?id=${order.id}" class="btn btn-primary">
                                <i class="fas fa-eye me-1"></i> View Order
                            </a>
                        </div>
                    </div>
                `;
                ordersMobile.appendChild(card);
            });
        }

        function formatStatus(status) {
            switch(status) {
                case 'pending':
                    return 'Pending';
                case 'in-progress':
                    return 'In Progress';
                case 'completed':
                    return 'Completed';
                case 'canceled':
                    return 'Canceled';
                default:
                    return status.charAt(0).toUpperCase() + status.slice(1);
            }
        }

        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }

        function changePage(direction) {
            currentPage += direction;
            loadOrders();
        }

        function updatePagination() {
            const currentPageSpan = document.getElementById('current-page');
            const totalPagesSpan = document.getElementById('total-pages');
            const prevButton = document.getElementById('prev-page');
            const nextButton = document.getElementById('next-page');
            
            currentPageSpan.textContent = currentPage;
            totalPagesSpan.textContent = totalPages;
            
            prevButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= totalPages;
        }

        function toggleAutoRefresh() {
            const autoRefreshEnabled = document.getElementById('auto-refresh').checked;
            const refreshIntervalSelect = document.getElementById('refresh-interval');
            
            if (autoRefreshEnabled) {
                const intervalSeconds = parseInt(refreshIntervalSelect.value);
                startAutoRefresh(intervalSeconds);
            } else {
                stopAutoRefresh();
            }
        }

        function updateRefreshInterval() {
            const autoRefreshEnabled = document.getElementById('auto-refresh').checked;
            
            if (autoRefreshEnabled) {
                const intervalSeconds = parseInt(document.getElementById('refresh-interval').value);
                stopAutoRefresh();
                startAutoRefresh(intervalSeconds);
            }
        }

        function startAutoRefresh(intervalSeconds) {
            stopAutoRefresh();
            refreshInterval = setInterval(loadOrders, intervalSeconds * 1000);
        }

        function stopAutoRefresh() {
            if (refreshInterval) {
                clearInterval(refreshInterval);
                refreshInterval = null;
            }
        }

        function initAutoRefresh() {
            const autoRefreshCheckbox = document.getElementById('auto-refresh');
            
            if (autoRefreshCheckbox.checked) {
                const intervalSeconds = parseInt(document.getElementById('refresh-interval').value);
                startAutoRefresh(intervalSeconds);
            }
        }
    </script>
</body>
</html>