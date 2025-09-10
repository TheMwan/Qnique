<div id="main">
    <div class="fade-in">
      <div class="header">
      <span class="open-btn" onclick="openNav()">&#9776;</span>
      <a href="home.php"><img src="img/logo.png" alt="Logo" class="logo"></a>
      <span class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></span>
      </div>
    </div>
  <!-- Sidebar -->
  <div id="mySidenav" class="sidenav">
  <?php if ($role == 'Admin' || $role == 'Manager'): ?>
    <a href="stock-add.php">Stock Add</a>
<?php endif; ?>

<?php if ($role == 'Admin' || $role == 'Manager'): ?>
    <a href="product.php">Stock Management</a>
<?php endif; ?>

<?php if ($role == 'Admin' || $role == 'Manager'): ?>
    <a href="user_manage.php">User Management</a>
<?php endif; ?>

<?php if ($role == 'Admin' || $role == 'Manager'): ?>
    <a href="withdraw.php">Withdraw Stock</a>
<?php endif; ?>

<?php if ($role == 'Admin' || $role == 'Manager' || $role == 'User'): ?>
    <a href="stock-requisition.php">Transfer</a>
<?php endif; ?>

<?php if ($role == 'Admin' || $role == 'Manager' || $role == 'User'): ?>
    <a href="stock-ib-transfer.php">Stock Inter-Branch Transfer</a>
<?php endif; ?>

<?php if ($role == 'Admin' || $role == 'Manager'): ?>
    <a href="stock-ib-receive.php">Receive Inter-Branch Transfer</a>
<?php endif; ?>

<?php if ($role == 'Manager'): ?>
    <a href="stock-sum.php">Stock Summary Report</a>
<?php endif; ?>

<a href="logout.php">Log out</a>
  </div>