<?php
// Include the database connection file
include 'db_connect.php';

$message = '';
$saree = null; // Variable to hold saree data

// Check if a saree ID was provided in the URL and is a number
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $saree_id = $_GET['id'];

    // If form was submitted, process the update
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars(trim($_POST['name']));
        $category = htmlspecialchars(trim($_POST['category']));
        $cost_price = filter_var($_POST['cost_price'], FILTER_VALIDATE_FLOAT);
        $selling_price = filter_var($_POST['selling_price'], FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($_POST['quantity'], FILTER_VALIDATE_INT);

        if (empty($name) || empty($category) || $cost_price === false || $selling_price === false || $quantity === false || $quantity < 0) {
            $message = '<div class="error">Please fill all required fields with valid data. Quantity cannot be negative.</div>';
        } else {
            // Use prepared statement for the UPDATE query
            // THIS IS THE CRITICAL FIX: The WHERE clause ensures only one record is updated.
            $stmt = $conn->prepare("UPDATE sarees SET name=?, category=?, cost_price=?, selling_price=?, quantity=? WHERE saree_id=?");
            $stmt->bind_param("ssddii", $name, $category, $cost_price, $selling_price, $quantity, $saree_id);

            if ($stmt->execute()) {
                // Success: Redirect back to the view_sarees page
                header("Location: view_sarees.php");
                exit();
            } else {
                $message = '<div class="error">Error updating saree: ' . $stmt->error . '</div>';
            }
            $stmt->close();
        }
    } else {
        // Fetch existing saree data from the database for the initial page load
        $sql = "SELECT saree_id, name, category, cost_price, selling_price, quantity FROM sarees WHERE saree_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $saree_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $saree = $result->fetch_assoc();
        $stmt->close();

        if (!$saree) {
            $message = '<div class="error">Saree not found.</div>';
        }
    }
} else {
    $message = '<div class="error">Invalid saree ID.</div>';
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Saree Stock</title>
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
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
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
            <a href="view_sarees.php">View All Stock</a>
        </div>
        <h2>Update Saree Stock</h2>

        <?php echo $message; ?>

        <?php if ($saree): ?>
        <form action="edit_saree.php?id=<?php echo $saree['saree_id']; ?>" method="POST">
            <label for="name">Saree Name:</label>
            <input type="text" id="name" name="name" required
                   value="<?php echo htmlspecialchars($saree['name']); ?>">

            <label for="category">Category:</label>
            <input type="text" id="category" name="category" required
                   value="<?php echo htmlspecialchars($saree['category']); ?>">

            <label for="cost_price">Cost Price (₹):</label>
            <input type="number" id="cost_price" name="cost_price" step="0.01" min="0" required
                   value="<?php echo htmlspecialchars($saree['cost_price']); ?>">

            <label for="selling_price">Selling Price (₹):</label>
            <input type="number" id="selling_price" name="selling_price" step="0.01" min="0" required
                   value="<?php echo htmlspecialchars($saree['selling_price']); ?>">

            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" min="0" required
                   value="<?php echo htmlspecialchars($saree['quantity']); ?>">

            <input type="submit" value="Update Saree">
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
