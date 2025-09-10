<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id']);
    $productName = $_POST['product_name'];
    $categoryName = $_POST['category_name'];
    $unit = $_POST['unit'];
    $size = $_POST['size'];
    $branchName = $_POST['branch_name'];
    $quantity = intval($_POST['quantity']);

    try {
        $conn->begin_transaction();

        // ค้นหา category_id โดยใช้ category_name
        $getCategorySql = "SELECT category_id FROM category WHERE category_name = ?";
        $getCategoryStmt = $conn->prepare($getCategorySql);
        $getCategoryStmt->bind_param('s', $categoryName);
        $getCategoryStmt->execute();
        $categoryResult = $getCategoryStmt->get_result();

        if ($categoryResult->num_rows > 0) {
            $categoryId = $categoryResult->fetch_assoc()['category_id'];
        } else {
            throw new Exception("Category name not found.");
        }
        $getCategoryStmt->close();

        // ค้นหา branch_id โดยใช้ branch_name
        $getBranchSql = "SELECT branch_id FROM branches WHERE branch_name = ?";
        $getBranchStmt = $conn->prepare($getBranchSql);
        $getBranchStmt->bind_param('s', $branchName);
        $getBranchStmt->execute();
        $branchResult = $getBranchStmt->get_result();

        if ($branchResult->num_rows > 0) {
            $branchId = $branchResult->fetch_assoc()['branch_id'];
        } else {
            throw new Exception("Branch name not found.");
        }
        $getBranchStmt->close();

        // อัปเดตข้อมูลในตาราง products
        $updateProductSql = "UPDATE products 
                             SET product_name = ?, category_id = ?, unit = ?, size = ? 
                             WHERE product_id = ?";
        $updateProductStmt = $conn->prepare($updateProductSql);
        $updateProductStmt->bind_param('sissi', $productName, $categoryId, $unit, $size, $productId);
        $updateProductStmt->execute();
        $updateProductStmt->close();

        // อัปเดตข้อมูลในตาราง stock
        $updateStockSql = "UPDATE stock 
                           SET branch_id = ?, quantity = ? 
                           WHERE product_id = ?";
        $updateStockStmt = $conn->prepare($updateStockSql);
        $updateStockStmt->bind_param('iii', $branchId, $quantity, $productId);
        $updateStockStmt->execute();
        $updateStockStmt->close();

        $conn->commit();
        echo "<script>alert('Product updated successfully!'); window.location.href='../product.php';</script>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location.href='../product.php';</script>";
    }

    $conn->close();
} else {
    echo "<script>alert('Invalid request method.'); window.location.href='../product.php';</script>";
}
?>
