<?php
ob_start(); // Start output buffering
session_start();

include("inc/header.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$select = "SELECT cart.*, products.name, products.price 
           FROM cart 
           JOIN products ON cart.products_id = products.id 
           WHERE cart.user_id = '$user_id'";
$result = $conect->query($select);
?>

<!-- Page Content Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-8 table-responsive mb-5">
            <table class="table table-bordered text-center mb-0">
                <thead class="bg-secondary text-dark">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    <?php
                    $total_final = 0;
                    while ($row = $result->fetch_assoc()) {
                        $product_id = $row['products_id'];
                        $select_img = "SELECT * FROM image WHERE products_id = '$product_id' LIMIT 1";
                        $result_img = $conect->query($select_img);
                        $img = $result_img->fetch_assoc();

                        $subtotal = $row['price'] * $row['count'];
                        $total_final += $subtotal;
                    ?>
                        <tr>
                            <td class="align-middle">
                                <img src="admin/img/<?= $img['img'] ?>" alt="" style="width: 50px;">
                                <?= $row['name'] ?>
                            </td>
                            <td class="align-middle">$<?= $row['price'] ?></td>
                            <td class="align-middle">
                                <div class="input-group quantity mx-auto" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-primary btn-minus">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="number" class="form-control form-control-sm bg-secondary text-center quantity-input" value="<?= $row['count'] ?>" min="1">
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-primary btn-plus">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle subtotal">$<?= $subtotal ?></td>
                            <td class="align-middle">
                                <a href="delete_cart.php?id=<?= $row['products_id'] ?>" class="btn btn-sm btn-danger">
                                    <i class="fa fa-times"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="col-lg-4">
            <form class="mb-30" action="">
                <div class="input-group">
                    <input type="text" class="form-control border-0 p-4" placeholder="Discount Code">
                    <div class="input-group-append">
                        <button class="btn btn-primary">Apply Code</button>
                    </div>
                </div>
            </form>
            <h5 class="section-title position-relative text-uppercase mb-3">
                <span class="bg-secondary pr-3">Order Summary</span>
            </h5>
            <div class="bg-light p-30 mb-5">
                <div class="border-bottom pb-2">
                    <div class="d-flex justify-content-between mb-3">
                        <h6 class="font-weight-medium">Total</h6>
                        <h6 class="font-weight-medium total-final">$<?= $total_final ?></h6>
                    </div>

                </div>
                <div class="pt-2">
                    <div class="d-flex justify-content-between mt-2">
                        <h5 class="font-weight-bold">Grand Total</h5>
                        <h5 class="font-weight-bold total-final-with-shipping">$<?= $total_final + 10 ?></h5>
                    </div>
                    <a href="checkout.php" class="btn btn-block btn-primary font-weight-bold my-3 py-3">Proceed To Checkout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ob_end_flush(); ?>

<!-- JavaScript to handle quantity updates -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("tr").forEach(row => {
        const plusBtn = row.querySelector(".btn-plus");
        const minusBtn = row.querySelector(".btn-minus");
        const input = row.querySelector(".quantity-input");
        const deleteBtn = row.querySelector(".btn-danger");

        if (!plusBtn || !minusBtn || !input || !deleteBtn) return;

        const productId = deleteBtn.getAttribute("href").split("=")[1];

        plusBtn.addEventListener("click", (e) => {
            e.preventDefault();
            let quantity = parseInt(input.value);
            quantity++;
            input.value = quantity;
            updateCart(productId, quantity, row);
        });

        minusBtn.addEventListener("click", (e) => {
            e.preventDefault();
            let quantity = parseInt(input.value);
            if (quantity > 1) {
                quantity--;
                input.value = quantity;
                updateCart(productId, quantity, row);
            }
        });
    });

    function updateCart(productId, quantity, row) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "update_cart.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onload = () => {
            if (xhr.status === 200) {
                const res = JSON.parse(xhr.responseText);
                row.querySelector(".subtotal").textContent = "$" + res.total;
                document.querySelector(".total-final").textContent = "$" + res.total_final;
                document.querySelector(".total-final-with-shipping").textContent = "$" + (parseFloat(res.total_final) + 10);
            }
        };
        xhr.send("product_id=" + productId + "&quantity=" + quantity);
    }
});
</script>

<?php include("inc/footer.php"); ?>
