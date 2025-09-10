<?php
include '../php/conn.php';
session_start();

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $productId = intval($_GET['id']);
    $branchId = $_SESSION['branch_id']; // กำหนดจาก session

    // เปลี่ยนสถานะเป็น canceled ใน stockmovements ที่เกี่ยวข้องกับ product_id และ branch_id
    $updateStockMovementsSql = "UPDATE stockmovements SET movement_type = 'cancel' WHERE stock_id IN (SELECT stock_id FROM stock WHERE product_id = ? AND branch_id = ?) AND movement_type != 'cancel'";
    $updateStockMovementsStmt = $conn->prepare($updateStockMovementsSql);
    $updateStockMovementsStmt->bind_param('ii', $productId, $branchId);

    if (!$updateStockMovementsStmt->execute()) {
        echo "<script>alert('Failed to update stock movements status to canceled.'); window.location.href='../home.php';</script>";
        exit();
    }
    $updateStockMovementsStmt->close();

    // ลบข้อมูลใน stock เฉพาะในสาขาที่เลือก
    $deleteStockSql = "DELETE FROM stock WHERE product_id = ? AND branch_id = ?";
    $deleteStockStmt = $conn->prepare($deleteStockSql);
    $deleteStockStmt->bind_param('ii', $productId, $branchId);

    if ($deleteStockStmt->execute()) {
        echo "<script>alert('Stock deleted successfully in the selected branch!'); window.location.href='../home.php';</script>";
    } else {
        echo "<script>alert('Failed to delete stock in the selected branch.'); window.location.href='../home.php';</script>";
    }

    $deleteStockStmt->close();
} else {
    echo "<script>alert('Invalid product ID.'); window.location.href='../home.php';</script>";
}
?>
