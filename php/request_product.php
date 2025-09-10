<?php
include 'conn.php';
include 'session.php';

$userBranchId = $_SESSION['branch_id']; // กำหนดค่าจาก session
  
$productId = $_POST['product'];
$amount = $_POST['amount'];
$targetBranchId = $_POST['branch'];

// ตรวจสอบจำนวนใน mainStock ของสินค้า
$checkMainStock = $pdo->prepare("SELECT total_quantity FROM mainStock WHERE product_id = :product_id");
$checkMainStock->execute(['product_id' => $productId]);
$mainStock = $checkMainStock->fetch();

if (!$mainStock || $mainStock['total_quantity'] < $amount) {
    die("Insufficient quantity in main stock!");
}

// อัปเดต mainStock (ลดจำนวนสินค้า)
$updateMainStock = $pdo->prepare("UPDATE mainStock SET total_quantity = total_quantity - :amount WHERE product_id = :product_id");
$updateMainStock->execute(['amount' => $amount, 'product_id' => $productId]);

// ตรวจสอบจำนวนสินค้าใน stock ของสาขาผู้ใช้
$checkStock = $pdo->prepare("SELECT quantity FROM stock WHERE branch_id = :branch_id AND product_id = :product_id");
$checkStock->execute(['branch_id' => $userBranchId, 'product_id' => $productId]);
$stock = $checkStock->fetch();

if (!$stock) {
    // ถ้าไม่มีสินค้าในสาขาผู้ใช้ ให้เพิ่มสินค้าใหม่
    $insertStock = $pdo->prepare("INSERT INTO stock (branch_id, product_id, quantity) VALUES (:branch_id, :product_id, :quantity)");
    $insertStock->execute(['branch_id' => $userBranchId, 'product_id' => $productId, 'quantity' => $amount]);
} else {
    // ถ้ามีสินค้าในสาขาผู้ใช้ ให้เพิ่มจำนวนสินค้า
    $updateStock = $pdo->prepare("UPDATE stock SET quantity = quantity + :amount WHERE branch_id = :branch_id AND product_id = :product_id");
    $updateStock->execute(['amount' => $amount, 'branch_id' => $userBranchId, 'product_id' => $productId]);
}



echo "Stock movement created successfully!";
header("Location: ../home.php");
exit;
?>
