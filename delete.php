<?php
include 'config.php';

if (isset($_GET['id'])) {
    $customer_id = (int)$_GET['id'];
    
    // Check for existing orders first
    $check_sql = "SELECT COUNT(*) AS order_count FROM Orders WHERE CustomerID = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $customer_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['order_count'] > 0) {
        header("Location: customers.php?error=Cannot+delete+customer+with+existing+orders");
        exit;
    }
    
    // Proceed with deletion
    $delete_sql = "DELETE FROM Customers WHERE CustomerID = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $customer_id);
    
    if ($delete_stmt->execute()) {
        header("Location: customers.php?success=Customer+deleted+successfully");
    } else {
        header("Location: customers.php?error=" . urlencode($conn->error));
    }
    
    $delete_stmt->close();
} else {
    header("Location: customers.php");
}

$conn->close();
?>