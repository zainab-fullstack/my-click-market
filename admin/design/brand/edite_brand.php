<?php
$id = $_GET["id"];
$select = "SELECT * FROM brand WHERE id = '$id'";
$result = $conect->query($select);
$brand = $result->fetch_assoc();
?>

<div class="container my-5" style="max-width: 600px;">
  <h2 class="text-center mb-4 text-pink" style="font-weight: bold;">
    <i class="fa fa-edit me-2"></i> Edit Brand
  </h2>

  <form action="fun/brand/do_edite.php?id=<?= $id ?>" method="POST" class="p-4 border rounded" style="background-color: #fff;">
    <div class="form-group mb-4">
      <input 
        value="<?= htmlspecialchars($brand["name"]) ?>" 
        type="text" 
        class="form-control text-center py-3" 
        placeholder="Enter brand name" 
        name="name" 
        required>
    </div>

    <div class="text-center">
      <input 
        type="submit" 
        value="Edit Brand" 
        class="btn btn-primary px-4 py-2" 
        style="font-weight: bold;">
    </div>
  </form>
</div>
