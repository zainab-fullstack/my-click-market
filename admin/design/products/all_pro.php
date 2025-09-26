<?php
ob_start();
include("fun/conect.php"); // Ensure this file defines $connect

// Handle multiple delete
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_selected"])) {
    if (!empty($_POST["select_id"]) && is_array($_POST["select_id"])) {
        // Sanitize IDs
        $ids = array_map('intval', $_POST["select_id"]);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        // Delete products using prepared statement
        $delete_selected = $conect->prepare("DELETE FROM products WHERE id IN ($placeholders)");
        $delete_selected->bind_param(str_repeat('i', count($ids)), ...$ids);
        $delete_selected->execute();

        // Delete associated images
        $delete_img = $conect->prepare("DELETE FROM image WHERE products_id IN ($placeholders)");
        $delete_img->bind_param(str_repeat('i', count($ids)), ...$ids);
        $delete_img->execute();

        header("Location: all_pro.php");
        ob_end_flush();
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
<style>
    .content {
        padding: 20px;
    }
    .content h2 {
        margin-bottom: 20px;
        color: #dff1efff;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 12px;
        text-align: center;
        border: 1px solid #ddd;
    }
    th {
        background-color: #cfd1dbff; /* تركواز فاتح */
        color: #1938e4ff; /* أخضر داكن */
    }
    .btn-danger {
        background-color: red; /* برتقالي فاتح */
        color: white;
        border: none;
        padding: 8px 16px;
        cursor: pointer;
        border-radius: 4px;
    }
    .btn-danger:hover {
        background-color: #1332b0ff; /* برتقالي غامق */
    }
    .btn-delete {
        background-color: #9c9faaff; /* أخضر تركواز */
        border: none;
        padding: 6px 10px;
        border-radius: 4px;
        color: #fff;
        cursor: pointer;
    }
    .btn-delete:hover {
        background-color: #00897b;
    }
    .img-thumbnail {
        width: 60px;
        height: auto;
    }
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }
    .pagination a {
        color: #103dd2ff;
        padding: 8px 12px;
        margin: 0 5px;
        border: 1px solid #124bceff;
        border-radius: 4px;
        text-decoration: none;
    }
    .pagination a.active {
        background-color: #a8adb7ff;
        font-weight: bold;
    }
    .pagination a:hover {
        background-color: #8db4eeff;
    }
</style>

</head>
<body>
<div class="content">
    <form action="" method="post">
    <div class="text-center my-4">
        <a href="?action=add" class="btn btn-primary px-4 py-2">
        <i class="fa fa-plus"></i> Add product
        </a>
    </div>
        <table>
            <thead>
                <tr>
                    <th><input type="checkbox" id="select_all"></th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Count</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $limit = 3;
                $page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
                $offset = ($page - 1) * $limit;

                // Query to fetch products
                $select_all = $conect->prepare("SELECT * FROM products LIMIT ? OFFSET ?");
                $select_all->bind_param("ii", $limit, $offset);
                $select_all->execute();
                $res = $select_all->get_result();

                while ($row = $res->fetch_assoc()) {
                ?>
                    <tr>
                        <td><input type="checkbox" name="select_id[]" value="<?= htmlspecialchars($row['id']) ?>"></td>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td>
                        <?php
                            $id = $row['id'];
                            $get_img = "SELECT * FROM image WHERE products_id = '$id'";
                            $img_res = $conect->query($get_img);
                            if ($img_res->num_rows > 0) {
                                while ($img_row = $img_res->fetch_assoc()) {
                                    echo '<img src="img/' . $img_row['img'] . '" class="img-thumbnail">';
                                }
                            } else {
                                echo "No image available";
                            }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['price']) ?></td>
                    
                        <td>
                        <?php
                        $cat_id = $row['cat'];
                        $select_cat = "SELECT * FROM cat WHERE id = '$cat_id'";
                        $result_cat = $conect ->query($select_cat);
                        $cat=$result_cat -> fetch_assoc();
                        echo $cat['name'];
                        ?>
                        </td>
                        <td>
                        <?php
                        $brand_id = $row['brand'];
                        $select_brand = "SELECT * FROM brand WHERE id = '$brand_id'";
                        $result_brand = $conect ->query($select_brand);
                        $brand = $result_brand -> fetch_assoc();
                        echo $brand['name'];
                        ?>
                        </td>
                        <td><?= htmlspecialchars($row['count']) ?></td>
                        <td>
                                <a href="?action=edite&id=<?= $row['id'] ?>" class="btn btn-warning me-2">
                                <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="fun/products/delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">
                                <i class="fa fa-trash"></i> Delete
                                </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <br>
        <button type="submit" name="delete_selected" class="btn-danger">Delete Selected</button>
    </form>

    <div class="pagination">
        <?php
        $count_sql = $conect->query("SELECT COUNT(*) AS total FROM products");
        $total_rows = $count_sql->fetch_assoc()['total'];
        $total_pages = ceil($total_rows / $limit);

        for ($i = 1; $i <= $total_pages; $i++) {
            $active = ($i == $page) ? 'active' : '';
            echo "<a class='$active' href='?page=$i'>$i</a>";
        }
        ?>
    </div>
</div>

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    document.getElementById('select_all').addEventListener('click', function () {
        let checkboxes = document.querySelectorAll('input[name="select_id[]"]');
        for (let checkbox of checkboxes) {
            checkbox.checked = this.checked;
        }
    });
</script>
</body>
</html>
<?php ob_end_flush(); ?>