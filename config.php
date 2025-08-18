<?php
$conn = new mysqli("localhost", "root", "", "BookHaven");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add this CSS to your config.php or create a separate CSS file
echo '<style>
    .nav-ribbon {
        background-color: #2c3e50;
        padding: 15px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .nav-ribbon a {
        color: white;
        text-decoration: none;
        margin: 0 10px;
        font-weight: bold;
    }
    .nav-ribbon a:hover {
        text-decoration: underline;
    }
    .nav-title {
        color: white;
        font-size: 1.2em;
    }
</style>';
?>