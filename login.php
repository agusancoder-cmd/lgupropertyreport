<?php
include 'includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "No user found with that username.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login - LGU Bunawan</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f0f3f6;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
.form-container {
  background: #fff;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  width: 350px;
  text-align: center;
}
h2 { color: #2980b9; }
input {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  border-radius: 6px;
  border: 1px solid #ccc;
}
button {
  background: #2980b9;
  color: #fff;
  padding: 10px;
  width: 100%;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
button:hover { background: #3498db; }
a { color: #2980b9; text-decoration: none; }
.error { color: red; font-size: 14px; }
.success { color: green; }
</style>
</head>
<body>
<div class="form-container">
  <h2>Login</h2>
  <?php
    if (isset($_GET['registered'])) echo "<p class='success'>Registration successful! Please login.</p>";
    if (!empty($error)) echo "<p class='error'>$error</p>";
  ?>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
  <p>Don’t have an account? <a href="registration.php">Register here</a></p>
</div>
</body>
</html>
