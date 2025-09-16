<?php
// Include the database connection file
include 'db_connect.php';

// Get the bill ID from the URL
$bill_id = isset($_GET['bill_id']) ? intval($_GET['bill_id']) : 0;

if ($bill_id === 0) {
    die("Invalid bill ID.");
}

// Fetch bill details
$sql_bill = "SELECT total_amount, payment_term, bill_date, customer_name, customer_address FROM bills WHERE bill_id = ?";
$stmt_bill = $conn->prepare($sql_bill);
$stmt_bill->bind_param("i", $bill_id);
$stmt_bill->execute();
$result_bill = $stmt_bill->get_result();
$bill = $result_bill->fetch_assoc();
$stmt_bill->close();

if (!$bill) {
    die("Bill not found.");
}

// Fetch bill items
$sql_items = "SELECT bi.quantity, bi.price_at_sale, s.name, s.saree_id
              FROM bill_items bi
              JOIN sarees s ON bi.saree_id = s.saree_id
              WHERE bi.bill_id = ?";
$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $bill_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$bill_items = $result_items->fetch_all(MYSQLI_ASSOC);
$stmt_items->close();

// Calculate totals
$subtotal = 0;
foreach ($bill_items as $item) {
    $item_total = $item['quantity'] * $item['price_at_sale'];
    $subtotal += $item_total;
}

$grand_total = $subtotal;

$conn->close();

// Function to convert number to words (for invoice total)
function numberToWords($num) {
    $ones = ["", "one", "two", "three", "four", "five", "six", "seven", "eight", "nine", "ten", "eleven", "twelve", "thirteen", "fourteen", "fifteen", "sixteen", "seventeen", "eighteen", "nineteen"];
    $tens = ["", "", "twenty", "thirty", "forty", "fifty", "sixty", "seventy", "eighty", "ninety"];
    
    $num = str_replace(",", "", $num); 
    list($rupees, $paise) = explode('.', sprintf('%.2f', floatval($num)));

    $words = [];

    if ($rupees > 0) {
        if ($rupees >= 10000000) {
            $words[] = numberToWords(floor($rupees / 10000000)) . " crore";
            $rupees %= 10000000;
        }
        if ($rupees >= 100000) {
            $words[] = numberToWords(floor($rupees / 100000)) . " lakh";
            $rupees %= 100000;
        }
        if ($rupees >= 1000) {
            $words[] = numberToWords(floor($rupees / 1000)) . " thousand";
            $rupees %= 1000;
        }
        if ($rupees >= 100) {
            $words[] = $ones[floor($rupees / 100)] . " hundred";
            $rupees %= 100;
        }
        if ($rupees > 0) {
            if ($rupees < 20) {
                $words[] = $ones[$rupees];
            } else {
                $words[] = $tens[floor($rupees / 10)];
                if ($rupees % 10 > 0) {
                    $words[] = $ones[$rupees % 10];
                }
            }
        }
        $words[] = "rupees";
    }

    if ($paise > 0) {
        if (!empty($words)) {
            $words[] = "and";
        }
        if ($paise < 20) {
            $words[] = $ones[intval($paise)];
        } else {
            $words[] = $tens[floor($paise / 10)];
            if ($paise % 10 > 0) {
                $words[] = $ones[$paise % 10];
            }
        }
        $words[] = "paise";
    }

    if (empty($words)) {
        return "zero rupees";
    }

    return ucwords(implode(" ", array_filter($words)));
}

$amount_in_words = numberToWords($grand_total);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill #<?php echo htmlspecialchars($bill_id); ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 14px; margin: 0; padding: 0; }
        .invoice-container { width: 210mm; min-height: 297mm; margin: 0 auto; border: 1px solid #ccc; padding: 20mm; box-sizing: border-box; }
        .header, .footer { text-align: center; }
        .header h1 { margin: 0; font-size: 24px; color: #333; }
        .header p { margin: 2px 0; font-size: 14px; }
        .details-box { border: 1px solid #000; padding: 10px; margin-top: 20px; display: flex; justify-content: space-between; }
        .details-box p { margin: 2px 0; }
        .bill-info { width: 45%; }
        .customer-info { width: 45%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total-row { font-weight: bold; }
        .grand-total-row { font-size: 14px; font-weight: bold; }
        .amounts-in-words { margin-top: 20px; font-size: 14px; }
        .bank-details { margin-top: 20px; }
        .bank-details p { margin: 2px 0; }
        .terms { margin-top: 20px; font-size: 12px; }
        .signature { margin-top: 50px; display: flex; justify-content: space-between; font-weight: bold; }
        .action-buttons { text-align: center; margin-top: 20px; }
        .action-buttons button { padding: 10px 20px; margin: 0 10px; cursor: pointer; border: none; border-radius: 5px; font-size: 16px; }
        .action-buttons button.print-btn { background-color: #4CAF50; color: white; }
        .action-buttons button.back-btn { background-color: #f44336; color: white; }
        @media print {
            body { margin: 0; padding: 0; }
            .invoice-container { border: none; box-shadow: none; }
            .action-buttons { display: none; } /* Hide buttons when printing */
        }
    </style>
</head>
<body>

<div class="invoice-container">
    <div class="header">
        <h1>Rani Sharees</h1>
        <p>1A, Raja Street, Ranjithapuram, Trichy - 620020</p>
    </div>

    <div class="details-box">
        <div class="bill-info">
            <p>Invoice No: OMS/<?php echo htmlspecialchars($bill_id); ?></p>
            <p>Date: <?php echo htmlspecialchars(date("d/m/Y", strtotime($bill['bill_date']))); ?></p>
            <p>Payment Terms: <?php echo htmlspecialchars($bill['payment_term']); ?></p>
        </div>
        <div class="customer-info">
            <p>To: <?php echo htmlspecialchars($bill['customer_name']); ?></p>
            <p><?php echo htmlspecialchars($bill['customer_address']); ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>S.No</th>
                <th>Saree ID</th>
                <th>Name</th>
                <th>QTY</th>
                <th>Rate</th>
                <th>Amount (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bill_items as $index => $item): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($item['saree_id']); ?></td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                    <td><?php echo number_format($item['price_at_sale'], 2); ?></td>
                    <td><?php echo number_format($item['quantity'] * $item['price_at_sale'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="5" style="text-align:right;">Total:</td>
                <td><?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <tr class="grand-total-row">
                <td colspan="5" style="text-align:right;">Grand Total:</td>
                <td><?php echo number_format($grand_total, 2); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="amounts-in-words">
        <p>Amounts in words: <?php echo htmlspecialchars($amount_in_words); ?></p>
    </div>

  
    
    <div class="signature">
        <p>Customer Signature</p>
        <p>For RANI SAREES</p>
    </div>

    <div class="action-buttons">
        <button onclick="window.print()" class="print-btn">Print Bill</button>
        <button onclick="window.history.back()" class="back-btn">Go Back</button>
    </div>
</div>

</body>
</html>
