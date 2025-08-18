<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = (int)$_POST['customer_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];

    // Check if email exists for another customer
    $check_sql = "SELECT CustomerID FROM Customers WHERE Email = ? AND CustomerID != ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("si", $email, $customer_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        header("Location: edit_customer.php?id=$customer_id&error=Email+already+exists");
        exit;
    }

    // Update customer
    $update_sql = "UPDATE Customers SET FirstName = ?, LastName = ?, Email = ? WHERE CustomerID = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssi", $first_name, $last_name, $email, $customer_id);
    
    if ($update_stmt->execute()) {
        header("Location: customers.php?success=Customer+updated+successfully");
    } else {
        header("Location: edit_customer.php?id=$customer_id&error=" . urlencode($conn->error));
    }
    
    $update_stmt->close();
} else {
    header("Location: customers.php");
}

$conn->close();
?>