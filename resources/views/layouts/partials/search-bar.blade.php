<div class="container">
    <div class="row align-items-center">
        <div class="col-3 col-md-12">
            <div class="lc__openMenu js-open-side">
                <i class="fa fa-bars fs-ui-24 txt-white"></i>
            </div>
            <div class="lc__logo">
                <a href="/">
                    <picture>
                        <source srcset="{{ $config->image }}" media="(max-width: 992px)">
                        <img src="{{ $config->image }}" alt="" srcset="">
                    </picture>
                </a>
            </div>
        </div>
        <div class="col-6 col-md-12">
        </div>
        <div class="col-3 col-md-12 custom-cart-mb">
            <div class="lc__feature-group">
                <div class="u-flex align-items-center">
                    {{-- <div class="login-header-box" style="">
                        <div class="lch-loginsearch block-none js-open-otp user-no-login"
                            aria-controls="dangnhapsodienthoai">
                            <div class="u-flex align-items-center">
                                <i class="fa fa-file-text-o txt-white fs-ui-32 fs-ui-lg-28 m-r-8 m-r-md-4"></i>
                                <div class="txt-white">
                                    <p class="fs-ui-14 fs-ui-lg-10 m-b-4">Tra cứu</p>
                                    <p class="fs-ui-16 fs-ui-lg-12 f-w-400">Lịch sử đơn hàng</p>
                                </div>
                            </div>
                        </div>
                        <div class="lch-loginsearch lc-tooltip lc-tooltip-grayscale lc-tooltip-bottom lc-tooltip-hover user-logged"
                            style="display: none">
                            <div class="u-flex align-items-center">
                                <div class="avatar-login fs-ui-16 f-w-500  txt-white m-r-8">
                                    <i class="ic-user"></i>
                                </div>
                                <div class="txt-white">
                                    <p class="fs-ui-14 m-b-4">Tài khoản</p>
                                    <p class="fs-ui-16 f-w-400 truncate2 user-logged-phone"></p>
                                </div>
                            </div>
                            <div class="lc-tooltip-box drop-s-300 box-login">
                                <ul class="access__option info-box-login">
                                    <li class="access__option-item">
                                        <i class="fa fa-file-text-o icon-lg m-r-8 txt-gray"></i>
                                        <p class="fs-p-14 txt-gray-700 f-w-400"><a
                                                href="/profile">Đơn
                                                hàng của tôi</a></p>
                                    </li>
                                    <form>
                                        <li class="access__option-item box-t-1" id="userLogout">
                                            <i class="ic-logout icon-lg m-r-8 txt-gray"></i>
                                            <p class="fs-p-14 txt-gray-700 f-w-400">Thoát tài khoản</p>
                                        </li>
                                        <input type="hidden" name="_token"
                                            value="mP3Dk45xc2hgSouLWG2oa2ZdFtGqdrVKwSKPxM9G">
                                    </form>
                                </ul>
                            </div>
                        </div>
                    </div> --}}
                    <div class="lch__cart wrapperCartHeaderDes
                         lc-tooltip lc-tooltip-grayscale lc-tooltip-bottom lc-tooltip-hover" style="">
                        <a href="/gio-hang">
                            <div class="u-flex align-items-baseline relative">
                                <div class="iconCart">
                                    <i class="fa fa-shopping-cart fs-ui-32 txt-white fs-ui-lg-28 fs-ui-sm-24"></i>
                                    <span class="lc__cart-count badge badge-warning badge-circle badge-xxs circle fs-ui-15 txt-gray-900 f-w-500 menuCartItemCount">
                                        {{ (!empty($cart_products)) ? $cart_products->count() : 0}}
                                    </span>
                                </div>
                                <p class="fs-ui-16 txt-white m-l-8 m-l-md-4 fs-ui-lg-12 block-none">
                                    Giỏ hàng
                                </p>
                            </div>
                        </a>
                        <div class="lc-tooltip-box notitfy-box drop-s-300 active notify-box-cart" id="cartPopupDes">
                            <input type="hidden" name="countItemCartHeader" value="1">
                            <input type="hidden" id="anonymousId" name="anonymousId" value="">
                            <div class="notitfy-box_top box-b-1 p-y-12" style="display: none;"
                                id="textSuccessHeaderDes">
                                <div class="alert alert-md alert-success alert-des">
                                    <i class="ic-check alert-ic bg-success"></i>
                                    <span class="">Thêm thành công sản phẩm vào giỏ hàng</span>
                                </div>
                            </div>
                            <div class="notitfy-box_bottom scrollbar cart-items">
                                @foreach ($cart_products as $product)
                                @php
                                    $price = $product->price_sale != 0 ? $product->price_sale : $product->price;
                                    $priceEnd = $price * $carts[$product->id];
                                @endphp
                                <div class="notify-item p-y-12 box-b-1 cart-item cart-item-135c1d91-8e9b-4846-fbaa-3a087fc0991e">
                                    <div class="u-flex">
                                        <div class="item-img m-r-4"><a
                                                href="/thuc-pham-chuc-nang/bamogin-thanh-cong-6x10-20580.html"><img
                                                    src="{{ $product->avatar }}"></a>
                                        </div>
                                        <div class="item-info"><a
                                                href="/thuc-pham-chuc-nang/bamogin-thanh-cong-6x10-20580.html"
                                                class="fs-p-14 f-w-400 txt-gray-700 truncate2">{{ $product->name }}</a>
                                            <div class="u-flex justify-between align-items-center m-t-4">
                                                <div class="product-count u-flex"><input type="text"
                                                        class="form-input form-input-sm number-product txt-center qty-item-cart" value="{{ $carts[$product->id] }}" readonly>
                                                    <div class="txt-gray-700 m-l-5" style="margin: 5px 0px 0px 5px;">{{ $product->pack->name }}</div>
                                                </div>
                                                <div class="product-price fs-p-14">
                                                    @if (!empty($product->price_sale))
                                                    <strike class="txt-gray m-r-8 price-item-strike-135c1d91-8e9b-4846-fbaa-3a087fc0991e">
                                                        {{ number_format($product->price * $carts[$product->id], 0, '', '.') . 'đ' }}
                                                    </strike>
                                                    @endif
                                                    <strong class="txt-gray-700 price-item-135c1d91-8e9b-4846-fbaa-3a087fc0991e">
                                                        {{ number_format($priceEnd, 0, '', '.') . 'đ' }}
                                                    </strong>
                                                    <span class="txt-gray-400 p-x-8">|</span>
                                                    <span
                                                        class="txt-primary fs-ui-14 cursor-pointer p-r-6 remove-item-cart"
                                                        data-id="135c1d91-8e9b-4846-fbaa-3a087fc0991e"><a href="/gio-hang/delete/{{ $product->id }}">Xóa</a>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="item-info"></div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="notitfy-checkout p-t-12">
                                <a href="/gio-hang" class="btn-hoantat col m-t-12" id="btnDoneOrder">
                                    <span class="f-w-500">XEM GIỎ HÀNG</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>