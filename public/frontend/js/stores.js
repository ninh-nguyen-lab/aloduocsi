function gallery_call_back(){
     // gallery
     function gallery() {
        $('.js-gallery').lightGallery({
          // thumbnail: true,
          enableDrag: false,
          closable: false,
          actualSize: false,
          share: false,
          rotate: false,
          flipHorizontal: false,
          flipVertical: false,
          thumbMargin: 24,
          // thumbContHeight: 76,
          thumbWidth: 76,
          // thumbHeight: '64px',
          // controls: false,
          toogleThumb: false,
          fullScreen: true,
          download: false,
          subHtmlSelectorRelative: true,
        });
      };
  
      var width = $(window).width();
  
      function check_slide_show_hide() {
        var batch = 3, slide = $('.js-gallery').find('.slide-gallery');
        if (width > 992) {
          slide.hide();
          slide.slice(0, batch).show();
        } else {
          slide.hide();
          slide.slice(0, 2).show();
        }
  
      }
      check_slide_show_hide();
  
      $(document).on('click', '.js-open-gallery', function (e) {
        e.preventDefault();
        // $('.js-gallery .swiper-slide').trigger('click');
        gallery();
        edit_gallery();
      });
  
      gallery();
  
      $(window).on('load', function () {
        edit_gallery();
      });
  
      function edit_gallery() {
        var width = $(window).width();
        var icon_close = $('.lg-group .lg-close');
        if (width > 992) {
          icon_close.text('Đóng');
        }
      };  
}
function tabEvent() {
    var dropdownGroup = $('.dropdown-group');
    var lc__tab = $('.lc__tab');

    $('.js-tab .tab-item').click(function () {
        var attr = $(this).attr('rel');

        $('.js-tab .tab-item').removeClass('active');
        $(this).addClass('active');

        lc__tab.removeClass('active');
        $('#' + attr).addClass('active');


        if (attr === 'tab2') {
            dropdownGroup.fadeOut();
        } else {
            dropdownGroup.fadeIn();
        };

        load_more_shop();
    });
};
function checkedShow() {
    var checklist = $('.js-check-list .address-item');
    var dsnt_info = $('.lc__dsnt-info');
    dsnt_info.hide();
    dsnt_info.first().show().addClass('active');
    checklist.click(function () {
        var attr = $(this).attr('aria-tab');
        var radio = $(this).find('input:radio');
        var checked = radio.prop('checked');
        dsnt_info.hide().removeClass('active');
        $('#' + attr).show();
        $('.tab-fixed').addClass('active');
    })
}
function load_more_shop() {
    //load more
    var btn_loadMore = $('.js-loadMore'), batch = 5;
  
    $('.feature__location-inner').each(function () {
      var that = $(this), address_item = that.find('.address-item');
  
      address_item.hide();
  
      address_item.slice(0, batch).fadeIn();
  
      var countItemHidden = that.find('.address-item:hidden').length;
  
      countItemHidden === 0 && $(this).find('.rs-view').css('cssText', 'display : none !important');
  
      $(this).find(btn_loadMore).children('span').text(parseInt(countItemHidden));
  
    });
  
    btn_loadMore.each(function () {
      var block_location = $(this).closest('.feature__location-inner');
  
      btn_loadMore.click(function (e) {
        e.preventDefault();
  
        var parent = $(this).closest('.feature__location-inner');
  
        $(parent).find('.address-item:hidden').slice(0, batch).css('cssText', 'display : block !important');
  
        $(parent).find('.address-item:hidden').length === 0 && $(this).parent().css('cssText', 'display : none !important');
  
        // scroll('.feature__location-inner');
        parseInt($('.address-item:hidden').length) > 0 ?
          $(this).find('span').text(parseInt($('.address-item:hidden').length))
          :
          $(this).css('cssText', 'display : none !important');
      });
    });
  
}
function checkList ()
{
    $('.js-check-list').each(function(){
        var option = $(this).find('.radio');
        option.on('click', function () {
          console.log($(this));
          option.removeClass('checked');
          $(this).addClass('checked');
        });
    });
}
function chooseCity ()
{
    $(document).on('click', '.item-city', function(){
        var id = $(this).data('id');
        var slug = $(this).data('slug');

        // get list stores
        var name = $(this).children().text();
        $('.item-city').removeClass('active');
        $(this).addClass('active');
        $('.select__region_city').removeClass('open');
        $('.currentDistrict').find('span').text('Quận/Huyện');

        history.pushState(null, '', '/he-thong-cua-hang');
        $.ajax({
            url : "/api/he-thong/listByCity/"+ id +"?mode=list&cuahangCurrentId=",
            type : "GET",
            success : function(response)
            {
                $('.currentCity').children().children().text(name);
                $('.all-shop').html(response.data);
                load_more_shop();
                checkedShow();
                checkList();
            }
        });

        // get list district
        var district = $('.list-district');
        district.html('');
        $.ajax({
            url : "/api/he-thong/listByDistrictHaveNhaThuoc/"+id,
            type : "GET",
            success : function(response)
            {
                response.forEach(function(value){
                    district.append(`
                        <a class="item-region item-district" data-id="${value.id}" token-filter="${value.slug}" data-htcity="${value.ht_city}" data-htdistrict="${value.ht_district}">
                            <span>${value.full_title}</span>
                        </a>
                    `);
                });
            }
        });
    });
}
function chooseDistrict ()
{
    $(document).on('click', '.item-district', function(){
        var id = $(this).data('id');
        var name = $(this).children().text();
        var listDistrict = $('.list-district').children().length;
        console.log(listDistrict);
        $('.select__region_district').removeClass('open');
        $.ajax({
            url : "/api/he-thong/listByDistrict/"+ id +"?mode=list&cuahangCurrentId=",
            type : "GET",
            success : function(response)
            {
                $('.currentDistrict').find('span').text(name);
                $('.all-shop').html(response.data);
                load_more_shop();
                checkedShow();
                checkList();
            }
        });
    });
}
function chooseShop (id)
{
    $.ajax({
        url : "/detail-store",
        type : "GET",
        data : {
            id : id
        },
        success : function(response)
        {
            renderDetailShop(response);
        }
    });
}
function chooseShopNear ()
{
    $(document).on('click', '.choose-shop-near', function(){
        var code = $(this).data('id');
        $.ajax({
            url : "/detail-store-near",
            type : "GET",
            data : { code : code },
            success : function(response)
            {
                history.pushState(null, '', '/he-thong-cua-hang/'+response.slug);
                paramUrl('tab', 'gan-ban');
                renderDetailShop(response);
            }
        });
    });
}
function getNearShop ()
{
    $('.tab-near-shop').click(function(){
        $('.all-shop').hide();
        $('.near-shop').show();
        // get near shop
        var lat = $('#lat').val();
        var long = $('#long').val();

        var nearShopItem = $('.item__near-shop').length;
        if(nearShopItem > 0){
            return false;
        }

        var data = {
            lat : lat,
            long : long,
            returnView : 1  
        };

        $.ajax({
            url : "/support/ads/getListShopNear",
            type : "POST",
            data,
            success : function(response)
            {
                $('.near-shop').html(response);
                load_more_shop();
                checkedShow();
                checkList();
            }
        });
    });
}
function getAllShop ()
{
    $('.tab-all-shop').click(function(){
        // $('.tab-all-shop').addClass('active');
        // $('.tab-near-shop').removeClass('active');
        // $('.all-shop').addClass('active');
        // $('.near-shop').removeClass('active');
        $('.dropdown-group').show();
        $('.all-shop').show();
        $('.near-shop').hide();
    });
}
function getLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showPosition, positionError);
    } else {
      x.innerHTML = "Geolocation is not supported by this browser.";
    }
}
function positionError() {
    console.log('Geolocation is not enabled. Please enable to use this feature');
    $('.tab-option').hide();
    $('.dropdown-group').show();
    paramUrl('tab', null, 'remove');
    paramUrl('long', null, 'remove');
    paramUrl('lat', null, 'remove');
    $('.change-text').text("Hoặc chọn vị trí nhà thuốc");
}
function showPosition(position) {
    var lat = null, long = null;
    $('#lat').val(position.coords.latitude);
    $('#long').val(position.coords.longitude);
    $('.tab-option').show();
    $('.change-text').text("Chọn vị trí nhà thuốc");
}
function paramUrl (key, value, mode = false)
{
    const url = new URL(window.location.href);
    if(mode == false){
        url.searchParams.set(key, value);
    }
    if(mode == 'remove'){
        url.searchParams.delete(key);
    }
    window.history.replaceState(null, null, url);
}

