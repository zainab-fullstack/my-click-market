<?php
session_start();
include("fun/conect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $password_md5 = md5($password);
    $re = isset($_POST['rememberMe']);

    $select = "SELECT * FROM users WHERE username='$username' AND password='$password_md5'";
    $result = $conect->query($select);
    $num = $result->num_rows;
    $row = $result->fetch_assoc();

    if ($num > 0 && $row["br"] == '1') {
        $_SESSION["login"] = $username;
        $_SESSION["user_id"] = $row["id"];

        if ($re) {
            $token = uniqid();
            setcookie("remember_token", $token, time() + 36000, "/");
            $update_user = "UPDATE users SET token='$token' WHERE id='{$row['id']}'";
            $conect->query($update_user);
        }

        $user_id = $row["id"];
        $select_admin = "SELECT * FROM admin WHERE user_id = '$user_id'";
        $result_admin = $conect->query($select_admin);

        if ($result_admin->num_rows > 0) {
            $admin_row = $result_admin->fetch_assoc();
            $_SESSION["pre"] = $admin_row["pre"];
        }

        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Container form */
.login-box {
    width: 400px;
    max-width: 90%;
    margin: 80px auto;
    padding: 40px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    text-align: center;
}

/* Form heading */
.login-box h2 {
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 30px;
    color: #000; /* أسود */
}

/* Input fields */
.login-box input.form-control {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
}

/* Input focus */
.login-box input.form-control:focus {
    border-color: #30a5ff; /* اللون الأساسي للـ dashboard */
    box-shadow: 0 0 5px rgba(48, 165, 255, 0.5);
    outline: none;
}

/* Checkbox */
.form-check-label {
    font-size: 14px;
    color: #444;
}

/* Button */
.login-box .btn-primary {
    background-color: #30a5ff;
    border: none;
    padding: 12px;
    font-size: 16px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

/* Hover effect */
.login-box .btn-primary:hover {
    background-color: #1e90ff;
}

/* Alerts */
.login-box .alert {
    margin-top: 20px;
    font-size: 14px;
    border-radius: 8px;
    padding: 10px 15px;
}

/* Responsive for small screens */
@media (max-width: 480px) {
    .login-box {
        padding: 30px 20px;
    }
}

</style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <form action="<?= $_SERVER["PHP_SELF"] ?>" method="POST">

        <input class="form-control w-100" type="text" name="username" placeholder="Username" required>
        <input class="form-control w-100" type="password" name="password" placeholder="Password" required>

        <div class="form-group form-check">
            <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe">
            <label class="form-check-label" for="rememberMe">Remember Me</label>
        </div>
                <div class="form-group">
                    <button class="btn btn-primary w-100" type="submit">Login</button>
                </div>

    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($num > 0 && $row["br"] == '2') {
            echo "<div class='alert alert-warning text-center'>Welcome $username</div>";
        } elseif ($num == 0) {
            echo "<div class='alert alert-danger text-center'>Error in username or password</div>";
        }
    }
    ?>
</div>

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
