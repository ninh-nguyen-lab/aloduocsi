@section('custom-css')
@endsection
@extends('layouts.main')
@section('main-content')
<section class="lc__main lc__cate-thuoc cate-active-drug p-b-0 p-t-md-0">
    <div class="lc__breadcrumb lc__breadcrumb--cate-thuoc">
        <div class="container p-x-md-0">
            <ol class="breadcrumb dark-mode">
                <li class="breadcrumb-item">
                    <a class="link" href="/">Trang chủ</a>
                </li>
                <li class="breadcrumb-item">
                    <a class="txt-gray-700" style="cursor: default">
                        Dược chất
                    </a>
                </li>
            </ol>
        </div>
    </div>

    <div class="lc__section section-banner m-b-md-8 block-none">
        <div class="section-banner-inner txt-center">
            <picture>
                <img src="/frontend/images/banner/img-banner-cate-thuoc.png" alt="img-banner-cate-thuoc">
            </picture>
        </div>

    </div>
    <div class="lc__section section__search relative p-b-16 p-b-md-0 m-t-md-0 m-b-md-8">
        <div class="container p-x-md-0">
            <div class="lc__card card__box border-full p-t-24 p-b-48 bg-white p-x-md-12 p-t-md-12 p-b-md-16">
                <div class="lc__title m-b-16 m-b-md-8">
                    <h1 class="fs-p-32 f-w-500 txt-gray-800 fs-p-md-20 fs-p-xxs-16">
                        Tra Cứu Dược Chất
                    </h1>
                </div>
                <div class="lc__form-search relative">
                    <form action="/thuoc/tim-kiem" method="GET" autocomplete="off" id="formSearchDuocChat">
                        <div class="form-group u-flex align-items-center">
                            <div class="lc__back m-r-12 js-go-back">
                                <i class="ic-arrow-left fs-ui-16 txt-white"></i>
                            </div>
                            <input type="text" name="keyword" value="" id="searchDuocChat"
                                class="form-input form-input-lg form-reset circle js-input-search"
                                placeholder="Nhập tên dược chất...">
                            <div class="btn btn-xl btn-primary btn-search btn-lg-md">
                                <i class="fa fa-search fs-ui-28 fs-ui-md-18"></i>
                            </div>
                            <div class="lc__cancel cursor-pointer">
                                <i class="ic-close fs-ui-15 txt-gray fs-ui-md-14"></i>
                            </div>
                        </div>
                        <input type="radio" value="hoat-chat" name="typeSearch" class="hoat-chat type-search" checked
                            style="display: none;">
                    </form>
                    <div class="none-drug m-t-24 txt-center">
                        <picture>
                            <img src="/frontend/images/cate-empty.png" alt="">
                        </picture>
                    </div>
                    <div class="lc__auto-suggest bg-gray-100 overflow-hidden js-suggest">
                        <ul class="show-result-suggest"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="lc__section section__drug-filter bg-white p-t-16 p-b-32 p-b-md-16">
        <div class="container">
            <div class="lc__box-title txt-center m-b-24 m-b-md-12">
                <h2 class="u-flex align-items-center fs-p-24 fs-p-md-16 txt-gray-900">
                    <i class="fa fa-flask icon-circle-primary bg-primary m-r-8"></i>
                    Dược Chất Thông Dụng
                </h2>
            </div>
            <div class="lc__section-inner">
                <div class="letter__group">
                    <div class="letter__group-row u-flex align-items-center group-alphabet scrollX-mobile">
                        @foreach ($alphabets as $alphabet)
                        @php
                            $active_alphabet = "";
                            if(empty($_GET['alphabet']) && $alphabet->name == "1") {
                                $active_alphabet = "active";
                            } elseif ((!empty($_GET['alphabet']) && $_GET['alphabet'] == $alphabet->name)) {
                                $active_alphabet = "active";
                            }
                        @endphp
                        <div class="letter__group-item item-alphabet {{ $active_alphabet }}" data-alphabet="{{$alphabet->name}}">
                            <a href="{{ request()->fullUrlWithQuery(['alphabet' => $alphabet->name]) }}"
                                class="fs-ui-20 txt-gray-600 txt-uppercase">{{$alphabet->name}}</a>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="dataFilter">
                    <div class="lc__drug-result m-t-24 m-t-md-8">
                        <div class="lc__drug-result m-t-24 m-t-md-8">
                            <div class="row no-gutters drug-row drug-row-mobile">
                                @foreach ($substances as $substance)
                                <div class="col-3 col-md-12 rs-col">
                                    <h3 class="drug__list-item p-y-12 p-r-8 p-y-md-8 f-w-400">
                                        <a href="/tra-cuu-duoc-chat/{{ $substance->slug }}" class="link fs-p-16 fs-p-md-14">{{
                                            $substance->name }}</a>
                                    </h3>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="lc__pagination m-t-16 m-t-md-12">
                        <ul class="pagination pagination-empty justify-center">
                            {!! $substances->links("pagination::bootstrap-4") !!}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="urlPage" value="hoat-chat">
</section>
<section class="section-group bg-gray-100 p-t-40 p-t-md-16">
    <div class="lc__section  m-b-16 m-b-md-8">
        <div class="container p-x-md-0">
            <div class="block__buy_later_products"></div>
        </div>
    </div>
    <div class="lc__section ">
        <div class="container p-x-md-0">
            <div class="block__recently_products"></div>
        </div>
    </div>

    @include('widgets.section-method')
</section>
@endsection
@section('custom-scripts')
@endsection