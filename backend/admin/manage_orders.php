<?php
session_start();
include_once '../config/database.php';
include_once '../models/Order.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();
$order = new Order($db);

// Handle order actions
$action = $_GET['action'] ?? '';
$order_id = $_GET['id'] ?? '';

if ($action == 'update_status' && $order_id && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $order->id = $order_id;
    $order->status = $_POST['status'];
    
    if ($order->updateStatus()) {
        $success = "Order status updated successfully!";
    } else {
        $error = "Failed to update order status.";
    }
} elseif ($action == 'delete' && $order_id) {
    if ($order->delete()) {
        $success = "Order deleted successfully!";
    } else {
        $error = "Failed to delete order.";
    }
}

// Get all orders
$stmt = $order->read();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Artisan Stationery</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        .admin-header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .admin-nav {
            background: white;
            padding: 1rem 2rem;
            border-bottom: 1px solid #e1e8ed;
            display: flex;
            gap: 2rem;
        }

        .admin-nav a {
            text-decoration: none;
            color: #2c3e50;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            background: #3498db;
            color: white;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        .container {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .orders-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .table-header {
            background: #2c3e50;
            color: white;
            padding: 1rem;
            display: grid;
            grid-template-columns: 1fr 2fr 1fr 1fr 1fr 1fr;
            gap: 1rem;
            font-weight: 600;
        }

        .table-row {
            padding: 1rem;
            display: grid;
            grid-template-columns: 1fr 2fr 1fr 1fr 1fr 1fr;
            gap: 1rem;
            border-bottom: 1px solid #e1e8ed;
            align-items: center;
        }

        .table-row:last-child {
            border-bottom: none;
        }

        .table-row:hover {
            background: #f8f9fa;
        }

        .order-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
        }

        .status-pending { background: #ffeaa7; color: #e17055; }
        .status-confirmed { background: #81ecec; color: #00cec9; }
        .status-completed { background: #55efc4; color: #00b894; }
        .status-cancelled { background: #fab1a0; color: #d63031; }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }

        .btn-cancel {
            background: #95a5a6;
            color: white;
        }

        .order-details {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 0.25rem 0;
        }

        @media (max-width: 768px) {
            .table-header,
            .table-row {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }
            
            .admin-nav {
                flex-wrap: wrap;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>Manage Orders - Artisan Stationery</h1>
        <form method="POST" action="logout.php">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php" class="active">Manage Orders</a>
        <a href="../index.html" target="_blank">View Store</a>
    </div>

    <div class="container">
        <h2>Order Management</h2>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="orders-table">
            <div class="table-header">
                <div>Order ID</div>
                <div>Customer</div>
                <div>Amount</div>
                <div>Status</div>
                <div>Date</div>
                <div>Actions</div>
            </div>

            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <div class="table-row">
                        <div>#<?php echo $order['id']; ?></div>
                        <div>
                            <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                            <div style="font-size: 0.8rem; color: #7f8c8d;">
                                <?php echo htmlspecialchars($order['customer_phone']); ?>
                                <?php if ($order['customer_email']): ?>
                                    <br><?php echo htmlspecialchars($order['customer_email']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>₹<?php echo number_format($order['total_amount'], 2); ?></div>
                        <div>
                            <span class="order-status status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                        <div><?php echo date('M j, Y', strtotime($order['created_at'])); ?></div>
                        <div style="display: flex; gap: 0.5rem;">
                            <button class="btn btn-edit" onclick="openOrderModal(<?php echo $order['id']; ?>, '<?php echo $order['status']; ?>')">Update Status</button>
                            <form method="POST" action="?action=delete&id=<?php echo $order['id']; ?>" style="display: inline;">
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this order?')">Delete</button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Order Details -->
                    <div class="table-row">
                        <div colspan="6" style="grid-column: 1 / -1;">
                            <strong>Order Details:</strong>
                            <div class="order-details">
                                <?php
                                $order_details = json_decode($order['order_details'], true);
                                if (is_array($order_details)):
                                    foreach ($order_details as $item):
                                ?>
                                    <div class="order-item">
                                        <span><?php echo htmlspecialchars($item['name']); ?> (Qty: <?php echo $item['quantity']; ?>)</span>
                                        <span>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                                <div class="order-item" style="border-top: 1px solid #ddd; margin-top: 0.5rem; padding-top: 0.5rem; font-weight: bold;">
                                    <span>Total:</span>
                                    <span>₹<?php echo number_format($order['total_amount'], 2); ?></span>
                                </div>
                                <?php else: ?>
                                    <p>No order details available.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="table-row">
                    <div colspan="6" style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
                        No orders found.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div id="status-modal" class="modal">
        <div class="modal-content">
            <h3>Update Order Status</h3>
            <form id="status-form" method="POST" action="">
                <div class="form-group">
                    <label for="status">Order Status</label>
                    <select id="status" name="status" required>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="closeModal('status-modal')">Cancel</button>
                    <button type="submit" class="btn btn-edit">Update Status</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openOrderModal(orderId, currentStatus) {
            document.getElementById('status').value = currentStatus;
            document.getElementById('status-form').action = `?action=update_status&id=${orderId}`;
            document.getElementById('status-modal').classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
            }
        });
    </script>
</body>
</html>