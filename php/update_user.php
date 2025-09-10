<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'], $_POST['role'], $_POST['branch'])) {
    $userId = intval($_POST['id']);
    $role = $_POST['role'];
    $branchId = intval($_POST['branch']);

    $sql = "UPDATE users SET Role = ?, branch_id = ? WHERE UserID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sii', $role, $branchId, $userId);

    if ($stmt->execute()) {
        echo "User updated successfully.";
    } else {
        echo "Failed to update user.";
    }

    $stmt->close();
    $conn->close();
}
?>
