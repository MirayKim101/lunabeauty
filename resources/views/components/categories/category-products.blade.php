@if($categories->count() > 0)
    @foreach($categories as $parent)
        @forelse($parent->children as $child)
            <div class="content__tab"  data-category="{{ $parent->id }}"  data-child="{{ $child->id }}">
                <x-categories.category-product :children="$child"/>
            </div>
        @empty
            <div class="content__tab-wrapper content-single" data-category="{{ $parent->id }}" style="display: none">
                <x-categories.partial.products-table :products="$parent->products"/>
            </div>
        @endforelse
    @endforeach
@endif
