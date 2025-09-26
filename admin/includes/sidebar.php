<?php
ob_start();
$x = isset($x) ? $x : "";
?>

<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
    <div class="divider"></div>
    <ul class="nav menu">
        <li class="<?= ($x === "dashboard" ? "active" : "") ?>">
            <a href="dashboard.php"><em class="fa fa-dashboard"></em> Dashboard</a>
        </li>
        <li class="<?= ($x === "products" ? "active" : "") ?>">
            <a href="products.php"><em class="fa fa-cubes"></em> Products</a>
        </li>
        <li class="<?= ($x === "category" ? "active" : "") ?>"> <!-- صححت "cattegry" لـ "category" -->
            <a href="cattegry.php"><em class="fa fa-tags"></em> Categories</a>
        </li>
        <li class="<?= ($x === "brand" ? "active" : "") ?>">
            <a href="brand.php"><em class="fa fa-star"></em> Brands</a>
        </li>
        <li class="<?= ($x === "users" ? "active" : "") ?>">
            <a href="users.php"><em class="fa fa-users"></em> Users</a>
        </li>
        <li>
            <a href="logout.php"><em class="fa fa-power-off"></em> Logout</a>
        </li>
    </ul>
</div>

<?php
return ob_get_clean();
?>