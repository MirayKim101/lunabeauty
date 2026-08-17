<article class="specialists__item">
    <div class="image">
        <img src="{{$item->image()?->getFull() ?? asset('/images/no_image.png')}}"
             alt="">
    </div>

    <div class="content">
        <div class="heading">
            <h3>
                {{ $item->title }}
            </h3>
            @if($profession = $item->profession)
                <span>
                    {{ $profession }}
                </span>
            @endif

        </div>
        <div class="info">
            <div class="info__description">
                {!!  $item->text !!}
            </div>
            <div class="info__slider">

                <div class="slider swiper">
                    <div class="swiper-wrapper">
                        @foreach($item->gallery() as $img)
                            <div class="swiper-slide">
                                <a href="{{ $img?->getFull() ?? asset('/images/no_image.png') }}"
                                   data-fancybox="master-{{ $item->id }}"
                                   class="image">
                                    <img
                                        src="{{$img?->getFull() ?? asset('/images/no_image.png')}}"
                                        alt="Работы мастера">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>


            </div>
            <a href="javascript:void(0);" data-gallery="master-{{ $item->id }}" class="info__link">
                Смотреть работы мастера
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                     viewBox="0 0 17 17" fill="none">
                    <path d="M4.64062 3.97741H12.5956V11.9324"
                          stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round"/>
                    <path d="M12.0431 4.53014L3.97766 12.5956"
                          stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
        <img class="content__bg" src="{{asset('/images/specialist_bg.png')}}" alt="">
    </div>

</article>
