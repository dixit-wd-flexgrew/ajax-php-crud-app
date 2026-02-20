<?php
include("./includes/header.php");
?>



<!DOCTYPE html>
<html lang="en">

<body>
    <div class="product-form-container d-flex flex-column">
        <div class="spinner-border loader-form align-self-center mt-5" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <form class="product-add flex-column align-items-center gap-3" enctype="multipart/form-data">
            <div class="product-name-cont">
                <label for="p_name" class="form-label">Product Name:</label>
                <input type="text" class="form-control" id="p_name" name="p_name" placeholder="Smart Watch" autocomplete="additional-name">
                <span class="error-form text-danger name-error"></span>
            </div>
            <div class="product-description-cont">
                <label for="p_description" class="form-label">Product Description:</label>
                <textarea class="form-control" id="p_description" name="p_description" rows="3"></textarea>
            </div>
            <div class="product-price-cont">
                <label for="p_price" class="form-label">Product Price:</label>
                <input type="text" class="form-control" id="p_price" name="p_price" placeholder="30.19">
                <span class="error-form text-danger price-error"></span>
            </div>
            <div class="product-category-cont">
                <label for="categories" class="form-label">Category:</label>
                <select class="form-select" id="categories" name="categories">
                </select>
                <span class="error-form text-danger category-error"></span>
            </div>
            <div class="product-stock-cont">
                <label for="p_stock" class="form-label">Product Stock:</label>
                <input type="text" class="form-control" id="p_stock" name="p_stock" placeholder="5">
                <span class="error-form text-danger stock-error"></span>
            </div>
            <div class="product-image-cont">
                <label for="p_image" class="form-label">Product Image:</label>
                <input type="file" class="form-control" id="p_image" name="p_image" accept="image/*">
                <span class="error-form text-danger image-error"></span>
            </div>
            <div>
                <button type="submit" class="btn btn-primary product-submit">Submit</button>
            </div>
        </form>
    </div>
    <div class="toast-msg"></div>

</body>

<script src="./assets/scripts/cart.js"></script>
<script>
    function getCategories() {
        $.ajax({
            url: "./ajax/getFormCategory.php",
            type: "GET",
            success: function(data) {
                if (data.trim() == "There is no category found!!!") {
                    alert(data);
                } else {
                    $("#categories").html(`
                    <option value="" selected>Select Categories</option>
                    ${data}`);
                    $(".product-form-container .loader-form").hide();
                    $(".product-form-container .product-add").css("display", "flex");
                }
            }
        })
    }
    getCategories();
    $(document).ready(function() {
        $(".product-form-container").on("submit", ".product-add", function(e) {
            e.preventDefault();

            // toast function
            function showToast(message, type = "info", duration = 3000) {
                const $toast = $(".toast-msg");
                $toast.removeClass("toast-success toast-error toast-info");
                $toast.addClass("toast-" + type);
                $toast.text(message)
                    .show()
                    .css({
                        "opacity": "1",
                        "transform": "translateY(0)"
                    });

                // Hide after duration
                setTimeout(() => {
                    $toast.css({
                        "opacity": "0",
                        "transform": "translateY(-20px)"
                    });
                    setTimeout(() => $toast.hide(), 400);
                }, duration);
            }


            // errors inputs
            $(".name-error").text("");
            $(".price-error").text("");
            $(".category-error").text("");
            $(".stock-error").text("");
            $(".image-error").text("");
            const pName = e.target.elements.p_name.value;
            const pDescription = e.target.elements.p_description.value;
            const pPrice = e.target.elements.p_price.value;
            const pCategories = e.target.elements.categories.value;
            const pStock = e.target.elements.p_stock.value;
            const pImage = e.target.elements.p_image.files[0];

            const formData = new FormData();
            formData.append("category_id", pCategories);
            formData.append("name", pName);
            formData.append("description", pDescription);
            formData.append("price", pPrice);
            formData.append("stock", pStock);
            formData.append("image", pImage);
            // ajax
            $.ajax({
                url: "./ajax/addProductQuery.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function(data) {
                    if (data.status == "success") {
                        if (data.message) {
                            e.target.reset();
                            showToast(data.message, "success");
                        }
                    }
                    if (data.status == "error") {
                        if (data.message) {
                            showToast(data.message, "error");
                        }
                        if (data.errors.message) {
                            showToast(data.errors.message, "error");
                            $(".name-error").text(data.errors.message);
                        }
                        if (data.errors.name) {
                            $(".name-error").text(data.errors.name);
                        }
                        if (data.errors.price) {
                            $(".price-error").text(data.errors.price);
                        }
                        if (data.errors.category) {
                            $(".category-error").text(data.errors.category);
                        }
                        if (data.errors.stock) {
                            $(".stock-error").text(data.errors.stock);
                        }
                        if (data.errors.image) {
                            $(".image-error").text(data.errors.image);
                        }
                    }
                }
            })
        })
    })
</script>

</html>