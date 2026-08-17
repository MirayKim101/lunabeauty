@extends('layouts.other')
@section('content')
    <section class="sales">
        <div class="sales__wrapper container">
            <h1>{{ settings('name', 'sale', 'Акции') }}</h1>
            <div class="content">
                @forelse($items as $item)
                    <article class="sale__item">
                        <div class="item__content">
                            <div class="left">
                                <div class="image">

                                    <img src="{{$item->image()?->getFull() ?? asset('/images/no_image.png')}}" alt="">

                                </div>
                                <span class="date">до {{ $item->end_date_pretty }}</span>
                                <h3 class="title">
                                    {{$item->title}}
                                </h3>
                            </div>
                            <div class="right">
                                <div class="description">
                                    {!! $item->text !!}
                                </div>
                                <div class="info">
                                    <a href="https://dikidi.net/901188?p=1.pi-po" class="book">
                                        Записаться
                                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                                             viewBox="0 0 17 17" fill="none">
                                            <path d="M4.64062 3.97748H12.5956V11.9324" stroke-width="2"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M12.0431 4.52996L3.97766 12.5954" stroke-width="2"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                    <div class="caption">
                                        <p>
                                            Подробности акции можно узнать у администратора по номеру:
                                        </p>
                                        @if(settings('phone'))
                                            <a href="tel:{{settings('phone')}}">{{settings('phone')}}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </article>
                @empty
                    <div class="">Записи отсутствуют</div>

                @endforelse
            </div>
        </div>
    </section>

@endsection
