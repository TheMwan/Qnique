<?php
include 'conn.php';
include 'session.php';

$userBranchId = $_SESSION['branch_id']; // กำหนดค่าจาก session
  
$productId = $_POST['product'];
$amount = $_POST['amount'];
$targetBranchId = $_POST['branch'];

// ตรวจสอบจำนวนใน stock ของสาขาผู้ใช้
$checkStock = $pdo->prepare("SELECT quantity FROM stock WHERE branch_id = :branch_id AND product_id = :product_id");
$checkStock->execute(['branch_id' => $userBranchId, 'product_id' => $productId]);
$stock = $checkStock->fetch();

if (!$stock || $stock['quantity'] < $amount) {
    die("Insufficient stock quantity!");
}

// อัปเดต stock ของสาขาผู้ใช้ (ลดจำนวนสินค้า)
$updateStock = $pdo->prepare("UPDATE stock SET quantity = quantity - :amount WHERE branch_id = :branch_id AND product_id = :product_id");
$updateStock->execute(['amount' => $amount, 'branch_id' => $userBranchId, 'product_id' => $productId]);

// ตรวจสอบว่ามีสินค้าในสาขาเป้าหมายหรือไม่
$checkTargetStock = $pdo->prepare("SELECT quantity FROM stock WHERE branch_id = :branch_id AND product_id = :product_id");
$checkTargetStock->execute(['branch_id' => $targetBranchId, 'product_id' => $productId]);
$targetStock = $checkTargetStock->fetch();

if (!$targetStock) {
    // ถ้าไม่มีสินค้าในสาขาเป้าหมาย ให้เพิ่มสินค้าใหม่
    $insertTargetStock = $pdo->prepare("INSERT INTO stock (branch_id, product_id, quantity) VALUES (:branch_id, :product_id, :quantity)");
    $insertTargetStock->execute(['branch_id' => $targetBranchId, 'product_id' => $productId, 'quantity' => $amount]);
} else {
    // ถ้ามีสินค้าในสาขาเป้าหมาย ให้เพิ่มจำนวนสินค้า
    $updateTargetStock = $pdo->prepare("UPDATE stock SET quantity = quantity + :amount WHERE branch_id = :branch_id AND product_id = :product_id");
    $updateTargetStock->execute(['amount' => $amount, 'branch_id' => $targetBranchId, 'product_id' => $productId]);
}

// สร้างรายการใน stockmovements
$insertMovement = $pdo->prepare("
    INSERT INTO stockmovements (stock_id, movement_date, quantity, movement_type)
    VALUES (
        (SELECT stock_id FROM stock WHERE branch_id = :branch_id AND product_id = :product_id LIMIT 1),
        NOW(),
        :amount,
        'pending'
    )
");
$insertMovement->execute(['branch_id' => $targetBranchId, 'product_id' => $productId, 'amount' => $amount]);

echo "Stock movement created successfully!";
header("Location: ../home.php");
exit;
?>
