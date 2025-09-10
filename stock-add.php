<?php
include 'php/session.php';
include 'php/get_products.php';

// ดึงข้อมูลสินค้าและจำนวนสินค้าจาก mainStock
$sql = "SELECT m.main_id, p.product_name, p.size, p.unit, m.total_quantity 
        FROM mainStock m
        JOIN products p ON m.product_id = p.product_id";
$result = $conn->query($sql);

if (!$result) {
    die("Error fetching data: " . $conn->error);
}

?>


<!DOCTYPE html>
<html>

<head>
    <title>Q-Nique | Add Stock</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/water.css">
    <link rel="stylesheet" href="css/qnique.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>
    <?php include 'php/header.php'; ?>

    <h1>Add Stock</h1>
    <form action="php/process-stock-add.php" method="post">
    <fieldset>
            <legend>Select Product</legend>
            <label for="product">Product</label>
            <select id="product" name="product_id" required>
                <option value="">-- Select Product --</option>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <option value="<?php echo htmlspecialchars($row['main_id']); ?>">
                        <?php echo htmlspecialchars($row['product_name'] . " (" . $row['size'] . " - " . $row['unit'] . ") | Current: " . $row['total_quantity']); ?>
                    </option>
                <?php } ?>
            </select>
        </fieldset>
        <fieldset>
            <legend>Update Quantity</legend>
            <label for="new_quantity">New Quantity</label>
            <input type="number" id="new_quantity" name="new_quantity" min="0" required>
        </fieldset>
        <br>
        <button type="submit">Update Stock</button>
    </form>
    <script src="js/script.js"></script>
</body>

</html>