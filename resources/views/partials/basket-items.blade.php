<div class="container pt-5">
    <div id="basket" class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-6">
                    <h4 class="m-0">Basket Items</h4>
                </div>
                <div class="col-6 text-end">
                    <button id="clear-basket" class="btn btn-secondary">Clear Basket</button>
                </div>
            </div>

        </div>
        @foreach ($items as $item)            
            <div class="card-body">
                @include('partials.basket-item')
            </div>
        @endforeach
    </div>
</div>
