@if ($categories->count() > 0)
    @foreach($categories as $index => $category)
        <button class="tab__main {{ $index === 0 ? 'active' : '' }}" data-category="{{ $category->id }}">
            {{ $category->title }}
        </button>
    @endforeach
@endif
