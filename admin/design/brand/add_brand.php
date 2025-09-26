<div class="container my-5" style="max-width: 600px;">
  <h2 class="text-center mb-4 text-pink" style="font-weight: bold;">
    <i class="fa fa-plus me-2"></i> Add Brand
  </h2>

  <form action="fun/brand/do_add.php" method="POST" class="p-4 border rounded" style="background-color: #fff;">
    <div class="form-group mb-4">
      <input 
        type="text" 
        class="form-control text-center py-3" 
        placeholder="Enter brand name" 
        name="name" 
        required>
    </div>

    <div class="text-center">
      <input 
        type="submit" 
        value="Add Brand" 
        class="btn btn-primary px-4 py-2" 
        style="font-weight: bold;">
    </div>
  </form>
</div>
