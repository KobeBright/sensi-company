<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: customers.php");
    exit;
}

$customer_id = (int)$_GET['id'];
$sql = "SELECT * FROM Customers WHERE CustomerID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();

if (!$customer) {
    header("Location: customers.php?error=Customer+not+found");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer | BookHaven</title>
    <style>
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 8px; width: 300px; }
        .btn { padding: 10px 15px; background: #4CAF50; color: white; border: none; }
    </style>
</head>
<body>
    <h1>Edit Customer #<?= $customer['CustomerID'] ?></h1>
    
    <?php if (isset($_GET['error'])): ?>
        <div style="color: red; margin-bottom: 15px;">
            <?= htmlspecialchars(urldecode($_GET['error'])) ?>
        </div>
    <?php endif; ?>

    <form action="update_customer.php" method="post">
        <input type="hidden" name="customer_id" value="<?= $customer['CustomerID'] ?>">
        
        <div class="form-group">
            <label>First Name:</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($customer['FirstName']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Last Name:</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($customer['LastName']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($customer['Email']) ?>" required>
        </div>
        
        <button type="submit" class="btn">Save Changes</button>
        <a href="customers.php" style="margin-left: 10px;">Cancel</a>
    </form>
</body>
</html>
<?php $stmt->close(); $conn->close(); ?>