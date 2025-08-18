<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = (int)$_GET['id'];

// Get order header
$order_query = "SELECT o.*, CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName 
                FROM Orders o 
                JOIN Customers c ON o.CustomerID = c.CustomerID 
                WHERE o.OrderID = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Get order items if OrderDetails table exists
$items = [];
$order_details_exist = $conn->query("SHOW TABLES LIKE 'OrderDetails'")->num_rows > 0;

if ($order_details_exist) {
    $items_query = "SELECT od.*, b.Title, b.Author 
                    FROM OrderDetails od
                    JOIN Books b ON od.BookID = b.BookID
                    WHERE od.OrderID = ?";
    $stmt = $conn->prepare($items_query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order #<?= $order_id ?> | BookHaven</title>
    <!-- Include your CSS -->
</head>
<body>
    <!-- Navigation and order header display -->
    
    <h2>Order Items</h2>
    <?php if (!empty($items)): ?>
        <table>
            <!-- Display order items -->
        </table>
    <?php else: ?>
        <p>No order details available.</p>
    <?php endif; ?>
</body>
</html>