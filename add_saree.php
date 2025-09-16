<?php
// Include the database connection file
include 'db_connect.php';

$message = '';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $saree_id = trim($_POST['saree_id']);
    $name = trim($_POST['name']);
    $quantity = intval($_POST['quantity']);
    $cost_price = floatval($_POST['cost_price']);
    $selling_price = floatval($_POST['selling_price']);

    // Validate the input
    if (empty($saree_id) || empty($name) || $quantity <= 0 || $cost_price < 0 || $selling_price < 0) {
        $message = '<div class="error">All fields are required and must have valid values.</div>';
    } else {
        // Check if the saree ID already exists
        $check_sql = "SELECT saree_id FROM sarees WHERE saree_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $saree_id);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $message = '<div class="error">Error: A saree with this ID already exists. Please choose a different ID.</div>';
        } else {
            // Prepare and bind the SQL statement for inserting a new saree
            $sql = "INSERT INTO sarees (saree_id, name, quantity, cost_price, selling_price) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssidd", $saree_id, $name, $quantity, $cost_price, $selling_price);

            // Execute the statement
            if ($stmt->execute()) {
                $message = '<div class="success">New saree added successfully!</div>';
            } else {
                $message = '<div class="error">Error: ' . $stmt->error . '</div>';
            }

            // Close the statement
            $stmt->close();
        }
        $check_stmt->close();
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Saree</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input[type="text"], .form-group input[type="number"], .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        .form-group textarea {
            resize: vertical;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
            font-weight: bold;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #badbcc;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .nav-links {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .nav-links a {
            margin: 0 15px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            transition: color 0.3s ease;
        }
        .nav-links a:hover {
            color: #0056b3;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-links">
            <a href="add_saree.php">Add New Saree</a> |
            <a href="view_sarees.php">View All Stock</a> |
            <a href="billing.php">Billing System</a>
        </div>
        <h2>Add New Saree</h2>
        <?php echo $message; ?>
        <form action="add_saree.php" method="POST">
            <div class="form-group">
                <label for="saree_id">Saree ID:</label>
                <input type="text" id="saree_id" name="saree_id" required>
            </div>
            <div class="form-group">
                <label for="name">Saree Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="1" required>
            </div>
            <div class="form-group">
                <label for="cost_price">Cost Price:</label>
                <input type="number" id="cost_price" name="cost_price" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="selling_price">Selling Price:</label>
                <input type="number" id="selling_price" name="selling_price" step="0.01" required>
            </div>
            <input type="submit" value="Add Saree">
        </form>
    </div>
</body>
</html>
