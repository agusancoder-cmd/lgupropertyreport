<?php
include 'includes/db.php';

$search = $_GET['search'] ?? '';

// Get records
$sql = "SELECT * FROM property_records WHERE 1";
if ($search != '') {
    $safeSearch = $conn->real_escape_string($search);
    $sql .= " AND (
        article LIKE '%$safeSearch%' OR
        description LIKE '%$safeSearch%' OR
        accountable_person LIKE '%$safeSearch%' OR
        property_no LIKE '%$safeSearch%' OR
        new_property_no LIKE '%$safeSearch%' OR
        ppe_group LIKE '%$safeSearch%' OR
        par_no LIKE '%$safeSearch%'
    )";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Export Report</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    h2, h3, h4 { text-align: center; margin: 5px 0; }
    .editable { border: none; border-bottom: 1px dotted #333; background: transparent; width: auto; min-width: 200px; }
    table { width: 100%; border-collapse: collapse; margin-top: 25px; }
    th, td { border: 1px solid #333; padding: 8px; text-align: center; }
    th { background: #eee; }
    .footer { margin-top: 50px; display: flex; justify-content: space-around; text-align: center; }
    .signature { width: 30%; }
    .print-btn { margin: 20px auto; display: block; padding: 10px 20px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; }
    @media print {
      .print-btn { display: none; }
      .editable { border: none; }
    }
  </style>
</head>
<body>

  <!-- Editable Header -->
  <h2 contenteditable="true">REPORT ON THE PHYSICAL COUNT OF SEMI-EXPENDABLE PROPERTY</h2>
  <h3>Type of Semi-Expendable Property</h3>
  <h4>As at: <span contenteditable="true"><?= date("F d, Y") ?></span></h4>
  <h4>Fund Cluster: <span contenteditable="true">Default Fund Cluster</span></h4>
  <p style="text-align:center; max-width: 900px; margin:auto;" contenteditable="true">
    For which Default Officer Name / Default Official Designation / Default Entity Name is accountable, having assumed such accountability on <?= date("F d, Y") ?>
  </p>

  <!-- Records Table -->
  <table>
    <tr>
      <th>Article</th>
      <th>Description</th>
      <th>Property No.</th>
      <th>Unit of Measure</th>
      <th>Unit Value</th>
      <th>Balance per Card</th>
      <th>On Hand Count</th>
      <th>Storage Qty</th>
      <th>Storage Value</th>
      <th>Remarks</th>
      <th>Image</th>
    </tr>
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['article']) ?></td>
          <td><?= htmlspecialchars($row['description']) ?></td>
          <td><?= htmlspecialchars($row['property_no']) ?></td>
          <td><?= htmlspecialchars($row['unit_measure'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['unit_value'] ?? 0) ?></td>
          <td><?= htmlspecialchars($row['balance_card'] ?? 0) ?></td>
          <td><?= htmlspecialchars($row['on_hand_count'] ?? 0) ?></td>
          <td><?= htmlspecialchars($row['storage_qty'] ?? 0) ?></td>
          <td><?= htmlspecialchars($row['storage_value'] ?? 0) ?></td>
          <td><?= htmlspecialchars($row['remarks'] ?? '') ?></td>
          <td><?php if (!empty($row['image'])): ?><img src="<?= $row['image'] ?>" alt="Item" width="60"><?php endif; ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="11">No records found.</td></tr>
    <?php endif; ?>
  </table>

  <!-- Footer -->
  <div class="footer">
    <div class="signature">
      <strong>Certified Correct by:</strong><br><br>
      <span contenteditable="true">Inventory Committee Chair and Members</span>
    </div>
    <div class="signature">
      <strong>Approved by:</strong><br><br>
      <span contenteditable="true">Head of Agency</span>
    </div>
    <div class="signature">
      <strong>Witnessed by:</strong><br><br>
      <span contenteditable="true">COA Representative</span>
    </div>
  </div>

  <button class="print-btn" onclick="window.print()">🖨️ Print Report</button>

</body>
</html>
