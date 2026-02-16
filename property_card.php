<?php
include 'includes/db.php';

$card_id = $_GET['card_id'] ?? null;

if ($card_id) {
    $stmt = $conn->prepare("SELECT * FROM property_records WHERE id = ?");
    $stmt->bind_param("i", $card_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Property Card not found.");
    }

    $row = $result->fetch_assoc();

    // If you want multiple rows (transactions) instead of just one,
    // you should SELECT * FROM property_movements WHERE property_id = ?
    $movements = []; // Example: fetch movement rows here

    // For demo, just 1 row
    $movements[] = $row;

    $totalRows = 20;
    $blankRows = $totalRows - count($movements);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Property Card - LGU Bunawan</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 30px; }
            h2 { text-align: center; margin: 5px 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            th, td { border: 1px solid #000; padding: 6px; text-align: center; font-size: 12px; }
            th { background: #eee; }
            .header td { border: none; padding: 5px; font-size: 14px; }
            .editable { display: inline-block; min-width: 150px; border-bottom: 1px dotted #000; }
            .print-btn { margin: 20px auto; display: block; padding: 10px 20px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; }
            @media print { .print-btn { display: none; } }
        </style>
    </head>
    <body>

    <!-- Header -->
    <h2>PROPERTY CARD</h2>
    <table class="header" width="100%">
        <tr>
            <td align="left">Entity Name: <span contenteditable="true" class="editable"><?= htmlspecialchars($row['entity_name'] ?? '________________') ?></span></td>
            <td align="right">Fund Cluster: <span contenteditable="true" class="editable"><?= htmlspecialchars($row['fund_cluster'] ?? '___________') ?></span></td>
        </tr>
        <tr>
            <td colspan="2">Property, Plant and Equipment: <span contenteditable="true" class="editable"><?= htmlspecialchars($row['ppe_group'] ?? '________________') ?></span></td>
        </tr>
        <tr>
            <td colspan="2">Description: <span contenteditable="true" class="editable"><?= htmlspecialchars($row['description'] ?? '________________') ?></span></td>
        </tr>
        <tr>
            <td colspan="2">Property Number: <span contenteditable="true" class="editable"><?= htmlspecialchars($row['property_no'] ?? '________________') ?></span></td>
        </tr>
    </table>

    <!-- Table -->
    <table>
        <tr>
            <th>Date</th>
            <th>Reference / PAR No.</th>
            <th>Receipt Qty</th>
            <th>Issue / Transfer / Disposal Qty</th>
            <th>Office / Officer</th>
            <th>Balance Qty</th>
            <th>Amount</th>
            <th>Remarks</th>
        </tr>

        <?php foreach ($movements as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['date'] ?? '') ?></td>
            <td><?= htmlspecialchars($m['par_no'] ?? '') ?></td>
            <td><?= htmlspecialchars($m['receipt_qty'] ?? '') ?></td>
            <td><?= htmlspecialchars($m['issue_qty'] ?? '') ?></td>
            <td><?= htmlspecialchars($m['officer'] ?? '') ?></td>
            <td><?= htmlspecialchars($m['balance_qty'] ?? '') ?></td>
            <td><?= htmlspecialchars(number_format($m['amount'] ?? 0, 2)) ?></td>
            <td><?= htmlspecialchars($m['remarks'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>

        <!-- Blank rows -->
        <?php for ($i = 0; $i < $blankRows; $i++): ?>
            <tr>
                <td height="25"></td><td></td><td></td><td></td>
                <td></td><td></td><td></td><td></td>
            </tr>
        <?php endfor; ?>
    </table>

    <button class="print-btn" onclick="window.print()">🖨️ Print Property Card</button>

    </body>
    </html>
    <?php
    exit();
}
?>
