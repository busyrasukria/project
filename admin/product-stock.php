<?php $title =  "Product Stock"; ?>
<?php include "layout/header.php"; ?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$sql_product = "SELECT * FROM `product` WHERE `product_id` = '$id'";
$result = mysqli_query($conn, $sql_product);

if (mysqli_num_rows($result) == 0) {
    set_flash_message('No product found!', 'danger');
    redirect('product.php');
} else {
    $product = mysqli_fetch_assoc($result);
    $sql_product_stock = "SELECT * FROM `product_stock` WHERE `product_stock_product_id` = '$id'";
    $result_product_stock = mysqli_query($conn, $sql_product_stock);
}

?>
<div class="row mb-5 pb-5">
    <div class="col-lg-12 mb-5 pb-5 col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">
                    <?= $product['product_name'] ?>
                    <div class="float-end">
                        <span class="badge bg-success me-2 text-white p-2"><?= $product['product_quantity'] ?> <?= translate('units') ?></span>
                        <button type="button" class="btn btn-primary " onclick="addStock()"><i class="fas fa-plus"></i> <?= translate('Add Stock') ?></button>
                        <button type="button" class="btn btn-danger me-2" onclick="removeStock()"><i class="fas fa-minus"></i> <?= translate('Remove Stock') ?></button>
                    </div>

                </h5>
                <?= display_flash_message() ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="product-table">
                        <thead>
                            <tr>
                                <th><?= translate('Batch ID') ?></th>
                                <th><?= translate('Quantity') ?></th>
                                <th><?= translate('Description') ?></th>
                                <th class="text-center"><?= translate('Date') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result_product_stock as $product_stock) : ?>
                                <tr>
                                    <td><?= $product_stock['product_stock_id'] ?></td>
                                    <td><?= $product_stock['product_stock_quantity'] ?></td>
                                    <td><?= $product_stock['product_stock_description'] ?></td>
                                    <td class="text-center"><?= date('d/m/Y h:i a', strtotime($product_stock['product_stock_created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>
<script>
    $(document).ready(function() {
        $('#product-table').DataTable({
            "language": {
                "url": "<?= translate('//cdn.datatables.net/plug-ins/1.10.24/i18n/English.json') ?>"
            },
            "dom": 'Bfrtip',
            "buttons": [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });

    // sweetalert form add stock 
    // sweetalert form add stock 
    function addStock() {
        // Using SweetAlert for a larger form input with two fields
        Swal.fire({
            title: 'Add Stock',
            html: '<input id="quantityInput" class="swal2-input w-75" placeholder="Enter quantity">' +
                '<textarea id="descriptionInput" class="swal2-textarea w-75 mt-3" placeholder="Enter description"></textarea>',
            showCancelButton: true,
            preConfirm: () => {
                // Fetch the entered values
                const quantity = Swal.getPopup().querySelector('#quantityInput').value;
                const description = Swal.getPopup().querySelector('#descriptionInput').value;

                // Validate the input
                if (!quantity || isNaN(quantity) || quantity <= 0 || !description) {
                    Swal.showValidationMessage('Please enter valid quantity and description');
                    return false;
                }

                // You can perform further processing/validation here

                // Return the entered values
                return {
                    quantity,
                    description,
                };
            },
        }).then((result) => {
            if (result.isConfirmed) {
                const enteredValues = result.value;
                const enteredQuantity = enteredValues.quantity;
                const enteredDescription = enteredValues.description;
                $.ajax({
                    type: "POST",
                    url: "product-stock-add.php",
                    data: {
                        id: <?= $id ?>,
                        quantity: enteredQuantity,
                        description: enteredDescription
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status == "success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Stock Added!',
                                text: `You added ${enteredQuantity} units. Description: ${enteredDescription}`,
                                showConfirmButton: false,
                                timer: 1500
                            }).then((result) => {
                                location.reload();
                            })
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong!',
                            })
                        }
                    }
                });
            }
        });
    }

    function removeStock() {
        // Using SweetAlert for a form input
        Swal.fire({
            title: 'Remove Stock',
            html: '<label for="quantityInput">Enter the quantity:</label>' +
                '<input id="quantityInput" class="swal2-input">' +
                '<label for="descriptionInput">Enter the description:</label>' +
                '<textarea id="descriptionInput" class="swal2-textarea" style="height: 100px;"></textarea>',
            showCancelButton: true,
            preConfirm: () => {
                // Fetch the entered values
                const quantity = Swal.getPopup().querySelector('#quantityInput').value;
                const description = Swal.getPopup().querySelector('#descriptionInput').value;

                // Validate the input
                if (!quantity || isNaN(quantity) || quantity <= 0 || !description) {
                    Swal.showValidationMessage('Please enter valid quantity and description');
                    return false;
                } else if (quantity > <?= $product['product_quantity'] ?>) {
                    Swal.showValidationMessage('Please enter valid quantity');
                    return false;
                }

                if (description.length == 0) {
                    Swal.showValidationMessage('Please enter valid description');
                    return false;
                } else if (description.length > 255) {
                    Swal.showValidationMessage('Description cannot be more than 255 characters');
                    return false;
                } else if (description.length < 10) {
                    Swal.showValidationMessage('Description cannot be less than 10 characters');
                    return false;
                }

                // You can perform further processing/validation here

                // Return the entered values
                return {
                    quantity,
                    description,
                };
            },
        }).then((result) => {
            if (result.isConfirmed) {
                // Handle the confirmed action, e.g., submit the form with the entered values
                const enteredValues = result.value;
                const enteredQuantity = enteredValues.quantity;
                const enteredDescription = enteredValues.description;

                // Make an AJAX call or perform further actions as needed
                $.ajax({
                    type: "POST",
                    url: "product-stock-remove.php",
                    data: {
                        id: <?= $id ?>,
                        quantity: enteredQuantity,
                        description: enteredDescription
                        // Add any other data you need to pass
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status == "success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Stock Removed!',
                                showConfirmButton: false,
                                timer: 1500
                            }).then((result) => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong!',
                            });
                        }
                    }
                });
            }
        });
    }
</script>