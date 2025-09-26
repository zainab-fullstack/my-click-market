<style>
  .table-hover tbody tr:hover {
    background-color: #edeef0ff !important; /* soft pink */
  }
</style>

<div class="container my-5">
  <h2 class="text-center mb-4 text-pink" style="font-weight: bold;">
    <i class="fa fa-tags me-2"></i> Brands
  </h2>

  <table class="table table-hover border text-center" style="background-color: #f1f4f5ff; border-radius: 10px;">
    <thead class="table-light" style="background-color: #f9fbfcff; color: #56a3d2ff;">
      <tr style="font-weight: bold;">
        <th class="text-center px-4 py-3">ID</th>
        <th class="text-center px-4 py-3">Name</th>
        <th class="text-center px-4 py-3">Control</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $select = "SELECT * FROM brand";
      $result = $conect->query($select);
      foreach ($result as $brand) {
      ?>
        <tr>
          <td class="text-center align-middle px-4 py-3"><?= $brand["id"] ?></td>
          <td class="text-center align-middle px-4 py-3"><?= $brand["name"] ?></td>
          <td class="text-center align-middle px-4 py-3">
            <a href="?action=edite&id=<?= $brand['id'] ?>" class="btn btn-warning me-2">
              <i class="fa fa-edit"></i> Edit
            </a>
            <a href="fun/brand/delete.php?id=<?= $brand['id'] ?>" class="btn btn-danger">
              <i class="fa fa-trash"></i> Delete
            </a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <div class="text-center mt-4">
    <a href="?action=add" class="btn btn-primary px-4 py-2">
      <i class="fa fa-plus"></i> Add Brand
    </a>
  </div>
</div>
