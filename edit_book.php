<?php
include 'config.php';

// SAFETY CHECK: Verify database structure
$supplier_system_enabled = false;
$suppliers_exist = false;

// Check if Suppliers table exists
$result = $conn->query("SHOW TABLES LIKE 'Suppliers'");
if ($result && $result->num_rows > 0) {
    $suppliers_exist = true;
    
    // Check if Books table has SupplierID column
    $result = $conn->query("SHOW COLUMNS FROM Books LIKE 'SupplierID'");
    if ($result && $result->num_rows > 0) {
        $supplier_system_enabled = true;
    }
}

// Get book ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: books.php");
    exit;
}
$book_id = (int)$_GET['id'];

// Fetch book data with safe fallback
$book = [];
$stmt = $conn->prepare("SELECT * FROM Books WHERE BookID = ?");
if ($stmt) {
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc() ?: [];
    $stmt->close();
}

// Fetch suppliers if system is enabled
$suppliers = [];
if ($supplier_system_enabled) {
    $result = $conn->query("SELECT SupplierID, SupplierName FROM Suppliers");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $suppliers[] = $row;
        }
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $required_fields = ['title', 'author', 'isbn', 'price', 'stock'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            header("Location: edit_book.php?id=$book_id&error=" . urlencode("$field is required"));
            exit;
        }
    }

    try {
        // Build query based on available schema
        if ($supplier_system_enabled) {
            $supplier_id = !empty($_POST['supplier_id']) ? (int)$_POST['supplier_id'] : null;
            $stmt = $conn->prepare("UPDATE Books SET 
                Title = ?, Author = ?, ISBN = ?, Price = ?, StockQuantity = ?, SupplierID = ?
                WHERE BookID = ?");
            $stmt->bind_param("sssdiii", 
                $_POST['title'], $_POST['author'], $_POST['isbn'], 
                $_POST['price'], $_POST['stock'], $supplier_id, $book_id);
        } else {
            $stmt = $conn->prepare("UPDATE Books SET 
                Title = ?, Author = ?, ISBN = ?, Price = ?, StockQuantity = ?
                WHERE BookID = ?");
            $stmt->bind_param("sssdii", 
                $_POST['title'], $_POST['author'], $_POST['isbn'], 
                $_POST['price'], $_POST['stock'], $book_id);
        }

        if ($stmt->execute()) {
            header("Location: books.php?success=Book+updated+successfully");
            exit;
        } else {
            throw new Exception($conn->error);
        }
    } catch (Exception $e) {
        header("Location: edit_book.php?id=$book_id&error=" . urlencode($e->getMessage()));
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book | BookHaven</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-container { max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { 
            width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; 
        }
        .btn { 
            background: #4CAF50; color: white; padding: 10px 15px; 
            border: none; border-radius: 4px; cursor: pointer; 
        }
        .alert { 
            padding: 10px; margin-bottom: 15px; border-radius: 4px; 
        }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-info { background: #d1ecf1; color: #0c5460; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Edit Book #<?= htmlspecialchars($book_id) ?></h1>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars(urldecode($_GET['error'])) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($book)): ?>
            <div class="alert alert-error">
                Book not found!
            </div>
            <a href="books.php" class="btn">Back to Books</a>
            <?php exit; ?>
        <?php endif; ?>

        <form method="post">
            <!-- Required Fields -->
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" value="<?= htmlspecialchars($book['Title'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Author *</label>
                <input type="text" name="author" value="<?= htmlspecialchars($book['Author'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label>ISBN *</label>
                <input type="text" name="isbn" value="<?= htmlspecialchars($book['ISBN'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Price *</label>
                <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($book['Price'] ?? 0) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Stock Quantity *</label>
                <input type="number" name="stock" value="<?= htmlspecialchars($book['StockQuantity'] ?? 0) ?>" required>
            </div>
            
            <!-- Conditional Supplier Field -->
            <?php if ($supplier_system_enabled): ?>
                <div class="form-group">
                    <label>Supplier</label>
                    <select name="supplier_id">
                        <option value="">-- No Supplier --</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= $supplier['SupplierID'] ?>" 
                                <?= ($book['SupplierID'] ?? null) == $supplier['SupplierID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($supplier['SupplierName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php elseif ($suppliers_exist): ?>
                <div class="alert alert-info">
                    Note: Supplier system not fully configured (missing SupplierID column in Books table)
                </div>
            <?php endif; ?>
            
            <button type="submit" class="btn">Save Changes</button>
            <a href="books.php" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?>