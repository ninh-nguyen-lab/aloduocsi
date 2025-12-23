@section('custom-css')
@endsection
@extends('layouts.main')
@section('main-content')
<section class="lc__wrapper relative">
    <div class="lc__section banner-dsnt position-relative">
        <div class="container">
            <div class="dsnt-inner">
                <div class="row align-items-center m-x-0">
                    <div class="col col-md-12 cs-col p-x-0">
                        <div class="banner-content">
                            <p class="banner-title txt-white fs-p-32 fs-p-lg-28 fs-p-md-24 m-b-md-8 f-w-500">Hệ
                                Thống Nhà Thuốc Trên Toàn Quốc</p>
                            <p class="txt-white">Thời gian hoạt động: 6:00 - 23:00 hằng ngày <br
                                    class="none-block">(Thay đổi tùy theo từng nhà thuốc)</p>
                        </div>
                    </div>
                    <div class="col col-md-12 cs-col p-x-0">
                        <div class="banner-image txt-center">
                            <picture>
                                <source media="(max-width: 992px)" srcset="/frontend/images/banner/imagesmb-dsnt.png"
                                    sizes="">
                                <img src="/frontend/images/banner/images-dsnt.png" alt="">
                            </picture>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="lc__dsnt m-b-md-12 p-b-40 p-b-md-0">
        <div class="container">
            <div class="lc__dsnt-inner p-t-24 p-t-md-0">
                <div class="row no-gutters">
                    <div class="col-4 col-md-12">
                        <div class="lc__section lc__dsnt-list p-l-24 p-r-20 p-x-md-0 mb-fixed">
                            <div class="lc__tab tab-location  active  all-shop" id="tab1">
                                <div class="location-block m-t-16 m-t-md-0">
                                    <div class="feature__location">
                                        <div
                                            class="feature__location-inner check-form radius-8 box-full p-x-12 scrollbar js-check-list">
                                            <div class="feature__location-title p-x-12 p-t-12 p-b-8">
                                                <p class="f-w-500 txt-gray-700 fs-p-14">
                                                    Hân hạnh phục vụ quý khách tại các địa điểm sau:
                                                </p>
                                            </div>
                                            @foreach ($stores as $store)
                                            <div class="address-item relative b-b-100 p-y-8 shop__item {{ ($store->slug == $store_detail->slug) ? "active" : "" }}"
                                                aria-tab="block2">
                                                <div class="radio radio-sm choose-shop {{ ($store->slug == $store_detail->slug) ? "checked" : "" }} " data-id="{{ $store->id }}"
                                                    data-slug="{{ $store->slug }}">
                                                    <label class="u-flex" for="radioShopId{{ $store->id }}">
                                                        <input type="radio" class="m-t-0" value="{{ $store->id }}" name="cuahang_id"
                                                            id="radioShopId{{ $store->id }}">
                                                        <div class="address-name">
                                                            <div class="lct-txt fs-p-14">
                                                                <a href="{{ $store->slug }}" class="txt-gray-700">
                                                                    <p>{{ $store->address }}</p>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                            @endforeach
                                            <div class="rs-view text-center u-flex justify-center p-y-8 p-x-12"
                                                style="display: none;">
                                                <a class="link link-icon link-xs js-loadMore"> Xem thêm <span
                                                        class="m-x-4 hidden">7</span> nhà thuốc
                                                    <i class="fa fa-chevron-down m-l-4 fs-ui-12"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="lc__tab tab-location  near-shop" id="tab2">
                                <div class="location-block m-t-16 m-t-md-0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-8 col-md-12 tab-fixed p-x-md-10 bg-white active">
                        <div class="lc__section p-t-24 p-t-md-0 p-x-md-10">
                            <a
                                class="heading-back txt-white fs-p-20 none-block p-y-md-8 p-x-md-24  txt-center sticky-top js-back">
                                <i class="fa fa-angle-left fs-ui-16 position-absolute"></i>Thông Tin Nhà Thuốc
                            </a>
                            <div class="lc__dsnt-info active" id="block2" style="">
                                <div class="shop__image">
                                    <picture>
                                        <img src="{{ $store_detail->image }}" class="radius-12 radius-none" alt="">
                                    </picture>
                                </div>
                                <div class="shop__logo txt-center relative">
                                    <div class="logo-item">
                                        <img src="/frontend/images/banner/dsnt-logo.svg" alt="">
                                    </div>
                                </div>
                                <h1
                                    class="fs-p-20 txt-gray-800 fs-p-md-16 p-t-24 p-b-24 p-t-md-16 p-b-md-8 shop__title">
                                    {{ $store_detail->name }}
                                </h1>
                                <div class="shop__address relative p-t-12 p-b-md-0 box-b-1">
                                    <div class="shop__address-item">
                                        <div class="address-content">
                                            <p class="txt-gray fs-p-md-14">Địa chỉ</p>
                                            <p class="txt-gray-700 fs-p-md-14 store-address">
                                                <a href="#"
                                                    target="_blank"> </a>
                                            </p>
                                            <p><a href="#"
                                                    target="_blank">{{ $store_detail->address }}</a>
                                            </p>
                                            <p></p>
                                        </div>
                                        <div class="shop__address-map position-absolute store-iframe">
                                            {!! $store_detail->map !!}
                                        </div>
                                    </div>
                                    <div class="shop__address-item">
                                        <div class="address-content">
                                            <p class="txt-gray fs-p-md-14">Thời gian hoạt động</p>
                                            <p class="txt-gray-700 fs-p-md-14 business-hour">
                                                {{ $store_detail->operating_time }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="shop__address-item">
                                        <div class="address-content">
                                            <p class="txt-gray fs-p-md-14">Điện thoại</p>
                                            <p class="txt-primary f-w-500 fs-p-24 fs-ui-md-20 store-phone"><a
                                                    href="tel:{{ $store_detail->phone }}">{{ $store_detail->phone }}</a></p>
                                        </div>
                                    </div>
                                </div>
                                <p class="paragraph paragraph-normal m-t-24 m-t-md-8 m-b-12 m-b-md-8">
                                    Nhà thuốc là hệ thống bán lẻ khắp ba miền, trải
                                    khắp 63 tỉnh thành luôn luôn mở rộng để phục vụ Khách hàng trên toàn quốc.
                                </p>
                                <p class="paragraph paragraph-normal paragraph-padding">
                                    Nhà Thuốc cung cấp dịch vụ bán hàng và phục vụ hàng đầu:
                                </p>
                            </div>
                            <div class="lc__dsnt-highlight">
                                <ul class="lc__dsnt-highlight--wrap row">
                                    <li class="txt-center col-4 col-md-12">
                                        <i
                                            class="fa fa-medkit circle bg-primary-100 fs-p-20 fs-ui-md-15 txt-primary item-icon"></i>
                                        <div class="content-wrap">
                                            <h4 class="fs-p-20 txt-gray-800 m-t-8 m-t-md-0 fs-p-md-14">
                                                Nhà Thuốc Chính Hãng
                                            </h4>
                                            <p class="txt-gray-700 m-t-4 m-t-md-0 fs-p-md-14">
                                                Sở hữu danh mục thuốc chính hãng vừa đa dạng,
                                                phong phú lại vừa chuyên sâu.
                                            </p>
                                        </div>
                                    </li>
                                    <li class="txt-center col-4 col-md-12">
                                        <i
                                            class="fa fa-hospital-o circle bg-primary-100 fs-p-20 txt-primary item-icon fs-ui-md-15"></i>
                                        <div class="content-wrap">
                                            <h4 class="fs-p-20 txt-gray-800 m-t-8 m-t-md-0 fs-p-md-14">
                                                Chuyên Thuốc Theo Toa
                                            </h4>
                                            <p class="txt-gray-700 m-t-4 m-t-md-0 fs-p-md-14">
                                                Nhà thuốc có đầy đủ các loại thuốc để có thể
                                                đáp đứng đầy đủ nhu cầu của người dùng.
                                            </p>
                                        </div>
                                    </li>
                                    <li class="txt-center col-4 col-md-12">
                                        <i
                                            class="fa fa-user-md circle bg-primary-100 fs-p-20 txt-primary item-icon fs-ui-md-15"></i>
                                        <div class="content-wrap">
                                            <h4 class="fs-p-20 txt-gray-800  m-t-8 m-t-md-0 fs-p-md-14">
                                                Dược Sĩ Tư Vấn Tại Chỗ
                                            </h4>
                                            <p class="txt-gray-700 m-t-4 m-t-md-0 fs-p-md-14">
                                                Với kinh nghiệm và chuyên môn cao với 4 tiêu
                                                chí: đúng thuốc, đúng liều, đúng cách và đúng giá.
                                            </p>
                                        </div>
                                    </li>
                                    <li class="txt-center col-4 col-md-12">
                                        <i
                                            class="fa fa-money circle bg-primary-100 fs-p-20 txt-primary item-icon fs-ui-md-15"></i>
                                        <div class="content-wrap">
                                            <h4 class="fs-p-20 txt-gray-800 m-t-8 m-t-md-0 fs-p-md-14">
                                                Mua Lẻ Với Giá Sỉ
                                            </h4>
                                            <p class="txt-gray-700 m-t-4 m-t-md-0 fs-p-md-14">
                                                Sản phẩm đúng chất lượng với giá thấp hơn so với
                                                thị trường chung, tương đương với giá bán sỉ.
                                            </p>
                                        </div>
                                    </li>
                                    <li class="txt-center col-4 col-md-12">
                                        <i
                                            class="fa fa-truck circle bg-primary-100 fs-p-20 txt-primary item-icon fs-ui-md-15"></i>
                                        <div class="content-wrap">
                                            <h4 class="fs-p-20 txt-gray-800 m-t-8 m-t-md-0 fs-p-md-14">
                                                Giao Hàng Tận Nơi
                                            </h4>
                                            <p class="txt-gray-700 m-t-4 m-t-md-0 fs-p-md-14">
                                                Giao hàng cực nhanh trong khu vực Tp.HCM và chuyển
                                                hàng đến tận nhà tại các tỉnh thành khác.
                                            </p>
                                        </div>
                                    </li>
                                    <li class="txt-center col-4 col-md-12">
                                        <i
                                            class="fa fa-retweet circle bg-primary-100 fs-p-20 txt-primary item-icon fs-ui-md-15"></i>
                                        <div class="content-wrap">
                                            <h4 class="fs-p-20 txt-gray-800 m-t-8 m-t-md-0 fs-p-md-14">
                                                Đổi Trả Nguyên Giá
                                            </h4>
                                            <p class="txt-gray-700 m-t-4 m-t-md-0 fs-p-md-14">
                                                Chỉ cần đọc SĐT hoặc giữ lại hóa đơn, bạn sẽ được
                                                đổi trả / hoàn tiền đã mua trong vòng 30 ngày.
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="lc__section gallery-dsnt p-x-md-10 p-b-md-12 m-t-8 m-t-md-4">
                            <h4 class="txt-gray-800 fs-p-20 fs-p-md-14 m-b-16 m-b-md-8">
                                Hình ảnh nhận dạng hệ thống nhà thuốc:
                            </h4>
                            <div class="list-view u-flex">
                                <div class="list-view_wrap u-flex js-gallery" id="list-gallery">
                                    @foreach ($store_detail->images as $image)
                                    <div class=" slide-gallery" data-src="/storage/stores/{{ $image->name }}">
                                        <picture>
                                            <img src="/storage/stores/{{ $image->name }}" alt="{{ $store->name }}">
                                        </picture>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('custom-scripts')
<script src="/frontend/js/stores.js"></script>
<script src="/frontend/js/fn_dsnt.js"></script>
@endsection