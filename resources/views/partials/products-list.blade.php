<div class="container pt-5">
    <div class="row align-items-center">

        @foreach($products as $product)
            <div class="col-3">
                <h4 class="mb-3">
                    Product #{{ $product['id'] }}
                    <span class="fw-bold rounded text-success float-end">&pound;{{ $product['cost'] / 100 }}</span>
                </h4>

                <div class="product input-group" data-id="{{ $product['id'] }}">
                    <input type="number" min="1" class="quantity form-control" placeholder="Quantity">
                    <div class="input-group-append">
                        <button class="add-to-basket btn btn-primary" type="button">Add</button>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>
