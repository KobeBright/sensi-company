<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>BookHaven Dashboard</title>
</head>
<body>
    <div class="nav-ribbon">
        <span class="nav-title">BookHaven Admin</span>
        <div>
            <a href="index.php">Dashboard</a>
            <a href="customers.php">Customers</a>
            <a href="books.php">Books</a>
            <a href="orders.php">Orders</a>
        </div>
    </div>

    <h1>Dashboard Overview</h1>
    
    <div style="display: flex; gap: 20px; margin-top: 30px;">
        <div style="border: 1px solid #ddd; padding: 20px; border-radius: 5px; width: 30%;">
            <h3>Customers</h3>
            <?php
            $result = $conn->query("SELECT COUNT(*) as total FROM Customers");
            $row = $result->fetch_assoc();
            echo "<p>Total: " . $row['total'] . "</p>";
            ?>
            <a href="customers.php">Manage Customers</a>
        </div>

        <div style="border: 1px solid #ddd; padding: 20px; border-radius: 5px; width: 30%;">
            <h3>Books</h3>
            <?php
            $result = $conn->query("SELECT COUNT(*) as total FROM Books");
            $row = $result->fetch_assoc();
            echo "<p>Total: " . $row['total'] . "</p>";
            ?>
            <a href="books.php">Manage Books</a>
        </div>

        <div style="border: 1px solid #ddd; padding: 20px; border-radius: 5px; width: 30%;">
            <h3>Orders</h3>
            <?php
            $result = $conn->query("SELECT COUNT(*) as total FROM Orders");
            $row = $result->fetch_assoc();
            echo "<p>Total: " . $row['total'] . "</p>";
            ?>
            <a href="orders.php">Manage Orders</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>