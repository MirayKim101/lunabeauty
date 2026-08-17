<section class="banner">
    <div class="banner__wrapper container">

        <div class="content">
            <div class="content__left">
                <div class="top">
                    @if(iblock()->getById(1)?->elements[0]?->title)
                        <h1>
                            {{iblock()->getById(1)?->elements[0]?->title}}
                        </h1>
                    @endif

                    <div class="buttons">
                        <a href="{{settings('book')}}" class="book">
                            Записаться
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17"
                                 fill="none">
                                <path d="M4.6405 3.97741H12.5955V11.9324"  stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.043 4.53014L3.97754 12.5956"  stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="#showcase" class="example">
                            Примеры работ
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17"
                                 fill="none">
                                <path d="M4.6405 3.97741H12.5955V11.9324"  stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.043 4.53014L3.97754 12.5956"  stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="mobile__slider">
                    <x-slider::slider-component view="slider-component-banner" code="banner"/>
                </div>
                <div class="bottom">
                    @if(iblock()->getById(1)?->elements[0]?->description)
                        <div class="info">
                            <h2>
                                О нас
                                <span></span>
                            </h2>
                            {!! iblock()->getById(1)?->elements[0]?->description !!}
                        </div>
                    @endif
                    <div class="address">
                        <a href="https://go.2gis.com/j05rO">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                                 fill="none">
                                <path
                                    d="M8.00012 1.5C5.51575 1.5 3.50012 3.41844 3.50012 5.78125C3.50012 8.5 6.50012 12.8084 7.60169 14.2966C7.64741 14.3594 7.70734 14.4105 7.77658 14.4457C7.84583 14.481 7.92243 14.4994 8.00012 14.4994C8.07782 14.4994 8.15442 14.481 8.22366 14.4457C8.29291 14.4105 8.35284 14.3594 8.39856 14.2966C9.50012 12.8091 12.5001 8.50219 12.5001 5.78125C12.5001 3.41844 10.4845 1.5 8.00012 1.5Z"
                                    stroke="#312621" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path
                                    d="M8 7.5C8.82843 7.5 9.5 6.82843 9.5 6C9.5 5.17157 8.82843 4.5 8 4.5C7.17157 4.5 6.5 5.17157 6.5 6C6.5 6.82843 7.17157 7.5 8 7.5Z"
                                    stroke="#312621" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            г. Новосибирск, ул. Немировича - Данченко, д.144а, 4 этаж
                        </a>
                        <a href="https://go.2gis.com/j05rO">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                                 fill="none">
                                <path
                                    d="M8.00012 1.5C5.51575 1.5 3.50012 3.41844 3.50012 5.78125C3.50012 8.5 6.50012 12.8084 7.60169 14.2966C7.64741 14.3594 7.70734 14.4105 7.77658 14.4457C7.84583 14.481 7.92243 14.4994 8.00012 14.4994C8.07782 14.4994 8.15442 14.481 8.22366 14.4457C8.29291 14.4105 8.35284 14.3594 8.39856 14.2966C9.50012 12.8091 12.5001 8.50219 12.5001 5.78125C12.5001 3.41844 10.4845 1.5 8.00012 1.5Z"
                                    stroke="#312621" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path
                                    d="M8 7.5C8.82843 7.5 9.5 6.82843 9.5 6C9.5 5.17157 8.82843 4.5 8 4.5C7.17157 4.5 6.5 5.17157 6.5 6C6.5 6.82843 7.17157 7.5 8 7.5Z"
                                    stroke="#312621" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Отель Gorskiy city
                        </a>
                    </div>
                </div>
            </div>


            <div class="content__right">
                <div class="top">
                    <x-slider::slider-component view="slider-component-banner" code="banner"/>
                </div>
                <div class="bottom">

                    <x-sale::active-component limit="1"/>

                    @if(iblock()->getById(1)?->elements[0]?->image())
                        <a href="{{route('sale.index')}}" class="image">
                            <img
                                src="{{iblock()->getById(1)?->elements[0]?->image()?->getFull() ?? asset('/images/no_image.png')}}"
                                alt="">
                        </a>
                    @endif
                </div>
            </div>
        </div>

    </div>
    <img class="banner__bg" src="{{asset('/images/banner_bg.png')}}" alt="">
</section>

