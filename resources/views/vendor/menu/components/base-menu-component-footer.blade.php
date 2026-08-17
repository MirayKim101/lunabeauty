@if($items)
    <ul class="{{ $parentCss }}">
        @foreach($items as $item)
            <li class="{{ $item->children->count() > 0 ? 'has-sub-menu':''}}">
                <a class="{{ $item->isActive() ? 'active':'' }}" href="{{ $item->link() }}">
                    {{ $item->name }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M3.7124 3.18149H10.0764V9.54545" stroke="#312621" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9.63448 3.62367L3.18213 10.076" stroke="#312621" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                @if($item->children->count() > 0)
                    <x-menu::nested-menu-component :items="$item->children"/>
                @endif
            </li>
        @endforeach
    </ul>
@endif

