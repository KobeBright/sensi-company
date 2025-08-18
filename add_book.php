<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $supplier_id = !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : NULL;

    try {
        $stmt = $conn->prepare("INSERT INTO Books (Title, Author, ISBN, Price, StockQuantity, SupplierID) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdii", $title, $author, $isbn, $price, $stock, $supplier_id);
        $stmt->execute();

        header("Location: books.php?success=Book+added+successfully");
        exit;
    } catch (mysqli_sql_exception $e) {
        header("Location: add_book.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

// Check if suppliers table exists
$suppliers_exist = $conn->query("SHOW TABLES LIKE 'Suppliers'")->num_rows > 0;
$suppliers = [];

if ($suppliers_exist) {
    $suppliers_result = $conn->query("SELECT SupplierID, SupplierName FROM Suppliers");
    while ($row = $suppliers_result->fetch_assoc()) {
        $suppliers[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book | BookHaven</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .form-container {
            max-width: 500px;
            background: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            display: block;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        .btn {
            background: #28a745;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #218838;
        }
        a {
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <h2>Add New Book</h2>

    <?php if (isset($_GET['error'])): ?>
        <p style="color:red;"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="add_book.php">
            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Author:</label>
                <input type="text" name="author" required>
            </div>

            <div class="form-group">
                <label>ISBN:</label>
                <input type="text" name="isbn" required>
            </div>

            <div class="form-group">
                <label>Price:</label>
                <input type="number" step="0.01" name="price" required>
            </div>

            <div class="form-group">
                <label>Stock Quantity:</label>
                <input type="number" name="stock" required>
            </div>

            <div class="form-group">
                <label>Supplier:</label>
                <select name="supplier_id">
                    <option value="">-- No Supplier --</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= $supplier['SupplierID'] ?>">
                            <?= htmlspecialchars($supplier['SupplierName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$suppliers_exist): ?>
                    <p style="color: #666; font-size: 0.9em;">
                        No suppliers found. <a href="create_suppliers.php">Add suppliers first</a>
                    </p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn">Add Book</button>
        </form>
    </div>

    <p><a href="books.php">← Back to Books</a></p>
</body>
</html>
<?php $conn->close(); ?>
