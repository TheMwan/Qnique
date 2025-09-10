<?php
session_start();
// ตรวจสอบว่า session มีค่าหรือไม่
if (!isset($_SESSION['username'])) {
  // ถ้าไม่มี session (ผู้ใช้ไม่ได้ล็อกอิน) ให้ส่งไปยังหน้า login
  header("Location: login.php");
  exit();
}

// ดึงข้อมูลจาก session
$username = $_SESSION['username'];
$role = $_SESSION['role'];
$branch_id = $_SESSION['branch_id'];
?>