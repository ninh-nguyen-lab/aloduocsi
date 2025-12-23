$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('main-content')
    }
});

function loadMore()
{
    const page = $('#page').val();
    const menu_slug = $('#menu-slug').val();
    const params = searchParamsToObj();

    $.ajax({
        type: 'post',
        dataType: 'json',
        data: {"page" : page, "menu_slug" : menu_slug, "params": params},
        url: '/services/load-product',
        success: function (result) {
            if (result.html !== '') {
                $('#loadProduct').append(result.html);
                $('#page').val(parseInt(page) + 1);
                $(".count-load-more-hotsale").text("Xem thêm " + result.total + " sản phẩm");
                
                if (result.total < 0) {
                    $('#btn-loadMore').css('display', 'none');
                }
            } else {
                alert('Đã load xong sản phẩm');
                $('#btn-loadMore').css('display', 'none');
            }
        }
    })
}

function searchParamsToObj() {
    const url = new URL(window.location.href);
    const paramsMap = Array
      .from(url.searchParams)
      .reduce((params, [key, val]) => params.set(key, val), new Map());
    return Object.fromEntries(paramsMap);
}

$(document).ready(function(){
    const params = searchParamsToObj();
    $(".price-filter").removeClass('active');

    for( var key in params ) {
        var value = params[key];
        $("." + key + "-" + value).addClass('active');
    }
}) 
