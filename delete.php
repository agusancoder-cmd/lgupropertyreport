<?php
include 'includes/db.php';

// Ensure 'id' is provided and valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request.");
}

$id = (int) $_GET['id'];

// Fetch image filename before deleting
$stmt = $conn->prepare("SELECT image FROM property_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Record not found.");
}

$row = $result->fetch_assoc();
$imagePath = 'uploads/' . ($row['image'] ?? '');

$stmt->close();

// Delete record
$stmt = $conn->prepare("DELETE FROM property_records WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Remove image file if exists
    if (!empty($row['image']) && file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Redirect back to index
    header("Location: index.php?deleted=1");
    exit;
} else {
    echo "Error deleting record: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
