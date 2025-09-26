<div class="container my-5" style="max-width: 700px;">
  <h2 class="text-center mb-4 text-pink" style="font-weight: bold;">
    <i class="fa fa-user-plus me-2"></i> Add New User
  </h2>

  <form action="fun/users/do_add.php" method="POST" class="p-4 border rounded bg-white">
    <div class="form-group mb-3">
      <input type="text" class="form-control text-center py-3" placeholder="Username" name="username" required>
    </div>

    <div class="form-group mb-3">
      <input type="password" class="form-control text-center py-3" placeholder="Password" name="password" required>
    </div>

    <div class="form-group mb-3">
      <input type="email" class="form-control text-center py-3" placeholder="Email" name="email" required>
    </div>

    <div class="form-group mb-3">
      <select class="form-control text-center py-3 select-hover-pink" name="gender" required>
        <option disabled selected>Select Gender</option>
        <?php
          $select_gender = "SELECT * FROM gender";
          $result_gender = $conect->query($select_gender);
          foreach ($result_gender as $gender) {
            echo '<option value="'.$gender["id"].'">'.$gender["name"].'</option>';
          }
        ?>
      </select>
    </div>

    <div class="form-group mb-4">
      <select class="form-control text-center py-3 select-hover-pink" name="br" required>
        <option disabled selected>Select Permission</option>
        <?php
          $select_br = "SELECT * FROM br";
          $result_br = $conect->query($select_br);
          foreach ($result_br as $br) {
            echo '<option value="'.$br["id"].'">'.$br["name"].'</option>';
          }
        ?>
      </select>
    </div>

    <div class="text-center">
      <input type="submit" value="Add User" class="btn btn-primary px-5 py-2 fw-bold">
    </div>
  </form>
</div>

<style>
  /* لتغيير لون العنصر المحدد عند الـ hover داخل select */
  select.select-hover-pink option:hover {
    background-color: #ffc0cb !important;
    color: #000;
  }
</style>
