<?php
include 'config.php';

if (isset($_GET['id'])) {
    $customer_id = (int)$_GET['id'];
    
    try {
        // First check if customer has orders
        $check_orders = $conn->prepare("SELECT COUNT(*) FROM Orders WHERE CustomerID = ?");
        $check_orders->bind_param("i", $customer_id);
        $check_orders->execute();
        $check_orders->bind_result($order_count);
        $check_orders->fetch();
        $check_orders->close();
        
        if ($order_count > 0) {
            header("Location: customers.php?error=Cannot+delete+customer+with+existing+orders");
            exit;
        }
        
        // Delete customer if no orders exist
        $delete_stmt = $conn->prepare("DELETE FROM Customers WHERE CustomerID = ?");
        $delete_stmt->bind_param("i", $customer_id);
        
        if ($delete_stmt->execute()) {
            header("Location: customers.php?success=Customer+deleted+successfully");
        } else {
            header("Location: customers.php?error=" . urlencode($conn->error));
        }
        $delete_stmt->close();
    } catch (mysqli_sql_exception $e) {
        header("Location: customers.php?error=" . urlencode($e->getMessage()));
    }
} else {
    header("Location: customers.php");
}

$conn->close();
?>