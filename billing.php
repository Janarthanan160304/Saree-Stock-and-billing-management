<?php
include 'db_connect.php';

$message = '';
$sarees = [];

// Fetch list of sarees for the dropdown (if needed)
$sql = "SELECT saree_id, name, selling_price FROM sarees";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $sarees[] = $row;
    }
}
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing System</title>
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
            max-width: 800px;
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
        .form-group input[type="text"], .form-group input[type="number"], .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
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
        #bill_items_table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        #bill_items_table th, #bill_items_table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        #bill_items_table th {
            background-color: #f2f2f2;
        }
        .total-section {
            text-align: right;
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 20px;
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
        <h2>Billing System</h2>
        <?php echo $message; ?>
        <form id="billing_form" action="process_bill.php" method="POST">
            <div class="form-group">
                <label for="customer_name">Customer Name:</label>
                <input type="text" id="customer_name" name="customer_name" required>
            </div>
            <div class="form-group">
                <label for="customer_address">Customer Address:</label>
                <textarea id="customer_address" name="customer_address" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="payment_term">Payment Terms:</label>
                <select id="payment_term" name="payment_term" required>
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                    <option value="UPI">UPI</option>
                </select>
            </div>
            
            <h3>Add Items</h3>
            <div class="form-group">
                <label for="saree_id_input">Saree ID:</label>
                <input type="text" id="saree_id_input" placeholder="Type Saree ID">
            </div>
            <div class="form-group">
                <label for="saree_name_input">Saree Name:</label>
                <input type="text" id="saree_name_input" readonly>
            </div>
            <div class="form-group">
                <label for="quantity_input">Quantity:</label>
                <input type="number" id="quantity_input" min="1" value="1">
            </div>
            <div class="form-group">
                <label for="rate_input">Selling Price:</label>
                <input type="number" id="rate_input" step="0.01" readonly>
            </div>
            <button type="button" onclick="addItem()">Add to Bill</button>

            <table id="bill_items_table">
                <thead>
                    <tr>
                        <th>Saree ID</th>
                        <th>Name</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

            <div class="total-section">
                <span>Grand Total: ₹</span><span id="grand_total">0.00</span>
                <input type="hidden" id="hidden_total_amount" name="total_amount">
            </div>
            
            <input type="hidden" id="bill_items_json" name="bill_items_json">
            <input type="submit" value="Generate Bill">
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sareeIdInput = document.getElementById('saree_id_input');
            const sareeNameInput = document.getElementById('saree_name_input');
            const rateInput = document.getElementById('rate_input');
            const billItemsTableBody = document.querySelector('#bill_items_table tbody');
            const grandTotalSpan = document.getElementById('grand_total');
            const hiddenTotalAmount = document.getElementById('hidden_total_amount');
            const billItemsJsonInput = document.getElementById('bill_items_json');

            let billItems = [];
            let typingTimer;
            const doneTypingInterval = 500; // 0.5 seconds

            sareeIdInput.addEventListener('keyup', () => {
                clearTimeout(typingTimer);
                if (sareeIdInput.value) {
                    typingTimer = setTimeout(fetchSareeDetails, doneTypingInterval);
                }
            });

            function fetchSareeDetails() {
                const sareeId = sareeIdInput.value;
                if (!sareeId) {
                    sareeNameInput.value = '';
                    rateInput.value = '';
                    return;
                }

                fetch(`get_saree_details.php?saree_id=${encodeURIComponent(sareeId)}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            sareeNameInput.value = data.name;
                            rateInput.value = data.selling_price;
                        } else {
                            sareeNameInput.value = 'Saree not found';
                            rateInput.value = '';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching saree details:', error);
                        sareeNameInput.value = 'Error fetching data: ' + error.message;
                        rateInput.value = '';
                    });
            }

            window.addItem = function() {
                const sareeId = sareeIdInput.value;
                const sareeName = sareeNameInput.value;
                const quantity = parseInt(document.getElementById('quantity_input').value);
                const rate = parseFloat(rateInput.value);

                if (sareeId && sareeName && quantity > 0 && !isNaN(rate)) {
                    const itemTotal = quantity * rate;
                    const item = {
                        saree_id: sareeId,
                        name: sareeName,
                        quantity: quantity,
                        rate: rate,
                        total: itemTotal
                    };
                    billItems.push(item);
                    renderBillItems();
                    updateGrandTotal();
                    clearItemInputs();
                } else {
                    alert('Please fill out all item fields correctly.');
                }
            }

            function renderBillItems() {
                billItemsTableBody.innerHTML = '';
                billItems.forEach((item, index) => {
                    const row = billItemsTableBody.insertRow();
                    row.innerHTML = `
                        <td>${item.saree_id}</td>
                        <td>${item.name}</td>
                        <td>${item.quantity}</td>
                        <td>${item.rate.toFixed(2)}</td>
                        <td>${item.total.toFixed(2)}</td>
                        <td><button type="button" onclick="removeItem(${index})">Remove</button></td>
                    `;
                });
            }

            window.removeItem = function(index) {
                billItems.splice(index, 1);
                renderBillItems();
                updateGrandTotal();
            }

            function updateGrandTotal() {
                let grandTotal = billItems.reduce((sum, item) => sum + item.total, 0);
                grandTotalSpan.textContent = grandTotal.toFixed(2);
                hiddenTotalAmount.value = grandTotal.toFixed(2);
            }
            
            function clearItemInputs() {
                sareeIdInput.value = '';
                sareeNameInput.value = '';
                document.getElementById('quantity_input').value = '1';
                rateInput.value = '';
            }

            document.getElementById('billing_form').addEventListener('submit', function() {
                billItemsJsonInput.value = JSON.stringify(billItems);
            });
        });
    </script>
</body>
</html>
