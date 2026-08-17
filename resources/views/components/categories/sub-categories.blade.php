@if($categories->count() > 0)
    @foreach($categories as $category)
        <div class="tabs__sub" data-category="{{ $category->id }}">
            @foreach($category->children as $child)
                <button class="tab__sub" data-category="{{ $category->id }}" data-child="{{ $child->id }}">
                    {{ $child->title }}
                </button>
            @endforeach
        </div>
    @endforeach
@endif
