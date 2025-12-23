@section('custom-css')
<link rel="stylesheet" href="/frontend/css/65bd5326214b4e3e.css"/>
<link rel="stylesheet" href="/frontend/css/d5916a13d13bee5a.css"/>
<link rel="stylesheet" href="/frontend/css/42d21c005e87ce92.css"/>
@endsection
@extends('layouts.main')
@section('main-content')
<main class="cart-selector_module-cart__VOlXe">
    <div class="cart-pre-order_cart-confirm__n5A25">
        <div class="lc-container">
            <a href="/gio-hang">
                <div class="cart-pre-order_back__hYVAP">
                    <i class="fa fa-chevron-left"></i>
                    <p class="cart-pre-order_name__ZLiUj">Quay lại giỏ hàng</p>
                </div>
            </a>
            <form class="" method="POST">
            <div class="row no-gutters">
                @php
                    $total = 0;
                    $totalSale = 0;
                @endphp
                <div class="g-col-8 g-col-md-12">
                    <div class="cart-pre-order_card__a3HVs cart-pre-order_card-address__X_vJr">
                        <div class="cart-pre-order_wrapper__vkmun">
                            <div class="cart-pre-order_body__BB_zd">
                                <div class="cart-pre-order_form-user__WMlUc">
                                    <div class="row cart-pre-order_row-field__GCt1u cart-pre-order_row__h8PdA ">
                                        <div class="g-col-12">
                                            <div class="cart-pre-order_heading__9LTTN">
                                                <div class="cart-pre-order_tit__1s5rF">
                                                    <span class="cart-pre-order_img__L2e_V">
                                                        <img src="/frontend/images/user.png" alt="adw">
                                                    </span>
                                                    <p class="cart-pre-order_text__Ysr9e">
                                                        Thông tin người nhận
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="g-col-6 cart-pre-order_g-col-name__B1xYa">
                                            <div class="cart-pre-order_text-field__hqgaG ">
                                                <input type="text" name="name" maxlength="60" placeholder="Họ và tên *"
                                                    class="cart-pre-order_text-field-input__8Tno5 @error('name') is-invalid @enderror"
                                                    value="{{ old('name') }}">
                                            </div>
                                            <div class="alert alert-danger" role="alert">
                                                {{ $errors->first('name') }}
                                            </div>
                                        </div>
                                        <div class="g-col-6 cart-pre-order_g-col-phone__pwoPi">
                                            <div class="cart-pre-order_text-field__hqgaG ">
                                                <input type="text" maxlength="10" name="phone" placeholder="Số điện thoại *"
                                                    class="cart-pre-order_text-field-input__8Tno5 @error('phone') is-invalid @enderror" 
                                                    value="{{ old('phone') }}">
                                            </div>
                                            <div class="alert alert-danger" role="alert">
                                                {{ $errors->first('phone') }}
                                            </div>
                                        </div>
                                        <div class="g-col-12 cart-pre-order_g-col-email">
                                            <div class="cart-pre-order_text-field__hqgaG ">
                                                <input type="text" placeholder="Email khách hàng" name="email"
                                                    class="cart-pre-order_text-field-input__8Tno5 @error('email') is-invalid @enderror" 
                                                    value="{{ old('email') }}">
                                            </div>
                                            <div class="alert alert-danger" role="alert">
                                                {{ $errors->first('email') }}
                                            </div>
                                        </div>
                                        <div class="cart-pre-order_c-summary-note__wwJJJ text-field">
                                            <textarea class="label" maxlength="500" name="note" placeholder="Ghi chú cho dược sỹ (ví dụ: hãy gọi trước khi giao nhé!)"></textarea>
                                        </div>
                                    </div>
                                    <div
                                        class="row cart-pre-order_row__h8PdA cart-pre-order_row-address__5BpP_">
                                        <div class="g-col-12">
                                            <div class="cart-pre-order_heading__9LTTN">
                                                <div class="cart-pre-order_tit__1s5rF">
                                                    <span class="cart-pre-order_img__L2e_V">
                                                        <img src="/frontend/images/pin.png" alt="daw">
                                                    </span>
                                                    <p class="cart-pre-order_text__Ysr9e">Địa chỉ nhận hàng</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="g-col-6 cart-pre-order_g-col-city__fJUZZ">
                                            <div class="dropdown-group m-t-12">
                                                <div class="cart-pre-order_ui-dropdown__DCdwv"
                                                    data-city="">
                                                    <select class="dropdown-button cart-pre-order_button__YFtD2 @error('province_code') is-invalid @enderror" 
                                                    name="province_code" id="country-dropdown">
                                                        <option class="dropdown-label" value="">Chọn Tỉnh/Thành</option>
                                                        @foreach ($data['countries'] as $country)
                                                        <option value="{{$country->code}}">
                                                            {{$country->full_name}}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="alert alert-danger" role="alert">
                                                    {{ $errors->first('province_code') }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="g-col-6 cart-pre-order_g-col-district__Zuom8">
                                            <div class="dropdown-group m-t-12">
                                                <div class="cart-pre-order_ui-dropdown__DCdwv">
                                                    <select class="dropdown-button cart-pre-order_button__YFtD2 @error('district_code') is-invalid @enderror" 
                                                    name="district_code" id="state-dropdown">
                                                        <option class="dropdown-label" value="">Chọn Quận/Huyện</option>
                                                    </select>
                                                </div>
                                                <div class="alert alert-danger" role="alert">
                                                    {{ $errors->first('district_code') }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="g-col-12 cart-pre-order_g-col-ward__vow7l">
                                            <div class="cart-pre-order_ui-dropdown__DCdwv cart-pre-order_ui-dropdown-address__WMCQF  ">
                                                <select class="dropdown-button cart-pre-order_button__YFtD2 @error('ward_code') is-invalid @enderror" 
                                                name="ward_code" id="city-dropdown">
                                                    <option class="dropdown-label" value="">Chọn Phường/Xã</option>
                                                </select>
                                            </div>
                                            <div class="alert alert-danger" role="alert">
                                                {{ $errors->first('ward_code') }}
                                            </div>
                                        </div>
                                        <div class="g-col-12 undefined">
                                            <div class="cart-pre-order_text-field__hqgaG ">
                                                <input type="text" placeholder="Nhập địa chỉ cụ thể *" name="address"
                                                    class="cart-pre-order_text-field-input__8Tno5 @error('address') is-invalid @enderror"
                                                    value="{{ old('address') }}">
                                            </div>
                                            <div class="alert alert-danger" role="alert">
                                                {{ $errors->first('address') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cart-pre-order_card__a3HVs cart-pre-order_card-list-product__9tzcR">
                        <div class="cart-pre-order_head__1q_Xj">
                            <p class="cart-pre-order_title__Y5tvS">Danh sách sản phẩm <span>({{ (!empty($cart_products)) ? $cart_products->count() : 0}})</span></p>
                        </div>
                        <div class="cart-pre-order_wrapper__vkmun">
                            @foreach ($products as $key => $product)
                            @php
                                $price = $product->price_sale != 0 ? $product->price_sale : $product->price;
                                $price_sale = $product->price_sale != 0 ? $product->price - $product->price_sale : 0;
                                $priceEnd = $price * $carts[$product->id];
                                $priceSale = $price_sale * $carts[$product->id];
                                $total += $priceEnd;
                                $totalSale += $priceSale;
                            @endphp
                            <div class="cart-pre-order_c-product__uvmqg">
                                <div class="row">
                                    <div class="g-col cart-pre-order_g-col-info__AEGia">
                                        <div class="cart-pre-order_img__L2e_V">
                                            <p class="cart-pre-order_picture__XnGxf">
                                                <img src="{{ $product->avatar }}">
                                            </p>
                                            <p class="cart-pre-order_name__ZLiUj">{{ $product->name }}</p>
                                        </div>
                                    </div>
                                    <div class="g-col cart-pre-order_g-col-price__47_im">
                                        <p class="cart-pre-order_price__Gdf_r">
                                            @if (!empty($product->price_sale))
                                            <span class="cart-pre-order_old__QJgkq">
                                                {{ number_format($priceEnd + $priceSale, 0, '', '.') . 'đ' }}
                                            </span>
                                            @endif
                                            <span class="cart-pre-order_new__N6f2C">
                                                {{ number_format($priceEnd, 0, '', '.') . 'đ' }}
                                            </span>
                                        </p>
                                        <p class="cart-pre-order_unit__t6rbj">
                                            x{{ $carts[$product->id] }} {{ $product->pack->name }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="cart-pre-order_card__a3HVs cart-pre-order_card-payments__rwDC7">
                        <div class="cart-pre-order_head__1q_Xj">
                            <p class="cart-pre-order_tit__1s5rF">Hình thức thanh toán</p>
                        </div>
                        <div class="cart-pre-order_wrapper__vkmun cart-pre-order_wrapper-payments__BqCdp">
                            <ul class="cart-pre-order_payments__JB04_">
                                @foreach ($data['payment_methods'] as $key => $method)
                                <li class="cart-pre-order_item__QCvth">
                                    <div class="cart-pre-order_ui-radio__JZ_i0">
                                        <label class="cart-pre-order_ui-radio-label__jbAn5" for="{{ $method->id }}">
                                            <input class="cart-pre-order_ui-radio-input__o2muE" name="payment"
                                                type="radio" id="{{ $method->id }}" value="{{ $method->id }}" {{ ($key == 0) ? "checked" : "" }}>
                                            <div class="cart-pre-order_img__L2e_V">
                                                <img src="{{ $method->icon }}" alt="avatar">
                                            </div>
                                            <span class="cart-pre-order_text__Ysr9e">
                                                {{ $method->name }}
                                            </span>
                                        </label>
                                    </div>
                                    <div class="row">
                                        @if (!empty($method->description) && !empty($method->image))
                                            <div class="g-col-6">
                                                {!! $method->description !!}
                                            </div>
                                            <div class="g-col-6">
                                                <img style="height: 350px" src="{{ $method->image }}" alt="{{ $method->slug }}">
                                            </div>
                                        @elseif (!empty($method->description))
                                        <div class="g-col-12">
                                            {!! $method->description !!}
                                        </div>
                                        @elseif (!empty($method->image))
                                        <div class="g-col-12">
                                            <img style="height: 350px" src="{{ $method->image }}" alt="{{ $method->slug }}">
                                        </div>
                                        @endif
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="body"></div>
                    </div>
                </div>
                <div class="g-col-4 g-col-md-12 cart-selector_g-col-summary-custom__n5iRS">
                    <div class="cart-selector_c-summary__BjhyP">
                        <div class="cart-selector_c-summary-btn__Xifz0">
                            <button class="cart-selector_btn__sI5aa cart-selector_btn-summary__0412m cart-selector_fs-p-16__822g6">
                                Đặt hàng
                                <span class="cart-selector_count__XLykA">({{ (!empty($cart_products)) ? $cart_products->count() : 0}})</span>
                            </button>
                        </div>
                        <div class="cart-selector_c-summary-cash__47ETN">
                            <div class="cart-selector_total-item__GrRAR">
                                <p class="cart-selector_label-text__2gAhi">Tổng tiền</p>
                                <p class="price txt-line-through">{{ number_format($total + $totalSale, 0, '', '.') . 'đ' }}</p>
                            </div>
                            <div class="cart-selector_total-item__GrRAR">
                                <p class="cart-selector_label-text__2gAhi">Giảm giá trực tiếp</p>
                                <p class="cart-selector_price__B9ha9">{{ number_format($totalSale, 0, '', '.') . 'đ' }}</p>
                            </div>
                            <div class="cart-selector_makeshift__IHyIe cart-selector_m-t-16__gnzjo">
                                <p class="cart-selector_label-text__2gAhi">Thành tiền</p>
                                <p class="cart-selector_price__B9ha9">{{ number_format($total, 0, '', '.') . 'đ' }}
                                    {{-- <i class="fa fa-chevron-down cart-selector_icon-summary__1XQ90"></i> --}}
                                </p>
                            </div>
                            <div class="cart-pre-order_line__8Cwjz cart-pre-order_m-t-16__aJ_Ev"></div>
                            <input type="text" name="total" value="{{$total}}" hidden>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sidebar_lc-sidebar__kB27U  ">
                <div class="sidebar_inner__Y_ytf">
                    <div class="sidebar_heading-title__AI5lC">
                        <div class="flex align-items-center justify-between">
                            <div class="sidebar_heading-title--text__KFEdp flex align-items-center"><span
                                    class="w-semiBold">Không
                                    thể mua hàng</span></div><span class=" sidebar_icon__dEYZC"><i
                                    class="fa-close"> </i></span>
                        </div>
                    </div>
                    <div class="sidebar_content__3U9tj">
                        <div class="cart-prevent-buy_cart-prevent__Km17D">
                            <div class="cart-prevent-buy_cart-prevent-image__aD_ag">
                                <picture><img src="/frontend/images/cart-prevent.png" alt=""></picture>
                            </div>
                            <div
                                class="cart-prevent-buy_cart-prevent-products__TRo5f sidebar_content-scrollable-md__8sse2">
                            </div>
                        </div>
                    </div>
                    <div class="sidebar_bottom__a4TEN undefined"><button
                            class="ui-btn ui-btn-primary ui-btn-md"><span>Trở về
                                giỏ hàng</span></button></div>
                </div>
            </div>
            @csrf
            </form>
        </div>
    </div>
</main>
@endsection
@section('custom-scripts')
<script>
    $(document).ready(function () {
        $('#country-dropdown').on('change', function () {
            var country_id = this.value;
            $("#state-dropdown").html('');
            $.ajax({
                url: "{{url('get-states-by-country')}}",
                type: "POST",
                data: {
                    country_id: country_id,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result) {
                    $('#state-dropdown').html('<option value="">Quận/Huyện</option>');
                    $.each(result.states, function (key, value) {
                        $("#state-dropdown").append('<option value="' + value.code + '">' + value.full_name + '</option>');
                    });
                    $('#city-dropdown').html('<option value="">Chọn Quận/Huyện trước</option>');
                }
            });
        });
        $('#state-dropdown').on('change', function () {
            var state_id = this.value;
            $("#city-dropdown").html('');
            $.ajax({
                url: "{{url('get-cities-by-state')}}",
                type: "POST",
                data: {
                    state_id: state_id,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    $('#city-dropdown').html('<option value="">Chọn Phường/Xã</option>');
                    $.each(result.cities, function (key, value) {
                        $("#city-dropdown").append('<option value="' + value.code + '">' + value.full_name + '</option>');
                    });
                }
            });
        });
    });
</script>
<script src="/frontend/js/fn_dsnt.js"></script>
@endsection