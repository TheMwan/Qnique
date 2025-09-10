<?php
include 'php/session.php';
include 'php/get_products.php';

$branch_id = $_SESSION['branch_id']; // สาขาที่ผู้ใช้สังกัด

// คำสั่ง SQL เพื่อดึงข้อมูลสินค้าในสาขาของผู้ใช้ ที่มี movement_type เป็น pending
$query = $pdo->prepare("
    SELECT 
        p.product_name, 
        s.quantity, 
        p.unit,
        sm.movement_type,
        sm.movement_id,
        s.stock_id
    FROM stock s
    JOIN products p ON s.product_id = p.product_id
    JOIN stockmovements sm ON s.stock_id = sm.stock_id
    WHERE s.branch_id = :branch_id 
      AND sm.movement_type = 'pending'
");
// Bind ค่าของ branch_id เข้าไปใน query
$query->bindParam(':branch_id', $branch_id, PDO::PARAM_INT);
$query->execute();
$stocks = $query->fetchAll(PDO::FETCH_ASSOC);

// จัดการเมื่อกดปุ่ม Complete หรือ Cancel
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $movement_id = $_POST['movement_id'];
    $stock_id = $_POST['stock_id'];
    $quantity = $_POST['quantity'];

    if ($action === 'complete') {
        // อัปเดต movement_type เป็น 'complete'
        $updateMovement = $pdo->prepare("UPDATE stockmovements SET movement_type = 'complete' WHERE movement_id = :movement_id");
        $updateMovement->execute(['movement_id' => $movement_id]);
    } elseif ($action === 'cancel') {
        // อัปเดต movement_type เป็น 'cancel'
        $updateMovement = $pdo->prepare("UPDATE stockmovements SET movement_type = 'cancel' WHERE movement_id = :movement_id");
        $updateMovement->execute(['movement_id' => $movement_id]);
    }

    // รีเฟรชหน้าเพื่ออัปเดตข้อมูล
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/qnique.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receive Inter-Branch Transfer</title>
    <link rel="stylesheet" href="css/pagestyle.css">
</head>

<body>
    <!-- Main header with logo, open button, and user name -->
    <?php include 'php/header.php'; ?>
    <div class="fade-in-down">
    <div class="page-container">
        <h1>Receive Inter-Branch Transfer</h1>
        <table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Transfer Quantity</th>
            <th>Unit</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($stocks) > 0): ?>
            <?php foreach ($stocks as $transfer): ?>
                <tr>
                    <td><?= htmlspecialchars($transfer['product_name']) ?></td>
                    <td><?= htmlspecialchars($transfer['quantity']) ?></td>
                    <td><?= htmlspecialchars($transfer['unit']) ?></td>
                    <td><?= htmlspecialchars($transfer['movement_type']) ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="movement_id" value="<?= $transfer['movement_id'] ?>">
                            <input type="hidden" name="stock_id" value="<?= $transfer['stock_id'] ?>">
                            <input type="hidden" name="quantity" value="<?= $transfer['quantity'] ?>">
                            <button type="submit" name="action" value="complete">Complete</button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="movement_id" value="<?= $transfer['movement_id'] ?>">
                            <button type="submit" name="action" value="cancel">Cancel</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No pending transfers found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

    </div>
</div>
    <!-- JavaScript for opening and closing the sidebar -->
    <script src="js/script.js"></script>
</body>

</html>