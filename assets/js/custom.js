// ready 
$(document).ready(function () {
    // input, textarea, select
    $('input, textarea, select').on('input', function () {
        $(this).removeClass('is-invalid');
        $(this).next('.invalid-feedback').html('');
    });

    // phone
    $('#phone').on('input', function () {
        $(this).val($(this).val().replace(/[^0-9]/g, ''));
    });

    $('#email').on('input', function () {
        $(this).val($(this).val().replace(/ /g, ''));
    });

});
function logout(title, text, confirmButtonText, cancelButtonText) {
    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: confirmButtonText,
        cancelButtonText: cancelButtonText
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "logout.php";
        }
    })
}

function changeLanguage(lang) {
    $.ajax({
        url: "change_language.php",
        type: "POST",
        data: {
            lang: lang
        },
        success: function (response) {
            location.reload();
        }
    });
}

function totalCart() {
    $.ajax({
        url: "cart-update.php",
        type: "GET",
        success: function (response) {
            if (response.status == "success") {
                $("#cart-count").html(response.total);
            }
        }
    });
}

function addToCart(product_id) {
    $.ajax({
        url: "cart-update.php",
        type: "POST",
        data: {
            product_id: product_id,
            quantity: 1,

        },
        success: function (response) {
            if (response.status == "success") {
                // sweet alert 2
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.msg,
                    showConfirmButton: false,
                    timer: 1500
                })
                totalCart();
            } else {
                // sweet alert 2
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.msg,
                    showConfirmButton: false,
                    timer: 1500
                })
            }
        }
    })
}