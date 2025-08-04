<?php
$title = "Home";
include "layout/header.php";
?>

<!-- SQL Table Schema (Optional for Reference) -->
<!--
CREATE TABLE IF NOT EXISTS `product` (
    `product_id` int(11) NOT NULL AUTO_INCREMENT,
    `product_category_id` int(11) NOT NULL,
    `product_name` varchar(100) NOT NULL,
    `product_price` decimal(10, 2) NOT NULL,
    `product_description` TEXT NULL,
    `product_image` varchar(255) NOT NULL DEFAULT 'default.jpg',
    `product_quantity` int(11) NOT NULL DEFAULT '0',
    `product_status` enum('0', '1') NOT NULL DEFAULT '1' COMMENT '0=Inactive, 1=Active',
    `product_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `product_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `product_deleted_at` datetime NULL DEFAULT NULL,
    PRIMARY KEY (`product_id`),
    FOREIGN KEY (`product_category_id`) REFERENCES `category`(`category_id`)
);
-->

<?php
$sql = "SELECT * FROM product WHERE product_status = '1' ORDER BY product_id DESC LIMIT 8";
$result = mysqli_query($conn, $sql);
?>

<!-- Hot Sale Section -->
<section id="hot" class="container mt-5 wow fadeIn">
    <h2 class="text-center mb-4">Hot Sale Products</h2>
    <div class="row">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($product = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card">
                        <?php if (!file_exists('assets/img/product/' . $product['product_image']) || $product['product_image'] == null): ?>
                            <img src="assets/img/product/no-image.png" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php else: ?>
                            <img src="assets/img/product/<?php echo htmlspecialchars($product['product_image']); ?>" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title">
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </h5>
                            <p class="card-text">
                                <?php echo htmlspecialchars($product['product_description']); ?>
                            </p>
                            <p class="card-text font-weight-bold text-primary">
                                RM<?php echo number_format($product['product_price'], 2); ?>
                            </p>
                            <button class="btn btn-primary" onclick="addToCart(<?php echo $product['product_id']; ?>)">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center w-100">No products available at the moment.</p>
        <?php endif; ?>
    </div>
</section>
<?php include "layout/footer.php"; ?>