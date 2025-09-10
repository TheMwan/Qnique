<?php
include 'conn.php';  // เชื่อมต่อฐานข้อมูล

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $main_id = $conn->real_escape_string($_POST['product_id']);
    $new_quantity = $conn->real_escape_string($_POST['new_quantity']);

    // ตรวจสอบข้อมูลที่ส่งมาว่ามีสินค้าใน mainStock หรือไม่
    $check_sql = "SELECT main_id FROM mainStock WHERE main_id = '$main_id'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        // อัปเดตจำนวนสินค้าใน mainStock
        $sql = "UPDATE mainStock SET total_quantity = '$new_quantity' WHERE main_id = '$main_id'";
        if ($conn->query($sql)) {
            header("Location: ../stock-add.php?success=1");
            exit();
        } else {
            echo "Error updating stock: " . $conn->error;
        }
    } else {
        echo "Invalid product selected.";
    }
}
?>