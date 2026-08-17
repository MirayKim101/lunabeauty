@if($news->count() > 0)
    <section class="specialists" id="showcase">
        <div class="specialists__wrapper container">
            <div class="heading">
                <span class="heading__subtitle">
                    Галерея работ
                    <span></span>
                </span>
                <h2 class="heading__title">
                    Результаты работ наших мастеров
                </h2>
            </div>

            <div class="content">
                <div class="slider">
                    <div class="specialists__slider swiper">
                        <div class="swiper-wrapper">
                            @foreach($news as $item)
                                <div class="swiper-slide">
                                    @include('news::partial.news', ['news' => $item])
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button class="slider__prev">
                        <img src="{{asset('/images/left__arrow.png')}}" alt="">
                    </button>
                    <button class="slider__next">
                        <img src="{{asset('/images/right__arrow.png')}}" alt="">
                    </button>
                </div>
                <div class="links">
                    @if(settings('vk'))
                        <a href="{{settings('vk')}}" class="links__social">
                    <span>
                    Подписывайтесь на нас в социальных сетях и следите за обновлениями
                    </span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="67" height="67" viewBox="0 0 67 67"
                                 fill="none">
                                <path d="M18.5618 15.9099H50.3816V47.7297" stroke="#FDFFFE" stroke-width="6"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M48.1719 18.1198L15.9102 50.3816" stroke="#FDFFFE" stroke-width="6"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <img src="{{asset('/images/vk.png')}}" alt="">
                        </a>
                    @endif
                    <a href="{{route('news.index')}}" class="links__all">
                        Посмотреть все работы
                        <svg xmlns="http://www.w3.org/2000/svg" width="67" height="67" viewBox="0 0 67 67" fill="none">
                            <path d="M18.5615 15.91H50.3813V47.7298" stroke="#FDFFFE" stroke-width="6"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M48.1717 18.12L15.9099 50.3817" stroke="#FDFFFE" stroke-width="6"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endif

