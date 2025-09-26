<?php
session_start();
include("admin/fun/conect.php");

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];
    $gender = $_POST['gender'];
    $br = 1; // قيمة افتراضية للفرع الرئيسي مثلاً

    $check_user = $conect->query("SELECT * FROM users WHERE username='$username' OR email='$email'");

    if ($check_user->num_rows > 0) {
        $msg = "Username or email already exists.";
    } elseif ($password !== $confirm) {
        $msg = "Passwords do not match.";
    } else {
        $password_md5 = md5($password);
        $insert = "INSERT INTO users (username, email, password, gender, br) 
        VALUES ('$username', '$email', '$password_md5', $gender, $br)";

        $conect->query($insert);
        $msg = "Account created successfully. You can now login.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    >
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow p-4" style="width: 400px;">
            <h4 class="text-center mb-4 text-primary">Create New Account</h4>

            <?php if (!empty($msg)): ?>
                <div class="alert alert-info text-center"><?php echo $msg; ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Enter username">
                </div>
                <div class="form-group">
                    <label>Email address</label>
                    <input type="email" name="email" class="form-control" required placeholder="example@gmail.com">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="********">
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm" class="form-control" required placeholder="********">
                </div>
                <div class="form-group">
                <label>Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="1">Male</option>
                        <option value="2">Female</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>


            <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>
