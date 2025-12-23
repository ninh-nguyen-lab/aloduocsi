<div class="lc__section section-banner">
    <div class="swiper-container banner-slide swiper-container-initialized swiper-container-horizontal">
        <div class="swiper-wrapper"
            style="transform: translate3d(-9515px, 0px, 0px); transition-duration: 300ms;">
            @foreach ($sliders as $slider)
            <div class="swiper-slide" style="width: 1903px;">
                <a href="/{{ $slider->link }}">
                    <picture>
                        <source srcset="{{ $slider->image_m }}" media="(max-width: 768px)">
                        <img class="swiper-lazy swiper-lazy-loaded" alt="{{ $slider->name }}"
                            src="{{ $slider->image }}">
                    </picture>
                </a>
            </div>
            @endforeach
        </div>
        <div class="swiper-pagination none-block"></div>
        <div class="swiper-button-next slide-control btn-next" tabindex="0" role="button"
            aria-label="Next slide" aria-disabled="false">
            <i class="fa fa-angle-right" aria-hidden="true"></i>
        </div>
        <div class="swiper-button-prev slide-control btn-prev" tabindex="0" role="button"
            aria-label="Previous slide" aria-disabled="false">
            <i class="fa fa-angle-left" aria-hidden="true"></i>
        </div>
        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
    </div>
</div>