function renderDetailShop (response)
{
    var openHour = response.open_time;
    var openMinute = response.open_minute;
    var closeHour = response.close_time;
    var closeMinute = response.close_minute;
    if(response.open_time.length == 1){
        openHour = '0'+response.open_time;
    }
    if(response.open_minute.length == 1){
        openMinute = '0'+response.open_minute;
    }
    if(response.close_time.length == 1){
        closeHour = '0'+response.close_time;
    }
    if(response.close_minute.length == 1){
        closeMinute = '0'+response.close_minute;
    }
    var businessHour = openHour+':'+openMinute+' - '+closeHour+':'+closeMinute;

    var startPhone = response.so_dien_thoai.slice(0,4);
    var endPhone = response.so_dien_thoai.slice(4,8);
    var phone = startPhone+' '+endPhone;
    
    $('.shop__title').html(response.full_title);
    $('.store-phone').html(`<a href="tel:${response.so_dien_thoai}">${phone}</a>`);
    $('.store-iframe').html(response.iframe_google);
    $('.store-address').html(response.address);
    $('.business-hour').html(businessHour+' cả thứ 7, chủ nhật và ngày lễ');

}
$(document).ready(function(){
    // chooseCity();
    // chooseDistrict();
    // $(document).on('click', '.choose-shop', function(){
    //     chooseShop($(this).data('id'));
    //     history.pushState(null, '', '/he-thong-cua-hang/'+$(this).data('slug'));
    // });
    $('.find-shop').hide();
    $('.footer-content').addClass('shadow-t-1');

    //validate
    $('.select__district').click(function(){
        var citySelected = $('.select__city').data('city');
        if(citySelected == null || citySelected == '' || typeof citySelected == 'undefined'){
            $('.select__region_district').removeClass('open');
            $('.currentCity').addClass('is-invalid');
            $('.alert_city').show();
        }
    });

    // chooseShopNear();
    $('.choose-shop').click(function(){
        var slug = $(this).data('slug');
        window.location = "/he-thong-cua-hang/"+slug;
    });
    $(document).on('click', '.choose-shop-near', function(){
        var slug = $(this).data('slug');
        window.location = "/he-thong-cua-hang/" + slug + '?tab=gan-ban&long=' + $('#long').val() + '&lat=' + $('#lat').val();
    });
    getNearShop();
    getAllShop();
    getLocation();
});
function effectShop(){
    if($('.tab-all-shop').hasClass('active')){
        $('.search-all-shop').css('display','');
    };
    $('.tab-near-shop').click(function(e){
        $('.search-all-shop').css('display','none');
    })
    $('.tab-all-shop').click(function(e){
        $('.search-all-shop').css('display','');
    })
};
effectShop();

$(document).ready(function(){
    $('.store-address').on('click',function(e) {
        let getHref = $('.google-maps-link').attr('href');
        console.log( 'link',getHref);    
    })
})
