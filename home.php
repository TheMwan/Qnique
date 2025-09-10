<?php
include 'php/session.php';

$role = $_SESSION['role'] ?? '';
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/qnique.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <title>Q-Nique | Home</title>
</head>

<body>
  <?php
  include 'php/header.php';
  ?>

  <!-- Button Section -->
  <div class="fade-in-down">
      <?php if ($role == 'Admin' || $role == 'Manager'): ?>
        <fieldset>
        <legend>Management</legend>
        <div class="btn-container">
          <a href="stock-add.php"><button class="card-btn default">Add Stock</button></a>
        <?php endif; ?>

        <?php if ($role == 'Admin' || $role == 'Manager'): ?>
          <a href="product.php"><button class="card-btn default">Stock Management</button></a>
        <?php endif; ?>

        <?php if ($role == 'Admin' || $role == 'Manager'): ?>
          <a href="user_manage.php"><button class="card-btn default">User Management</button></a>
        <?php endif; ?>
      </div>
    </fieldset>

    <fieldset>
      <legend>Stock In-Branch Transfer</legend>
      <div class="fade-in-down">
        <div class="btn-container">
          <?php if ($role == 'Admin' || $role == 'Manager' || $role == 'User'): ?>
            <a href="withdraw.php"><button class="card-btn default">Withdraw Stock</button></a>
          <?php endif; ?>

          <?php if ($role == 'Admin' || $role == 'Manager' || $role == 'User'): ?>
            <a href="stock-requisition.php"><button class="card-btn default">Transfer</button></a>
          <?php endif; ?>

          <?php if ($role == 'Admin' || $role == 'Manager' || $role == 'User'): ?>
            <a href="stock-ib-transfer.php"><button class="card-btn default">Stock Inter-Branch Transfer</button></a>
          <?php endif; ?>

          <?php if ($role == 'Admin' || $role == 'Manager'): ?>
            <a href="stock-ib-receive.php"><button class="card-btn default">Receive Inter-Branch Transfer</button></a>
          <?php endif; ?>
        </div>
      </div>
    </fieldset>

    <?php if ($role == 'Manager'): ?>
      <fieldset>
        <legend>Stock Report</legend>
        <div class="fade-in-down">
          <div class="btn-container">
            <a href="stock-sum.php"><button class="card-btn default">Stock Summary Report</button></a>
          </div>
        </div>
      </fieldset>
    <?php endif; ?>

  </div>

</body>
<script src="js/script.js"></script>

</html>