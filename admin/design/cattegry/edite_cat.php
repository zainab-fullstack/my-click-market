<?php
$id = $_GET["id"];
$select = "SELECT * FROM cat WHERE id = '$id'";
$result = $conect->query($select);
$cat = $result->fetch_assoc();
?>

<div class="container my-5 d-flex justify-content-center">
  <div class="col-md-8 p-4 shadow rounded" style="background-color: #eef3faff;">
    <h3 class="text-center mb-4" style="color: #3c7fb0ff; font-weight: bold;">
      <i class="fa fa-edit"></i> Edit Category
    </h3>

    <form action="fun/cattegry/do_edite.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
      <input 
        value="<?= htmlspecialchars($cat["name"]) ?>" 
        type="text" 
        class="form-control text-center my-3" 
        placeholder="Category Name" 
        name="name" 
        required 
        style="border-radius: 10px; font-weight: 500;"
      >
        <div class="mb-4">
        <label>Current Images</label>
        <div class="product-images text-center">
            <?php
            $cat_id = $cat["id"];
            $select_img = "SELECT * FROM image WHERE cat_id = '$cat_id'";
            $result_img = $conect->query($select_img);
            foreach ($result_img as $img) {?>
<img src="img/<?= $img['img'] ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;" class="shadow">
            <?php
            }
            ?>
        </div>
    </div>
    <div class="mb-4">
        <label>Upload New Images (optional)</label>
        <input type="file" class="form-control" name="images[]" multiple>
    </div>

      <div class="text-center">
        <input 
          type="submit" 
          value="Update Category" 
          class="btn" 
          style="background-color: #5da0e7ff; color: white; padding: 10px 40px; font-weight: bold; border-radius: 20px;"
        >
      </div>
    </form>
  </div>
</div>
