<?php
$name = $_SESSION['user_name'] ?? 'Guest';
$role = $_SESSION['user_role'] ?? 'guest';
?>
<nav class="app-header navbar navbar-expand bg-body shadow-sm">
<div class="container-fluid">
<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link" data-lte-toggle="sidebar" href="#"><i class="bi bi-list"></i></a>
</li>
<li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Dashboard</a></li>
</ul>


<ul class="navbar-nav ms-auto">
<li class="nav-item dropdown user-menu">
<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
<img src="../assets/img/nanaonan.jpg" class="user-image rounded-circle" />
<span class="d-none d-md-inline"><?php echo $role ?></span>
</a>
<ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
<li class="user-header text-bg-primary text-center">
<img src="../assets/img/nanaonan.jpg" class="rounded-circle mb-2" />
<p><?php echo $name ?></p>
</li>
<li class="user-footer">
<a href="../index.php" class="btn btn-default">Home</a>
<a href="../logout.php" class="btn btn-default float-end">Logout</a>
</li>
</ul>
</li>
</ul>
</div>
</nav>