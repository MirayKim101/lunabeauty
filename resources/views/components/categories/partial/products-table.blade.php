@if($products->count() > 0)
    <div class="table">
        <div class="table__header">
            <div class="col__head name">Название услуги</div>
            <div class="col__head time">Время</div>
            <div class="col__head price">Стоимость</div>
        </div>

        <div class="table__row">
            @foreach($products as $product)
                <div class="table__row-wrapper">
                    <div class="col__row name">
                        {{ $product->title }} {!! $product->description !!}
                    </div>
                    <div class="col__row time">{{ $product->time }}</div>
                    <div class="col__row price">{{ $product->price }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endif
