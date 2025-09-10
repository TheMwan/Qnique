<?php
// เริ่ม session
session_start();

// เชื่อมต่อฐานข้อมูล
require 'php/conn.php';
$branch_id = 1;

// ถ้ารับค่าจากฟอร์มแล้ว
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['psw'];
    $confirmPassword = $_POST['psw-repeat'];

    // ตรวจสอบรหัสผ่านให้ตรงกัน
    if ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        // แฮชรหัสผ่าน
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // ตั้งค่า Role เป็น user และ BranchID เป็น 1
        $role = 'user';
        $branchID = 1;

        // ตรวจสอบว่าอีเมลหรือชื่อผู้ใช้มีอยู่ในระบบแล้วหรือไม่
        $checkQuery = "SELECT * FROM Users WHERE Username = '$username'";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            $error = "Username already exists.";
        } else {
            // บันทึกข้อมูลผู้ใช้ใหม่
            $insertQuery = "INSERT INTO Users (Username, Password, Role, branch_id) 
                            VALUES ('$username', '$hashedPassword', '$role', '$branch_id')";

            if (mysqli_query($conn, $insertQuery)) {
                // ถ้าบันทึกสำเร็จ, เปลี่ยนเส้นทางไปหน้า login
                header("Location: login.php");
                exit();
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/signup.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<title>Sign Up</title>
</head>
<body>
<div class="container">
      <a href="home.php"><img src="img/logo.png" alt="Logo" class="logo"></a>
      <h1>Sign Up</h1>

      <form class="modal-content" method="POST" action="signup.php">
        <label for="username"><b>Username</b></label>
        <input type="text" placeholder="Enter Username" name="username" required>

        <label for="psw"><b>Password</b></label>
        <input type="password" placeholder="Enter Password" name="psw" required>

        <label for="psw-repeat"><b>Confirm Password</b></label>
        <input type="password" placeholder="Confirm Password" name="psw-repeat" required>

        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <div class="clearfix">
          <button type="submit" class="signupbtn">Sign Up</button>
          <br>
          <a href="login.php">Have an account? Login</a>
        </div>
      </form>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
