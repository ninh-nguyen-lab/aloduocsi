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
                                <source media="(max-width: 992px)"
                                    srcset="/frontend/images/banner/imagesmb-dsnt.png" sizes="">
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
                                            <div class="address-item relative b-b-100 p-y-8 shop__item" aria-tab='block2'>
                                                <div class="radio radio-sm choose-shop " data-id="{{ $store->id }}"
                                                    data-slug="lc-btn-333-nguyen-hue">
                                                    <label class="u-flex" for="radioShopId{{ $store->id }}">
                                                        <input type="radio" class="m-t-0" value="{{ $store->id }}"
                                                            name="cuahang_id" id="radioShopId{{ $store->id }}">
                                                        <div class="address-name">
                                                            <div class="lct-txt fs-p-14">
                                                                <a href="/he-thong-cua-hang/{{ $store->slug }}"
                                                                    class="txt-gray-700">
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
                                                        class="m-x-4 hidden"></span> nhà thuốc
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
                    <div class="col-8 col-md-12 tab-fixed p-x-md-10 bg-white ">
                        <div class="lc__section p-t-24 p-t-md-0 p-x-md-10">
                            <a
                                class="heading-back txt-white fs-p-20 none-block p-y-md-8 p-x-md-24  txt-center sticky-top js-back">
                                <i class="ic-angle-left fs-ui-16 position-absolute"></i>Thông Tin Nhà Thuốc
                            </a>
                            <div class="lc__dsnt-info" id="block1">
                                <p class="paragraph paragraph-normal paragraph-padding p-t-24">
                                    Aloduocsi là hệ thống nhà thuốc bán lẻ & phân phối
                                    trải khắp 63 tỉnh thành luôn luôn mở rộng để phục vụ
                                    Khách hàng trên toàn quốc, cung cấp dịch vụ bán hàng và phục vụ hàng đầu:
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
                                                Aloduocsi có đầy đủ các loại thuốc để có thể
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
                                                Sản phẩm đúng chất lượng với giá thấp hơn so
                                                với thị trường chung, tương đương với giá bán sỉ.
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
                                                Chỉ cần đọc SĐT hoặc giữ lại hóa đơn, bạn sẽ
                                                được đổi trả / hoàn tiền đã mua trong vòng 30 ngày.
                                            </p>
                                        </div>
                                    </li>
                                </ul>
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