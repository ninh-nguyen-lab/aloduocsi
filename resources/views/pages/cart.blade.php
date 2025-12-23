@section('custom-css')
<link rel="stylesheet" href="/frontend/css/65bd5326214b4e3e.css"/>
<link rel="stylesheet" href="/frontend/css/d5916a13d13bee5a.css"/>
@endsection
@extends('layouts.main')
@section('main-content')
<main class="cart-selector_module-cart__VOlXe">
    <div class="lc-container">
        <ol class="cart-selector_ui-breadcrumb__G72SO">
            <li class="cart-selector_item__aNTJR"><a href="/">Trang chủ</a></li>
            <li class="cart-selector_item__aNTJR"><span>Giỏ hàng</span></li>
        </ol>
    </div>
    @php
        $total = 0;
        $totalSale = 0;
    @endphp
    <div class="lc-container">
        <div class="row no-gutters">
            @if (count($products) != 0)
            <div class="g-col-8 g-col-md-12">
                <div class="cart-selector_card__y41SQ cart-selector_card-product__rycMP">
                    <div class="cart-selector_wrapper__1f2nw">
                        <div class="cart-selector_head__CadYG">
                            <div class="row cart-selector_row__1iT8m">
                                <div class="cart-selector_g-col-1__2tmgP">
                                    <div class="cart-selector_ui-radio__6Ya8m"><label class="label">#</label>
                                        <p class="cart-selector_text__O3_Vn">Số sản phẩm <span>({{ (!empty($cart_products)) ? $cart_products->count() : 0}})</span></p>
                                    </div>
                                </div>
                                <div class="cart-selector_g-col-2__08UdC">
                                    <p class="cart-selector_label__GHbxW">Giá thành</p>
                                </div>
                                <div class="cart-selector_g-col-3__RbbFn">
                                    <p class="cart-selector_label__GHbxW">Số lượng</p>
                                </div>
                                <div class="cart-selector_g-col-4__wyI6O">
                                    <p class="cart-selector_label__GHbxW">Đơn vị</p>
                                </div>
                                <div class="cart-selector_g-col-5__patZV">
                                    <p class="cart-selector_label__GHbxW"><i class="fa fa-trash"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="cart-selector_body__Zj158">
                            @foreach ($products as $key => $product)
                            @php
                                $price = $product->price_sale != 0 ? $product->price_sale : $product->price;
                                $price_sale = $product->price_sale != 0 ? $product->price - $product->price_sale : 0;
                                $priceEnd = $price * $carts[$product->id];
                                $priceSale = $price_sale * $carts[$product->id];
                                $total += $priceEnd;
                                $totalSale += $priceSale;
                            @endphp
                            <div class="cart-selector_c-product__1a8ER ">
                                <div class="row cart-selector_row__1iT8m">
                                    <div class="cart-selector_g-col-auto__xtcwb">
                                        <div class="cart-selector_ui-radio__6Ya8m">
                                            <div>{{ $key+1 }}</div>
                                        </div>
                                        <div class="cart-selector_img__WdjxN">
                                            <div class="cart-selector_picture__iGtkm"><img src="{{ $product->avatar}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="g-col cart-selector_col__gP6qI">
                                        <div class="row cart-selector_row__1iT8m">
                                            <div class="cart-selector_g-col-1__2tmgP"><a
                                                    href="/{{ (isset($product->menu->parent->parent)) ? $product->menu->parent->parent->slug : $product->menu->parent->slug }}/{{ $product->id }}-{{ $product->slug }}.html"
                                                    target="_blank" rel="noreferrer"
                                                    class="cart-selector_name__hLihU">{{ $product->name }}</a></div>
                                            <div class="cart-selector_g-col-2__08UdC">
                                                <div class="cart-selector_price__B9ha9">
                                                    <p class="cart-selector_new__TqI8S">{{ number_format($priceEnd, 0, '', '.') . 'đ' }}</p>
                                                    @if (!empty($product->price_sale))
                                                    <p class="cart-selector_old__BbB7S cart-selector_txt-line-through__1Kckj">
                                                        {{ number_format($priceEnd + $priceSale, 0, '', '.') . 'đ' }}
                                                    </p>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="cart-selector_g-col-3__RbbFn">
                                                <div class="cart-selector_product-qty__VisfU">
                                                    <button class="cart-selector_button-count__62TDJ cart-selector_disabled__2ljII"
                                                        disabled=""><i class="fa fa-minus"></i>
                                                    </button>
                                                    <input type="text"
                                                        class="cart-selector_number-product__njH1K" maxlength="3"
                                                        value="{{ $carts[$product->id] }}">
                                                    <button class="cart-selector_button-count__62TDJ">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="cart-selector_g-col-4__wyI6O">
                                                <div class="">
                                                    <div class="cart-selector_dropdown-list__mKIaS">
                                                        <div class="cart-selector_item__aNTJR">
                                                            <div class="cart-selector_uflex__Lhnxq">
                                                                <span class="cart-selector_value__KMpla">{{ $product->pack->name }}</span>
                                                                <div class="cart-selector_option-unit__8rCcm">
                                                                    <span>{{ number_format($price, 0, '', '.') . 'đ' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="cart-selector_g-col-5__patZV">
                                                <a href="/gio-hang/delete/{{ $product->id }}">
                                                    <div class="cart-selector_bin__RBtkp"><i class="fa fa-trash"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="g-col-4 g-col-md-12 cart-selector_g-col-summary-custom__n5iRS">
                <div class="cart-selector_c-summary__BjhyP">
                    <div class="cart-selector_c-summary-btn__Xifz0">
                        <a href="/thanh-toan" class="cart-selector_btn__sI5aa cart-selector_btn-summary__0412m cart-selector_fs-p-16__822g6">
                            Mua hàng
                            <span class="cart-selector_count__XLykA">({{ (!empty($cart_products)) ? $cart_products->count() : 0}})</span>
                        </a>
                    </div>
                    <div class="cart-selector_c-summary-cash__47ETN">
                        <div class="cart-selector_total-item__GrRAR">
                            <p class="cart-selector_label-text">Tổng tiền</p>
                            <p class="price txt-line-through">{{ number_format($total + $totalSale, 0, '', '.') . 'đ' }}</p>
                        </div>
                        <div class="cart-selector_total-item__GrRAR cart-selector_m-t-8__XC9qZ">
                            <p class="cart-selector_label-text">Giảm giá trực tiếp</p>
                            <p class="cart-selector_price__B9ha9">{{ number_format($totalSale, 0, '', '.') . 'đ' }}</p>
                        </div>
                        <div class="cart-selector_line__C3owB cart-selector_m-t-16__gnzjo"></div>
                        <div class="cart-selector_makeshift__IHyIe cart-selector_m-t-16__gnzjo ">
                            <p class="cart-selector_label-text">Tạm tính</p>
                            <p class="cart-selector_price__B9ha9">{{ number_format($total, 0, '', '.') . 'đ' }}<i
                                    class="fa-chevron-down cart-selector_icon-summary__1XQ90"></i></p>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center">
                <h2>Giỏ hàng trống</h2>
            </div>
            @endif
        </div>
    </div>
</main>
@endsection
@section('custom-scripts')
@endsection