<?php $title = "Product Detail"; ?>
<?php include "layout/header.php"; ?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql_product = "SELECT * FROM product JOIN category ON product.product_category_id = category.category_id WHERE product.product_status = '1' AND product.product_quantity > 0 AND product.product_deleted_at IS NULL AND category.category_deleted_at IS NULL AND category.category_status = '1' AND product.product_id = '$id'";
    $result_product = mysqli_query($conn, $sql_product);
    if (mysqli_num_rows($result_product) > 0) {
        $product = mysqli_fetch_assoc($result_product);
    } else {
        set_flash_message('Product not found', 'danger');
        redirect('product.php');
    }
} else {
    set_flash_message('Product not found', 'danger');
    redirect('product.php');
}
?>
<section id="portfolio" class="portfolio">
    <div class="container">
        <div class="col-md-8 offset-md-2">
            <div class="container aos-init aos-animate" data-aos="fade-up">
                <div class="section-title">
                    <h2><?= translate('Product Detail') ?></h2>
                </div>
                <div class="row" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-md-6 portfolio-item">
                        <div class=" portfolio-img text-center">
                            <img src="assets/img/product/<?= $product['product_image'] ?>" style="object-fit: cover;" class="img-fluid" alt="" id="product-img">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h4><?= $product['product_name'] ?></h4>
                                <p>Price: RM<?= $product['product_price'] ?></p>
                                <p>Category: <?= $product['category_name'] ?></p>
                                <p>Description: <?= $product['product_description'] ?></p>
                                <p>Color:
                                <div>
                                    <button class="btn btn-primary btn-sm" type="button" data-color="red">
                                        Red
                                    </button>
                                    <!-- green -->
                                    <button class="btn btn-success btn-sm" type="button" data-color="green">
                                        Green
                                    </button>
                                </div>
                                </p>
                                <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $product['product_id'] ?>)">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "layout/footer.php"; ?>
<script>
    $(document).ready(function() {
        $(".btn[data-color]").click(function() {

            var imgRed = 'https://th.bing.com/th/id/OIP.25vx54hp0vwLImdZOMYMgwAAAA?rs=1&pid=ImgDetMain';
            var imgGreen = 'https://th.bing.com/th/id/OIP._GMBRrmxS0Q0SnyeNaZMNgHaIN?rs=1&pid=ImgDetMain';
            var color = $(this).data("color");
            $("#product-img").css("border", "5px solid " + color);
            if (color == "red") {
                $("#product-img").attr("src", imgRed);
            } else if (color == "green") {
                $("#product-img").attr("src", imgGreen);
            }
        });
    });
</script>