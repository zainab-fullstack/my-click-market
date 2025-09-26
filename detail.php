<?php
include("inc/header.php");

// التحقق من وجود ID في الرابط
if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger text-center'>No product selected.</div>";
    exit;
}

$id = $_GET['id'];

// استعلام المنتج
$select = "SELECT * FROM products WHERE id = '$id'";
$result = $conect->query($select);

if (!$result || $result->num_rows == 0) {
    echo "<div class='alert alert-danger text-center'>Product not found.</div>";
    exit;
}

$row = $result->fetch_assoc();
$img_id = $row['id'];

// عدد المشاهدات
$old_view = $row['view'];
$new_view = $old_view + 1;
$update = "UPDATE products SET view = '$new_view' WHERE id = '$id'";
$conect->query($update);
?>

<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Shop Detail</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="index.php">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Shop Detail</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Shop Detail Start -->
<div class="container-fluid py-5">
    <div class="row px-xl-5">
        <div class="col-lg-5 pb-5">
            <div id="product-carousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner border">
                    <?php
                    $select_img = "SELECT * FROM image WHERE products_id = '$img_id'";
                    $result_img = $conect->query($select_img);
                    $x = 0;

                    if ($result_img && $result_img->num_rows > 0) {
                        foreach ($result_img as $img) {
                            ?>
                            <div class="carousel-item <?php if ($x === 0) { echo "active"; $x++; } ?>">
                                <img class="w-100 h-100" src="admin/img/<?= $img['img'] ?>" alt="Image">
                            </div>
                            <?php
                        }
                    } else {
                        ?>
                        <div class="carousel-item active">
                            <img class="w-100 h-100" src="admin/img/default.jpg" alt="No Image">
                        </div>
                    <?php } ?>
                </div>
                <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                    <i class="fa fa-2x fa-angle-left text-dark"></i>
                </a>
                <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                    <i class="fa fa-2x fa-angle-right text-dark"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-7 pb-5">
            <h3 class="font-weight-semi-bold"><?= $row['name'] ?></h3>
            <div class="d-flex mb-3">
                <div class="text-primary mr-2">
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star"></small>
                    <small class="fas fa-star-half-alt"></small>
                    <small class="far fa-star"></small>
                </div>
                <small class="pt-1"><b>Views : </b><?= $new_view ?></small>
            </div>
            <h3 class="font-weight-semi-bold mb-4"><?= $row['price'] ?></h3>
            <p class="mb-4"><?= $row['des'] ?></p>
            <div class="d-flex align-items-center mb-4 pt-2">
                <div class="input-group quantity mr-3" style="width: 130px;">
                    <div class="input-group-btn">
                        <button class="btn btn-primary btn-minus">
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>
                    <input type="text" class="form-control bg-secondary text-center" value="1">
                    <div class="input-group-btn">
                        <button class="btn btn-primary btn-plus">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <a class="btn btn-primary px-3" href="add_cart.php?id=<?=$row['id']?>"><i class="fa fa-shopping-cart mr-1"></i> Add To Cart</a>
            </div>
            <div class="d-flex pt-2">
                <p class="text-dark font-weight-medium mb-0 mr-2">Share on:</p>
                <div class="d-inline-flex">
                    <a class="text-dark px-2" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="text-dark px-2" href=""><i class="fab fa-twitter"></i></a>
                    <a class="text-dark px-2" href=""><i class="fab fa-linkedin-in"></i></a>
                    <a class="text-dark px-2" href=""><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Shop Detail End -->

<!-- Footer Start -->
<?php include("inc/footer.php"); ?>
<!-- Footer End -->

<a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="mail/jqBootstrapValidation.min.js"></script>
<script src="mail/contact.js"></script>
<script src="js/main.js"></script>
