@extends('layouts.other')
@section('content')
    <div class="container">
        <h1>{{ $category['name'] }}</h1>
        @forelse($services as $service)
            <a href="{{ $service->getPath() }}">
                {{ $service->name }}
            </a>
        @empty
            <div class="">Услуги отсутствуют</div>
        @endforelse

        {{ $services->links() }}
    </div>
@endsection
