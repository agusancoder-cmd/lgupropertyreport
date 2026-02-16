<?php
include 'includes/db.php';

$id = $_GET['id'] ?? 0;
if (!$id) die("Invalid record ID.");

$message = "";

$stmt = $conn->prepare("SELECT * FROM property_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) die("Record not found.");
$row = $result->fetch_assoc();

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
    $image = $row['image'] ?? '';

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir);
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetDir . $image);
    }

    $stmt = $conn->prepare("UPDATE property_records SET 
        article=?, description=?, image=?, property_no=?, par_no=?, unit_measure=?, unit_value=?, quantity_card=?, quantity_physical=?, shortage_overage_qty=?, shortage_overage_value=?, accountable_person=?, remarks=?, location_property=?, year=?
        WHERE id=?");
    $stmt->bind_param("ssssssdiiddssssi",
        $article, $description, $image, $property_no, $par_no, $unit_measure,
        $unit_value, $quantity_card, $quantity_physical, $shortage_overage_qty,
        $shortage_overage_value, $accountable_person, $remarks, $location_property, $year, $id
    );

    if ($stmt->execute()) {
        $message = "✅ Record updated successfully!";
        // Reload updated record
        $stmt = $conn->prepare("SELECT * FROM property_records WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Property Record</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f8; padding: 40px; }
.container { max-width: 800px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
h2 { color: #2980b9; text-align:center; margin-bottom:20px; }
input, textarea { width:100%; padding:8px; margin:6px 0 12px; border:1px solid #ccc; border-radius:6px; }
button { background:#2980b9; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer; }
button:hover { background:#3498db; }
img.preview { display:block; margin:10px 0; max-width:150px; border-radius:8px; }
</style>
</head>
<body>
<div class="container">
  <h2>Edit Property Record</h2>
  <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <label>Article:</label>
    <input type="text" name="article" value="<?= htmlspecialchars($row['article'] ?? '') ?>" required>

    <label>Description:</label>
    <textarea name="description" required><?= htmlspecialchars($row['description'] ?? '') ?></textarea>

    <label>Current Image:</label><br>
    <?php if (!empty($row['image'])): ?>
      <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="preview">
    <?php else: ?>
      <p>No image uploaded.</p>
    <?php endif; ?>

    <label>Replace Image:</label>
    <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
    <img id="preview" class="preview" src="#" alt="" style="display:none;">

    <label>Property No:</label>
    <input type="text" name="property_no" value="<?= htmlspecialchars($row['property_no'] ?? '') ?>">

    <label>PAR No:</label>
    <input type="text" name="par_no" value="<?= htmlspecialchars($row['par_no'] ?? '') ?>">

    <label>Unit Measure:</label>
    <input type="text" name="unit_measure" value="<?= htmlspecialchars($row['unit_measure'] ?? '') ?>">

    <label>Unit Value:</label>
    <input type="number" step="0.01" name="unit_value" value="<?= htmlspecialchars($row['unit_value'] ?? 0) ?>">

    <label>Quantity (Card):</label>
    <input type="number" name="quantity_card" value="<?= htmlspecialchars($row['quantity_card'] ?? 0) ?>">

    <label>Quantity (Physical):</label>
    <input type="number" name="quantity_physical" value="<?= htmlspecialchars($row['quantity_physical'] ?? 0) ?>">

    <label>Shortage/Overage Quantity:</label>
    <input type="number" name="shortage_overage_qty" value="<?= htmlspecialchars($row['shortage_overage_qty'] ?? 0) ?>">

    <label>Shortage/Overage Value:</label>
    <input type="number" step="0.01" name="shortage_overage_value" value="<?= htmlspecialchars($row['shortage_overage_value'] ?? 0) ?>">

    <label>Accountable Person:</label>
    <input type="text" name="accountable_person" value="<?= htmlspecialchars($row['accountable_person'] ?? '') ?>">

    <label>Remarks:</label>
    <input type="text" name="remarks" value="<?= htmlspecialchars($row['remarks'] ?? '') ?>">

    <label>Location of Property:</label>
    <input type="text" name="location_property" value="<?= htmlspecialchars($row['location_property'] ?? '') ?>">

    <label>Year:</label>
    <input type="text" name="year" maxlength="4" value="<?= htmlspecialchars($row['year'] ?? '') ?>">

    <button type="submit">Update Record</button>
  </form>
</div>

<script>
function previewImage(event) {
  const img = document.getElementById('preview');
  img.src = URL.createObjectURL(event.target.files[0]);
  img.style.display = 'block';
}
</script>
</body>
</html>
