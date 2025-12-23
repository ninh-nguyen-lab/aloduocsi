@extends('layouts.main')
@section('main-content')
<section class="lc__section">
    <div class="lc-cate">
        <div class="cate bg-white">
            <div class="container">
                <ol class="breadcrumb m-t-8 m-t-md-0 m-b-12">
                    <li class="breadcrumb-item">
                        <a href="/" class="link">Trang chủ</a>
                    </li>
                    @if ($menu->parent->parent)
                    <li class="breadcrumb-item">
                        <a href="/{{$menu->parent->parent->slug}}" class="link">{{$menu->parent->parent->name}}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="/{{$menu->parent->parent->slug}}/{{$menu->parent->slug}}" class="link">{{$menu->parent->name}}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="/{{$menu->parent->parent->slug}}/{{$menu->slug}}" class="link">{{$menu->name}}</a>
                    </li>
                    @else
                    <li class="breadcrumb-item">
                        <a href="/{{$menu->parent->slug}}" class="link">{{$menu->parent->name}}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="/{{$menu->parent->slug}}/{{$menu->slug}}" class="link">{{$menu->name}}</a>
                    </li>
                    @endif
                </ol>
                
                <div class="row">
                    <div class="col-5-of-1 block-none">
                        <div class="lc__filter radius-12 filterDesk">
                            <div class="lc__filter-group p-b-12 m-b-12">
                                <div class="fs-p-16 txt-gray-800 m-b-12 f-w-500">Sắp xếp</div>
                                <div class="group-button">
                                    <a href="{{ request()->fullUrlWithQuery(['price' => 'asc']) }}" 
                                        class="btn btn-rounded btn-outline-gray btn-sm price-filter price-asc">
                                        Giá từ thấp tới cao
                                    </a>
                                    <a href="{{ request()->fullUrlWithQuery(['price' => 'desc']) }}" 
                                        class="btn btn-rounded btn-outline-gray btn-sm price-filter price-desc">
                                        Giá từ cao tới thấp
                                    </a>
                                </div>
                            </div>
                            <div class="lc__filter-group p-b-12 m-b-12">
                                <div class="fs-p-16 txt-gray-800 m-b-12 f-w-500">Giá Bán</div>
                                <div class="group-button">
                                    <a class="btn btn-rounded btn-outline-gray btn-sm price-filter to-100000"
                                        href="{{ request()->fullUrlWithQuery(['from' => null, 'to' => '100000']) }}">
                                        Dưới 100.000đ
                                    </a>
                                    <a class="btn btn-rounded btn-outline-gray btn-sm price-filter from-100000"
                                        href="{{ request()->fullUrlWithQuery(['from' => '100000', 'to' => '300000']) }}">
                                        100.000đ đến 300.000đ
                                    </a>
                                    <a class="btn btn-rounded btn-outline-gray btn-sm price-filter from-300000"
                                        href="{{ request()->fullUrlWithQuery(['from' => '300000', 'to' => '500000']) }}">
                                        300.000đ đến 500.000đ
                                    </a>
                                    <a class="btn btn-rounded btn-outline-gray btn-sm price-filter from-500000"
                                        href="{{ request()->fullUrlWithQuery(['from' => '500000', 'to' => null]) }}">
                                        Trên 500.000đ
                                    </a>
                                    <a class="btn btn-rounded btn-outline-gray btn-sm price-filter"
                                        href="{{ request()->fullUrlWithQuery(['from' => null, 'to' => null]) }}">
                                        Xóa lọc giá
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col col-md-12 cate-inner">
                        <div class="group-section">
                            <div class="cate-list lc__section bg-white">
                                <h1 class="u-flex align-items-center fs-p-20 fs-p-md-16 txt-gray-800 m-b-16 m-b-md-12">
                                    <i class="fa fa-th-large icon-circle-primary m-r-8"></i>
                                    {{$menu->name}}
                                </h1>
                                <div class="cate-list_inner">
                                    <div class="row reset-row cate-lv2-list relative">
                                        @foreach ($menu->children as $menu_children)
                                        <div class="col-3 col-md-6">
                                            <div class="tmp-item">
                                                <a href="/{{$menu->parent->slug}}/{{ $menu_children->slug }}">
                                                    <div class="tmp-item_img">
                                                        <picture>
                                                            <img alt="{{ $menu_children->name }}"
                                                                src="{{ $menu_children->image }}">
                                                        </picture>
                                                    </div>
                                                    <h2 class="tmp-item_text fs-p-14 fs-p-md-13 txt-gray-800">
                                                        {{ $menu_children->name }}
                                                    </h2>
                                                </a>
                                            </div>
                                        </div>
                                        @endforeach
                                        
                                        <div class="lc__btn-overlay-Top txt-center load-more-attr">
                                            <a class="btn btn-sm btn-rounded btn-outline-gray btn-icon btn-icon-right f-w-500"
                                                event-view="">
                                                Xem thêm
                                                <i class="fa fa-angle-down fs-ui-14"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="lc-hotsale cate-hotsale m-t-16 m-b-32 m-b-md-16 p-b-md-8">
                                @include('widgets.product-hotsale')
                            </div>
                            <div class="cate-highlight m-t-md-0">
                                <div class="cate-highlight_title p-b-8 bg-white p-x-md-10 sticky">
                                    <div class="u-flex justify-between align-items-center">
                                        <h2 class="u-flex align-items-center fs-p-20 fs-p-md-16 txt-gray-800">
                                            <i class="fa fa-shopping-basket icon-circle-primary m-r-8"></i>
                                            Sản Phẩm Nổi Bật
                                        </h2>
                                        <div class="cate-highlight_right">
                                            <div class="u-flex align-items-center">
                                                <div class="toggle toggle-lg toggle-view">
                                                    <input type="checkbox" name="checkbox1" id="checkbox4"
                                                        class="toggle-input">
                                                    <label for="checkbox4" class="toggle-shape js-changeview"
                                                        data-off="off" data-on="on">
                                                        <i class="change-item fa fa-th-large m-r-4 " aria-view="layout"></i>
                                                        <i class="change-item fa fa-list" aria-view="list"></i>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cate-hightlight_fillters m-t-12">
                                        <div class="u-flex align-items-center flex-wrap m-t-12 lc_tag_filter"
                                            style="display:none !important;">
                                            <p class="fs-p-14 txt-gray-600 m-r-8 m-b-8 block-none">Lọc theo</p>
                                            <div class="fillter-tags u-flex align-items-center flex-wrap"><a
                                                    class="link f-w-500 m-l-8 m-b-8 btn-delete">Xoá hết</a></div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" class="total-page" value="8">
                                <div class="cate-highlight_inner bg-white txt-center p-x-md-10">
                                    <div class="lc-tab active" id="tab-hotsale" style="">
                                        <div class="list-products-hotsale row reset-row" id="loadProduct">
                                        @include('widgets.product-list')
                                        </div>
                                        @if ($total > 0)
                                        <a id="btn-loadMore" class="btn btn-rounded btn-outline-gray btn-md btn-sm-md btn-icon btn-icon-right" 
                                            onclick="loadMore()">
                                            <span class="count-load-more-hotsale">
                                                Xem thêm {{ $total }} sản phẩm
                                            </span>
                                            <i class="fa fa-angle-down"></i>
                                        </a>
                                        <input type="hidden" id="menu-slug" value="{{$menu->slug}}">
                                        <input type="hidden" id="page" value="1">
                                        @endif
                                    </div>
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
<script src="/frontend/js/fn_cate.js" type="text/javascript"></script>
<script src="/frontend/js/public.js" type="text/javascript"></script>
@endsection