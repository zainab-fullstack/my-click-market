<?php
session_start();
include("fun/conect.php");

const OWNER = 100;
const ADMIN = 200;
const SUBERVISITOR = 300;

if (!isset($_SESSION["login"])) {
    if (isset($_COOKIE['remember_token'])) {
        $cookie = $_COOKIE['remember_token'];
        $select_cookie = "SELECT * FROM users WHERE token = '$cookie'";
        $result = $conect->query($select_cookie);
        $num = $result->num_rows;

        if ($num > 0) {
            $row = $result->fetch_assoc();
            $_SESSION["login"] = $row['username'];
            $_SESSION["user_id"] = $row['id']; 

            $uid = $row['id'];
            $get_admin = "SELECT pre FROM admin WHERE user_id = '$uid' LIMIT 1";
            $admin_result = $conect->query($get_admin);

            if ($admin_result->num_rows > 0) {
                $admin_data = $admin_result->fetch_assoc();
                $_SESSION["pre"] =($admin_data["pre"]);
            } else {
                $_SESSION["pre"] = "subervisitor"; 
            }
        } else {
            setcookie("remember_token", "", time() - 3600, "/");
            header("location:login.php");
            exit();
        }
    } else {
        header("location:login.php");
        exit();
    }
}

if (!defined("USER_ROLE")) {
    if (!isset($_SESSION["pre"])) {
        $_SESSION["pre"] = "subervisitor"; 
    }

    switch (strtolower($_SESSION["pre"])) {
        case "owner":
            define("USER_ROLE", OWNER);
            break;
        case "admin":
            define("USER_ROLE", ADMIN);
            break;
        default:
            define("USER_ROLE", SUBERVISITOR);
            break;
    }
}

?>