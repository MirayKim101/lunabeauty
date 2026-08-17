@if($categories->count() > 0)
    <section class="services" id="priceAndServices">
        <div class="services__wrapper container">
            <div class="content">
                <div class="heading">
                <span class="heading__subtitle">
                    Услуги
                    <span></span>
                </span>
                    <h2 class="heading__title">
                        Салон «LUNA» предлагает широкий <span>спектр услуг для вас</span>
                    </h2>
                </div>
                <div class="contents">
                    <div class="tabs">
                        <div class="tabs__main">
                            <x-categories.main-category :categories="$categories"/>

                        </div>

                        <x-categories.sub-categories
                            :categories="$categories"/>
                    </div>

                    <div class="content">
                        <x-categories.category-products :categories="$categories"/>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endif
