<?php
$id = $_GET["id"];
$select = "SELECT * FROM products WHERE id = '$id'";
$result = $conect->query($select);
$product = $result->fetch_assoc();
?>

<style>
    .form-section {
        background-color: #f5f5f5ff; /* رمادي فاتح جدًا */
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        max-width: 700px;
        margin: auto;
    }

    .form-section input,
    .form-section select,
    .form-section textarea {
        border-radius: 10px;
        border: 1px solid #ccc;
        padding: 12px 15px;
        font-size: 16px;
    }

    .form-section label {
        font-weight: bold;
        color: #1a39b1ff; /* رمادي غامق */
        margin-bottom: 6px;
        display: block;
    }

    .form-section .btn-submit {
        background-color: #3942beff; /* برتقالي */
        color: white;
        font-size: 18px;
        padding: 10px 30px;
        border: none;
        border-radius: 10px;
        margin-top: 20px;
        transition: 0.3s;
        width: 100%;
    }

    .form-section .btn-submit:hover {
        background-color:blue;
    }

    .product-images img {
        width: 100px;
        height: 100px;
        margin: 5px;
        border-radius: 8px;
        box-shadow: 0 1px 5px rgba(51, 46, 211, 0.15);
    }
</style>



<div class="form-section">
<form action="fun/products/do_edite.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">

    <div class="mb-4">
        <label>Product Name</label>
        <input value="<?= $product["name"] ?>" type="text" class="form-control" name="name" placeholder="Enter product name">
    </div>

    <div class="mb-4">
        <label>Price</label>
        <input value="<?= $product["price"] ?>" type="text" class="form-control" name="price" placeholder="Enter price">
    </div>

    <div class="mb-4">
        <label>Count</label>
        <input value="<?= $product["count"] ?>" type="text" class="form-control" name="count" placeholder="Enter quantity">
    </div>

    <div class="mb-4">
        <label>Current Images</label>
        <div class="product-images text-center">
            <?php
            $pro_id = $product["id"];
            $select_img = "SELECT * FROM image WHERE products_id = '$pro_id'";
            $result_img = $conect->query($select_img);
            foreach ($result_img as $img) {
                echo '<img src="img/' . $img['img'] . '">';
            }
            ?>
        </div>
    </div>

    <div class="mb-4">
        <label>Upload New Images (optional)</label>
        <input type="file" class="form-control" name="images[]" multiple>
    </div>

    <div class="mb-4">
        <label>Category</label>
        <select class="form-control" name="cat">
            <?php
            $select_cat = "SELECT * FROM cat";
            $result_cat = $conect->query($select_cat);
            foreach ($result_cat as $cat) {
                $selected = ($cat["id"] == $product["cat"]) ? "selected" : "";
                echo "<option value='{$cat["id"]}' $selected>{$cat["name"]}</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-4">
        <label>Brand</label>
        <select class="form-control" name="brand">
            <?php
            $select_brand = "SELECT * FROM brand";
            $result_brand = $conect->query($select_brand);
            foreach ($result_brand as $brand) {
                $selected = ($brand["id"] == $product["brand"]) ? "selected" : "";
                echo "<option value='{$brand["id"]}' $selected>{$brand["name"]}</option>";
            }
            ?>
        </select>
    </div>

    <div class="mb-4">
        <label>Description</label>
        <textarea name="des" class="form-control" rows="4"><?= $product["des"] ?></textarea>
    </div>

    <button type="submit" class="btn-submit">Update Product</button>
</form>
</div>
