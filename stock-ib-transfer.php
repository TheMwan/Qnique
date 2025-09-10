<?php
include 'php/session.php';
include 'php/get_products.php';

$branch_id = $_SESSION['branch_id'];
// ดึงชื่อสาขาของผู้ใช้จากฐานข้อมูล
$query = $pdo->prepare("SELECT branch_name FROM branches WHERE branch_id = :branch_id");
$query->execute(['branch_id' => $branch_id]);
$userBranch = $query->fetch();

$branch_name = $userBranch ? $userBranch['branch_name'] : 'Unknown Branch'; // ตรวจสอบว่ามีผลลัพธ์หรือไม่
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/qnique.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Inter-Branch Transfer</title>
    <link rel="stylesheet" href="css/pagestyle.css">
</head>

<body>
    <?php include 'php/header.php'; ?>
    <div class="fade-in-down">
        <div class="page-container">
            <h1>Stock Inter-Branch Transfer</h1>
            <form method="POST" action="">
                <div class="filter-section">
                    <label>From Branch:</label>
                    <input type="text" name="from_branch_name" value="<?= htmlspecialchars($branch_name) ?>" readonly>
                    <input type="hidden" name="from_branch" value="<?= $branch_id ?>">

                    <label>To Branch:</label>
                    <select name="to_branch">
                        <?php foreach ($branches as $branch): ?>
                            <?php if ($branch['branch_id'] != $branch_id): // ตรวจสอบว่า branch_id ไม่ตรงกับ branch_id ของผู้ใช้ 
                            ?>
                                <option value="<?= $branch['branch_id'] ?>"><?= htmlspecialchars($branch['branch_name']) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>


                    <button class="btn-tf" type="submit" onclick="showProducts()">Transfer</button>
                </div>
            </form>
            <?php
            // ตั้งค่าเริ่มต้นให้กับ $to_branch เป็น 1
            $to_branch = 1;

            // เช็คว่าใช่หรือไม่มีการส่งค่าจากฟอร์ม
            if (isset($_POST['to_branch'])) {
                $to_branch = $_POST['to_branch'];  // รับค่าปลายทางจากฟอร์ม
            }

            if ($to_branch) {
                $query = $pdo->prepare("
        SELECT 
            p.product_name, 
            s.quantity, 
            sm.movement_type
        FROM stockmovements sm
        JOIN stock s ON sm.stock_id = s.stock_id
        JOIN products p ON s.product_id = p.product_id
        WHERE s.branch_id = :to_branch
    ");
                $query->execute(['to_branch' => $to_branch]);
                $transfers = $query->fetchAll(PDO::FETCH_ASSOC); // ดึงข้อมูลทั้งหมดในรูปแบบ associative array
            }
            ?>

            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Transfer Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($transfers) > 0): ?>
                        <?php foreach ($transfers as $transfer): ?>
                            <tr>
                                <td><?= htmlspecialchars($transfer['product_name']) ?></td>
                                <td><?= htmlspecialchars($transfer['quantity']) ?></td>
                                <td><?= htmlspecialchars($transfer['movement_type']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">No transfers found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- JavaScript for opening and closing the sidebar -->
    <script>
        function openNav() {
            document.getElementById("mySidenav").style.width = "250px";
            document.getElementById("main").style.marginLeft = "250px";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
            document.getElementById("main").style.marginLeft = "0";
        }
    </script>
</body>

</html>