<style>
  .table-hover tbody tr:hover {
    background-color: #8eb1edff !important; 
  }
  .table img {
  max-width: 100px;
  max-height: 100px;
  object-fit: cover;
  border-radius: 8px;
}

</style>

<div class="container my-5 d-flex justify-content-center">
  <div class="col-md-10">
    <table class="table table-hover text-center shadow rounded table table-bordered"
            style="background-color: #f3f4f5ff; font-weight: 600;">
      <thead style="background-color: #f0f2f6ff; color: #539ff1ff;">
        <tr>
          <th style="text-align: center; vertical-align: middle;">ID</th>
          <th style="text-align: center; vertical-align: middle;">Name</th>
          <th style="text-align: center; vertical-align: middle;">Image</th>
          <th style="text-align: center; vertical-align: middle;">Control</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $select = "SELECT * FROM cat";
          $result = $conect->query($select);
          foreach ($result as $cat) {
        ?>
        <tr>
          <td style="vertical-align: middle;"><?= $cat["id"] ?></td>
          <td style="vertical-align: middle;"><?= $cat["name"] ?></td>
          <td>
              <?php
                $id = $cat['id'];
                $get_img = "SELECT * FROM image WHERE cat_id = '$id'";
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
          <td style="vertical-align: middle;">
            <a href="?action=edite&id=<?= $cat['id'] ?>" class="btn btn-warning btn-sm">
              <i class="fa fa-edit"></i> Edit
            </a>
            <a href="fun/cattegry/delete.php?id=<?= $cat["id"] ?>" class="btn btn-danger btn-sm">
              <i class="fa fa-trash"></i> Delete
            </a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>

    <!-- زرار إضافة -->
    <div class="text-center mt-4">
      <a href="?action=add">
        <button class="btn" style="background-color: #8bb8f4ff; color: white; padding: 10px 30px; border-radius: 20px;">
          <i class="fa fa-plus"></i> Add Category
        </button>
      </a>
    </div>
  </div>
</div>
