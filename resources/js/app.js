import "./bootstrap";

$.ajaxSetup({
    // For transparency, I used ChatGPT to generate this snippet.
    // It simply provides the CSRF token for all future ajax queries
    headers: {
        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content")
    },
    success: function() { location.reload(); },
    error: console.warn,
});

// Only assign handlers once DOM loaded
$(document).ready(() => {

    $("#clear-basket").on("click", function() {
        // Ask the user if they are sure they want to clear their basket
        if (!confirm("Are you sure you want to clear the basket?"))
            return;

        // Make a post request to the endpoint
        $.ajax({
            url: clearBasketRoute, // value passed via Blade file
            type: "POST",
        });
    });

    $(".add-to-basket").on("click", function() {
        // Find the parent class for its metadata
        const product = $(this).closest(".product");

        // No point updating quantity if an invalid selection is made
        if (product.find(".quantity").val() <= 0)
            return

        // Append the item to the user's basket
        $.ajax({
            url: addToBasketRoute, // value passed via Blade file
            type: "POST",
            dataType: "json",
            data: {
                product_id: product.data("id"),
                quantity: product.find(".quantity").val(),
            },
        });
    });

    $(".delete-from-basket").on("click", function() {
        // Find the parent class for its metadata
        const productId = $(this).data("id");

        // Remove the item from the user's basket
        $.ajax({
            url: deleteFromBasketRoute, // value passed via Blade file
            type: "POST",
            dataType: "json",
            data: {
                product_id: productId,
            },
        });
    });

    $(".basket-item-quantity").on("change", function() {
        const productId = $(this).data("id");
        const productQuantity = $(this).val();

        // Update the quantity in basket
        $.ajax({
            url: updateBasketRoute,
            type: "POST",
            dataType: "json",
            data: {
                product_id: productId,
                quantity: productQuantity,
            },
        });
    })

});
