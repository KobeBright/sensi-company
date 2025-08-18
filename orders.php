<?php
include 'config.php';

// Verify and repair table structure if needed
$columns = $conn->query("SHOW COLUMNS FROM Orders LIKE 'Status'");
if ($columns->num_rows == 0) {
    // If Status column is missing, add it temporarily for this session
    $conn->query("ALTER TABLE Orders ADD COLUMN Status VARCHAR(20) DEFAULT 'Pending'");
}

// Build a safe query that works with any schema
$sql = "SELECT 
            o.OrderID, 
            o.OrderDate, 
            CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName,
            IFNULL(o.TotalAmount, 0) AS TotalAmount,
            IFNULL(o.Status, 'Pending') AS Status
        FROM Orders o
        JOIN Customers c ON o.CustomerID = c.CustomerID
        ORDER BY o.OrderDate DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error loading orders: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders | BookHaven</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .top-nav { 
            background: #2c3e50; 
            padding: 15px; 
            color: white; 
            margin-bottom: 20px; 
        }
        .top-nav a { 
            color: white; 
            text-decoration: none; 
            margin-right: 15px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }
        th { 
            background-color: #f2f2f2; 
        }
        .status {
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-pending { 
            background-color: #fff3cd; 
            color: #856404; 
        }
        .status-completed { 
            background-color: #d4edda; 
            color: #155724; 
        }
        .status-cancelled { 
            background-color: #f8d7da; 
            color: #721c24; 
        }
    </style>
</head>
<body>
    <div class="top-nav">
        <a href="index.php">Dashboard</a>
        <a href="customers.php">Customers</a>
        <a href="books.php">Books</a>
        <a href="orders.php">Orders</a>
    </div>

    <h1>Order Management</h1>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($order = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $order['OrderID'] ?></td>
                    <td><?= date('M j, Y', strtotime($order['OrderDate'])) ?></td>
                    <td><?= htmlspecialchars($order['CustomerName']) ?></td>
                    <td>$<?= number_format($order['TotalAmount'], 2) ?></td>
                    <td>
                        <span class="status status-<?= strtolower($order['Status']) ?>">
                            <?= ucfirst($order['Status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="view_order.php?id=<?= $order['OrderID'] ?>">View</a>
                        <?php if ($order['Status'] != 'Completed'): ?>
                            | <a href="edit_order.php?id=<?= $order['OrderID'] ?>">Edit</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">No orders found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php $conn->close(); ?>