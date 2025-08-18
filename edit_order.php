<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = (int)$_GET['id'];

// Fetch order details
$stmt = $conn->prepare("SELECT * FROM Orders WHERE OrderID = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    
    $update_stmt = $conn->prepare("UPDATE Orders SET Status = ? WHERE OrderID = ?");
    $update_stmt->bind_param("si", $status, $order_id);
    
    if ($update_stmt->execute()) {
        header("Location: orders.php?success=Order+updated");
    } else {
        header("Location: edit_order.php?id=$order_id&error=" . urlencode($conn->error));
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Order #<?= $order_id ?> | BookHaven</title>
    <!-- Include your CSS -->
</head>
<body>
    <h1>Edit Order #<?= $order_id ?></h1>
    
    <form method="post">
        <div>
            <label>Status:</label>
            <select name="status" required>
                <option value="Pending" <?= $order['Status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Processing" <?= $order['Status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
                <option value="Completed" <?= $order['Status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                <option value="Cancelled" <?= $order['Status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
        
        <button type="submit">Update Order</button>
        <a href="orders.php">Cancel</a>
    </form>
</body>
</html>