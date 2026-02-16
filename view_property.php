<?php
include 'includes/db.php';

if (!isset($_GET['id'])) {
    die("❌ Property ID not provided.");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM property_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Property not found.");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Property Card</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f6f8;
  padding: 40px;
}
.container {
  max-width: 900px;
  margin: auto;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
h2 {
  color: #2980b9;
  text-align: center;
  margin-bottom: 20px;
}
.table {
  width: 100%;
  border-collapse: collapse;
}
.table td {
  padding: 10px;
  border-bottom: 1px solid #ddd;
}
strong {
  color: #2c3e50;
}
.gallery {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 15px;
}
.gallery img {
  width: 150px;
  height: 150px;
  object-fit: cover;
  border-radius: 8px;
  cursor: pointer;
  transition: transform 0.2s;
  border: 1px solid #ccc;
}
.gallery img:hover {
  transform: scale(1.05);
}

/* Popup (Lightbox) */
#popup {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.8);
  justify-content: center;
  align-items: center;
  z-index: 999;
}
#popup img {
  max-width: 80%;
  max-height: 80%;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,0,0,0.5);
}
#popup span {
  position: absolute;
  top: 20px; right: 30px;
  color: #fff;
  font-size: 30px;
  cursor: pointer;
}
.back-btn {
  display: inline-block;
  margin-top: 20px;
  background: #3498db;
  color: white;
  padding: 10px 20px;
  border-radius: 6px;
  text-decoration: none;
}
.back-btn:hover { background: #2980b9; }
</style>
</head>
<body>
<div class="container">
  <h2>Property Card Details</h2>
  <table class="table">
    <tr><td><strong>Article:</strong></td><td><?= htmlspecialchars($row['article']) ?></td></tr>
    <tr><td><strong>Description:</strong></td><td><?= htmlspecialchars($row['description']) ?></td></tr>
    <tr><td><strong>Property No:</strong></td><td><?= htmlspecialchars($row['property_no']) ?></td></tr>
    <tr><td><strong>PAR No:</strong></td><td><?= htmlspecialchars($row['par_no']) ?></td></tr>
    <tr><td><strong>Unit Measure:</strong></td><td><?= htmlspecialchars($row['unit_measure']) ?></td></tr>
    <tr><td><strong>Unit Value:</strong></td><td><?= htmlspecialchars($row['unit_value']) ?></td></tr>
    <tr><td><strong>Quantity (Card):</strong></td><td><?= htmlspecialchars($row['quantity_card']) ?></td></tr>
    <tr><td><strong>Quantity (Physical):</strong></td><td><?= htmlspecialchars($row['quantity_physical']) ?></td></tr>
    <tr><td><strong>Shortage/Overage Quantity:</strong></td><td><?= htmlspecialchars($row['shortage_overage_qty']) ?></td></tr>
    <tr><td><strong>Shortage/Overage Value:</strong></td><td><?= htmlspecialchars($row['shortage_overage_value']) ?></td></tr>
    <tr><td><strong>Accountable Person:</strong></td><td><?= htmlspecialchars($row['accountable_person']) ?></td></tr>
    <tr><td><strong>Remarks:</strong></td><td><?= htmlspecialchars($row['remarks']) ?></td></tr>
    <tr><td><strong>Location of Property:</strong></td><td><?= htmlspecialchars($row['location_property']) ?></td></tr>
    <tr><td><strong>Year:</strong></td><td><?= htmlspecialchars($row['year']) ?></td></tr>
  </table>

  <h3 style="margin-top:25px; color:#2980b9;">Uploaded Images</h3>
  <div class="gallery">
    <?php
    $imageList = array_filter(explode(',', $row['image']));
    if (count($imageList) > 0) {
        foreach ($imageList as $img) {
            $imgPath = "uploads/" . trim($img);
            if (file_exists($imgPath)) {
                echo "<img src='$imgPath' onclick='openPopup(this.src)'>";
            }
        }
    } else {
        echo "<p>No images uploaded.</p>";
    }
    ?>
  </div>

  <a href="index.php" class="back-btn">← Back to List</a>
</div>

<!-- Popup Modal -->
<div id="popup" onclick="closePopup()">
  <span>&times;</span>
  <img id="popupImg" src="">
</div>

<script>
function openPopup(src) {
  document.getElementById('popup').style.display = 'flex';
  document.getElementById('popupImg').src = src;
}
function closePopup() {
  document.getElementById('popup').style.display = 'none';
}
</script>
</body>
</html>
  