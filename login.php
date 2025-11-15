<?php
session_start();
include 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit();
    } else {
        $message = "Nama pengguna atau kata sandi salah";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Masuk - ScoutApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="main-content" style="margin-left: 0; width: 100%;">
            <div class="header">
                <h1>Masuk ke ScoutApp</h1>
            </div>
            <div class="form-container">
                <?php if ($message): ?>
                    <div class="alert alert-danger"><?php echo $message; ?></div>
                <?php endif; ?>
                <form method="post">
                    <label>Nama Pengguna:</label>
                    <input type="text" name="username" required>
                    <label>Kata Sandi:</label>
                    <input type="password" name="password" required>
                    <button type="submit">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
