<?php
// Include the database connection file
include 'db_connect.php';

// SQL query to select sarees with only the specified columns
$sql = "SELECT saree_id, name, cost_price, selling_price, quantity FROM sarees ORDER BY saree_id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Saree Stock</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 90%;
            margin: auto;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .no-records {
            text-align: center;
            color: #555;
            padding: 20px;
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
        <h2>Current Saree Stock</h2>

        <?php
        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<thead><tr>";
            echo "<th>ID</th>";
            echo "<th>Name</th>";
            echo "<th>Cost Price (₹)</th>";
            echo "<th>Selling Price (₹)</th>";
            echo "<th>Quantity</th>";
            echo "<th>Actions</th>"; // Added new column for actions
            echo "</tr></thead>";
            echo "<tbody>";
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["saree_id"] . "</td>";
                echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                echo "<td>₹" . number_format($row["cost_price"], 2) . "</td>";
                echo "<td>₹" . number_format($row["selling_price"], 2) . "</td>";
                echo "<td>" . $row["quantity"] . "</td>";
                // Added a link to the new edit page, passing the saree_id in the URL
                echo "<td><a href='edit_saree.php?id=" . $row["saree_id"] . "'>Update</a></td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p class='no-records'>No sarees found in stock. Add some using the 'Add New Saree' link.</p>";
        }
        // Close connection
        $conn->close();
        ?>
    </div>
</body>
</html>
