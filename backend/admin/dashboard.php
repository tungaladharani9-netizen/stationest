<?php
session_start();
include_once '../config/database.php';
include_once '../models/Product.php';
include_once '../models/Order.php';
include_once '../models/Contact.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Get statistics
$product = new Product($db);
$order = new Order($db);
$contact = new Contact($db);

// Total products
$stmt = $product->read();
$total_products = $stmt->rowCount();

// Total orders
$stmt = $order->read();
$total_orders = $stmt->rowCount();

// Pending orders
$pending_orders = 0;
$stmt = $order->read();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    if ($row['status'] === 'pending') {
        $pending_orders++;
    }
}

// Total contacts
$stmt = $contact->read();
$total_contacts = $stmt->rowCount();

// Recent orders
$recent_orders = [];
$stmt = $order->read();
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
$recent_orders = array_slice($recent_orders, 0, 5);

// Recent contacts
$recent_contacts = [];
$stmt = $contact->read();
$recent_contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
$recent_contacts = array_slice($recent_contacts, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Artisan Stationery</title>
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

        .dashboard-container {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            color: #7f8c8d;
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2c3e50;
        }

        .stat-card.products { border-left: 4px solid #3498db; }
        .stat-card.orders { border-left: 4px solid #27ae60; }
        .stat-card.pending { border-left: 4px solid #e74c3c; }
        .stat-card.contacts { border-left: 4px solid #f39c12; }

        .recent-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .recent-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .recent-header {
            background: #2c3e50;
            color: white;
            padding: 1rem;
            font-weight: 600;
        }

        .recent-content {
            padding: 1rem;
        }

        .recent-item {
            padding: 1rem;
            border-bottom: 1px solid #e1e8ed;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .recent-item:last-child {
            border-bottom: none;
        }

        .order-status {
            padding: 0.25rem 0.5rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending { background: #ffeaa7; color: #e17055; }
        .status-confirmed { background: #81ecec; color: #00cec9; }
        .status-completed { background: #55efc4; color: #00b894; }

        .view-all {
            text-align: center;
            padding: 1rem;
            background: #f8f9fa;
        }

        .view-all a {
            color: #3498db;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .recent-section {
                grid-template-columns: 1fr;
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
        <h1>Artisan Stationery - Admin Dashboard</h1>
        <form method="POST" action="logout.php">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="admin-nav">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="manage_orders.php">Manage Orders</a>
        <a href="../index.html" target="_blank">View Store</a>
    </div>

    <div class="dashboard-container">
        <div class="stats-grid">
            <div class="stat-card products">
                <h3>Total Products</h3>
                <div class="stat-number"><?php echo $total_products; ?></div>
            </div>
            <div class="stat-card orders">
                <h3>Total Orders</h3>
                <div class="stat-number"><?php echo $total_orders; ?></div>
            </div>
            <div class="stat-card pending">
                <h3>Pending Orders</h3>
                <div class="stat-number"><?php echo $pending_orders; ?></div>
            </div>
            <div class="stat-card contacts">
                <h3>Contact Queries</h3>
                <div class="stat-number"><?php echo $total_contacts; ?></div>
            </div>
        </div>

        <div class="recent-section">
            <div class="recent-card">
                <div class="recent-header">Recent Orders</div>
                <div class="recent-content">
                    <?php if (count($recent_orders) > 0): ?>
                        <?php foreach ($recent_orders as $order): ?>
                            <div class="recent-item">
                                <div>
                                    <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                                    <div style="font-size: 0.9rem; color: #7f8c8d;">
                                        ₹<?php echo number_format($order['total_amount'], 2); ?>
                                    </div>
                                </div>
                                <span class="order-status status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="recent-item">
                            <p>No recent orders</p>
                        </div>
                    <?php endif; ?>
                    <div class="view-all">
                        <a href="manage_orders.php">View All Orders →</a>
                    </div>
                </div>
            </div>

            <div class="recent-card">
                <div class="recent-header">Recent Contact Queries</div>
                <div class="recent-content">
                    <?php if (count($recent_contacts) > 0): ?>
                        <?php foreach ($recent_contacts as $contact): ?>
                            <div class="recent-item">
                                <div>
                                    <strong><?php echo htmlspecialchars($contact['name']); ?></strong>
                                    <div style="font-size: 0.9rem; color: #7f8c8d;">
                                        <?php echo htmlspecialchars($contact['phone']); ?>
                                    </div>
                                    <div style="font-size: 0.8rem; color: #95a5a6; margin-top: 0.25rem;">
                                        <?php echo substr($contact['message'], 0, 50) . '...'; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="recent-item">
                            <p>No recent contact queries</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>