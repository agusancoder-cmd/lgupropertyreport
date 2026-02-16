<?php
include 'includes/db.php';

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM property_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("RPCPPE record not found.");
}
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>RPCPPE Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header img {
            height: 70px;
        }
        h2 {
            margin: 10px 0 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            border: 1px solid #666;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
    </style>
</head>
<body>

<div class="header">
    <img src="logo.png" alt="LGU Logo">
    <h2>Republic of the Philippines</h2>
    <h3>Municipality of Bunawan, Agusan del Sur</h3>
    <h1>RPCPPE REPORT</h1>
</div>

<table>
    <tr>
        <th>Article</th>
        <td><?= htmlspecialchars($row['article']) ?></td>
    </tr>
    <tr>
        <th>Description</th>
        <td><?= htmlspecialchars($row['description']) ?></td>
    </tr>
    <tr>
        <th>Old Property No</th>
        <td><?= htmlspecialchars($row['property_no']) ?></td>
    </tr>
    <tr>
        <th>New Property No</th>
        <td><?= htmlspecialchars($row['new_property_no']) ?></td>
    </tr>
    <tr>
        <th>PPE Group</th>
        <td><?= htmlspecialchars($row['ppe_group']) ?></td>
    </tr>
    <tr>
        <th>Accountable Person</th>
        <td><?= htmlspecialchars($row['accountable_person']) ?></td>
    </tr>
    <tr>
        <th>Estimated Useful Life (Years)</th>
        <td><?= htmlspecialchars($row['useful_life']) ?></td>
    </tr>
</table>

<div class="footer">
    <p>Prepared by: _________________________</p>
    <p>Date: <?= date("F j, Y") ?></p>
</div>

</body>
</html>
