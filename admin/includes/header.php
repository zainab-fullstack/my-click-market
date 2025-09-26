<?php
ob_start();
include_once("auth.php");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Sedra Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/datepicker3.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">


</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-custom navbar-fixed-top" role="navigation">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" onclick="toggleSidebar()">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#">
                    <span class="sedra-box text-black-dashboard">Sedra</span>
                    <span class="admin-text text-black-dashboard">Dashboard</span>

                </a>
            </div>
        </div>
    </nav>
    <?php
    $sidebar_content = include("sidebar.php"); // تأكدي من المسار
    ?>
    <?php echo $sidebar_content; ?>
    <!-- <div class="main-content">
        <div class="panel panel-default">
            <div class="panel-heading" style="background-color: #90CAF9; color: #2C3E50;">
                Dashboard Overview
            </div>
            <div class="panel-body" style="background-color: #BBDEFB; color: #2C3E50;">
                <p>هنا محتوى الداشبورد الرئيسي. يمكنك إضافة البيانات أو الرسومات هنا.</p>
            </div>
        </div>
    </div> -->

    <!-- JavaScript للتحكم في الـ sidebar -->
    <script>
        function toggleSidebar() {
            var sidebar = document.querySelector('.sidebar');
            var content = document.querySelector('.main-content');
            sidebar.classList.toggle('hidden');
            if (sidebar.classList.contains('hidden')) {
                content.style.marginLeft = '0';
            } else {
                content.style.marginLeft = '250px';
            }
        }
    </script>
</body>
</html>