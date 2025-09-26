<?php
session_start();
include("admin/fun/conect.php");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $password_md5 = md5($password);
    $remember = isset($_POST["rememberMe"]);

    $select = "SELECT * FROM users WHERE username='$username' AND password='$password_md5'";
    $result = $conect->query($select);
    $num = $result->num_rows;
    $row = $result->fetch_assoc();

    if ($num > 0 && $row["br"] == '1') {
        $_SESSION["login"] = $username;
        $_SESSION["user_id"] = $row["id"];

        if ($remember) {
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

        header("Location: index.php");
        exit();
    } else {
        $msg = ($num > 0 && $row["br"] == '2') ? "مرحبًا $username، ليس لديك صلاحية دخول للوحة التحكم." : "اسم المستخدم أو كلمة المرور غير صحيحة.";
    }
}
?>

<!-- تصميم الصفحة -->
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>LOG IN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    >
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow p-4" style="width: 400px;">
            <h4 class="text-center mb-4 text-primary">LOG IN</h4>

            <?php if (!empty($msg)): ?>
                <div class="alert alert-danger text-center"><?php echo $msg; ?></div>
            <?php endif; ?>

            <form action="<?= $_SERVER["PHP_SELF"] ?>" method="POST">
                <div class="form-group">
                    <label>user name</label>
                    <input type="text" name="username" class="form-control" required placeholder="ادخل اسم المستخدم">
                </div>
                <div class="form-group">
                    <label>password</label>
                    <input type="password" name="password" class="form-control" required placeholder="********">
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remmember me</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">login</button>
            </form>
        </div>
    </div>
</body>
</html>
