<?php
include 'config.php';

if (isset($_GET['id'])) {
    $book_id = (int)$_GET['id'];
    
    try {
        // First check if book is in any orders
        $check_stmt = $conn->prepare("SELECT COUNT(*) FROM OrderDetails WHERE BookID = ?");
        $check_stmt->bind_param("i", $book_id);
        $check_stmt->execute();
        $check_stmt->bind_result($order_count);
        $check_stmt->fetch();
        $check_stmt->close();
        
        if ($order_count > 0) {
            header("Location: books.php?error=Cannot+delete+book+with+existing+orders");
            exit;
        }
        
        // Delete the book
        $delete_stmt = $conn->prepare("DELETE FROM Books WHERE BookID = ?");
        $delete_stmt->bind_param("i", $book_id);
        $delete_stmt->execute();
        
        header("Location: books.php?success=Book+deleted+successfully");
    } catch (mysqli_sql_exception $e) {
        header("Location: books.php?error=" . urlencode($e->getMessage()));
    }
} else {
    header("Location: books.php");
}

$conn->close();
?>