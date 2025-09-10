<?php
include 'php/session.php';
include 'php/get_products.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Q-Nique | Withdraw Stock</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/water.css">
    <link rel="stylesheet" href="css/qnique.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

</head>

<body>
    <?php
    include 'php/header.php';
    ?>

    <h1>Withdraw Stock</h1>
    <form action="php/request_product.php" method="post">
        <fieldset>
            <legend>Product Information</legend>
            <label for="category">Category</label>
            <select id="categories" name="category" onchange="loadProducts(this.value)">
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['category_id'] ?>"><?= htmlspecialchars($category['category_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="products">Product</label>
            <select id="products" name="product">
                <option value="">-- Select Product --</option>
            </select>

            <label for="amount">Amount: </label>
            <input type="number" id="amount" name="amount" required>
        </fieldset>

        <fieldset>
            <legend>Branch</legend>
            <?php
            // ใช้ค่า branch_id ที่เก็บไว้ใน session
            $userBranchId = $_SESSION['branch_id'];
            // หาค่าของสาขาจากฐานข้อมูลที่ตรงกับ branch_id ใน session
            $branchQuery = $pdo->prepare("SELECT * FROM branches WHERE branch_id = :branch_id");
            $branchQuery->execute(['branch_id' => $userBranchId]);
            $branch = $branchQuery->fetch();
            ?>

            <?php if ($branch): // ตรวจสอบว่าพบสาขาใน session 
            ?>
                <label>
                    <input type="radio" name="branch" value="<?= $branch['branch_id'] ?>" checked>
                    <?= htmlspecialchars($branch['branch_name']) ?>
                </label>
            <?php else: ?>
                <p>No branch found in session.</p>
            <?php endif; ?>
        </fieldset>

        <br>

        <button type="submit">Submit</button>
    </form>

</body>
<script src="js/script.js"></script>

</html>