<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $article = $_POST['article'];
    $description = $_POST['description'];
    $accountable_person = $_POST['accountable_person'];
    $property_no = $_POST['property_no'];
    $new_property_no = $_POST['new_property_no'];
    $ppe_group = $_POST['ppe_group'];
    $par_no = $_POST['par_no'];
    $useful_life = $_POST['useful_life'];
    $image = '';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ["jpg", "jpeg", "png", "gif"];

        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = $image_name;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO property_records 
        (article, description, accountable_person, property_no, new_property_no, ppe_group, par_no, useful_life, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssis", $article, $description, $accountable_person, $property_no, $new_property_no, $ppe_group, $par_no, $useful_life, $image);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Property Record</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f5f7fa; padding: 30px; }
    form { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
    input, textarea, select { width: 100%; padding: 10px; margin-bottom: 12px; border: 1px solid #ccc; border-radius: 5px; }
    img.preview { display: none; margin: 10px auto; max-width: 200px; border-radius: 8px; border: 1px solid #ccc; }
    button { padding: 10px 20px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #3498db; }
  </style>
</head>
<body>
  <h2 style="text-align:center; color:#2980b9;">Add New Property Record</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Article:</label>
    <input type="text" name="article" required>
    <label>Description:</label>
    <textarea name="description" required></textarea>
    <label>Accountable Person:</label>
    <input type="text" name="accountable_person" required>
    <label>Old Property No:</label>
    <input type="text" name="property_no">
    <label>New Property No:</label>
    <input type="text" name="new_property_no">
    <label>PPE Group:</label>
    <input type="text" name="ppe_group">
    <label>PAR No:</label>
    <input type="text" name="par_no">
    <label>Useful Life (Years):</label>
    <input type="number" name="useful_life">
    <label>Upload Image:</label>
    <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
    <img id="imagePreview" class="preview" alt="Image Preview">
    <button type="submit">Save Record</button>
  </form>

  <script>
    function previewImage(event) {
      const input = event.target;
      const preview = document.getElementById('imagePreview');
      const file = input.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = e => {
          preview.src = e.target.result;
          preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
      } else {
        preview.src = '';
        preview.style.display = 'none';
      }
    }
  </script>
</body>
</html>
