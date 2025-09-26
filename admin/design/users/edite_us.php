<?php
$id = $_GET["id"];
$select = "SELECT * FROM users WHERE id = '$id'";
$result = $conect->query($select);
$user = $result->fetch_assoc();
?>

<div class="container my-5" style="max-width: 700px;">
  <h2 class="text-center mb-4 text-pink" style="font-weight: bold;">
    <i class="fa fa-user-edit me-2"></i> Edit User
  </h2>

  <form action="fun/users/do_edite.php?id=<?= $id ?>" method="POST" class="p-4 border rounded bg-white">

    <div class="form-group mb-3">
      <input value="<?= $user["username"] ?>" type="text" class="form-control text-center py-3" placeholder="Username" name="username" required>
    </div>

    <div class="form-group mb-3">
      <input value="<?= $user["password"] ?>" type="password" class="form-control text-center py-3" placeholder="Enter password" name="password" required>
    </div>

    <div class="form-group mb-3">
      <input value="<?= $user["email"] ?>" type="email" class="form-control text-center py-3" placeholder="Email" name="email" required>
    </div>

    <div class="form-group mb-3">
      <select class="form-control text-center py-3 select-hover-pink" name="gender" required>
        <option disabled>Select Gender</option>
        <?php
        $select_gender = "SELECT * FROM gender";
        $result_gender = $conect->query($select_gender);
        foreach ($result_gender as $gender) {
          $selected = ($gender["id"] == $user["gender"]) ? "selected" : "";
          echo "<option value='{$gender["id"]}' $selected>{$gender["name"]}</option>";
        }
        ?>
      </select>
    </div>

    <div class="form-group mb-4">
      <select class="form-control text-center py-3 select-hover-pink" name="br" required>
        <option disabled>Select Permission</option>
        <?php
        $select_br = "SELECT * FROM br";
        $result_br = $conect->query($select_br);
        foreach ($result_br as $br) {
          $selected = ($br["id"] == $user["br"]) ? "selected" : "";
          echo "<option value='{$br["id"]}' $selected>{$br["name"]}</option>";
        }
        ?>
      </select>
    </div>

    <div class="text-center">
      <input type="submit" value="Update User" class="btn btn-primary px-5 py-2 fw-bold">
    </div>

  </form>
</div>

<style>
  /* لتغيير لون الخيار عند المرور عليه داخل select */
  select.select-hover-pink option:hover {
    background-color: #ffc0cb !important;
    color: #000;
  }
</style>
