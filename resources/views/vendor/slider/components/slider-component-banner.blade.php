<div class="banner__slider swiper">
    <div class="swiper-wrapper">
        @foreach($slides as $slide)
            <div class="swiper-slide banner__slider-slide">
                <div class="content">
                    <img src="{{$slide->image()?->getFull() ?? asset('/images/no_image.png')}}" alt="">
                </div>
            </div>
        @endforeach
    </div>

    <div class="banner__slider-control">
        <button class="prev">
            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="16" viewBox="0 0 9 16" fill="none">
                <path d="M7.75 1L1 7.75L7.75 14.5" stroke="#CB957B" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
        </button>
        <button class="next">
            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="16" viewBox="0 0 9 16" fill="none">
                <path d="M1 1L7.75 7.75L1 14.5" stroke="#CB957B" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</div>
