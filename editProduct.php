<?php
include("./includes/header.php");


?>

<body>
    <div class="product-form-container d-flex flex-column">
        <div class="spinner-border loader-form align-self-center mt-5" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <nav aria-label="breadcrumb" class="custom-breadcrumb mb-5 mt-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page"><a href="./products.php">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Product</li>
            </ol>
        </nav>
        <form class="product-edit flex-column align-items-center gap-3" enctype="multipart/form-data">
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
            <div class="preview-img-cont"></div>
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
                }
            }
        })
    }
    getCategories();
    $(document).ready(function() {
        const params = new URLSearchParams(window.location.search);
        const id = params.get("id");
        // edit data fetching
        $.ajax({
            url: "./ajax/getEditFormData.php",
            type: "GET",
            data: {
                "pid": id
            },
            dataType: "json",
            success: function(data) {
                if (data.status == "error") {
                    alert("There is no Product Found!!!");
                }
                if (data.status == "success") {
                    $(".product-form-container .loader-form").hide();
                    $(".custom-breadcrumb").show();
                    $(".product-form-container .product-edit").css("display", "flex");

                    // edit form fill
                    $(".product-edit #p_name").val(data.res["name"])
                    $(".product-edit #p_description").val(data.res["description"])
                    $(".product-edit #p_price").val(data.res["price"])
                    $(".product-edit #p_stock").val(data.res["stock"])
                    $(".product-edit #categories").val(data.res["category_id"])

                    // preview image display
                    const imgPath = data.res["image"].slice(1);
                    const $img = $("<img>");
                    $img.attr("src", imgPath);
                    $img.addClass("img-fluid mb-3 edit-preview-img");
                    $(".preview-img-cont").append($img);

                    // if file change then preview also change
                    let oldUrl = null;
                    $(".product-edit #p_image").on("change", function(e) {
                        e.stopPropagation();
                        if (oldUrl) URL.revokeObjectURL(oldUrl);
                        const file = this.files[0];
                        if (!file) return;
                        oldUrl = URL.createObjectURL(file);
                        $(".edit-preview-img").attr("src", oldUrl);
                    });
                }
            }
        });
        $(".product-form-container").on("submit", ".product-edit", function(e) {
            e.preventDefault();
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
            formData.append("product_id", id);
            formData.append("category_id", pCategories);
            formData.append("name", pName);
            formData.append("description", pDescription);
            formData.append("price", pPrice);
            formData.append("stock", pStock);
            if(pImage && pImage != undefined){
                formData.append("image", pImage);
            }
            $.ajax({
                url: "./ajax/editProductQuery.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function(data) {
                    if (data.status == "success") {
                        if (data.message) {
                            console.log(data.message);
                            e.target.reset();
                            window.location.href = data.redirect;
                        }
                    }
                    if (data.status == "error") {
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
        });
    })
</script>