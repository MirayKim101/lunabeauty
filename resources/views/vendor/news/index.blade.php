@extends('layouts.other')
@section('content')


    <section class="specialists__all">
        <div class="specialists__all-wrapper container">
            <h1>Результаты работ наших мастеров</h1>
            <div class="specialists__all-list">
                @foreach($news as $item)
                    @include('news::partial.news', ['news' => $item])
                @endforeach
            </div>
        </div>

    </section>
@endsection
