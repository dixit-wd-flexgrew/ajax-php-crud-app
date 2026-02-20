<?php
include("./includes/header.php");



?>

<div class="cart-cont container-fluid d-flex flex-column m-0">
    <div class="spinner-border loader-form align-self-center mt-5" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="cart-row row justify-content-center m-0">
    </div>
</div>
<div class="toast-msg"></div>

<script src="./assets/scripts/cart.js"></script>
<script>
    function reloadCartUI() {
        const cartVal = $(".navbar-cont .cart-icon-cont .cart-icon-count");
        $(".cart-cont .loader-form").css("display", "flex");
        $(".cart-cont .cart-row").css("display", "none");
        $.ajax({
            url: "./ajax/showCartProductQuery.php",
            type: "GET",
            dataType: "json",
            success: function(data) {
                if (data.status === "success") {
                    if (data.cart === true) {
                        $(".cart-cont .cart-row").html(data.res).css("display", "flex");
                        $(".cart-cont .loader-form").hide();
                        initCartButtons();
                    }
                    if (data.cart === false) {
                        $(".cart-cont .cart-row").html(data.res2).css("display", "flex");
                        $(".cart-cont .loader-form").hide();
                    }
                    initCartButtons();
                    getCartCounter();
                }
                if (data.status === "error") {
                    console.log(data.message);
                }
            }
        });
    }

    $(document).ready(function() {
        reloadCartUI();
    });
</script>