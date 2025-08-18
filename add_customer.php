<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Customer - BookHaven</title>
</head>
<body>
    <h1>Add New Customer</h1>
    <form method="post" action="save_customer.php">
        <label>First Name:</label>
        <input type="text" name="first_name" required><br><br>
        
        <label>Last Name:</label>
        <input type="text" name="last_name" required><br><br>
        
        <label>Email:</label>
        <input type="email" name="email" required><br><br>
        
        <input type="submit" value="Save Customer">
    </form>
    <a href="customers.php">Back to Customers</a>
</body>
</html>