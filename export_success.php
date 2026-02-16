<?php
$file = $_GET['file'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Export Successful</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: #f4f7f9;
      text-align: center;
      padding: 50px;
    }
    .box {
      background: #fff;
      display: inline-block;
      padding: 30px 50px;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .box h1 {
      color: #27ae60;
    }
    .box a {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #2980b9;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
    }
    .box a:hover {
      background: #3498db;
    }
  </style>
</head>
<body>
  <div class="box">
    <h1>✅ Export Successful!</h1>
    <p>Your file has been generated.</p>
    <?php if ($file): ?>
      <a href="<?= htmlspecialchars($file) ?>">⬇ Download CSV</a>
    <?php endif; ?>
    <br><br>
    <a href="index.php">🔙 Back to Records</a>
  </div>
</body>
</html>
