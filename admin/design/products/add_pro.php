<?php
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
} else {
    $errors = [];
}
unset($_SESSION['errors']);
?>

<style>
    /* Custom neutral-orange button */
    .btn-pink {
        background-color: blue; /* برتقالي */
        color: white;
        border: none;
    }
    .btn-pink:hover {
        background-color: #6f91d3ff; /* برتقالي أغمق */
    }

    /* Neutral text inside form */
    .form-control,
    .form-control::placeholder,
    select.form-control,
    textarea.form-control {
        color: #1047efff; /* أخضر داكن */
    }

    .form-label {
        color: #1b36ceff;
    }

    /* Error message color (زي ما هو ثابت Bootstrap) */
    .text-danger {
        color: #dc3545 !important;
    }
</style>


<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center mb-4" style="color:blue">Add New Product</h2>
        <form action="fun/products/do_add_pro.php" method="POST" enctype="multipart/form-data">

            <!-- Product Name -->
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" class="form-control text-center" placeholder="Enter product name" name="name" />
                <?php if (isset($errors['name'])) {
                    echo "<div class='text-danger mt-1'>" . $errors['name'] . "</div>";
                } ?>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="text" class="form-control text-center" placeholder="Enter price" name="price">
                <?php if (isset($errors['price'])) {
                    echo "<div class='text-danger mt-1'>" . $errors['price'] . "</div>";
                } ?>
            </div>

            <!-- Count -->
            <div class="mb-3">
                <label class="form-label">Count</label>
                <input type="text" class="form-control text-center" placeholder="Enter count" name="count">
                <?php if (isset($errors['count'])) {
                    echo "<div class='text-danger mt-1'>" . $errors['count'] . "</div>";
                } ?>
            </div>

            <!-- Images -->
            <div class="mb-3">
                <label class="form-label">Product Images</label>
                <input type="file" class="form-control text-center" name="images[]" multiple>
                <?php if (isset($errors['img'])) {
                    echo "<div class='text-danger mt-1'>" . $errors['img'] . "</div>";
                } ?>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select class="form-control text-center" name="cat" style="height: 50px;">
                    <option value="">-- Select category --</option>
                    <?php
                    $select_cat = "SELECT * FROM cat";
                    $result_cat = $conect->query($select_cat);
                    foreach ($result_cat as $cat) {
                        echo "<option value='{$cat["id"]}'>{$cat["name"]}</option>";
                    }
                    ?>
                </select>
                <?php if (isset($errors['cat'])) {
                    echo "<div class='text-danger mt-1'>" . $errors['cat'] . "</div>";
                } ?>
            </div>

            <!-- Brand -->
            <div class="mb-3">
                <label class="form-label">Brand</label>
                <select class="form-control text-center" name="brand" style="height: 50px;">
                    <option value="">-- Select brand --</option>
                    <?php
                    $select_brand = "SELECT * FROM brand";
                    $result_brand = $conect->query($select_brand);
                    foreach ($result_brand as $brand) {
                        echo "<option value='{$brand["id"]}'>{$brand["name"]}</option>";
                    }
                    ?>
                </select>
                <?php if (isset($errors['brand'])) {
                    echo "<div class='text-danger mt-1'>" . $errors['brand'] . "</div>";
                } ?>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="des" rows="4" class="form-control text-center" placeholder="Enter product description"></textarea>
                <?php if (isset($errors['des'])) {
                    echo "<div class='text-danger mt-1'>" . $errors['des'] . "</div>";
                } ?>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit" class="btn btn-pink btn-lg px-5">Add Product</button>
            </div>

        </form>
    </div>
</div>
