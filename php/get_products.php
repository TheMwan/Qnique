<?php
include 'conn.php';

if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
    $category_id = intval($_GET['category_id']);

    $sql = "SELECT product_id, product_name FROM products WHERE category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $options = "<option value=''>-- Select Product --</option>";
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $options .= "<option value='" . $row['product_id'] . "'>" . htmlspecialchars($row['product_name']) . "</option>";
        }
    }

    echo $options;
}

// ดึงหมวดหมู่จากฐานข้อมูล
$categories = [];
$sql = "SELECT category_id, category_name FROM category";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// ดึงข้อมูลสาขา (Branches) จากฐานข้อมูล
$branches = [];
$sql = "SELECT branch_id, branch_name FROM branches";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $branches[] = $row;
    }
}


?>
