<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Books - BookHaven</title>
</head>
<body>
    <h1>Books</h1>
    <a href="add_book.php">Add New Book</a>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM Books");
        while($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['BookID'] ?></td>
            <td><?= $row['Title'] ?></td>
            <td><?= $row['Author'] ?></td>
            <td>$<?= number_format($row['Price'], 2) ?></td>
            <td><?= $row['StockQuantity'] ?></td>
            <td>
                <a href="edit_book.php?id=<?= $row['BookID'] ?>">Edit</a>
                <a href="delete.php?table=Books&id=<?= $row['BookID'] ?>" 
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php">Back to Dashboard</a>
</body>
</html>