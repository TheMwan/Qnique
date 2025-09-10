<?php
include 'php/conn.php'; // เชื่อมต่อฐานข้อมูล

// รับข้อมูล filter จากฟอร์ม
$branchFilter = $_GET['branch'] ?? '';
$nameFilter = $_GET['name'] ?? '';
$categoryFilter = $_GET['category'] ?? '';

if ($branchFilter == 'main') {
    $sql = "SELECT m.main_id AS product_id, p.product_name, 'Main Stock' AS branch_name, p.unit, p.size, m.total_quantity AS quantity, c.category_name
            FROM mainStock m
            JOIN products p ON m.product_id = p.product_id
            JOIN category c ON p.category_id = c.category_id";
    
    $stmt = $conn->prepare($sql); // ไม่มีพารามิเตอร์เพิ่มเติม
} else {
    $sql = "SELECT p.product_id, p.product_name, c.category_name, p.unit, p.size, s.quantity, b.branch_name
            FROM products p
            JOIN stock s ON p.product_id = s.product_id
            JOIN branches b ON s.branch_id = b.branch_id
            JOIN category c ON p.category_id = c.category_id
            WHERE 1=1";

    // เพิ่มเงื่อนไขการกรอง
    if ($branchFilter) {
        $sql .= " AND b.branch_id = ?";
    }
    if ($nameFilter) {
        $sql .= " AND p.product_name LIKE ?";
    }
    if ($categoryFilter) {
        $sql .= " AND c.category_id = ?";
    }
    $sql .= " ORDER BY b.branch_id ASC";

    // เตรียม statement
    $stmt = $conn->prepare($sql);

    // กำหนดพารามิเตอร์ให้กับ bind_param
    $params = [];
    $types = '';

    if ($branchFilter) {
        $params[] = $branchFilter;
        $types .= 's'; // ประเภทของข้อมูลที่เป็น string
    }
    if ($nameFilter) {
        $params[] = "%$nameFilter%";
        $types .= 's'; // ประเภทของข้อมูลที่เป็น string
    }
    if ($categoryFilter) {
        $params[] = $categoryFilter;
        $types .= 's'; // ประเภทของข้อมูลที่เป็น string
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
}

// Execute statement
$stmt->execute();
$result = $stmt->get_result();
?>
