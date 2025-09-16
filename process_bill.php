<?php
// Include the database connection file
include 'db_connect.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $customer_name = htmlspecialchars(trim($_POST['customer_name']));
    $customer_address = htmlspecialchars(trim($_POST['customer_address']));
    $payment_term = htmlspecialchars(trim($_POST['payment_term']));
    $total_amount = filter_var($_POST['total_amount'], FILTER_VALIDATE_FLOAT);
    $bill_items_json = $_POST['bill_items_json'];
    $bill_items = json_decode($bill_items_json, true);

    // Start a transaction
    $conn->begin_transaction();
    $success = true;

    try {
        // Insert a new bill record
        $sql_bill = "INSERT INTO bills (customer_name, customer_address, payment_term, total_amount) VALUES (?, ?, ?, ?)";
        $stmt_bill = $conn->prepare($sql_bill);
        $stmt_bill->bind_param("sssd", $customer_name, $customer_address, $payment_term, $total_amount);
        $stmt_bill->execute();
        $bill_id = $conn->insert_id;
        $stmt_bill->close();

        // Loop through each item to insert into bill_items and update saree stock
        $sql_item = "INSERT INTO bill_items (bill_id, saree_id, quantity, price_at_sale) VALUES (?, ?, ?, ?)";
        $sql_update_stock = "UPDATE sarees SET quantity = quantity - ? WHERE saree_id = ?";
        
        foreach ($bill_items as $item) {
            // Insert bill item
            $stmt_item = $conn->prepare($sql_item);
            $stmt_item->bind_param("isid", $bill_id, $item['saree_id'], $item['quantity'], $item['rate']);
            $stmt_item->execute();
            $stmt_item->close();

            // Update saree stock
            $stmt_update = $conn->prepare($sql_update_stock);
            $stmt_update->bind_param("is", $item['quantity'], $item['saree_id']);
            $stmt_update->execute();
            $stmt_update->close();
        }

        // Commit transaction if all queries are successful
        $conn->commit();

        // Redirect to the print bill page
        header("Location: print_bill.php?bill_id=" . $bill_id);
        exit();

    } catch (mysqli_sql_exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        // Redirect back with an error message
        echo "Error generating bill: " . $e->getMessage();
    }
} else {
    // If the form was not submitted correctly, redirect
    header("Location: billing.php");
    exit();
}
?>
