<div id="product-{{ $item['product_id'] }}" class="item row align-items-center">
    <div class="col-7">
        Product {{ $item['product_id'] }}
    </div>

    <div class="col-5 text-end">
        <div class="row align-items-center">
            <div class="col-6">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text rounded-0" id="inputGroup-sizing-sm">Quantity</span>
                    </div>
                    <input id="product-{{ $item['product_id'] }}-quantity" type="number" min="0" data-id="{{ $item['product_id'] }}" class="basket-item-quantity form-control rounded-0" aria-label="Small" aria-describedby="inputGroup-sizing-sm" value="{{ $item['quantity'] }}" autocomplete="off">
                </div>
            </div>
            <div class="item-cost col-3">
                @php
                    // Calculate the total cost for the item
                    $productIndex = $item['product_id'] - 1;
                    $cost = $item->product->cost;
                    $totalCostForItem = $cost * $item['quantity'];
                @endphp
                &pound;{{ $totalCostForItem / 100 }}
            </div>
            <div class="col-3">
                <button data-id="{{ $item['product_id'] }}" class="delete-from-basket btn btn-danger w-100">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        </div>

    </div>
</div>
