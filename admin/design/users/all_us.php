<style>
  
    .table-hover tbody tr:hover {
    background-color: #e7ebf0ff !important;
    }
</style>
<div class="container my-5">
  <h2 class="text-center mb-4 text-pink" style="font-weight: bold;">
    <i class="fa fa-users me-2"></i> Manage Users
  </h2>

  <table class="table table-hover table-bordered text-center align-middle bg-white">
    <thead class="table-dark">
      <tr style="font-weight: bold;">
        <th scope="col">ID</th>
        <th scope="col">Username</th>
        <th scope="col">Password</th>
        <th scope="col">Email</th>
        <th scope="col">Gender</th>
        <th scope="col">Permission</th>
        <th scope="col">Control</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $select = "SELECT * FROM users";
        $result = $conect->query($select);
        foreach ($result as $user) {
      ?>
      <tr>
        <th scope="row"><?= $user["id"] ?></th>
        <td><?= $user["username"] ?></td>
        <td><?= $user["password"] ?></td>
        <td><?= $user["email"] ?></td>
        <td>
          <?php
            $gender_id = $user["gender"];
            $select_gender = "SELECT * FROM gender WHERE id='$gender_id'";
            $result_gender = $conect->query($select_gender);
            $gender = $result_gender->fetch_assoc();
            echo $gender["name"];
          ?>
        </td>
        <td>
          <?php
            $br_id = $user["br"];
            $select_br = "SELECT * FROM br WHERE id='$br_id'";
            $result_br = $conect->query($select_br);
            $br = $result_br->fetch_assoc();
            echo $br["name"];
          ?>
        </td>
        <td>
          <a href="?action=edite&id=<?= $user['id'] ?>" class="btn btn-warning btn-sm fw-bold">
            <i class="fa fa-edit me-1"></i> Edit
          </a>
          <a href="fun/users/delete.php?id=<?= $user["id"] ?>" class="btn btn-danger btn-sm fw-bold">
            <i class="fa fa-trash me-1"></i> Delete
          </a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>

  <a href="?action=add" class="btn btn-primary form form-control fw-bold">
    <i class="fa fa-user-plus me-2"></i> Add User
  </a>
</div>
