<?php
// Include the database connection file
include 'db_connect.php';

// Set the header to return JSON content
header('Content-Type: application/json');

// Check if a saree ID was provided
if (isset($_GET['saree_id'])) {
    $saree_id = trim($_GET['saree_id']);
    
    // Prepare and execute the query
    $sql = "SELECT name, selling_price FROM sarees WHERE saree_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $saree_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Return success with the saree details
        echo json_encode(['success' => true, 'name' => $row['name'], 'selling_price' => $row['selling_price']]);
    } else {
        // Return failure if no saree was found
        echo json_encode(['success' => false, 'message' => 'Saree not found.']);
    }

    $stmt->close();
} else {
    // Return an error if no saree ID was provided
    echo json_encode(['success' => false, 'message' => 'No saree ID provided.']);
}

$conn->close();
?>
