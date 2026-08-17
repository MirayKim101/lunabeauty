@extends('layouts.other')
@section('content')
    <div class="container">
        <h1>{{ settings('name', 'services', 'Услуги') }}</h1>
        @forelse($categories as $category)
            <div class="container">
                <a href="{{ $category->getPath() }}">
                    {{ $category->name }}
                    <img src="{{ $category->image()->getFull() }}" width="400px">
                </a>
            </div>
        @empty
            <div class="">Категории отсутствуют</div>
        @endforelse
        @forelse($services as $service)
            <a href="{{ $service['alias'] }}">
            {{ $service->name }}
            </a>
        @empty
            <div class="">Услуги отсутствуют</div>
        @endforelse

        {{ $services->links() }}
    </div>
@endsection
