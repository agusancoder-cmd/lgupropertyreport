<?php
include 'includes/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article = $_POST['article'] ?? '';
    $description = $_POST['description'] ?? '';
    $property_no = $_POST['property_no'] ?? '';
    $par_no = $_POST['par_no'] ?? '';
    $unit_measure = $_POST['unit_measure'] ?? '';
    $unit_value = $_POST['unit_value'] ?? 0;
    $quantity_card = $_POST['quantity_card'] ?? 0;
    $quantity_physical = $_POST['quantity_physical'] ?? 0;
    $shortage_overage_qty = $_POST['shortage_overage_qty'] ?? 0;
    $shortage_overage_value = $_POST['shortage_overage_value'] ?? 0;
    $accountable_person = $_POST['accountable_person'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    $location_property = $_POST['location_property'] ?? '';
    $year = $_POST['year'] ?? '';
    $images = [];

    // Handle multiple image uploads (image1 to image5)
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir);

    for ($i = 1; $i <= 5; $i++) {
        if (!empty($_FILES["image$i"]["name"])) {
            $filename = time() . "_{$i}_" . basename($_FILES["image$i"]["name"]);
            $targetPath = $targetDir . $filename;
            if (move_uploaded_file($_FILES["image$i"]["tmp_name"], $targetPath)) {
                $images[] = $filename;
            }
        }
    }

    // Store image filenames as comma-separated string
    $images_str = implode(",", $images);

    $stmt = $conn->prepare("INSERT INTO property_records 
        (article, description, image, property_no, par_no, unit_measure, unit_value, quantity_card, quantity_physical, shortage_overage_qty, shortage_overage_value, accountable_person, remarks, location_property, year) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssdiiddssss",
        $article, $description, $images_str, $property_no, $par_no, $unit_measure,
        $unit_value, $quantity_card, $quantity_physical, $shortage_overage_qty,
        $shortage_overage_value, $accountable_person, $remarks, $location_property, $year
    );

    if ($stmt->execute()) {
        $message = "✅ Record added successfully with " . count($images) . " image(s)!";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Property</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f6f8;
  padding: 40px;
}
.container {
  max-width: 800px;
  margin: auto;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
h2 { color: #2980b9; text-align:center; margin-bottom:20px; }
input, textarea {
  width: 100%;
  padding: 8px;
  margin: 6px 0 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
}
button {
  background: #27ae60;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 6px;
  cursor: pointer;
}
button:hover { background: #2ecc71; }
.preview {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}
.preview img {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 8px;
  border: 1px solid #ccc;
}
.back-btn {
  display: inline-block;
  margin-top: 20px;
  background: #3498db;
  color: white;
  text-decoration: none;
  padding: 10px 20px;
  border-radius: 6px;
}
.back-btn:hover {
  background: #2980b9;
}
</style>
</head>
<body>
<div class="container">
  <h2>Add New Property Record</h2>
  <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <label>Article:</label>
    <input type="text" name="article" required>

    <label>Description:</label>
    <textarea name="description" required></textarea>

    <label>Upload up to 5 Images:</label>
    <?php for ($i = 1; $i <= 5; $i++): ?>
      <input type="file" name="image<?= $i ?>" accept="image/*" onchange="previewImage(event, <?= $i ?>)">
    <?php endfor; ?>
    <div class="preview" id="previewContainer"></div>

    <label>Property No:</label>
    <input type="text" name="property_no">

    <label>PAR No:</label>
    <input type="text" name="par_no">

    <label>Unit Measure:</label>
    <input type="text" name="unit_measure">

    <label>Unit Value:</label>
    <input type="number" step="0.01" name="unit_value">

    <label>Quantity (Card):</label>
    <input type="number" name="quantity_card">

    <label>Quantity (Physical):</label>
    <input type="number" name="quantity_physical">

    <label>Shortage/Overage Quantity:</label>
    <input type="number" name="shortage_overage_qty">

    <label>Shortage/Overage Value:</label>
    <input type="number" step="0.01" name="shortage_overage_value">

    <label>Accountable Person:</label>
    <input type="text" name="accountable_person">

    <label>Remarks:</label>
    <input type="text" name="remarks">

    <label>Location of Property:</label>
    <input type="text" name="location_property">

    <label>Year:</label>
    <input type="text" name="year" maxlength="4">

    <button type="submit">Save Record</button>
    <a href="index.php" class="back-btn">← Back to List</a>
  </form>
</div>

<script>
function previewImage(event, index) {
  const container = document.getElementById('previewContainer');
  const file = event.target.files[0];
  if (file) {
    const img = document.createElement('img');
    img.src = URL.createObjectURL(file);
    img.alt = `Preview ${index}`;
    container.appendChild(img);
  }
}
</script>
</body>
</html>
