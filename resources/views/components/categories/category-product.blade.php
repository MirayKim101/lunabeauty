@if($children->children->count())
    @foreach($children->children as $subchild)
        <div class="content__tab-wrapper">
            <div class="table__heading">
                <div class="title">
                    <h3>{{ $subchild->title }}</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none">
                        <path d="M5.24988 15.375L11.9999 8.625L18.7499 15.375"
                              stroke="#CB957B"
                              stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>
                @if($subchild->description)
                    {!! $subchild->description !!}
                @endif
            </div>
            <x-categories.partial.products-table :products="$subchild->products"/>
        </div>
    @endforeach
@else
    <div class="content__tab-wrapper">
        <x-categories.partial.products-table :products="$children->products"/>
    </div>
@endif
