$(function () { setTimeout(function () { loadPromotion() }, 2000) })
function loadPromotion() {
    var element = document.querySelectorAll(".product-info__price"); var productsInfo = []
    $(element).each(function (index, value) {
        var unit = $(this).data('unit')
        if (typeof unit != 'undefined' && unit != '') { productsInfo.push({ itemCode: $(this).data('id'), unit: $(this).data('unit'), }) }
    })
    fetchPromotionApi(productsInfo)
}
function fetchPromotionApi(products) {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } }); $.ajax({
        url: "/fetch-promotion", type: "POST", data: { page: $('#pageType').val(), products: products }, success: function (response) {
            if (response.status == 200) {
                const promotions = response.data
                promotions.forEach(function (index, value) {
                    var productCode = index.itemCode
                    var elementOriginalPrice = $('.price_item__' + productCode)
                    var elementSalePrice = $('.price_item__strike__' + productCode)
                    var originalPrice = parseInt(elementOriginalPrice.data('price'))
                    var elementBtnBuy = $('.btn_buy_' + productCode)
                    if (typeof originalPrice != 'undefined' && index.discount > 0 && originalPrice > index.discount) {
                        var promotionsCode = []
                        if (index.promotions.section1) { index.promotions.section1.forEach(function (key, val) { key.data.forEach(function (promotion, value) { promotionsCode.push(promotion.promotionCode) }) }) }
                        var salePrice = formatcurrency(originalPrice - index.discount)
                        var originalPrice = formatcurrency(originalPrice)
                        elementOriginalPrice.text(salePrice)
                        elementSalePrice.text(originalPrice)
                        elementBtnBuy.attr('data-promotions', promotionsCode.join(','))
                    }
                })
            }
        }
    })
}
function formatcurrency(price = 0) {
    let gia = price.toLocaleString("vi-VN", { style: "currency", currency: "VND" }).replace("₫", "đ")
    return gia.replace(/\s/g, '');
}