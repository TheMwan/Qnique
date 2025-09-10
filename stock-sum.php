<?php
include 'php/session.php';
include 'php/get_products.php';
include 'php/search.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Summary Report</title>
    <link rel="stylesheet" href="css/stock-movement-report.css">
    <link rel="stylesheet" href="css/qnique.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>
    <div class="fade-in">
        <?php include 'php/header.php'; ?>
        <div class="fade-in-down">
            <div class="report-container">
                <!-- Header Section -->
                <div class="report-header">
                    <h2><i class="icon-report"></i> Stock Summary Report</h2>
                </div>

                <div class="page-container">

                    <!-- ฟอร์มค้นหาสินค้า -->
                    <form method="GET" class="row g-3 mb-4" id="filterForm">
                        <div class="col-md-4">
                            <label for="branch" class="form-label">Branch</label>
                            <select name="branch" id="branch" class="form-select" onchange="document.getElementById('filterForm').submit();">
                                <option value="">-- Select Branch --</option>
                                <?php
                                $branchSql = "SELECT branch_id, branch_name FROM branches";
                                $branchResult = $conn->query($branchSql);
                                while ($branch = $branchResult->fetch_assoc()) {
                                    $selected = ($branchFilter == $branch['branch_id']) ? 'selected' : '';
                                    echo "<option value='{$branch['branch_id']}' $selected>{$branch['branch_name']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="name" class="form-label">Product Name</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($nameFilter) ?>" oninput="document.getElementById('filterForm').submit();">
                        </div>

                        <div class="col-md-4">
                            <label for="category" class="form-label">Category</label>
                            <select name="category" id="category" class="form-select" onchange="document.getElementById('filterForm').submit();">
                                <option value="">-- Select Category --</option>
                                <?php
                                $categorySql = "SELECT category_id, category_name FROM category";
                                $categoryResult = $conn->query($categorySql);
                                while ($category = $categoryResult->fetch_assoc()) {
                                    $selected = ($categoryFilter == $category['category_id']) ? 'selected' : '';
                                    echo "<option value='{$category['category_id']}' $selected>{$category['category_name']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-12 text-center">
                        </div>
                    </form>

                    <!-- ตารางแสดงผลการค้นหาสินค้า -->
                    <table border="1">
                        <thead>
                            <tr>
                                <th>Product Code</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Unit</th>
                                <th>Size</th>
                                <th>Quantity</th>
                                <th>Branch</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['product_id']) ?></td>
                                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                                        <td><?= htmlspecialchars($row['category_name']) ?></td>
                                        <td><?= htmlspecialchars($row['unit']) ?></td>
                                        <td><?= htmlspecialchars($row['size']) ?></td>
                                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                                        <td><?= htmlspecialchars($row['branch_name']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">No results found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>