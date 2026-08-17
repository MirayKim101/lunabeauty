<section class="about" id="about">
    <div class="about__wrapper container">
        <div class="content">
            <div class="top">
                @if(iblock()->getById(2)?->elements[0]->image())
                    <div class="showcase">

                        <div class="showcase__image">
                            <img
                                src="{{iblock()->getById(2)?->elements[0]->image()?->getFull() ?? asset('/images/no_image.png')}}"
                                alt="Фотография салона">
                        </div>
                        <div class="showcase__advantages">
                            @foreach(iblock()->getById(2)?->elements as $el)

                                <div class="item">
                                    <span>{{$el->title}}</span>
                                    {!! $el->description !!}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="info">
                    <div class="heading">
                        <span class="heading__subtitle">О нас <span></span></span>
                        <h2>
                            Подробнее о салоне
                        </h2>
                    </div>
                    <div class="information">
                        <div class="caption">
                            @foreach(iblock()->getById(3)?->elements as $el)
                                {!! $el->description !!}
                            @endforeach

                        </div>
                        <div class="advantages__list">
                            @foreach(iblock()->getById(4)?->elements as $el)
                                <div class="item">
                                    <div class="item__image">
                                        <img src="{{$el->image()?->getFull()}}" alt="">
                                    </div>
                                    <div class="item__text">
                                        <h3>
                                            {{$el->title}}
                                        </h3>
                                        {!! $el->description !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <a href="#showcase" class="look__masters">
                            Смотреть мастеров
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                                <path d="M4.64062 3.97723H12.5956V11.9322"  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.043 4.52996L3.97754 12.5954"  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="bottom">
                <a href="#priceAndServices" class="link">Парикмахерский зал</a>
                <div class="decor">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5.56848 4.77308H15.1144V14.319" stroke="#CB957B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14.4515 5.43635L4.77295 15.1149" stroke="#CB957B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <a href="#priceAndServices" class="link">Ногтевой сервис</a>
                <a href="#priceAndServices" class="link">Услуги бровиста</a>
                <div class="decor">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5.56848 4.77308H15.1144V14.319" stroke="#CB957B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14.4515 5.43635L4.77295 15.1149" stroke="#CB957B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <a href="#priceAndServices" class="link">Услуги визажиста</a>
                <a href="#priceAndServices" class="link">Массажный зал</a>
                <div class="decor">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5.56848 4.77308H15.1144V14.319" stroke="#CB957B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14.4515 5.43635L4.77295 15.1149" stroke="#CB957B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <img class="about__bg" src="{{asset('/images/about_bg.png')}}" alt="">
</section>
