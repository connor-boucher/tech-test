import "./bootstrap";

$.ajaxSetup({
    // For transparency, I used ChatGPT to generate this snippet.
    // It simply provides the CSRF token for all future ajax queries
    headers: {
        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content")
    },
    error: console.warn,
});

function deleteItemFromBasket(product) {
    let item = product.closest(".card-body");
    item.remove();
}

function updateItemCost(product, cost, quantity) {
    const totalCost = cost * quantity / 100;
    product.find(".item-cost").html(`&pound;${totalCost}`);
}

// Only assign handlers once DOM loaded
$(document).ready(() => {

    $(".add-to-basket").on("click", function() {
        // Find the parent class for its metadata
        const product = $(this).closest(".product");
        const productId = product.data("id");
        const productQuantity = product.find(".quantity").val();

        // No point updating quantity if an invalid selection is made
        if (product.find(".quantity").val() <= 0)
            return

        // Append the item to the user's basket
        $.ajax({
            url: addToBasketRoute, // value passed via Blade file
            type: "POST",
            dataType: "json",
            data: {
                product_id: productId,
                quantity: productQuantity,
            },
            success: function (data) {
                if (data.operation == "add") {
                    // Add the new item to the basket...
                    $("#basket").append(`
                        <div class="card-body">
                            ${data.element}
                        </div>`
                    );
                } else {
                    // or if it were already there, update it
                    const basketItem = $(`#product-${productId}`)
                    updateItemCost(basketItem, data.cost, data.quantity);
                }
            }
        });
    });

    $("#basket").on("click", "#clear-basket", function() {
        // Ask the user if they are sure they want to clear their basket
        if (!confirm("Are you sure you want to clear the basket?"))
            return;

        // Make a post request to the endpoint
        $.ajax({
            url: clearBasketRoute, // value passed via Blade file
            type: "POST",
            success: function () {
                // Delete all items in basket
                $("#basket").find(".item").each((i, item) => {
                    deleteItemFromBasket(item);
                });
            },
        });
    });

    $("#basket").on("click", ".delete-from-basket", function() {
        // Find the parent class for its metadata
        const product = $(this);
        const productId = $(this).data("id");

        // Remove the item from the user's basket
        $.ajax({
            url: deleteFromBasketRoute, // value passed via Blade file
            type: "POST",
            dataType: "json",
            data: {
                product_id: productId,
            },
            success: function() {
                deleteItemFromBasket(product);
            },
        });
    });

    $("#basket").on("change", ".basket-item-quantity", function() {
        const basketItem = $(this).closest(".item");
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
            success: function(data) {
                // Update cost label
                updateItemCost(basketItem, data.cost, data.quantity);

                // Delete the item if it is no longer in the basket
                if (productQuantity == 0)
                    deleteItemFromBasket(basketItem);
            }
        });
    })

});
