<?php
include 'includes/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$search = $_GET['search'] ?? '';
$card_id = $_GET['card_id'] ?? null;
$result = null;

if ($card_id) {
    // PROPERTY CARD VIEW
    $stmt = $conn->prepare("SELECT * FROM property_records WHERE id = ?");
    $stmt->bind_param("i", $card_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        die("Property Card not found.");
    }
    $row = $result->fetch_assoc();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="UTF-8">
      <title>Property Card</title>
      <style>
        body {
          font-family: Arial, sans-serif;
          background: #f9f9f9;
          padding: 40px;
        }
        .card {
          max-width: 700px;
          margin: auto;
          padding: 30px;
          border: 2px solid #2980b9;
          border-radius: 10px;
          background: #fff;
        }
        h2 {
          text-align: center;
          color: #2980b9;
          margin-bottom: 20px;
        }
        .field { margin-bottom: 10px; }
        .label { font-weight: bold; color: #34495e; }
        .value { margin-left: 10px; color: #2c3e50; }
        .property-image {
          display: block;
          margin: 20px auto;
          max-width: 300px;
          max-height: 300px;
          border-radius: 10px;
          border: 2px solid #ccc;
          object-fit: cover;
        }
        .print-btn, .back-btn {
          display: inline-block;
          margin: 20px 10px 0;
          padding: 10px 20px;
          background: #2980b9;
          color: #fff;
          border: none;
          border-radius: 5px;
          cursor: pointer;
          text-decoration: none;
        }
        .back-btn { background: #27ae60; }
        .print-btn:hover { background: #3498db; }
        .back-btn:hover { background: #2ecc71; }
        @media print { .print-btn, .back-btn { display: none; } }
      </style>
    </head>
    <body>
      <div class="card">
        <h2>Property Card - LGU Bunawan</h2>
        <?php if (!empty($row['image'])): ?>
          <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Property Image" class="property-image">
        <?php endif; ?>
        <?php foreach ($row as $key => $value): ?>
          <?php if (!is_numeric($key) && $key !== 'image'): ?>
            <div class="field">
              <span class="label"><?= ucwords(str_replace("_", " ", $key)) ?>:</span>
              <span class="value"><?= htmlspecialchars($value ?? '') ?></span>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
        <a href="index.php" class="back-btn">⬅️ Back to Index</a>
        <button onclick="window.print()" class="print-btn">🖨️ Print Card</button>
      </div>
      
      <footer>
        © <?= date('Y') ?> LGU Bunawan | General Services Office
      </footer>
    </body>
    </html>
    <?php
    exit();
}

// MAIN TABLE VIEW
$sql = "SELECT * FROM property_records WHERE 1";
if ($search != '') {
    $safeSearch = $conn->real_escape_string($search);
    $sql .= " AND (
        article LIKE '%$safeSearch%' OR
        accountable_person LIKE '%$safeSearch%' OR
        property_no LIKE '%$safeSearch%' OR
        par_no LIKE '%$safeSearch%' OR
        description LIKE '%$safeSearch%' OR
        location_property LIKE '%$safeSearch%'
    )";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>RPCPPE Property Records</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<style>
body {
  font-family: 'Arial', sans-serif;
  background: #ecf0f1;
  margin: 0;
  padding: 0;
  color: #2c3e50;
}
.header {
  position: fixed;
  top: 0; left: 0; right: 0;
  background: #fff;
  padding: 10px 0;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  z-index: 999;
  text-align: center;
}
.header img {
  max-width: 80px;
  display: block;
  margin: 0 auto 5px;
}
.header h1 {
  margin: 0;
  font-size: 20px;
  color: #34495e;
  font-weight: 600;
}
.logout-btn {
  position: absolute;
  right: 20px;
  top: 20px;
  background: #e74c3c;
  color: white;
  padding: 8px 12px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 14px;
}
.logout-btn:hover {
  background: #c0392b;
}
.content {
  padding: 140px 30px 30px;
}
.top-bar {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  justify-content: center;
  align-items: center;
  margin-bottom: 25px;
}
.top-bar input {
  padding: 10px 14px;
  border: 1px solid #bdc3c7;
  border-radius: 6px;
  font-size: 14px;
  min-width: 180px;
}
.top-bar button {
  padding: 10px 16px;
  background: #2980b9;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  cursor: pointer;
  transition: background 0.3s;
}
.top-bar button:hover { background: #3498db; }
.add-btn { background: #27ae60; }
.add-btn:hover { background: #2ecc71; }
table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  border-radius: 6px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
th {
  background: #2980b9;
  color: #fff;
  text-align: left;
  padding: 12px 10px;
  font-weight: 500;
}
td {
  padding: 10px;
  border-bottom: 1px solid #ecf0f1;
  vertical-align: middle;
}
tr:hover { background: #f9f9f9; }
.thumbnail {
  width: 60px;
  height: 60px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #ccc;
  cursor: pointer;
  transition: transform 0.2s;
}
.thumbnail:hover {
  transform: scale(1.1);
}
.no-records {
  text-align: center;
  font-style: italic;
  color: #7f8c8d;
  padding: 20px;
}

/* 🔹 Image Popup Overlay */
#imgPopup {
  display: none;
  position: fixed; 
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.8);
  justify-content: center;
  align-items: center;
  z-index: 1000;
}
#imgPopup img {
  max-width: 90%;
  max-height: 90%;
  border-radius: 10px;
  box-shadow: 0 0 20px rgba(255,255,255,0.3);
}
</style>
</head>
<body>

<div class="header">
  <img src="logo.png" alt="LGU Bunawan Logo">
  <h1>Property Records</h1>
  <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="content">
  <form method="get" class="top-bar">
    <input type="text" name="search" placeholder="Search Article, Accountable, Property No, Location..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">🔍 Filter</button>
    <a href="add_new.php"><button type="button" class="add-btn">➕ Add New Record</button></a>
    <a href="ics.php"><button type="button" class="add-btn">➕ Add New ICS/button></a>
  </form>

  <table>
    <tr>
      <th>Image</th>
      <th>Article</th>
      <th>Description</th>
      <th>Property No</th>
      <th>PAR No</th>
      <th>Unit Measure</th>
      <th>Unit Value</th>
      <th>Qty (Card)</th>
      <th>Qty (Physical)</th>
      <th>Short/Over Qty</th>
      <th>Short/Over Value</th>
      <th>Accountable Person</th>
      <th>Location</th>
      <th>Year</th>
      <th>Actions</th>
    </tr>
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td>
            <?php if (!empty($row['image'])): ?>
              <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Property Image" class="thumbnail" onclick="showImage('uploads/<?= htmlspecialchars($row['image']) ?>')">
            <?php else: ?>
              <span style="color:#7f8c8d;font-size:12px;">No Image</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($row['article'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['description'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['property_no'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['par_no'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['unit_measure'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['unit_value'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['quantity_card'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['quantity_physical'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['shortage_overage_qty'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['shortage_overage_value'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['accountable_person'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['location_property'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['year'] ?? '') ?></td>
          <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this record?')">Delete</a> |
            <a href="?card_id=<?= $row['id'] ?>" target="_blank">Card</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="15" class="no-records">No records found.</td>
      </tr>
    <?php endif; ?>
  </table>
</div>

<!-- 🔹 Popup Overlay -->
<div id="imgPopup" onclick="closePopup()">
  <img id="popupImage" src="" alt="Preview">
</div>

<script>
function showImage(src) {
  const popup = document.getElementById('imgPopup');
  const img = document.getElementById('popupImage');
  img.src = src;
  popup.style.display = 'flex';
}
function closePopup() {
  document.getElementById('imgPopup').style.display = 'none';
}
document.addEventListener('keydown', e => {
  if (e.key === "Escape") closePopup();
});
</script>

</body>
</html>
