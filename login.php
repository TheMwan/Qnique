<?php
session_start(); // เริ่ม session
// ตรวจสอบว่ามีการส่งฟอร์มหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // นำเข้าการเชื่อมต่อฐานข้อมูล
    require 'php/conn.php';

    // รับค่าจากฟอร์ม
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // ตรวจสอบข้อมูลในฐานข้อมูล
    $query = "SELECT * FROM Users WHERE Username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // ตรวจสอบรหัสผ่าน
        if (password_verify($password, $user['Password'])) {
            // เก็บข้อมูลผู้ใช้ใน session
            $_SESSION['username'] = $user['Username'];
            $_SESSION['role'] = $user['Role'];
            $_SESSION['branch_id'] = $user['branch_id'];
            
            // เปลี่ยนเส้นทางไปหน้า home.php
            header("Location: home.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Q-Nique | Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>
    <div class="login-container">
        <img src="img/logo.png" alt="Logo" class="logo">

        <h2>Stock System</h2>

        <form method="POST" action="login.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password" required>

            <?php if (!empty($error)): ?>
                <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <div class="signup_link">
                <button class="coolBeans" type="submit">Login</button>
                <a href="signup.php">Signup</a>
            </div>
        </form>
    </div>
</body>
<script src="js/authen.js" charset="UTF-8"></script>

</html>