<?php
include 'php/conn.php';
include 'php/session.php';

$fromBranchId = $_POST['from_branch_id'];  // สาขาที่ผู้ใช้สังกัด
$toBranchId = $_POST['to_branch_id'];  // สาขาที่เลือกในการโอน
$products = $_POST['quantity'];  // จำนวนสินค้าที่โอน

// โอนสินค้าทีละตัว
foreach ($products as $productId => $quantity) {
    // ตรวจสอบจำนวนสินค้าก่อนโอน
    $checkStock = $pdo->prepare(query: "SELECT quantity FROM stock WHERE branch_id = :branch_id AND product_id = :product_id");
    $checkStock->execute(['branch_id' => $fromBranchId, 'product_id' => $productId]);
    $stock = $checkStock->fetch();

    if (!$stock || $stock['quantity'] < $quantity) {
        die("Insufficient stock for product ID: $productId");
    }

    // ลดจำนวนสินค้าจากสาขาผู้ใช้
    $updateStockFrom = $pdo->prepare("UPDATE stock SET quantity = quantity - :quantity WHERE branch_id = :branch_id AND product_id = :product_id");
    $updateStockFrom->execute(['quantity' => $quantity, 'branch_id' => $fromBranchId, 'product_id' => $productId]);

    // เพิ่มจำนวนสินค้าที่สาขาเป้าหมาย
    $updateStockTo = $pdo->prepare("UPDATE stock SET quantity = quantity + :quantity WHERE branch_id = :branch_id AND product_id = :product_id");
    $updateStockTo->execute(['quantity' => $quantity, 'branch_id' => $toBranchId, 'product_id' => $productId]);

    // บันทึกการเคลื่อนไหวของสต็อก
    $insertMovement = $pdo->prepare("INSERT INTO stockmovements (product_id, from_branch_id, to_branch_id, quantity, movement_date) VALUES (:product_id, :from_branch_id, :to_branch_id, :quantity, NOW())");
    $insertMovement->execute(['product_id' => $productId, 'from_branch_id' => $fromBranchId, 'to_branch_id' => $toBranchId, 'quantity' => $quantity]);

    
    echo "Transfer completed for product ID: $productId<br>";
}

header("Location: home.php");
exit();
?>
