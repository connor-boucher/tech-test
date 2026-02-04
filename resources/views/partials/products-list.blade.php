<div class="container pt-5">
    <div class="row align-items-center">

        @foreach($products as $product)
            <div class="col-3">
                <h4 class="mb-3">
                    Product #{{ $product['id'] }}
                    @php
                        // Calculate the product cost (divides by 100
                        // as prices are stored as integers in the DB)
                        $productCost = number_format($product['cost'] / 100, 2);
                    @endphp
                    <span class="fw-bold rounded text-success float-end">&pound;{{ $productCost }}</span>
                </h4>

                <div class="product input-group" data-id="{{ $product['id'] }}">
                    <input type="number" min="1" class="quantity form-control" placeholder="Quantity">
                    <div class="input-group-append">
                        <button class="add-to-basket btn btn-primary" type="button">Add</button>
                    </div>
                </div>

                <span id="product-{{ $product->id }}-stock">Stock: {{ $product->stock }}</span>
            </div>
        @endforeach

    </div>
</div>
