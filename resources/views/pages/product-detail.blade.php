@extends('layouts.main')
@section('main-content')
<div class="lc-detail bg-white">
    <div class="detail">
        <div class="detail_product m-b-32 m-b-md-16">
            <div class="container">
                <ol class="breadcrumb m-t-8 m-b-12 m-t-md-0 m-b-md-16">
                    <li class="breadcrumb-item breadcrumb-item-child">
                        <a href="/" class="link">Trang chủ</a>
                    </li>
                    @if (isset($menu->parent->parent))
                    <li class="breadcrumb-item breadcrumb-item-child">
                        <a href="/{{$menu->parent->parent->slug}}" class="link">{{$menu->parent->parent->name}}</a>
                    </li>
                    <li class="breadcrumb-item breadcrumb-item-child">
                        <a href="{{$menu->parent->slug}}" class="link">{{$menu->parent->name}}</a>
                    </li>
                    <li class="breadcrumb-item breadcrumb-item-child">
                        <a href="{{$menu->slug}}" class="link">{{$menu->name}}</a>
                    </li>
                    @else
                    <li class="breadcrumb-item breadcrumb-item-child">
                        <a href="/{{$menu->parent->slug}}" class="link">{{$menu->parent->name}}</a>
                    </li>
                    <li class="breadcrumb-item breadcrumb-item-child">
                        <a href="{{$menu->slug}}" class="link">{{$menu->name}}</a>
                    </li>
                    @endif
                </ol>

                <div class="row position-relative">
                    <div class="col-6 col-md-12 position-static">

                        <div class="pdc-productgallery sticky-top m-b-md-12">
                            <div
                                class="swiper-container feature__gallery-top gallery-top m-b-24 m-b-md-8 relative swiper-container-initialized swiper-container-horizontal">
                                <div class="swiper-wrapper js-gallery" id="list-gallery"
                                    style="transform: translate3d(0px, 0px, 0px);">
                                    @foreach ($product->images as $image)
                                    <div class="swiper-slide" data-src="/storage/photos/{{ $image->name }}"
                                        style="width: 576px;">
                                        <picture>
                                            <img class="loaded" src="/storage/photos/{{ $image->name }}"
                                                alt="{{ $product->name }}">
                                        </picture>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="swiper-button-next btn-next slide-control" tabindex="0" role="button"
                                    aria-label="Next slide" aria-disabled="false">
                                    <i class="fa fa-angle-right"></i>
                                </div>
                                <div class="swiper-button-prev btn-prev slide-control swiper-button-disabled"
                                    tabindex="0" role="button" aria-label="Previous slide" aria-disabled="true">
                                    <i class="fa fa-angle-left"></i>
                                </div>

                                {{-- <div class="count-badge none-block position-absolute">
                                    <span class="badge badge-xxs" id="numberSlides">Hình 1/8</span>
                                </div> --}}
                                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                            </div>
                            <div class="u-flex no-gutters no-wrap cs-gallery">
                                <div
                                    class="col swiper-container feature__gallery-thumbs gallery-thumbs swiper-container-initialized swiper-container-horizontal">
                                    <div class="swiper-wrapper" style="transform: translate3d(0px, 0px, 0px);">
                                        @foreach ($product->images as $key_image => $image)
                                        @if ($key_image == 3)
                                        @php
                                        $photo_04 = "/storage/photos/" .$image->name;
                                        @endphp
                                        @endif
                                        <div class="swiper-slide item-thumbs text-center" style="margin-right: 16px;">
                                            <span>
                                                <picture>
                                                    <img class="loaded" src="/storage/photos/{{ $image->name }}"
                                                        alt="{{ $product->name }}">
                                                </picture>
                                            </span>
                                        </div>
                                        @endforeach
                                    </div>
                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                </div>
                                @if (isset($photo_04))
                                <style>
                                    .view-gallery:before {
                                        content: "+{{$product->images->count() - 3}}";
                                    }
                                </style>
                                <div class="view-gallery block-none relative js-open-gallery radius-12">
                                    <picture>
                                        <img src="{{ $photo_04 }}">
                                    </picture>
                                </div> 
                                @endif
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-12 position-static">
                        <div class="detail_product--description">
                            <div class="pcd-title pcd-title-desk p-b-16 block-none">
                                <div class="u-flex align-items-center justify-between m-b-6">
                                    <p class="lc-detail-brand txt-gray-700">
                                        Thương hiệu :
                                        <a href="/thuong-hieu/{{ $product->brand->slug }}">
                                            {{ $product->brand->name }}
                                        </a>
                                    </p>

                                    <div
                                        class="pdc-title_serial fs-p-14 txt-gray-400 m-l-4 none-block lc-tooltip lc-tooltip-gray lc-tooltip-bottom js-copy-clipboard">
                                        (<span id="copy">{{ $product->code }}</span>)
                                        <div class="lc-tooltip-box">
                                            <div class="fs-p-14">Đã copy nội dung</div>
                                        </div>
                                    </div>
                                </div>
                                <h1 class="txt-primary-700 fs-p-28 fs-p-md-18">
                                    {{ $product->name }}
                                </h1>
                                <div class="u-flex pcd-rating justify-between m-t-8">
                                    <div
                                        class="pdc-title_serial fs-ui-16 txt-gray-400 block-none lc-tooltip lc-tooltip-gray lc-tooltip-bottom cursor-pointer js-copy-clipboard">
                                        (<span id="copy">{{ $product->code }}</span>)
                                        <div class="lc-tooltip-box">
                                            <div class="fs-p-14">Đã copy nội dung</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="detail-line"></div>
                            @if (!empty($product->price_sale))
                            <div class="pcd-price p-t-16 p-t-md-12">
                                <strike class="fs-ui-24 fs-ui-md-16 txt-gray m-r-8 m-r-md-4 promotion-price ">
                                    {{ number_format($product->price) }}đ
                                </strike>
                                <span class="fs-ui-32 fs-ui-md-24 f-w-500 txt-gray-800 original-price">
                                    {{ number_format($product->price_sale) }}đ
                                </span>
                                <span class="fs-ui-24 txt-gray-800 inline-none unit-product">/ {{ $product->pack->name
                                    }}</span>
                            </div>
                            @else
                            <div class="pcd-price p-t-16 p-t-md-12 priceNormal ">
                                <input type="hidden" id="price_default" value="{{ $product->price }}">
                                <strike class="fs-ui-24 fs-ui-md-16 txt-gray m-r-8 m-r-md-4 detailPrice "
                                    style="display:none"></strike>
                                <span class="fs-ui-32 fs-ui-md-24 f-w-500 txt-gray-800 detailFinalPrice">
                                    {{ number_format($product->price) }}
                                </span>
                                <span class="fs-ui-24 txt-gray-800 fs-ui-md-16">/ {{ $product->pack->name }}</span>
                            </div>
                            @endif
                            <div class="pcd-meta tpcn-typho m-t-8 full-typhography">
                                <table>
                                    <tbody class="attr-product">
                                        <tr>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700 f-w-500">Danh mục:</td>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700">
                                                <a class="link" href="{{ $product->menu->slug }}">
                                                    {{ $product->menu->name }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700 f-w-500">Dạng bào chế:</td>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700">
                                                {{ $product->dosageform->name}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700 f-w-500">Quy cách:</td>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700">
                                                {{ $product->pack->name}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700 f-w-500">Hỗ trợ:</td>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700">
                                                {!! $product->support !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700 f-w-500">Xuất xứ thương hiệu:
                                            </td>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700">
                                                {{ $product->origin->name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700 f-w-500">Công dụng:</td>
                                            <td class="fs-p-16 fs-p-md-14 txt-gray-700">
                                                {!! $product->uses !!}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <form action="/add-cart" method="post">
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="msp" value="{{ $product->code }}" id="msp">
                                <input type="hidden" name="unit_name" value="{{ $product->pack->name }}" id="unitName">
                                <input type="hidden" name="price" value="{{ $product->price }}" id="price">
                                <input type="hidden" name="name" value="{{ $product->name }}" id="name">
                                <div class="lc-block pcd-transfer p-b-16 shadow-b-1 m-t-16 sectionForLocation"
                                    style="display: none"></div>
                                <div class="pcd-quantity u-flex align-items-center m-t-16 m-t-md-12 justify-start ">
                                    <p class="fs-p-16 fs-ui-md-14 txt-gray-700 quantity-detail">
                                        <span class="block-none">Chọn số lượng</span>
                                        <span class="none-block">Số lượng</span>
                                    </p>
                                    <div class="u-flex product-count js-product--count m-l-16 m-l-md-8">
                                        <div class="btn button-count button-count-large decrease disabled decreaseMain">
                                            <i class="fa fa-minus"></i>
                                        </div>
                                        <input type="text" name="qty"
                                            class="form-input form-input-md number-product txt-center p-x-8 number"
                                            id="inputQtyMain" value="1">
                                        <div class="btn button-count button-count-large increase">
                                            <i class="fa fa-plus"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 m-t-16 m-t-md-12" id="alert_restrict" style="padding: 0; display: none">
                                    <div class="col-12 alert alert-md alert-warning alert-des m-t-8 alert-sm-md is-alert alert-default"
                                        style="height: auto; padding: 5px">
                                        <p class="fs-p-16 fs-p-md-14 quantity-alert txt-warning-700"></p>
                                    </div>
                                </div>
                                <div class="pdc-cta m-t-16 m-t-md-12">
                                    <div class="u-flex">
                                        <div class="pdc-cta_phone" style="display: none;">
                                            <a href="tel:{{ $config->hotline }}"
                                                class="btn btn-number btn-rounded btn-primary btn-lg m-r-8">
                                                <span class="f-s-ui-16">
                                                    <i class="fa fa-phone"></i>
                                                </span>
                                            </a>
                                        </div>
                                        @if (!empty( $product->price))
                                        <button type="submit"
                                            class="btn btn-rounded btn-primary btn-xl btn-lg-md m-r-16 m-r-md-8 col p-x-md-20 fs-ui-xxs-14 p-x-xxs-10">
                                            CHỌN MUA
                                        </button>
                                        @else
                                        <a href="tel:{{ $config->hotline }}" class="btn btn-rounded btn-primary btn-xl btn-icon-left btn-lg-md m-r-16 m-r-md-8 col p-x-md-10 p-x-xxs-10">
                                            <span class="f-w-500 block-none "><i class="ic-chat btn-icon-search vertical-bottom "></i> LIÊN HỆ HOTLINE {{ $config->hotline }}</span>
                                            <strong class="f-w-500 none-block"><i class="ic-call btn-icon-search vertical-bottom m-r-8"></i> LIÊN HỆ HOTLINE {{ $config->hotline }}</strong>
                                            </a>
                                        @endif
                                        
                                        {{-- <a href="#"
                                            class="btn btn-rounded btn-primary btn-xl btn-lg-md m-r-16 m-r-md-8 col p-x-md-20 fs-ui-xxs-14 p-x-xxs-10"
                                            id="btnBuyMain" data-id="00028630" data-mode="addCartHeader" data-dvt="1">
                                            <span class="f-w-500">CHỌN MUA </span>
                                        </a> --}}
                                        <a target="_blank" href="/he-thong-cua-hang"
                                            class=" btn btn-rounded btn-warning btn-xl btn-lg-md fs-ui-xxs-14 p-x-md-16 p-x-xxs-12">
                                            <span class="f-w-500">TÌM NHÀ THUỐC</span>
                                        </a>
                                    </div>
                                </div>
                                @csrf
                            </form>
                            {{-- <div class="pdc-status txt-center m-t-16 m-t-md-12 ">
                                <i class="fa fa-bolt bg-success m-r-4"></i>
                                <div class="pdc-status_txt fs-ui-14">
                                    <span class="txt-success f-w-500">Sản phẩm đang được chú ý</span>, có 9 người thêm
                                    vào giỏ hàng &amp; 18
                                    người
                                    đang xem
                                </div>
                            </div> --}}
                            <div class="pdc-feature m-t-16 m-t-md-12">
                                <div class="pdc-feature_top card radius-12">
                                    <div
                                        class="pdc-feature_top--head txt-gray-800 fs-ui-18 fs-ui-md-14 f-w-500 box-b-1">
                                        NHÀ THUỐC CAM KẾT
                                    </div>
                                    <div class="pdc-feature_top--content">
                                        <div class="feature-item">
                                            <i class="fa fa-exchange"></i>
                                            <div class="item-text">
                                                <p>Đổi trả trong 30 ngày</p>
                                                <p>kể từ ngày mua hàng</p>
                                            </div>
                                        </div>
                                        <div class="feature-item">
                                            <i class="fa fa-thumbs-o-up"></i>
                                            <div class="item-text">
                                                <p>Miễn phí 100%</p>
                                                <p>đổi thuốc</p>
                                            </div>
                                        </div>
                                        <div class="feature-item">
                                            <i class="fa fa-truck"></i>
                                            <div class="item-text">
                                                <p>Miễn phí vận chuyển</p>
                                                <p>theo chính sách giao hàng</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="pdc-feature_bottom m-t-12">
                                    <div class="u-flex justify-center align-items-center">
                                        <a href="tel:18006928" class="fs-p-24 txt-success-700 f-w-500 click-to-call"><i
                                                class="fa fa-phone bg-success m-r-8"></i>{{ $config->hotline }}</a>
                                        <p class="fs-p-20 txt-gray-600 m-l-4">
                                            Gọi tư vấn (8:00-22:00)
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="detail-line block-none"></div>
        <div class="detail_main p-t-32 p-b-32 p-t-md-12 p-b-md-16 ">
            <div class="container">
                <div class="row justify-center">
                    <div class="col-3 col-md-12">
                        <div class="table-content bg-gray-100 radius-12 sticky-top m-b-md-16">
                            <div
                                class="table-content_head js-dropdown fs-p-16 f-w-500 txt-gray-800 box-b-2 fs-p-md-18 p-y-12 p-x-16 p-y-md-6 p-x-md-10">
                                <i class="ic-th-list fs-ui-12 txt-white m-r-8 circle bg-gray list"></i>
                                <i class="ic-bookmark fs-ui-12 txt-gray m-r-8 bookmark"></i>
                                <span class="table-heading f-w-500">Nội Dung Chính</span>
                                <span class="fa fa-chevron-down fs-ui-14 txt-gray dropdown-ic none-block"></span>
                            </div>
                            <nav class="tab-navigation" id="navigation">
                                <ul class="p-x-8 p-y-8 p-x-md-0 p-y-md-0" id="tableMenuContent">
                                    <li><a to-scroll=".typho-MoTaSanPham" href="#motasanpham" class="active">Mô tả sản
                                            phẩm</a></li>
                                    <li><a to-scroll=".typho-ThanhPhan" href="#thanhphan" class="">Thành phần</a></li>
                                    <li><a to-scroll=".typho-CongDung" href="#congdung" class="">Công dụng</a></li>
                                    <li><a to-scroll=".typho-LieuDung" href="#lieudung" class="">Liều dùng</a></li>
                                    <li><a to-scroll=".typho-TacDungPhu" href="#tacdungphu" class="">Tác dụng phụ</a>
                                    </li>
                                    <li><a to-scroll=".typho-luuy" href="#luuy" class="">Lưu ý</a></li>
                                    <li><a to-scroll=".typho-BaoQuan" href="#baoquan" class="">Bảo quản</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-8 col-md-12">
                        <div class="ppc-typhography tpcn-typho relative">
                            <div class="typho-MoTaSanPham m-b-24 m-b-md-16 detail-drug">
                                <h2 class="m-b-12 m-b-md-8 ppc-typography-heading4 heading-drugs" id="motasanpham">
                                    Mô Tả Sản Phẩm
                                </h2>
                                {!! $product->content !!}
                            </div>
                            <div class="typho-ThanhPhan detail-drug m-b-24 m-b-md-16">
                                <h2 class="m-b-12 m-b-md-8 ppc-typography-heading4 heading-drugs" id="thanhphan">
                                    Thành Phần
                                </h2>
                                <div class="pdc-subLabel card radius-12">
                                    <div class="pdc-subLabel_head">
                                        <p class="fs-ui-20 fs-ui-md-18 f-w-500 txt-gray-800 m-b-4">
                                            Thông Tin Thành Phần
                                        </p>
                                    </div>
                                    <div class="pdc-subLabel_desc">
                                        <div class="pdc-subLabel_item">
                                            <p>Thành phần</p>
                                            <p>Hàm lượng</p>
                                        </div>
                                    </div>
                                    @foreach ($product->ingredients as $ingredient)
                                    <div class="pdc-subLabel_item  box-b-3 ">
                                        <p style="font-weight:unset;">{{ $ingredient->name }}</p>
                                        <p style="font-weight:unset;">{{ $ingredient->content }}</p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="typho-ThanhPhan detail-drug m-b-24 m-b-md-16 heading-drugs" id="thanhphan">
                                {!! $product->ingredient !!}
                            </div>
                            <div class="typho-CongDung detail-drug m-b-24 m-b-md-16">
                                <h2 class="m-b-12 ppc-typography-heading4 heading-drugs" id="congdung">Công Dụng </h2>
                                {!! $product->uses !!}
                            </div>
                            <div class="typho-LieuDung detail-drug m-b-24 m-b-md-16">
                                <h2 class="  ppc-typography-heading4 m-t-48 m-b-24 m-t-md-16 m-b-md-12 heading-drugs"
                                    id="lieudung">
                                    Liều Dùng
                                </h2>
                                {!! $product->dosage !!}
                            </div>
                            <div class="typho-TacDungPhu detail-drug m-b-24 m-b-md-16">
                                <h2 class="  ppc-typography-heading4 m-t-48 m-b-24 m-t-md-16 m-b-md-12 heading-drugs"
                                    id="tacdungphu">
                                    Tác Dụng Không Mong Muốn
                                </h2>
                                {!! $product->side_effects !!}
                            </div>
                            <div class="typho-luuy detail-drug">
                                <div
                                    class="alert alert-lg alert-gray col alert-des alert-close alert-full-text m-b-24 alert-outline-gray">
                                    <h2 class="alert-head heading-drugs" id="luuy">
                                        <span class="">Lưu Ý </span>
                                    </h2>
                                    <div class="alert-text txt-gray-700 p-t-12">
                                        <ul class="list list-group list-disc">
                                            {!! $product->note !!}
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="typho-BaoQuan m-b-24 detail-drug">
                                <h2 class="ppc-typography-heading4 m-b-12 heading-drugs" id="baoquan">Bảo Quản</h2>
                                <div class="lc-content-cover">
                                    {!! $product->conserve !!}
                                </div>
                            </div>
                            <div class="lc__btn-overlay txt-center">
                                <a class="btn btn-md btn-outline-gray btn-icon btn-icon-right f-w-500" event-view="">
                                    Xem thêm
                                    <i class="fa fa-angle-down fs-ui-12"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="wrapper-attention" style="padding-top:36px">
                    <div class="callout before col">
                        <div class="callout-content">
                            Thực phẩm bảo vệ sức khoẻ, không phải là thuốc, không có tác dụng thay thế thuốc chữa
                            bệnh.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="lc-detail bg-gray-100 p-t-32 p-b-16">
    <div class="container">
        <div class="block__product_relate" style="">
            <div class="lc-body p-x-md-10 block-products-relate">
                <div class="cart-buy cart-buy--related m-b-24">
                    <div class="u-flex justify-between align-items-center">
                        <h2 class="u-flex align-items-center fs-p-20 fs-p-md-16 txt-gray-800">
                            <i class="fa fa-star-o icon-circle-primary m-r-8"></i>
                            Sản Phẩm Liên Quan
                        </h2>
                    </div>
                    <div class="slide-container relative">
                        <div
                            class="swiper-container cs-slide js-slide--related swiper-container-initialized swiper-container-horizontal">
                            <div class="swiper-wrapper p-y-16 p-y-md-8 products-relate"
                                style="transform: translate3d(0px, 0px, 0px);">
                                @foreach ($productRelate as $product_relate)
                                @if ($product_relate->id != $product->id)
                                <div class="swiper-slide lc-slide" id="{{ $product_relate->code }}" style="width: 240px;">
                                    <div
                                        class="product p-x-12 p-y-12 txt-center bg-white box-full radius-12 p-x-md-8 p-y-md-8">
                                        <div class="product-image m-b-12 m-b-md-8">
                                            <a href="{{ $product_relate->id }}-{{ $product_relate->slug }}.html">
                                                <picture>
                                                    <img class="loaded" src="{{ $product_relate->avatar }}" alt="{{ $product_relate->name }}">
                                                </picture>
                                            </a>
                                        </div>
                                        <div class="product-info txt-left m-b-8 m-b-md-4">
                                            <h4 class="m-b-8 m-b-md-4">
                                                <a href="{{ $product_relate->id }}-{{ $product_relate->slug }}.html"
                                                    class="product-detail__name truncate2 fs-p-16 txt-gray-700 hover-link fs-p-md-14">
                                                    {{ $product_relate->name }}
                                                </a>
                                            </h4>
                                            <div class="product-info__price txt-gray-700 fs-p-md-14 fs-p-16">
                                                    {!! \App\Helpers\Helper::price($product_relate->price,
                                                        $product_relate->price_sale, $product_relate->pack->name) !!}
                                            </div>
                                        </div>
                                        <div class="product-btn row no-gutters justify-between align-items-baseline p-x-md-8">
                                            @if (!empty( $product_relate->price))
                                            <button type="submit" class="btn btn-rounded btn-outline-gray-300 btn-md btn-sm-lg col col-md-12">
                                                <span class="txt-gray-600"> Chọn mua</span>
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                        </div>
                        <div class="swiper-button-next sw-btn-next next block-none swiper-btn-relative" tabindex="0"
                            role="button" aria-label="Next slide" aria-disabled="false">
                            <i class="ic-angle-right"></i>
                        </div>
                        <div class="swiper-button-prev sw-btn-prev prev block-none swiper-btn-relative swiper-button-disabled"
                            tabindex="0" role="button" aria-label="Previous slide" aria-disabled="true">
                            <i class="ic-angle-left"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="block__question" style="">
            <div class="lc-body">
                <div class="accordion accordion-card js-accordion bg-white m-b-32">
                    <div class="accordion-heading">
                        <div class="label label-lg label-is-icon label-icon-left">
                            <span class="label-text">Câu Hỏi Thường Gặp</span>
                        </div>
                    </div>
                    <div class="accordion-list">
                        @foreach ($product->questions as $question)
                        <div class="accordion-item js-acc">
                            <div class="accordion-title">
                                <div class="label label-md label-is-icon label-icon-left">
                                    <i class="fa fa-question icon-md icon-circle-primary"></i>
                                    <span class="label-text">{{ $question->name }}</span>
                                </div>
                            </div>
                            <div class="accordion-icon">
                                <i class="fa fa-chevron-down ac-down txt-gray"></i>
                            </div>
                            <div class="accordion-details" style="display: none;">
                                <p>{{ $question->content }}</p>
                                <p>
                                    <meta charset="utf-8">
                                </p>
                            </div>
                        </div>
                        @endforeach
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script src="/frontend/js/fn_detail.js"></script>
@endsection