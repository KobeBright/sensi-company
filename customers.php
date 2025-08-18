<?php
include 'config.php';
$sql = "SELECT * FROM Customers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers | BookHaven</title>
    <style>
        /* Navigation Ribbon Styles */
        .nav-ribbon {
            background-color: #2c3e50; /* Dark blue background */
            padding: 15px 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .nav-title {
            color: white;
            font-size: 1.2em;
            font-weight: bold;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .nav-links a:hover {
            background-color: #34495e; /* Slightly lighter blue on hover */
        }
        
        /* Existing table styles */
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
        
        .alert { 
            padding: 15px; 
            margin-bottom: 20px; 
            border-radius: 4px; 
        }
        
        .alert-success { 
            background-color: #dff0d8; 
            color: #3c763d; 
        }
        
        .alert-error { 
            background-color: #f2dede; 
            color: #a94442; 
        }
        
        /* Action buttons */
        .action-btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 5px;
            display: inline-block;
        }
        
        .edit-btn {
            background-color: #3498db;
            color: white;
        }
        
        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }
        
        .add-btn {
            background-color: #2ecc71;
            color: white;
            padding: 8px 15px;
            margin-bottom: 15px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <!-- Navigation Ribbon -->
    <div class="nav-ribbon">
        <span class="nav-title">BookHaven Customer Management</span>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="customers.php">Customers</a>
            <a href="books.php">Books</a>
            <a href="orders.php">Orders</a>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars(urldecode($_GET['success'])) ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars(urldecode($_GET['error'])) ?>
        </div>
    <?php endif; ?>

    <a href="add_customer.php" class="add-btn">+ Add New Customer</a>

    <table>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Join Date</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['CustomerID'] ?></td>
            <td><?= htmlspecialchars($row['FirstName']) ?></td>
            <td><?= htmlspecialchars($row['LastName']) ?></td>
            <td><?= htmlspecialchars($row['Email']) ?></td>
            <td><?= $row['JoinDate'] ?></td>
            <td>
                <a href="edit_customer.php?id=<?= $row['CustomerID'] ?>" class="action-btn edit-btn">Edit</a>
                <a href="delete_customer.php?id=<?= $row['CustomerID'] ?>" 
                   class="action-btn delete-btn"
                   onclick="return confirm('Are you sure you want to delete this customer?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
<?php $conn->close(); ?>