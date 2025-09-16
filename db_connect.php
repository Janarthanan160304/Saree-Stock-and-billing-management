<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Database name
$dbname = "saree_stock_manager";

// Create the database if it does not exist
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql_create_db) === TRUE) {
    // If the database was created or already exists, select it
    $conn->select_db($dbname);
} else {
    die("Error creating database: " . $conn->error);
}

// Set character set to UTF-8
$conn->set_charset("utf8");

// Create 'sarees' table if it doesn't exist
$sql_sarees_table = "CREATE TABLE IF NOT EXISTS sarees (
    saree_id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    quantity INT(11) NOT NULL,
    cost_price DECIMAL(10, 2) NOT NULL,
    selling_price DECIMAL(10, 2) NOT NULL
)";
if ($conn->query($sql_sarees_table) === FALSE) {
    echo "Error creating table 'sarees': " . $conn->error;
}

// Create 'bills' table if it doesn't exist
$sql_bills_table = "CREATE TABLE IF NOT EXISTS bills (
    bill_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_address TEXT,
    payment_term VARCHAR(50),
    total_amount DECIMAL(10, 2),
    bill_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_bills_table) === FALSE) {
    echo "Error creating table 'bills': " . $conn->error;
}

// Create 'bill_items' table if it doesn't exist
$sql_bill_items_table = "CREATE TABLE IF NOT EXISTS bill_items (
    item_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    bill_id INT(11),
    saree_id VARCHAR(50),
    quantity INT(11),
    price_at_sale DECIMAL(10, 2),
    FOREIGN KEY (bill_id) REFERENCES bills(bill_id) ON DELETE CASCADE,
    FOREIGN KEY (saree_id) REFERENCES sarees(saree_id) ON DELETE CASCADE
)";
if ($conn->query($sql_bill_items_table) === FALSE) {
    echo "Error creating table 'bill_items': " . $conn->error;
}
?>
