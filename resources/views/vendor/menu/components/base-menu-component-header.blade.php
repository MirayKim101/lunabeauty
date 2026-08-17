@if($items)
    <ul class="{{ $parentCss }}">
        @foreach($items as $item)
            <li class="{{ $item->children->count() > 0 ? 'has-sub-menu':''}}">
                <a class="{{ $item->isActive() ? 'active':'' }}" href="{{ $item->link() }}">
                    {{ $item->name }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M3.71216 3.18198H10.0761V9.54594" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9.63423 3.62319L3.18188 10.0755" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                @if($item->children->count() > 0)
                    <x-menu::nested-menu-component :items="$item->children"/>
                @endif
            </li>
        @endforeach
    </ul>
@endif

