<!-- Header Start -->
    <?php
    include("inc/header.php");
    ?>
<!-- Header End -->
    <!-- Featured Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5 pb-3">
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-check text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Quality Product</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-shipping-fast text-primary m-0 mr-2"></h1>
                    <h5 class="font-weight-semi-bold m-0">Free Shipping</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fas fa-exchange-alt text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">14-Day Return</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-phone-volume text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">24/7 Support</h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Featured End -->


    <!-- Categories Start -->
<style>
        .cat-img img {
        width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
    }
</style>
    <div class="container-fluid pt-5">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Cattegry</span></h2>
        </div>
        <div class="row px-xl-5 pb-3">
        <?php
        $select_cat = "SELECT * FROM cat LIMIT 6";
        $result_cat = $conect ->query($select_cat);

        foreach($result_cat as $cat){?>

            <div class="col-lg-4 col-md-6 pb-1">
                <div class="cat-item d-flex flex-column border mb-4" style="padding: 30px;">
                    <?php
                    $count = $cat['id'];
                    $select = "SELECT * FROM products WHERE cat = '$count'";
                    $result = $conect ->query($select);
                    $row = $result ->fetch_assoc();
                    
                    ?>
                    <p class="text-right">count : <?=$row['count']?></p>
                    <a href="" class="cat-img position-relative overflow-hidden mb-3">
                        <?php
                        $img_id = $cat['id'];
                        $select_img ="SELECT * FROM image WHERE cat_id = '$img_id'";
                        $result_img = $conect -> query($select_img);
                        $img = $result_img -> fetch_assoc();
                        
                        ?>
                        <img class="img-fluid" src="admin/img/<?=$img['img']?>" alt="">
                    </a>
                    <h5 class="font-weight-semi-bold m-0"><?=$cat['name']?></h5>
                </div>
            </div>
        <?php
        }
        
        ?>



        </div>
    </div>
    <!-- Categories End -->


    <!-- Offer Start -->
    <!-- deleted -->
    <!-- Offer End -->


    <!-- Products Start -->
     <style>
.product-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
}
</style>
    <div class="container-fluid pt-5">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Trandy Products</span></h2>
        </div>
        <div class="row px-xl-5 pb-3">
        <?php
        $select = "SELECT * FROM products LIMIT 8";
        $result = $conect ->query($select);
        foreach($result as $row):?>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="card product-item border-0 mb-4">
                    <div class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                        <?php
                        $pro_id = $row['id'];
                        $select_img ="SELECT * FROM image WHERE products_id = '$pro_id'";
                        $result_img =$conect ->query($select_img);
                        $img = $result_img -> fetch_assoc();
                        ?>
                        <img class="img-fluid product-img" src="admin/img/<?=$img['img']?>" alt="product image">
                    </div>
                    <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                        <h6 class="text-truncate mb-3"><?=$row['name']?></h6>
                        <div class="d-flex justify-content-center">
                            <h6><?=$row['price']?></h6><h6 class="text-muted ml-2"><del>$123.00</del></h6>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between bg-light border">
                    <a href="detail.php?id=<?=$row['id']?>" class="btn btn-sm text-dark p-0">
                        <i class="fas fa-eye text-primary mr-1"></i>View Detail
                    </a>

                    <a href="add_cart.php?id=<?=$row['id']?>" class="btn btn-sm text-dark p-0">
                        <i class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart
                    </a>

                    </div>
                </div>
            </div>
        <?php
        endforeach;
        ?>

            

        </div>
    </div>
    <!-- Products End -->


    <!-- Subscribe Start -->
    <div class="container-fluid bg-secondary my-5">
        <div class="row justify-content-md-center py-5 px-xl-5">
            <div class="col-md-6 col-12 py-5">
                <div class="text-center mb-2 pb-2">
                    <h2 class="section-title px-5 mb-3"><span class="bg-secondary px-2">Stay Updated</span></h2>
                    <p>Amet lorem at rebum amet dolores. Elitr lorem dolor sed amet diam labore at justo ipsum eirmod duo labore labore.</p>
                </div>
                <form action="">
                    <div class="input-group">
                        <input type="text" class="form-control border-white p-4" placeholder="Email Goes Here">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4">Subscribe</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Subscribe End -->


    <!-- Products Start -->
    <div class="container-fluid pt-5">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Just Arrived</span></h2>
        </div>
        <div class="row px-xl-5 pb-3">
            <?php
          $select_new ="SELECT * FROM products ORDER BY id DESC LIMIT 8";
            $result_new = $conect->query($select_new);
            foreach($result_new as $new):?>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="card product-item border-0 mb-4">
                    <div class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                        <?php
                        $pro_id = $new['id'];
                        $select_img ="SELECT * FROM image WHERE products_id = '$pro_id'";
                        $result_img =$conect ->query($select_img);
                        $img = $result_img -> fetch_assoc();
                        ?>
                        <img class="img-fluid w-100" src="admin/img/<?=$img['img']?>" alt="">
                    </div>
                    <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                        <h6 class="text-truncate mb-3"><?=$new['name']?></h6>
                        <div class="d-flex justify-content-center">
                            <h6><?=$new['price']?></h6><h6 class="text-muted ml-2"><del>$123.00</del></h6>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between bg-light border">
                        <a href="detail.php?id=<?=$new['id']?>" class="btn btn-sm text-dark p-0"><i class="fas fa-eye text-primary mr-1"></i>View Detail</a>
                        <a href="add_cart.php?id=<?=$new['id']?>" class="btn btn-sm text-dark p-0"><i class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart</a>
                    </div>
                </div>
            </div>
            <?php
            endforeach;
            ?>

        </div>
    </div>
    <!-- Products End -->


    <!-- Vendor Start -->
    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel vendor-carousel">
                    <div class="vendor-item border p-4">
                        <img src="img/vendor-1.jpg" alt="">
                    </div>
                    <div class="vendor-item border p-4">
                        <img src="img/vendor-2.jpg" alt="">
                    </div>
                    <div class="vendor-item border p-4">
                        <img src="img/vendor-3.jpg" alt="">
                    </div>
                    <div class="vendor-item border p-4">
                        <img src="img/vendor-4.jpg" alt="">
                    </div>
                    <div class="vendor-item border p-4">
                        <img src="img/vendor-5.jpg" alt="">
                    </div>
                    <div class="vendor-item border p-4">
                        <img src="img/vendor-6.jpg" alt="">
                    </div>
                    <div class="vendor-item border p-4">
                        <img src="img/vendor-7.jpg" alt="">
                    </div>
                    <div class="vendor-item border p-4">
                        <img src="img/vendor-8.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Vendor End -->


    <!-- Footer Start -->
        <?php
        include("inc/footer.php");
        ?>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>