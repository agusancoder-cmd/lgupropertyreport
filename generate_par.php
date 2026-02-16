<?php
include 'includes/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM property_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("PAR record not found.");
}
$row = $result->fetch_assoc();

// Extract description
$descRaw = trim($row['description']);
$mainTitle = '';
$subItems = [];

preg_match_all('/\d+\.\s*[^0-9]+/', $descRaw, $matches);
$subItems = $matches[0] ?? [];
$qty = count($subItems);

// Get main title (before 1.)
$pos = strpos($descRaw, '1.');
$mainTitle = $pos !== false ? substr($descRaw, 0, $pos) : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>PAR Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { height: 70px; }
        .header h1 { margin: 5px 0 0; }
        .meta { margin-top: 20px; margin-bottom: 20px; font-size: 16px; }
        .meta label { display: inline-block; width: 100px; font-weight: bold; }
        .meta span { display: inline-block; width: 200px; border-bottom: 1px solid #000; }
        .meta .right { float: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td {
            border: 1px solid #444;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #2ecc71;
            color: white;
            text-align: center;
        }
        .description-cell {
            white-space: pre-wrap;
        }
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .footer div {
            width: 45%;
        }
        .footer label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .footer input {
            width: 100%;
            border: none;
            border-bottom: 1px solid #000;
            font-size: 16px;
            padding: 5px;
        }
        .footer .fixed {
            font-size: 16px;
            border-bottom: 1px solid #000;
            padding: 4px 0;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="logo.png" alt="LGU Logo">
    <h1>PROPERTY ACKNOWLEDGMENT RECEIPT (PAR)</h1>
</div>

<div class="meta">
    <div style="float: left;">
        <label>LGU:</label> <span>_______________________</span><br>
        <label>FUND:</label> <span>_______________________</span>
    </div>
    <div class="right">
        <label>PAR No:</label> <span><?= htmlspecialchars($row['par_no']) ?></span>
    </div>
    <div style="clear: both;"></div>
</div>

<table>
    <tr>
        <th>Quantity</th>
        <th>Unit</th>
        <th>Description</th>
        <th>Property Number</th>
        <th>Date Acquired</th>
        <th>Amount</th>
    </tr>
    <tr>
        <td><?= $qty ?></td>
        <td><?= $qty > 1 ? 'Units' : 'Unit' ?></td>
        <td class="description-cell">
            <?php if (!empty($mainTitle)): ?>
                <strong><?= htmlspecialchars(trim($mainTitle)) ?></strong>
            <?php endif; ?>
            <?php if ($qty > 0): ?>
                <ol style="margin: 8px 0 0 20px;">
                    <?php foreach ($subItems as $item): ?>
                        <li><?= htmlspecialchars(trim($item)) ?></li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['new_property_no'] ?: $row['property_no']) ?></td>
        <td>
            <input 
    type="month" 
    name="date_acquired" 
    value="<?= $date_acquired_value ?>" 
    style="border: none; border-bottom: 1px solid #000; font-size: 16px; padding: 4px;">
        </td>
        <td>
            ₱
            <input 
                type="text" 
                name="editable_amount" 
                value="<?= number_format($row['amount'] ?? 0, 2) ?>" 
                style="
                    border: none; 
                    border-bottom: 1px solid #000; 
                    width: 150px; 
                    font-size: 16px; 
                    padding: 4px; 
                    text-align: right;"
                oninput="this.value = this.value.replace(/[^0-9.]/g, '')"
            >
        </td>
    </tr>
</table>

<div class="footer">
    <div>
        <label>Received by:</label>
        <input type="text" placeholder="Enter name of person receiving">
    </div>
    <div>
    <label>Issued by:</label>
    <div class="fixed"><strong>DEAN GERALD G. LUNA</strong></div>
    <div style="font-size: 14px;">
        Signature Over Printed Name of Supply and/or Property Custodian
    </div>
</div>

    </div>  
</div>

</body>
</html>
