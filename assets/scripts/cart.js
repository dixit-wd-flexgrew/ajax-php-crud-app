// go to cart page on header
$(".navbar-cont .cart-icon-cont").click(function () {
  window.location.href = "./carts.php";
});

const cartVal = $(".navbar-cont .cart-icon-cont .cart-icon-count");
function getCartCounter() {
  $.ajax({
    url: "./ajax/cartCountQuery.php",
    type: "GET",
    dataType: "json",
    success: function (data) {
      if (data.status === "success") {
        cartVal.text(data.qty);
      }
      if (data.status === "error") {
        console.log(data.message);
      }
    },
  });
}
getCartCounter();

// add to cart button
$(document).on("click", ".product-card #add-to-cart", function (e) {
  e.preventDefault();
  e.stopPropagation();
  const productId = Number($(this).closest(".product-card").data("product-id"));
  function showToast(message, type = "info", duration = 3000) {
    const $toast = $(".toast-msg");
    if (!$toast.length) return;

    $toast
      .removeClass("toast-success toast-error toast-info show")
      .addClass("toast-" + type)
      .text(message);

    // force reflow
    $toast[0].offsetHeight;

    $toast.addClass("show");
    console.log($toast.length);
    setTimeout(() => {
      $toast.removeClass("show");
    }, duration);
  }

  $.ajax({
    url: "./ajax/addCartQuery.php",
    type: "POST",
    data: {
      product_id: productId,
      quantity: 1,
      mode: "add",
    },
    dataType: "json",
    success: function (data) {
      if (data.status === "success") {
        if (data.run === true) {
          getCartCounter();
        }
        showToast(data.message, "success");
      }
      if (data.status === "error") {
        showToast(data.message, "error");
      }
    },
  });
});

// 0 quantity pe disabled minus
function initCartButtons() {
  $(".cart-card").each(function () {
    const cartCard = $(this);
    const qtySpan = cartCard.find(".set-quantity");
    const minusToggle = cartCard.find(".cart-minus");
    const plusToggle = cartCard.find(".cart-plus");

    let currentQty = parseInt(qtySpan.text());

    minusToggle.prop("disabled", currentQty === 1);
    plusToggle.prop("disabled", currentQty === 5);
  });
}

// remove cart
$(document).on("click", ".cart-card .clear-cart", function(e) {
  e.preventDefault();
  // console.log("hey ")

  const cartCard = $(this).closest(".cart-card");
  const cartId = cartCard.data("cart-id");

  function showToast(message, type = "info", duration = 1000) {
      const $toast = $(".toast-msg");
      if (!$toast.length) return;

      $toast
        .removeClass("toast-success toast-error toast-info show")
        .addClass("toast-" + type)
        .text(message);

      // force reflow
      $toast[0].offsetHeight;

      $toast.addClass("show");
      setTimeout(() => {
        $toast.removeClass("show");
      }, duration);
  }

    $.ajax({
      url: "./ajax/deleteCartQuery.php",
      type: "POST",
      data: {
        cart_id: cartId
      },
      dataType: "json",
      success: function(data) {
        if (data.status === "success") {
          showToast(data.message, "success");
          if (typeof reloadCartUI === "function") {
            reloadCartUI();
          }
        }
        if (data.status === "error") {
          showToast(data.message, "error");
          if (typeof reloadCartUI === "function") {
            reloadCartUI();
          }
        }
      },
    });
});

// quantity submit on cart page
$(document).on("click", ".cart-card .set-quantity-cont", function (e) {
  e.preventDefault();

  const cartCard = $(this).closest(".cart-card");
  const qtySpan = cartCard.find(".set-quantity");
  let currentQty = parseInt(qtySpan.text());
  const minusToggle = cartCard.find(".cart-minus");
  const plusToggle = cartCard.find(".cart-plus");

  if ($(e.target).closest(".cart-plus").length) {
    if (currentQty <= 4) {
      currentQty++;
      // qtySpan.text(currentQty);
    }
  }

  if ($(e.target).closest(".cart-minus").length) {
    if (currentQty > 1) {
      currentQty--;
      // qtySpan.text(currentQty);
    }
  }

  qtySpan.text(currentQty);
  minusToggle.prop("disabled", currentQty === 1);
  plusToggle.prop("disabled", currentQty === 5);

  // submit quantity to cart
  // if ($(e.target).closest("#cart-qty-submit").length > 0) {
    $(".cart-cont .loader-form").css("display", "flex");
    $(".cart-cont .cart-row").css("display", "none");
    const productId = cartCard.data("product-id");
    // const existingQty = parseInt(cartCard.find(".quantity span").text());
    // const newQty = currentQty + existingQty;
    const newQty = currentQty;

    function showToast(message, type = "info", duration = 1000) {
      const $toast = $(".toast-msg");
      if (!$toast.length) return;

      $toast
        .removeClass("toast-success toast-error toast-info show")
        .addClass("toast-" + type)
        .text(message);

      // force reflow
      $toast[0].offsetHeight;

      $toast.addClass("show");
      setTimeout(() => {
        $toast.removeClass("show");
      }, duration);
    }

    // AJAX call to update DB
    $.ajax({
      url: "./ajax/addCartQuery.php",
      type: "POST",
      data: {
        product_id: productId,
        quantity: newQty,
        mode: "set",
      },
      dataType: "json",
      success: function (data) {
        if (data.status === "success") {
          // if (data.run === true) {
          //   getCartCounter();
          // }
          showToast(data.message, "success");
          if (typeof reloadCartUI === "function") {
            reloadCartUI();
          }
        }
        if (data.status === "error") {
          showToast(data.message, "error");
          if (typeof reloadCartUI === "function") {
            reloadCartUI();
          }
        }
      },
    });
  // }
});
