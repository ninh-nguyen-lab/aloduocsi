<footer class="lc__footer p-t-md-16">
    {{-- <div class="footer__contact-app m-t-12 m-t-md-0 none-block">
        <div class="group-app u-flex justify-end align-items-end">
            <div class="left p-t-6 p-b-12 p-r-10">
                <div class="f-w-500 fs-ui-20 fs-ui-md-18 txt-primary txt-center p-b-10">Tải Ứng Dụng Nhà Thuốc</div>
                <p class="content txt-center txt-gray-700 fs-ui-14 fs-ui-md-12 p-b-8">Mua thuốc trực tuyến, giao
                    hàng tận
                    nơi dễ dàng &amp; nhanh chóng</p>
                <p class="list-icon u-flex justify-content-center">
                    <a href="https://qrco.de/bcUujG" class="p-r-8">
                        <img src="/frontend/footer/applestore-2.webp" alt="applestore" srcset="">
                    </a>
                    <a href="https://qrco.de/bcUujG">
                        <img src="/frontend/footer/androidstore-2.webp" alt="androidstore" srcset="">
                    </a>
                </p>
            </div>
            <div class="right">
                <picture>
                    <source media="(max-width: 992px)" srcset="/frontend/footer/qr-code-m.png">
                    <img src="/frontend/footer/qr-code.webp" alt="qrcode" srcset="">
                </picture>
            </div>
        </div>
    </div> --}}
    <div class="lc__find bg-primary-700 p-y-12 p-y-md-10">
        <div class="container">
            <div class="lc__find-inner">
                <div class="u-flex justify-between align-items-center">
                    <div class="lc__find-link">
                        <a href="/he-thong-cua-hang" class="u-flex align-items-center txt-gray-900">
                            <i class="fa fa-map-marker fs-ui-28 m-r-14 fs-ui-md-20 m-r-md-8"></i>
                            <span class="fs-p-24 fs-p-md-16 inline-none">Xem hệ thống nhà thuốc</span>
                            <span class="fs-p-md-16 fs-p-xxs-12 none-block">Hệ thống nhà thuốc</span>
                        </a>
                    </div>
                    <div class="lc__find-btn">
                        <a href="/he-thong-cua-hang" class="btn btn-lg btn-primary circle bg-primary-300 btn-md-sm">
                            <span class="block-none">Xem danh sách nhà thuốc</span>
                            <span class="none-block fs-ui-14">Xem danh sách</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="lc__body p-y-24  p-t-md-12 p-b-md-0">
        <div class="container">
            <div class="row relative">
                <div class="col-7 col-md-12 order-mb-2">
                    <div class="footer__link js-accordion">
                        <div class="row">
                            <div class="col-4 col-md-12 footer-col">
                                <div class="accordion-item p-y-0 p-x-0 p-x-md-10 p-y-md-12 js-acc">
                                    <div class="accordion-title">
                                        <div class="txt-uppercase fs-p-14 txt-gray-700 f-w-500">
                                            VỀ CHÚNG TÔI
                                        </div>
                                    </div>
                                    <div class="accordion-icon none-block">
                                        <i class="fa fa-angle-down ac-down txt-gray-700"></i>
                                    </div>
                                    <div class="accordion-details p-t-8 p-t-md-12" style="display: block !important;">
                                        <ul>
                                            @foreach ($documents as $document)
                                            <li>
                                                <a href="/tai-lieu/{{$document->slug}}" class="link fs-ui-14 f-w-400 ">
                                                    {{$document->name}}
                                                </a>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 col-md-12 footer-col">
                                <div class="accordion-item p-y-0 p-x-0 p-x-md-10 p-y-md-12 js-acc">
                                    <div class="accordion-title">
                                        <div class="txt-uppercase fs-p-14 txt-gray-700 f-w-500">
                                            DANH MỤC
                                        </div>
                                    </div>
                                    <div class="accordion-icon none-block">
                                        <i class="fa fa-angle-down ac-down txt-gray-700"></i>
                                    </div>
                                    <div class="accordion-details p-t-8 p-t-md-12" style="display: block !important;">
                                        <ul>
                                            @foreach ($main_menus as $menu)
                                            <li>
                                                <a href="/{{ $menu->slug }}" class="link fs-ui-14 f-w-400 ">
                                                    {{ $menu->name }}
                                                </a>
                                            </li>
                                            @endforeach
                                            <li>
                                                <a href="/benh" class="link fs-ui-14 f-w-400 ">Bệnh</a>
                                            </li>
                                            <li>
                                                <a href="/bai-viet" class="link fs-ui-14 f-w-400 ">Góc sức khoẻ</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 col-md-12 footer-col">
                                <div class="accordion-item p-y-0 p-x-0 p-x-md-10 p-y-md-12 js-acc">
                                    <div class="accordion-title">
                                        <div class="txt-uppercase fs-p-14 txt-gray-700 f-w-500">
                                            THỰC PHẨM CHỨC NĂNG
                                        </div>
                                    </div>
                                    <div class="accordion-icon none-block">
                                        <i class="fa fa-angle-down ac-down txt-gray-700"></i>
                                    </div>
                                    <div class="accordion-details p-t-8 p-t-md-12" style="display: block !important;">
                                        <ul>
                                            @foreach ($menus_tpcn as $menu_tpcn)
                                            <li>
                                                <a href="/thuc-pham-chuc-nang/{{ $menu_tpcn->slug }}"
                                                    class="link fs-ui-14 f-w-400 ">
                                                    {{ $menu_tpcn->name }}
                                                </a>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-5 col-md-12 order-mb-1">
                    <div class="footer__contact u-flex flex-wrap justify-end">
                        <div class="footer__contact-group p-b-md-12 order-mb-2">
                            <div class="u-flex justify-end">
                                <div class="group-left txt-group fs-p-14 txt-gray-700 order-mb-2">
                                    Tư vấn mua hàng (Miễn Phí)
                                    <p class="block txt-primary m-t-4">
                                        <a href="tel:{{ $config->hotline }}" class="fs-ui-24 fs-ui-md-14 f-w-500">{{
                                            $config->hotline }}
                                        </a>
                                        {{-- <span class="fs-ui-16 fs-ui-md-14 f-w-500">- Nhánh 1</span> --}}
                                    </p>
                                </div>
                                <div class="group-right txt-group fs-p-14 txt-gray-700 order-mb-2">
                                    Góp ý, khiếu nại (8h00-22h00)
                                    <p class="block txt-primary m-t-4">
                                        <a href="tel:{{ $config->hotline }}" class="fs-ui-24 fs-ui-md-14 f-w-500">{{
                                            $config->hotline }}
                                        </a>
                                        {{-- <span class="fs-ui-16 fs-ui-md-14 f-w-500">- Nhánh 2</span> --}}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="footer__contact-connect m-t-12 order-mb-1">
                            <div
                                class="group-connect u-flex justify-end align-items-center txt-group fs-p-14 f-w-500 txt-gray-700 txt-uppercase m-b-md-4 m-b-12">
                                KẾT NỐI VỚI CHÚNG TÔI
                                <div class="group-icon u-flex m-t-md-0 p-l-8">
                                    <a target="_blank" href="{{ $config->page_facebook }}" class=" m-r-12">
                                        <picture>
                                            <source media="(max-width: 992px)"
                                                srcset="/frontend/footer/icon-facebook-mb.png">
                                            <img src="/frontend/footer/icon-facebook.png" alt="Zalo" srcset="">
                                        </picture>
                                    </a>
                                    <a target="_blank" href="{{ $config->page_zalo }}" class="">
                                        <picture>
                                            <source media="(max-width: 992px)"
                                                srcset="/frontend/footer/icon-zalo-mb.png">
                                            <img src="/frontend/footer/icon-zalo.webp" alt="Facebook" srcset="">
                                        </picture>
                                    </a>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="footer__contact-app m-t-4 m-t-md-0 block-none">
                            <div class="group-app u-flex justify-end align-items-end">
                                <div class="left p-t-6 p-b-12 p-r-10">
                                    <div class="f-w-500 fs-ui-20 fs-ui-md-18 txt-primary txt-center p-b-10">
                                        Tải Ứng Dụng Nhà Thuốc
                                    </div>
                                    <p class="content txt-center txt-gray-700 fs-ui-14 fs-ui-md-12 p-b-8">
                                        Mua thuốc trực tuyến, giao hàng tận nơi dễ dàng &amp; nhanh chóng</p>
                                    <p class="list-icon u-flex justify-content-center">
                                        <a href="https://qrco.de/bcUujG" class="p-r-8">
                                            <img src="/frontend/footer/applestore-2.webp" alt="applestore" srcset="">
                                        </a>
                                        <a href="https://qrco.de/bcUujG">
                                            <img src="/frontend/footer/androidstore-2.webp" alt="androidstore"
                                                srcset="">
                                        </a>
                                    </p>
                                </div>
                                <div class="right">
                                    <picture>
                                        <source media="(max-width: 992px)" srcset="/images/qr-code-m.png">
                                        <img src="/frontend/footer/qr-code.webp" alt="qrcode" srcset="">
                                    </picture>
                                </div>
                            </div>
                        </div> --}}
                        {{-- <div class="footer__contact-social m-t-12">
                            <div class="u-flex align-items-center justify-end">
                                <a href="http://online.gov.vn/Home/WebDetails/94973?AspxAutoDetectCookieSupport=1"
                                    class="footer__contact-social-item ">
                                    <picture>
                                        <source media="(max-width: 992px)"
                                            srcset="/frontend/footer/bo-cong-thuong-mb.png">
                                        <img src="/frontend/footer/bo-cong-thuong.png" alt="Zalo" srcset="">
                                    </picture>
                                </a>
                                <a href="#"
                                    class="footer__contact-social-item m-l-16">
                                    <picture>
                                        <source media="(max-width: 992px)"
                                            srcset="/frontend/footer/dmca-protected-mb.png">
                                        <img src="/frontend/footer/dmca-protected.webp" alt="Zalo" srcset="">
                                    </picture>
                                </a>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="lc__copyright p-t-8 p-b-12 shadow-t-1 box-shadow-none p-b-md-8">
        <div class="container">
            <div class="lc__copyright-content txt-center txt-gray-700">
                <div class="fs-p-14 fs-p-md-12">
                    {!! $config->content !!}
                </div>
                <div class="fs-p-14 fs-p-md-12">
                    Địa chỉ: {{ $config->address }}
                    <br class="br-mb"> Số điện thoại: <a href="tel:{{ $config->phone }}">{{ $config->phone }}</a>
                    <span class="inline-none">-</span>
                    <br class="br-mb"> Email: <a href="mailto:{{ $config->email }}">{{ $config->email }}</a>
                    <span class="inline-none">-</span> <br class="br-mb"> Người quản lý nội dung: {{ $config->management
                    }}
                </div>
            </div>
        </div>
    </div>
    <!-- Messenger Plugin chat Code -->
    <div id="fb-root"></div>

    <!-- Your Plugin chat code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <script>
      var chatbox = document.getElementById('fb-customer-chat');
      chatbox.setAttribute("page_id", "101027362169420");
      chatbox.setAttribute("attribution", "biz_inbox");
    </script>

    <!-- Your SDK code -->
    <script>
      window.fbAsyncInit = function() {
        FB.init({
          xfbml            : true,
          version          : 'v15.0'
        });
      };

      (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/vi_VN/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));
    </script>
</footer>
<script type="text/javascript">
    function footer_link() {
        var width = $(window).width();

        if (width < 992) {
            $('.footer__link.js-accordion').each(function () {
                var ac_item = $(this).find('.js-acc');
                var content = $(this).find('.accordion-details');
                content.css('cssText', 'display : none !important');

                ac_item.off('click').on('click', function () {
                    var $that = $(this),
                        is_open = $that.is('.open');

                    if (is_open) {

                        $that.removeClass('open').find('.accordion-details').css('cssText',
                            'display : none !important');

                    } else {

                        ac_item.removeClass('open').find('.accordion-details').css('cssText',
                            'display : none !important');

                        $that.addClass('open').find('.accordion-details').css('cssText',
                            'display : block !important');
                    }

                });
            });
        } else {
            $('.footer__link .accordion-details').css('cssText', 'display : block !important');
        }
    }
    footer_link();
</script>
<script src="/frontend/js/allv2.js" type="text/javascript"></script>
@yield('custom-scripts')