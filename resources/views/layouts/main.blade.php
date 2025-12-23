<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials.head')
</head>

<body>
    
    <div id="overlay-full"></div>
    <header class="lc__header header__lunar">
        <div class="lc__header-searchbar p-y-16 p-y-md-8">
            @include('layouts.partials.search-bar')
        </div>
        <div class="lc__side-menu">
            @include('layouts.partials.menu_m')
        </div>
        <div class="lc__header-nav bg-white">
            @include('layouts.partials.menu')
        </div>
    </header>
    {{-- js show menu --}}
    <div class="lc__mask lc__mask_search_suggest" style="z-index: 1059;"></div>
    <script type="text/javascript">
        $('.nav-hover').each(function () {
            $(this).mouseenter(function () {
                $(this).find('.lc__dropdown-menu').addClass('lc__block');
                $('.lc__dropdown-menu').is('.lc__block') && $('.lc__mask').addClass('lc__block').css('z-index', '1060');
                $('.lc__header-searchbar .lc__suggestion,.lc__header-searchbar .lc__history').hide();
            }).mouseleave(function () {
                $('.lc__mask, .lc__dropdown-menu').removeClass('lc__block').css('z-index', '1059');
            });
        });
        $('.lc__dropdown-menu').each(function () {
            var item = $(this).find('.js-hover-tab'),
                content_tab = $(this).find('.sub-nav-right'),
                item_tab = $(this).find('.sub-nav-item ')
                ;
            content_tab.hide();
            content_tab.first().show();
            item.mouseenter(function () {
                var that = $(this),
                    index = that.attr('id');
                that.addClass('active');
                that.siblings().removeClass('active');
                content_tab.hide();
                $(`[tab-index="${index}"]`).show();
            }).mouseleave(function () {
            });
        })
        $('.js-open-side').click(function () {
            $('.lc__side-menu').addClass('show');
            $('html').addClass('disable-scroll-safari');
        });
        $('.js-close-side').click(function () {
            $('.lc__side-menu').removeClass('show');
            $('html').removeClass('disable-scroll-safari');
        });
        $('.lc__side-menu').click(function (e) {
            if ($(this).is(e.target) && $(this).has(e.target).length === 0) {
                $(this).removeClass('show');
                $('html').removeClass('disable-scroll-safari');
            }
        })
        $('.js-down').each(function () {
            var ac_item = $(this).find('.lc__nav-ic'),
                content = $(this).find('.lc__dropdown-list');
            content.hide();
            ac_item.click(function () {
                var that = $(this),
                    is_open = that.is('.ac-down');
                if (is_open) {
                    that.removeClass('ac-down');
                    content.removeClass('show').slideUp();
                } else {
                    that.addClass('ac-down');
                    content.slideDown();
                }
            });
        });
    </script>
    @yield('main-content')
    
    @include('layouts.partials.footer')
</body>

</html>