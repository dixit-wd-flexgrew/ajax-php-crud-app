<?php
include("./includes/header.php");

?>

<div class="product-cont container-fluid d-flex flex-column m-0">
    <div class="spinner-border loader-form align-self-center mt-5" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <nav aria-label="breadcrumb" class="custom-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page"><a href="./products.php">Products</a></li>
            <li class="breadcrumb-item active" aria-current="page">Single Product</li>
        </ol>
    </nav>
    <div class="product-row row m-0">
    </div>
</div>
<div class="toast-msg"></div>

<script src="./assets/scripts/cart.js"></script>
<script>
    $(document).ready(function() {
        const params = new URLSearchParams(window.location.search);
        const id = params.get("id");
        $.ajax({
            url: "./ajax/singleProductQuery.php",
            type: "GET",
            data: {"pid": id},
            success: function(data) {
                if(data.trim() == "There is no Products found!!!"){
                    alert(data);
                } else {
                   $(".product-cont .loader-form").hide();
                   $(".custom-breadcrumb").show();
                   $(".product-cont .product-row").html(data).css("display", "flex");
                   $('.product-card[data-product-id="23"] .product-img').css("height", "300px");
                }
            }
        });
    })
</script>