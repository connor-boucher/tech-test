import "./bootstrap";

$.ajaxSetup({
    // For transparency, I used ChatGPT to generate this snippet.
    // It simply provides the CSRF token for all future ajax queries
    headers: {
        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content")
    },
    error: console.warn,
});

// Removes a basket item from the DOM
function deleteItemFromBasket(product) {
    product.closest(".card-body").remove();
}

// Updates the cost of basket items
function updateItemCost(product, cost, quantity) {
    // Calculate the total cost, dividing by 100
    // as prices are stored as integers
    const totalCost = (cost * quantity / 100).toFixed(2);

    // Redraw the cost label
    product.find(".item-cost").html(`&pound;${totalCost}`);
}

// Updates the stock labels below products
function updateStock(productId, stock) {
    $(`#product-${productId}-stock`).text(`Stock: ${stock}`);
}

// Updates the quantity labels on basket items
function updateQuantity(productId, quantity) {
    let quantityLabel = $(`#product-${productId}-quantity`);

    // Update the data and metadata for the quantity field
    quantityLabel.val(quantity);
    quantityLabel.data("previous", quantity);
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

                // Ensure the stock and quantity labels are corrected
                updateStock(productId, data.stock_remaining);
                updateQuantity(productId, data.quantity);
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
            success: function (data) {
                // Delete all items in basket
                $("#basket").find(".item").each((i, item) => {
                    deleteItemFromBasket(item);
                });

                // Update the stock for each deleted item
                data.items.forEach(function (item) {
                    updateStock(item.product_id, item.stock);
                })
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
            success: function(data) {
                // Update the UI
                deleteItemFromBasket(product);
                updateStock(productId, data.stock_remaining);
            },
        });
    });

    // Track the previous basket item quantity so the difference
    // can be calculated on update.
    $("#basket").find(".basket-item-quantity").each(function() {
        $(this).data("previous", parseInt($(this).val()) || 0);
    });

    $("#basket").on("change", ".basket-item-quantity", function() {
        const basketItem = $(this).closest(".item");
        const productId = $(this).data("id");

        // Use input field metadata to calculate the change.
        // This is because the server uses relative values
        // to adjust quantity, not absolute ones.
        const oldProductQuantity = parseInt($(this).data("previous")) || 0;
        const newProductQuantity = parseInt($(this).val()) || 0;
        const productQuantityDifference = newProductQuantity - oldProductQuantity;

        // Update the field's metadata
        $(this).data("previous", newProductQuantity);

        // Update the quantity in basket
        $.ajax({
            url: updateBasketRoute,
            type: "POST",
            dataType: "json",
            data: {
                product_id: productId,
                quantity: productQuantityDifference,
            },
            success: function(data) {
                // Update cost and stock labels
                updateItemCost(basketItem, data.cost, data.quantity);
                updateStock(productId, data.stock_remaining);

                // Delete the item if it is no longer in the basket
                if (newProductQuantity <= 0)
                    deleteItemFromBasket(basketItem);
            },
            error: function() {
                // If an error occurs, ensure the quantity data is
                // corrected in the UI
                updateQuantity(productId, oldProductQuantity);
            }
        });
    })

});
