<?php $title = "Shop"; ?>
<?php include "layout/header.php"; ?>
<?php
$sql_product = "SELECT * FROM product JOIN category ON product.product_category_id = category.category_id WHERE product.product_status = '1' AND product.product_quantity > 0 AND product.product_deleted_at IS NULL AND category.category_deleted_at IS NULL AND category.category_status = '1'";
$result_product = mysqli_query($conn, $sql_product);

$sql_category = "SELECT * FROM category WHERE category_status = '1' AND category_deleted_at IS NULL";
$result_category = mysqli_query($conn, $sql_category);
?>
<section id="portfolio" class="portfolio">
    <div class="container aos-init aos-animate" data-aos="fade-up">
        <div class="section-title">
            <h2><?= translate('Product') ?></h2>
        </div>
        <ul id="portfolio-flters" class="d-flex justify-content-center aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">All</li>
            <?php foreach ($result_category as $category) : ?>
                <li data-filter=".filter-<?= $category['category_id'] ?>"><?= $category['category_name'] ?></li>
            <?php endforeach; ?>
        </ul>
        <div class="row portfolio-container aos-init aos-animate" data-aos="fade-up" data-aos-delay="200" style="position: relative; height: 814.225px;">
            <?php foreach ($result_product as $product) : ?>
                <div class="col-lg-3 col-md-6 portfolio-item filter-<?= $product['product_category_id'] ?>" style="position: absolute; left: 0px; top: 0px;">
                    <div class="portfolio-img">
                        <!-- check image exist -->
                        <?php if (!file_exists('assets/img/product/' . $product['product_image']) || $product['product_image'] == null) : ?>
                            <img src="assets/img/product/no-image.png" style="height: 230px; width: 100%; object-fit: cover;" class="img-fluid" alt="">
                        <?php else : ?>
                            <img src="assets/img/product/<?= $product['product_image'] ?>" style="height: 230px; width: 100%; object-fit: cover;" class="img-fluid" alt="">
                        <?php endif; ?>
                    </div>
                    <div class="portfolio-info2">
                        <h6><?= substr(nl2br(htmlentities($product['product_name'])), 0, 30) ?></h6>
                        <!-- <p><?= substr(nl2br(htmlentities($product['product_description'])), 0, 50) ?>...</p> -->
                        <p>Price: RM<?= $product['product_price'] ?></p>
                        <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $product['product_id'] ?>)">Add to Cart</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>F
</section>
<?php include "layout/footer.php"; ?>

<style>
    .portfolio-info2 {
        background-color: #f8f9fa;
        padding-bottom: 10px;
        padding-left: 10px;
    }
</style>