$(document).ready(function () {
  window.searchMode = false;
  window.filterMode = false;
  window.currentSearchValue = "";
  window.currentFilterValue = "";
  window.productArray = [];
  window.searchLocalMode = false;
  window.filterLocalMode = false;

  function toggleClearButton() {
    if (window.searchMode || window.filterMode) {
      $(".clear-all-btn").show();
    } else {
      $(".clear-all-btn").hide();
    }
  }
  // search functionality
  $(document).on(
    "submit",
    ".product-cont .search-filter-cont .search-cont",
    function (e) {
      e.preventDefault();

      window.searchLocalMode = false;

      if (!window.filterLocalMode) {
        window.productArray = [];
      }

      window.currentSearchValue = $(this).find("#search-product").val().trim();

      if (window.currentSearchValue === "") return;

      $(".product-cont .product-row").hide();
      $(".product-cont .error-container").hide().html("");
      $(".product-cont .loader-form").css("display", "flex");

      window.searchMode = true;
      toggleClearButton();

      if (window.filterMode && window.filterLocalMode) {
        let searchedProducts = [];
        searchedProducts = window.productArray.filter((elem) =>
          elem.name
            .toLowerCase()
            .includes(window.currentSearchValue.toLowerCase()),
        );
        let output = "";
        if (searchedProducts.length > 0) {
          searchedProducts.forEach((elem) => {
            let imgPath = elem.image.slice(1);
            output += `<div class="product-col col-lg-4 pb-2">
                        <div class="card product-card d-flex flex-column" data-product-id="${elem.id}">
                          <div class="product-img-cont d-flex justify-content-center align-items-center">
                            <img src="${imgPath}" class="card-img-top product-img" alt="${elem.name}">
                          </div>
                          <div class="card-body">
                            <h5 class="card-title product-title">${elem.name}</h5>
                            <p class="card-text">${elem.description}</p>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                              <p class="category mb-0">${elem.category_name}</p>
                              <p class="stock mb-0">${elem.stock}</p>
                            </div>
                            <h4 class="price mb-0">$${elem.price}</h4>
                            <div class="d-flex justify-content-between mt-2">
                            <a href="#" id="add-to-cart" class="btn btn-primary">Add to cart</a>
                            ${
                              window.userType === "admin"
                                ? `<a href="#" id="edit-product" class="btn btn-success">Edit</a>`
                                : ""
                            }
                            </div>
                          </div>
                        </div>
                      </div>`;
          });
          $(".product-cont .loader-form").hide();
          $(".product-cont .error-container").hide().html("");
          $(".product-cont .product-row").html(output).css("display", "flex");
          $('.product-card[data-product-id="23"] .product-img').css(
            "height",
            "300px",
          );
        } else {
          $(".product-cont .loader-form").hide();
          $(".product-cont .error-container").show().html("No products found");
        }
        return;
      } else {
        searchProductFn(1);
        return;
      }
    },
  );
  // filter functionality
  $(document).on(
    "change",
    ".product-cont .search-filter-cont .filter-cont #categories",
    function (e) {
      e.preventDefault();

      window.filterLocalMode = false;

      window.currentFilterValue = $(this).val();

      if (window.currentFilterValue === "") return;

      $(".product-cont .product-row").hide();
      $(".product-cont .error-container").hide().html("");
      $(".product-cont .loader-form").css("display", "flex");

      window.filterMode = true;
      toggleClearButton();

      if (window.searchMode && window.searchLocalMode) {
        let filteredProducts = [];
        // if search first then locally data filter after search
        // if first filter value = all(select category) then search product from ajax else case cause window.searchMode and window.searchLocalMode and all other's are reset state
        if (window.currentFilterValue == "all") {
          filteredProducts = window.productArray;
        } else {
          filteredProducts = window.productArray.filter(
            (elem) => elem.category_id == window.currentFilterValue,
          );
        }
        let output = "";
        if (filteredProducts.length > 0) {
          filteredProducts.forEach((elem) => {
            let imgPath = elem.image.slice(1);
            output += `<div class="product-col col-lg-4 pb-2">
                        <div class="card product-card d-flex flex-column" data-product-id="${elem.id}">
                          <div class="product-img-cont d-flex justify-content-center align-items-center">
                            <img src="${imgPath}" class="card-img-top product-img" alt="${elem.name}">
                          </div>
                          <div class="card-body">
                            <h5 class="card-title product-title">${elem.name}</h5>
                            <p class="card-text">${elem.description}</p>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                              <p class="category mb-0">${elem.category_name}</p>
                              <p class="stock mb-0">${elem.stock}</p>
                            </div>
                            <h4 class="price mb-0">$${elem.price}</h4>
                            <div class="d-flex justify-content-between mt-2">
                            <a href="#" id="add-to-cart" class="btn btn-primary">Add to cart</a>
                            ${
                              window.userType === "admin"
                                ? `<a href="#" id="edit-product" class="btn btn-success">Edit</a>`
                                : ""
                            }
                            </div>
                          </div>
                        </div>
                      </div>`;
          });
          $(".product-cont .loader-form").hide();
          $(".product-cont .error-container").hide().html("");
          $(".product-cont .product-row").html(output).css("display", "flex");
          $('.product-card[data-product-id="23"] .product-img').css(
            "height",
            "300px",
          );
        } else {
          $(".product-cont .loader-form").hide();
          $(".product-cont .error-container")
            .show()
            .html("No products found in this category");
        }
      }
      // if direct click on filter switch category or if category = all(select category) then run this cause i want it...
      else {
        if (window.currentFilterValue == "all") {
          window.searchMode = false;
          window.filterMode = false;
          window.currentSearchValue = "";
          window.currentFilterValue = "";
          window.productArray = [];
          window.searchLocalMode = false;
          window.filterLocalMode = false;
          $(
            ".product-cont .search-filter-cont .search-cont #search-product",
          ).val("");
          getAllProducts();
          console.log("all");
          return;
        } else {
          filterProductFn(1);
        }
      }
    },
  );
  // clear button
  $(document).on("click", ".clear-all-btn", function () {
    window.searchMode = false;
    window.filterMode = false;
    window.currentSearchValue = "";
    window.currentFilterValue = "";
    window.productArray = [];
    window.searchLocalMode = false;
    window.filterLocalMode = false;

    $("#search-product").val("");
    $("#categories").val("all");
    $(".product-cont .error-container").hide().html("");

    $(this).hide();
    getAllProducts(1);
  });
});

