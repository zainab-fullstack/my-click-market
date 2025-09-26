<div class="container my-5 d-flex justify-content-center">
  <div class="col-md-8 p-4 shadow rounded" style="background-color: #eef3fbff;">
    <h3 class="text-center mb-4" style="color: #5e9ce4ff; font-weight: bold;">
      <i class="fa fa-folder-plus"></i> Add New Category
    </h3>

<form action="fun/cattegry/do_add.php" method="POST" enctype="multipart/form-data">
      <input type="text" class="form-control text-center my-3" name="name" placeholder="Category Name" required style="border-radius: 10px; font-weight: 500;">
              <!-- Images -->
            <div class="mb-3">
                <label class="form-label">Cat Images</label>
                <input type="file" class="form-control text-center" name="images[]" multiple>
                <?php if (isset($errors['img'])) {
                    echo "<div class='text-danger mt-1'>" . $errors['img'] . "</div>";
                } ?>
            </div>
      <div class="text-center">
        <input type="submit" value="Add Category" class="btn" style="background-color: #3d83c4ff; color: white; padding: 10px 40px; font-weight: bold; border-radius: 20px;">
      </div>

    </form>
  </div>
</div>
