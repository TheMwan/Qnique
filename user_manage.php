<?php
include 'php/conn.php';
include 'php/session.php';

$currentUserID = $_SESSION['username'];

// ดึงข้อมูลผู้ใช้ทั้งหมดจากฐานข้อมูล ยกเว้นผู้ใช้ที่เข้าสู่ระบบ
$sql = "SELECT u.UserID, u.Username, u.Role, b.branch_name 
        FROM users u 
        LEFT JOIN branches b ON u.branch_id = b.branch_id
        WHERE u.UserID != '$currentUserID'"; // เพิ่มเงื่อนไขการกรอง

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/qnique.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <h2>User Management</h2>
    <table class="table table-striped">
        <thead>
        <tr>
            <th>UserID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Branch</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['UserID']) ?></td>
                <td><?= htmlspecialchars($row['Username']) ?></td>
                <td>
                    <select class="form-select role-dropdown" data-userid="<?= $row['UserID'] ?>">
                        <option <?= $row['Role'] == 'Admin' ? 'selected' : '' ?>>Admin</option>
                        <option <?= $row['Role'] == 'User' ? 'selected' : '' ?>>User</option>
                        <option <?= $row['Role'] == 'Manager' ? 'selected' : '' ?>>Manager</option>
                    </select>
                </td>
                <td>
                    <select class="form-select branch-dropdown" data-userid="<?= $row['UserID'] ?>">
                        <option value="0">No Branch</option>
                        <?php
                        $branchResult = $conn->query("SELECT * FROM branches");
                        while ($branch = $branchResult->fetch_assoc()) {
                            $selected = ($branch['branch_name'] == $row['branch_name']) ? 'selected' : '';
                            echo "<option value='{$branch['branch_id']}' $selected>{$branch['branch_name']}</option>";
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <button class="btn btn-danger btn-sm delete-user" data-userid="<?= $row['UserID'] ?>">Delete</button>
                    <button class="btn btn-primary btn-sm save-user" data-userid="<?= $row['UserID'] ?>">Save</button>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.branch-dropdown').forEach(dropdown => {
    const userID = dropdown.getAttribute('data-userid');
    const role = document.querySelector(`.role-dropdown[data-userid="${userID}"]`).value;

    if (role === 'Manager') {
        // ปิดการใช้งาน dropdown สำหรับ Manager
        dropdown.disabled = true;
    }
});

    document.querySelectorAll('.role-dropdown').forEach(dropdown => {
    const userID = dropdown.getAttribute('data-userid');
    const role = dropdown.value;

    if (role === 'Manager') {
        // ปิดการใช้งาน dropdown สำหรับ Manager
        dropdown.disabled = true;
    }
});
    document.querySelectorAll('.role-dropdown').forEach(dropdown => {
    const userID = dropdown.getAttribute('data-userid');
    const role = dropdown.value;

    if (role === 'Manager') {
        const row = dropdown.closest('tr');
        row.querySelector('.delete-user').style.display = 'none';
        row.querySelector('.save-user').style.display = 'none';
        }
    });

    // ลบผู้ใช้
    document.querySelectorAll('.delete-user').forEach(button => {
        button.addEventListener('click', () => {
            const userID = button.getAttribute('data-userid');
            if (confirm('Are you sure you want to delete this user?')) {
                fetch('php/delete_user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${userID}`
                }).then(response => response.text())
                  .then(data => {
                      alert(data);
                      window.location.reload();
                  });
            }
        });
    });

    // อัพเดต Role และ Branch
    document.querySelectorAll('.save-user').forEach(button => {
        button.addEventListener('click', () => {
            const userID = button.getAttribute('data-userid');
            const role = document.querySelector(`.role-dropdown[data-userid="${userID}"]`).value;
            const branch = document.querySelector(`.branch-dropdown[data-userid="${userID}"]`).value;

            fetch('php/update_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${userID}&role=${role}&branch=${branch}`
            }).then(response => response.text())
              .then(data => {
                  alert(data);
                  window.location.reload();
              });
        });
    });
</script>
<script src="js/script.js"></script>
</body>
</html>