function searchProductFn(page) {
  $(".product-cont .product-row").hide();
  $(".product-cont .loader-form").css("display", "flex");
  if (window.currentSearchValue != null && window.currentSearchValue != "") {
    $.ajax({
      url: "./ajax/searchProductQuery.php",
      type: "GET",
      data: {
        search: window.currentSearchValue,
        page_no: page,
      },
      dataType: "json",
      success: function (data) {
        if (data.status == "success") {
          $(".product-cont .loader-form").hide();
          $(".product-cont .error-container").hide().html("");
          $(".product-cont .product-row").html(data.res).css("display", "flex");
          $('.product-card[data-product-id="23"] .product-img').css(
            "height",
            "300px",
          );
          window.productArray = data.searchedArr;
          window.searchLocalMode = true;
        }
        if (data.status == "error") {
          window.searchLocalMode = true;
          if (data.message.name) {
            $(".product-cont .loader-form").hide();
            $(".product-cont .error-container").show().html(data.message.name);
          } else {
            $(".product-cont .loader-form").hide();
            $(".product-cont .error-container").show().html(data.message);
          }
        }
      },
    });
  }
}

function filterProductFn(page) {
  $(".product-cont .product-row").hide();
  $(".product-cont .loader-form").css("display", "flex");

  if (
    window.currentFilterValue != null &&
    window.currentFilterValue != "" &&
    window.currentFilterValue != "all"
  ) {
    $.ajax({
      url: "./ajax/filterProductQuery.php",
      type: "GET",
      data: {
        filter: window.currentFilterValue,
        page_no: page,
      },
      dataType: "json",
      success: function (data) {
        if (data.status == "success") {
          $(".product-cont .loader-form").hide();
          $(".product-cont .error-container").hide().html("");
          $(".product-cont .product-row").html(data.res).css("display", "flex");
          $('.product-card[data-product-id="23"] .product-img').css(
            "height",
            "300px",
          );
          window.productArray = data.filteredArr;
          window.filterLocalMode = true;
        }
        if (data.status == "error") {
          window.filterLocalMode = true;
          $(".product-cont .loader-form").hide();
          $(".product-cont .error-container").show().html(data.message);
        }
      },
    });
  }
}
