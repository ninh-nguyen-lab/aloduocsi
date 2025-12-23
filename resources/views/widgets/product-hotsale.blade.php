<div class="lc-hotsale_inner">
    <div class="lc-hotsale_title u-flex justify-between align-items-center">
        <h2 class="u-flex align-items-center fs-p-20 fs-p-md-16 txt-white">
            <i class="fa fa-fire icon-circle-primary bg-danger m-r-8"></i>
            Bán Chạy Nhất
        </h2>
    </div>
    <div class="slide-container relative">
        <div
            class="swiper-container cs-slide js-slide--hotsale swiper-container-initialized swiper-container-horizontal">
            <div class="swiper-wrapper m-t-16"
                style="transform: translate3d(0px, 0px, 0px);">
                @foreach ($hot_products as $hot_product)
                <div class="swiper-slide lc-slide" style="width: 226px;">
                    <div
                        class="product p-x-12 p-y-12 txt-center bg-white box-full radius-12 p-x-md-8 p-y-md-8">
                        <div class="product-image m-b-12 m-b-md-8">
                            <a href="/{{ isset($menu->parent->slug) ? $menu->parent->slug : $menu->slug }}/{{ $hot_product->id }}-{{ $hot_product->slug }}.html">
                                <picture>
                                    <img src="{{ $hot_product->avatar }}"
                                        alt="{{ $hot_product->name }}">
                                </picture>
                            </a>
                        </div>
                        <div class="product-info txt-left m-b-8 m-b-md-4">
                            <h3 class="m-b-8 m-b-md-4">
                                <a class="product-detail__name truncate2 fs-p-16 txt-gray-700 hover-link fs-p-md-14"
                                    href="/{{ isset($menu->parent->slug) ? $menu->parent->slug : $menu->slug }}/{{ $hot_product->id }}-{{ $hot_product->slug }}.html">
                                    {{ $hot_product->name }}
                                </a>
                            </h3>
                            <div class="product-info__price txt-gray-700 fs-p-md-14 fs-p-16">
                                {!! \App\Helpers\Helper::price($hot_product->price, $hot_product->price_sale, $hot_product->pack->name) !!}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <span class="swiper-notification" aria-live="assertive"
                aria-atomic="true"></span>
        </div>
        <div class="swiper-button-next sw-btn-next next block-none" tabindex="0"
            role="button" aria-label="Next slide" aria-disabled="false">
            <i class="fa fa-angle-right"></i>
        </div>
        <div class="swiper-button-prev sw-btn-prev prev block-none swiper-button-disabled"
            tabindex="0" role="button" aria-label="Previous slide" aria-disabled="true">
            <i class="fa fa-angle-left"></i>
        </div>
    </div>
</div>