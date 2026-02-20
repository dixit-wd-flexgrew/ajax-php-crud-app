<?php
include("./includes/header.php");


?>
<div class="product-cont container-fluid d-flex flex-column m-0">
    <div class="search-filter-cont justify-content-between">
        <form class="search-cont d-flex align-items-center" role="search">
            <input class="form-control me-2" id="search-product" name="search-product" type="search" placeholder="Search" aria-label="Search" />
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
        <button type="button" class="btn btn-danger px-5 py-2 clear-all-btn">
            Clear Filters
        </button>
        <form class="filter-cont d-flex align-items-center">
            <div class="d-flex gap-3 align-items-center">
                <label for="categories" class="form-label mb-0">Category:</label>
                <select class="form-select" id="categories" name="categories">
                </select>
            </div>
        </form>
    </div>
    <div class="spinner-border loader-form align-self-center mt-5" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="error-container text-center text-danger fw-bold mt-4"></div>
    <div class="product-row row m-0">
    </div>
</div>
<div class="toast-msg"></div>

<script src="./assets/scripts/search_filter.js"></script>
<script src="./assets/scripts/cart.js"></script>
<script>
    window.userType = "<?php echo $_SESSION['user_type'] ?? ''; ?>";

    function getAllProducts(page) {
        $.ajax({
            url: "./ajax/getAllProducts.php",
            type: "POST",
            data: {
                "page_no": page
            },
            dataType: "json",
            success: function(data) {
                if (data.status == "success") {
                    $(".product-cont .loader-form").hide();
                    $(".product-cont .search-filter-cont").css("display", "flex");
                    $(".product-cont .product-row").html(data.res).css("display", "flex");
                    $('.product-card[data-product-id="23"] .product-img').css("height", "300px");
                }
                if (data.status == "error") {
                    alert(data.res);
                }
            }
        })
    }
    $(document).ready(function() {
        getAllProducts();

        // pagination
        $(document).on("click", ".product-cont .pagination a", function(e) {
            e.preventDefault();

            const pageId = $(this).attr("id");

            $(".product-cont .product-row").hide();
            $(".product-cont .loader-form").css("display", "flex");

            if (window.searchMode && window.searchLocalMode) {
                searchProductFn(pageId);
            } else if (window.filterMode && window.filterLocalMode) {
                filterProductFn(pageId);
            } else {
                getAllProducts(pageId);
            }

            scrollTo("top", "0");
        });

        function getCategoryName() {
            $.ajax({
                url: "./ajax/getFormCategory.php",
                type: "GET",
                success: function(data) {
                    if (data.trim() == "There is no category found!!!") {
                        alert(data);
                    } else {
                        $("#categories").html(`
                    <option value="all" selected>Select Categories</option>
                    ${data}`);
                    }
                }
            });
        }
        getCategoryName();

        // single product
        $(document).on("click", ".product-card", function() {
            const productId = $(this).data("product-id");
            window.location = `./singleProduct.php?id=${productId}`;
        });

        // edit product
        $(document).on("click", ".product-card #edit-product", function(e) {
            e.preventDefault();
            e.stopPropagation();
            const productId = e.target.closest(".product-card").dataset.productId;
            window.location = `./editProduct.php?id=${productId}`;
        });
    })
</script>