@if($items->count() > 0)
    @foreach($items as $item)

        <a href="{{ route('sale.index') }}" class="sale">
            <span class="sale__img">
            <img src="{{ asset($item->image()?->getPreview() ?? asset('/images/no_image.png'))}}" alt="">

            </span>
            <span class="date">
              до {{ $item->end_date_pretty }}
            </span>
            <span class="info">
                <h3>{{ $item->title }}</h3>
                <span>Подробности у администратора</span>
            </span>
        </a>
    @endforeach
@endif
