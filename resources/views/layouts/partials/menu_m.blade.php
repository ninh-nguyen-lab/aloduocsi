<div class="lc__side-menu-inner">
    <div class="lc__side-menu--head bg-primary-700">
        <div class="lc__logoSide">
            <a href="/">
                <img src="{{ $config->image }}" alt="">
            </a>
        </div>
        <div class="lc__close js-close-side">
            <i class="ic-close fs-ui-12 txt-white"></i>
        </div>
    </div>
    <div class="lc__otpLogin-mb txt-center relative js-open-otp order-profile"
        aria-controls="dangnhapsodienthoai">
        {{-- <div class="inner">
            <div class="otp-icon m-r-8"><i class="ic-doc txt-white"></i></div>
            <div class="lc__otpLogin-group">
                <p class=" fs-p-14 txt-gray-700">Tra cứu lịch sử đơn hàng</p>
            </div>
        </div> --}}
    </div>
    <div class="lc__side-menu--body bg-white">
        <div class="lc__nav-list u-flex flex-column p-x-12">
            <div class="lc__nav-list--item p-y-14 p-l-12  active">
                <a href="/" class=" active">Trang chủ</a>
            </div>
            @foreach ($main_menus as $menu)
            <div class="lc__nav-list--item p-y-14 p-l-12 js-down">
                <div class="u-flex justify-between align-items-center p-r-12">
                    <a href="/{{ $menu->slug }}" class="lc__nav-list-name ">
                        {{ $menu->name }}
                    </a>
                    <div class="lc__nav-ic">
                        <i class="fa fa-chevron-down fs-ui-12 txt-gray ac-down"></i>
                    </div>
                </div>
                <div class="lc__dropdown-list bg-gray-100 m-t-12 " style="display: none;">
                    @foreach ($menu->children as $menu_child)
                    @if ($menu->slug == "thuoc")
                    <div class="u-flex flex-column">
                        <a href="/{{ $menu_child->slug }}"
                            class="lc__dropdown-item p-x-12 p-y-12 ">
                            {{ $menu_child->name }}
                        </a>
                    </div>
                    @else
                    <div class="u-flex flex-column">
                        <a href="/{{ $menu->slug }}/{{ $menu_child->slug }}"
                            class="lc__dropdown-item p-x-12 p-y-12 ">
                            {{ $menu_child->name }}
                        </a>
                    </div>
                    @endif
                    
                    @endforeach
                </div>
            </div>
            @endforeach
            <div class="lc__nav-list--item p-y-14 p-l-12 js-down ">
                <div class="u-flex justify-between p-r-12">
                    <a href="/benh" class="lc__nav-list-name ">Bệnh</a>
                </div>
            </div>
            <div class="lc__nav-list--item p-y-14 p-l-12 ">
                <a href="/bai-viet" class="">Góc sức khỏe</a>
            </div>
            <div class="lc__nav-list--item p-y-14 p-l-12 js-down ">
                <div class="u-flex justify-between p-r-12">
                    <a href="/gioi-thieu" class="lc__nav-list-name ">
                        Giới thiệu Nhà thuốc
                    </a>
                    <div class="lc__nav-ic">
                        <i class="fa fa-chevron-down fs-ui-12 txt-gray ac-down"></i>
                    </div>
                </div>
                <div class="lc__dropdown-list bg-gray-100 m-t-12" style="display: none;">
                    <div class="u-flex flex-column">
                        <a href="/gioi-thieu" class="lc__dropdown-item p-x-12 p-y-12 ">
                            Giới thiệu
                        </a>
                    </div>
                    <div class="u-flex flex-column">
                        <a href="/giay-phep-kinh-doanh" class="lc__dropdown-item p-x-12 p-y-12 ">
                            Giấy phép kinh doanh
                        </a>
                    </div>
                    <div class="u-flex flex-column">
                        <a href="/he-thong-cua-hang" class="lc__dropdown-item p-x-12 p-y-12 ">
                            Hệ thống cửa hàng
                        </a>
                    </div>
                    <div class="u-flex flex-column">
                        <a href="/tos" class="lc__dropdown-item p-x-12 p-y-12">
                            Quy chế hoạt động
                        </a>
                    </div>
                    <div class="u-flex flex-column">
                        <a href="/chinh-sach-dat-coc" class="lc__dropdown-item p-x-12 p-y-12">
                            Chính sách đặt cọc
                        </a>
                    </div>
                    <div class="u-flex flex-column">
                        <a href="/chinh-sach-doi-tra" class="lc__dropdown-item p-x-12 p-y-12">
                            Chính sách đổi trả
                        </a>
                    </div>
                    <div class="u-flex flex-column">
                        <a href="/chinh-sach-giao-hang" class="lc__dropdown-item p-x-12 p-y-12">
                            Chính sách giao hàng
                        </a>
                    </div>
                    <div class="u-flex flex-column">
                        <a href="/chinh-sach-bao-mat" class="lc__dropdown-item p-x-12 p-y-12">
                            Chính sách bảo mật
                        </a>
                    </div>
                    <div class="u-flex flex-column">
                        <a href="/chinh-sach-thanh-toan" class="lc__dropdown-item p-x-12 p-y-12">
                            Chính sách thanh toán
                        </a>
                    </div>
                </div>
            </div>
            <div class="lc__nav-list--item p-y-14 p-l-12 ">
                <a href="/he-thong-cua-hang" class="">Hệ thống nhà thuốc</a>
            </div>
        </div>
    </div>
    <div class="lc__side-menu--bottom bg-gray-100 p-t-16 p-b-24">
        <a class="lc__hotline p-l-24 " href="tel:{{ $config->hotline }}">
            <div class="u-flex align-items-center txt-primary-700 ">
                <i class="ic-call-center fs-ui-36 m-r-8"></i>
                <div class="label-text txt-primary-700">
                    <p class="fs-ui-20 f-w-500">{{ $config->hotline }}</p>
                    <p class="fs-ui-14 f-w-500">Tư vấn miễn phí</p>
                </div>
            </div>
        </a>
        <form id="formLogOut">
            <div class="btn-logout-mb m-t-24 p-x-16 user-logged" style="display: none">
                <a class="btn btn-lg btn-primary btn-rounded col"><span>ĐĂNG XUẤT</span>
                </a>
            </div>
            <input type="hidden" name="_token" value="zvhsfc4wDhWAC07xDUwARsG9NKejNn4olvi5SiKn">
        </form>
    </div>
</div>