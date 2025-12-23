<div class="container relative">
    @php
    $menuHtml = \App\Helpers\Helper::menus($menus);
    @endphp
    <ul class="u-flex">
        {!! $menuHtml !!}
        <li class="lc__header-nav--item nav-hover">
            <a href="/benh"
                class="p-y-10 link-icon fs-p-14  fs-p-lg-12 f-w-500 txt-gray-800">
                BỆNH
            </a>
        </li>
        <li class="lc__header-nav--item nav-hover">
            <a href="/bai-viet"
                class="p-y-10 fs-p-14 fs-p-lg-12 link-icon f-w-500 txt-gray-800">
                GÓC SỨC KHOẺ
            </a>
        </li>
        <li class="lc__header-nav--item nav-hover">
            <a href="/he-thong-cua-hang"
                class="p-y-10 fs-p-14 fs-p-lg-12 link-icon f-w-500 txt-gray-800">
                HỆ THỐNG NHÀ THUỐC
            </a>
        </li>
    </ul>
</div>