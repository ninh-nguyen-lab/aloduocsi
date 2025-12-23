
<section class="lc__main">
    <div class="lc__section section-cate-list p-t-32 p-b-16 p-b-md-8 p-t-md-16 bg-white">
        <div class="container p-x-md-0">
            <div class="lc__box-title txt-center p-l-md-10 m-b-16 m-b-md-12">
                <h2 class="fs-p-24 f-w-500 txt-gray-800 fs-p-md-20">Danh mục nổi bật</h2>
            </div>
            <div class="lc__box-content cate-list-tmp p-l-md-10 scrollX-mobile">
                @foreach($menu_outstanding->chunk(6) as $object_key => $object_chunk)
                <div class="row reset-row list{{$object_key + 1}}">
                    @foreach ($object_chunk as $outstanding)
                    
                    <div class="col-2 reset-col">
                        <div class="product hover-product transition bg-white radius-12 txt-center  m-b-md-8">
                            <a href="/{{$outstanding->parent->slug}}/{{ $outstanding->slug }}"
                                class="p-x-12 p-y-12 m-b-16 p-x-md-4 p-y-md-8 m-b-md-0">
                                <div class="product-image txt-center m-b-12 m-b-md-8">
                                    <picture>
                                        <img data-src="{{ $outstanding->image }}" alt="{{ $outstanding->name }}"
                                            class="limg" src="{{ $outstanding->image }}">
                                    </picture>
                                </div>
                                <div class="product-info txt-center">
                                    <h4 class="product-name truncate2 fs-p-16 txt-gray-700 hover-link fs-p-md-13">
                                        {{ $outstanding->name }}
                                    </h4>
                                    <div class="product-count txt-uppercase txt-gray-600 fs-p-14 block-none">
                                        {{ $outstanding->getProductCount() }} sản phẩm
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </div>


    <div class="lc__section section-product-block">
        <div class="lc__hotsale">
            <div class="container">
                <div class="lc__box-title txt-center">
                    <div class="u-flex justify-between align-items-center">
                        <h2 class="u-flex align-items-center fs-p-20 fs-p-md-16 txt-white">
                            <i class="fa fa-medkit m-r-8"></i>
                            Sản phẩm tăng sức đề kháng
                        </h2>
                    </div>
                </div>
                <div class="slide-container relative ">
                    <div
                        class="swiper-container cs-slide js-slide--hotsale swiper-container-initialized swiper-container-horizontal">
                        <div class="swiper-wrapper m-t-16" style="transform: translate3d(0px, 0px, 0px);">
                            @foreach ($product_by_resistance as $resistance)
                            <div class="swiper-slide lc-slide spTangDeKhang" style="width: 176px; margin-right: 24px;">
                                <div
                                    class="product txt-center bg-white box-full radius-12 p-x-12 p-y-12  p-x-md-8 p-y-md-8">
                                    <div class="product-image m-b-12 m-b-md-8">
                                        <a href="/{{ $resistance->menu->slug }}/{{ $resistance->id }}-{{ $resistance->slug }}.html"
                                            class="">
                                            <picture>
                                                <img src="{{ $resistance->avatar }}" alt="{{ $resistance->name }}">
                                            </picture>
                                        </a>
                                    </div>
                                    <div class="product-info txt-left" data-price="{{ $resistance->price }}">
                                        <h3 class=" truncate2 m-b-8 m-b-md-4" data-id="{{ $resistance->code }}">
                                            <a href="/{{ $resistance->menu->slug }}/{{ $resistance->id }}-{{ $resistance->slug }}.html"
                                                class="product-name  fs-p-16 txt-gray-700 hover-link fs-p-md-14">
                                                {{ $resistance->name }}
                                            </a>
                                        </h3>
                                        <div class="product-info__price txt-gray-700 fs-p-md-14 fs-p-16" data-unit="1" data-id="{{ $resistance->code }}">
                                            {!! \App\Helpers\Helper::price($resistance->price,
                                            $resistance->price_sale, $resistance->pack->name) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>
                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                    </div>
                    <div class="swiper-button-next sw-btn-next next block-none" tabindex="0" role="button"
                        aria-label="Next slide" aria-disabled="false">
                        <i class="fa fa-angle-right"></i>
                    </div>
                    <div class="swiper-button-prev sw-btn-prev prev block-none swiper-button-disabled" tabindex="0"
                        role="button" aria-label="Previous slide" aria-disabled="true">
                        <i class="fa fa-angle-left"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="lc__section p-t-32 p-t-md-16 bg-white">
        <div class="container p-x-md-0">
            <div class="lc__box-title txt-center p-l-md-10 m-b-16 m-b-md-12 p-x-md-10">
                <div class="u-flex justify-between align-items-center">
                    <h2 class="u-flex align-items-center fs-p-20 fs-p-md-16 txt-gray-800 f-w-500">
                        <i class="fa fa-fire icon-circle-primary bg-danger m-r-8"></i>
                        Bán Chạy Nhất
                    </h2>
                </div>
            </div>

            <div class="lc__box-content lc__box-product cate-list-tmp p-l-md-10 scrollX-mobile">
                @include('widgets.product-row', ['products' => $best_selling, 'class_col' => 'sp-banchay'])
            </div>
        </div>
    </div>


    <div class="lc__banner lc__banner-html m-t-16 m-t-md-0">
        <div class="container p-x-md-0">
            <div class="lc__banner-inner p-y-32 p-t-md-16 p-b-md-20 p-x-md-10">
                <div class="row no-gutters justify-between">

                    <div class="col-auto col-md-12">
                        <div class="banner-title-group txt-center m-b-md-12">
                            <div class="fs-p-40 f-w-900 txt-gray-800 fs-p-md-24">BẢO VỆ</div>
                            <div class="fs-p-28 txt-gray-600 fs-p-md-18">Sức khoẻ người thân</div>
                        </div>
                    </div>
                    <div class="col col-md-12">
                        <div class="banner-object-list">
                            <div class="row row-cols-md-3">
                                <div class="col-auto object-item p-x-lg-6 p-x-md-4">
                                    <div
                                        class="row align-items-center no-gutters bg-white radius-12 p-x-16 p-y-16 p-x-lg-8 p-x-md-12 p-y-md-12">
                                        <div class="col-auto col-md-12 object-icon m-r-24 m-r-lg-12 m-r-md-0 ">
                                            <picture> <img alt="" src="{{$banners['banner-object-list-1']->image}}"
                                                    data-src="{{$banners['banner-object-list-1']->image}}" class="limg">
                                            </picture>
                                        </div>
                                        <div class="col col-md-12 title-group">
                                            <div
                                                class="title txt-uppercase txt-gray-800 fs-p-20 f-w-500 m-b-4 fs-p-md-14 fs-p-xxs-13 m-b-md-0">
                                                {{$banners['banner-object-list-1']->name}}
                                            </div>
                                            <div class="lc__link"><a class="link link-icon link-sm"
                                                    href="{{$banners['banner-object-list-1']->link}}"><span
                                                        class="u-flex align-items-center fs-ui-14 fs-ui-md-12">Tìm
                                                        hiểu thêm <i
                                                            class="fa fa-angle-right m-l-8 fs-ui-13"></i></span>
                                                    <span class="f-w-500 none-block fs-ui-14 fs-ui-md-12"> Xem thêm
                                                    </span> </a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto object-item p-x-lg-6 p-x-md-4">
                                    <div
                                        class="row align-items-center no-gutters bg-white radius-12 p-x-16 p-y-16 p-x-lg-8 p-x-md-12 p-y-md-12">
                                        <div class="col-auto col-md-12 object-icon m-r-24 m-r-lg-12 m-r-md-0 ">
                                            <picture> <img alt="" src="{{ $banners['banner-object-list-2']->image }}"
                                                    data-src="{{ $banners['banner-object-list-2']->image }}"
                                                    class="limg"> </picture>
                                        </div>
                                        <div class="col col-md-12">
                                            <div class="title-group">
                                                <div
                                                    class="title txt-uppercase txt-gray-800 fs-p-20 f-w-500 m-b-4 fs-p-md-14 fs-p-xxs-13 m-b-md-0">
                                                    <span class="f-w-500 inline-none">{{
                                                        $banners['banner-object-list-2']->name }}</span> <span
                                                        class="f-w-500 none-block">NGƯỜI Già</span>
                                                </div>
                                                <div class="lc__link"><a class="link link-icon link-sm"
                                                        href="{{ $banners['banner-object-list-2']->link }}"><span
                                                            class="u-flex align-items-center fs-ui-14 fs-ui-md-12">Tìm
                                                            hiểu thêm <i
                                                                class="fa fa-angle-right m-l-8 fs-ui-13"></i></span>
                                                        <span class="f-w-500 none-block fs-ui-14 fs-ui-md-12"> Xem
                                                            thêm </span> </a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto object-item p-x-lg-6 p-x-md-4">
                                    <div
                                        class="row align-items-center no-gutters bg-white radius-12 p-x-16 p-y-16 p-x-lg-8 p-x-md-12 p-y-md-12">
                                        <div class="col-auto col-md-12 object-icon m-r-24 m-r-lg-12 m-r-md-0 ">
                                            <picture> <img alt="" src="{{ $banners['banner-object-list-3']->image }}"
                                                    data-src="{{ $banners['banner-object-list-3']->image }}"
                                                    class="limg"> </picture>
                                        </div>
                                        <div class="col col-md-12">
                                            <div class="title-group">
                                                <div
                                                    class="title txt-uppercase txt-gray-800 fs-p-20 f-w-500 m-b-4 fs-p-md-14 fs-p-xxs-13 m-b-md-0">
                                                    {{ $banners['banner-object-list-3']->name }}
                                                </div>
                                                <div class="lc__link"><a class="link link-icon link-sm"
                                                        href="{{ $banners['banner-object-list-3']->link }}"><span
                                                            class="u-flex align-items-center fs-ui-14 fs-ui-md-12">Tìm
                                                            hiểu thêm <i
                                                                class="fa fa-angle-right m-l-8 fs-ui-13"></i></span>
                                                        <span class="f-w-500 none-block fs-ui-14 fs-ui-md-12"> Xem
                                                            thêm </span> </a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="lc__section  p-t-16 bg-white section-tab">
        <div class="container p-x-md-0">
            <div class="lc__box-title txt-center p-l-md-10 m-b-16 m-b-md-0">
                <div class="u-flex no-gutters flex-wrap justify-between align-items-center">
                    <h2 class="col u-flex align-items-center fs-p-20 fs-p-md-16 txt-gray-800 f-w-500 m-b-md-8">
                        <i class="fa fa-users icon-circle-primary bg-primary m-r-8"></i>
                        Sản Phẩm Theo Đối Tượng
                    </h2>
                    <div class="lc__box-filter  col col-md-12">
                        <div class="u-flex align-items-center  no-gutters">
                            <div class="col-auto block-none">
                                <span class="fs-p-14 txt-gray-600 m-r-8">Lọc theo</span>
                            </div>
                            <div class="col-auto col-md-12">
                                <div class="tabs js-wrap-tab">
                                    <div class="tab-container swiper-container-initialized swiper-container-horizontal">
                                        <div class="tab-wrapper tab-item-filter">
                                            <div class="tabs-item  active tab1" rel="tab1">
                                                <span class="btn btn-sm btn-outline-gray circle">Trẻ em</span>
                                            </div>
                                            <div class="tabs-item  tab2" rel="tab2">
                                                <span class="btn btn-sm btn-outline-gray circle">Người cao
                                                    tuổi</span>
                                            </div>
                                            <div class="tabs-item  tab3" rel="tab3">
                                                <span class="btn btn-sm btn-outline-gray circle">Phụ nữ cho con
                                                    bú</span>
                                            </div>
                                        </div>
                                        <span class="swiper-notification" aria-live="assertive"
                                            aria-atomic="true"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lc__box-content lc__box-product cate-list-tmp p-l-md-10 scrollX-mobile">
                <div class="lc-tab  active" id="tab1" style="">
                    @include('widgets.product-row', ['products' => $product_by_object, 'class_col' => 'sp-ByObject'])
                </div>
                <div class="lc-tab " id="tab2" style="display: none;">
                    @include('widgets.product-row', ['products' => $product_by_object_old, 'class_col' =>
                    'sp-ByObject'])
                </div>
                <div class="lc-tab " id="tab3" style="display: none;">
                    @include('widgets.product-row', ['products' => $product_by_object_women, 'class_col' =>
                    'sp-ByObject'])
                </div>
            </div>
        </div>
    </div>

    <div class="lc__section section-news p-t-32 p-t-md-16 p-x-md-10 p-b-md-16 bg-white">
        <div class="container p-x-md-0">
            <div class="lc__box-title txt-center m-b-16 m-b-md-12">
                <div class="u-flex justify-between align-items-center">
                    <h2 class="u-flex align-items-center fs-p-20 fs-p-md-16 txt-gray-800 f-w-500">
                        <i class="fa fa-file-text-o icon-circle-primary bg-primary m-r-8"></i>
                        Góc Sức Khỏe
                    </h2>
                    <a href="/bai-viet" class="link">Xem tất cả</a>
                </div>
            </div>
            <div class="lc__box-content">
                <div class="row">
                    <div class="col-7 col-md-12">
                        <div class="lc__news-content m-b-md-16">
                            <div class="lc__body border-default bg-gray-100 radius-8">
                                @php
                                $first_news = $news->first();
                                @endphp
                                <div class="lc__news-thumbs m-b-12 m-b-md-8">
                                    <a href="/bai-viet/{{ $first_news->id }}-{{ $first_news->slug }}.html">
                                        <picture>
                                            <img data-src="{{ $first_news->image }}" alt="{{ $first_news->headline }}"
                                                class="limg" src="{{ $first_news->image }}">
                                        </picture>
                                    </a>
                                </div>
                                <div class="lc__news-head p-x-12 p-b-8">
                                    <div class="lc__news-content--title truncate2 m-b-4">
                                        <h3>
                                            <a class="txt-gray-700 fs-p-20 fs-p-md-16"
                                                href="/bai-viet/{{ $first_news->id }}-{{ $first_news->slug }}.html">
                                                {{ $first_news->headline }}
                                            </a>
                                        </h3>
                                    </div>
                                    <div class="lc__news-date fs-p-16 txt-gray u-flex align-items-center fs-p-md-14">
                                        <i class="fa fa-clock-o m-r-8 m-r-md-4"></i>
                                        <time> {{ $first_news->created_at->format('d-m-Y') }}</time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-5 col-md-12">
                        <div class="lc__news-list">
                            @php
                            $first_key = $news->keys()->first();
                            $shift_news = $news->forget($first_key);
                            @endphp
                            @foreach ($shift_news as $item_news)
                            <article class="lc__news-item">
                                <div class="u-flex no-gutters">
                                    <a href="/bai-viet/{{ $item_news->id }}-{{ $item_news->slug }}.html"
                                        class="lc__news-picture lc__news-picture-post m-r-12">
                                        <picture>
                                            <img data-src="{{ $item_news->image }}" alt="{{ $item_news->headline }}"
                                                class="limg radius-8" src="{{ $item_news->image }}">
                                        </picture>
                                    </a>
                                    <div class="col">
                                        <div class="lc__news-info">
                                            <div class="lc__news-title m-b-4 m-b-md-2">
                                                <h3 class="fs-p-16 truncate2 fs-p-md-14">
                                                    <a href="/bai-viet/{{ $item_news->id }}-{{ $item_news->slug }}.html"
                                                        class="txt-gray-800">{{ $item_news->headline }}</a>
                                                </h3>
                                            </div>
                                            <div class="lc__news-date txt-gray u-flex align-items-center">
                                                <i class="fa fa-clock-o m-r-4"></i> <time> {{
                                                    $item_news->created_at->format('d-m-Y') }}</time>
                                            </div>
                                            <div class="lc__news-tags block-none">
                                                @if (isset($item_news->category->parent))
                                                <a href="/bai-viet/{{ $item_news->category->parent->slug }}"
                                                    class="badge badge-xxs badge-sub-gray f-w-500 m-t-8">{{
                                                    $item_news->category->parent->name }}
                                                </a>
                                                @endif
                                                <a href="/bai-viet/{{ $item_news->category->slug }}"
                                                    class="badge badge-xxs badge-sub-gray f-w-500 m-t-8">{{
                                                    $item_news->category->name }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-group bg-gray-100 p-t-40 p-t-md-16">
    <div class="lc__section  m-b-16 m-b-md-8">
        <div class="container p-x-md-0">
            <div class="block__buy_later_products"></div>
        </div>
    </div>

    @include('widgets.section-method')

    <div class="banner-chuyen-trang-du-an p-b-32 p-t-md-16 p-b-md-0">
        <div class="container">
            <a href="{{$banners['banner-footer']->link}}">
                <img class="block-none"
                    src="{{$banners['banner-footer']->image}}"
                    alt="">
                <img class="none-block"
                    src="{{$banners['banner-footer']->image_m}}"
                    alt="">
            </a>
        </div>
    </div>

</section>