<?php
include 'php/search.php';
include 'php/session.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/qnique.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #E4E0E1;
            color: #493628;
        }

        .table th,
        .table td {
            color: black;
        }

        .btn-edit {
            background-color: #493628;
            color: white;
        }

        .btn-delete {
            background-color: black;
            color: white;
        }

        .btn-edit:hover,
        .btn-delete:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <?php
    include 'php/header.php';
    ?>
    <div class="container mt-5">
        <h1 class="text-center">Product List</h1>

        <!-- ฟอร์มกรองข้อมูล -->
        <form method="GET" class="row g-3 mb-4" id="filterForm">
            <div class="col-md-4">
                <label for="branch" class="form-label">Branch</label>
                <select name="branch" id="branch" class="form-select" onchange="document.getElementById('filterForm').submit();">
                    <option value="">-- Select Branch --</option>
                    <option value="main" <?= $branchFilter == 'main' ? 'selected' : '' ?>>Main Stock</option>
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


        <!-- ตารางแสดงข้อมูล -->
        <table class="table table-bordered table-striped" id="productTable">
            <thead class="table-light">
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th>Size</th>
                    <th>Quantity</th>
                    <th>Branch</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['product_id']) ?></td>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['category_name']) ?></td>
                        <td><?= htmlspecialchars($row['unit']) ?></td>
                        <td><?= htmlspecialchars($row['size']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td><?= htmlspecialchars($row['branch_name']) ?></td>
                        <td>
                            <!-- ปุ่ม Edit -->
                            <a href="#" class="btn btn-sm btn-edit" onclick="showEditPopup(<?= $row['product_id'] ?>, '<?= htmlspecialchars($row['product_name']) ?>', '<?= htmlspecialchars($row['category_name']) ?>', '<?= htmlspecialchars($row['unit']) ?>', '<?= htmlspecialchars($row['size']) ?>', <?= htmlspecialchars($row['quantity']) ?>, '<?= htmlspecialchars($row['branch_name']) ?>')">Edit</a>

                            <!-- Popup Modal -->
                            <div id="editModal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:#fff; border:1px solid #ccc; padding:20px; z-index:1000;">
                                <h2>Edit Product</h2>
                                <form id="editForm" method="POST" action="php/update_product.php">
                                    <div class="modal-body">
                                        <input type="hidden" name="product_id" id="edit_product_id">
                                        <div class="mb-3">
                                            <label for="edit_product_name">Product Name:</label>
                                            <input type="text" name="product_name" id="edit_product_name" required><br>
                                        </div>

                                        <div class="mb-3">
                                            <label for="edit_category_name">Category Name:</label>
                                            <input type="text" name="category_name" id="edit_category_name" required><br>
                                        </div>

                                        <div class="mb-3">
                                            <label for="edit_unit">Unit:</label>
                                            <input type="text" name="unit" id="edit_unit" required><br>
                                        </div>

                                        <div class="mb-3">
                                            <label for="edit_size">Size:</label>
                                            <input type="text" name="size" id="edit_size" required><br>
                                        </div>

                                        <div class="mb-3">
                                            <label for="edit_quantity">Quantity:</label>
                                            <input type="number" name="quantity" id="edit_quantity" required><br>
                                        </div>

                                        <div class="mb-3"  style="display: none;">
                                            <label for="edit_branch_name">Branch Name:</label>
                                            <input type="text" name="branch_name" id="edit_branch_name" required><br>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-secondary" onclick="hideEditPopup()">Cancel</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Overlay -->
                            <div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999;" onclick="hideEditPopup()"></div>
                            <a href="php/delete_product.php?id=<?= $row['product_id'] ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="js/script.js"></script>
</body>

</html>