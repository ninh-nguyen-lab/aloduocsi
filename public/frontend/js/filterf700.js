import Params from "../../HelperJS/Params/Params.js";import Tag from "../../HelperJS/Tag/Tag.js";const param=new Params();const tag=new Tag();const pageSize=$('#pageSize').val()?parseInt($('#pageSize').val()):8
$(function(){loadMoreGroupFilter()
var data=getParamsUrl()
handleParamsFilter(data)
filter(data,1,'hotsale','noScroll')
$('.check-filter').change(function(){var typeFilter=$('.tab-items.active').data('type')
var thisName=$(this).attr('name')
var groupData=explode($("input:checkbox[name="+thisName+"]:checked"),',')
$('.cate-lv1-list').removeClass('full')
$('#all_'+thisName).prop('checked',false)
if(groupData==''){param.remove(thisName)
$('#all_'+thisName).prop('checked',true)}
if($(window).width()<992){return false}
var data=getDataFilter()
filter(data,1,typeFilter)})
$(document).on('click','.load-more-products',function(e){e.preventDefault()
var thisType=$(this).data('type')
var typeFilter=$('.tab-items.active').data('type')
var page=$('.page-'+thisType).val()
var data=getDataFilter()
filter(data,page,typeFilter)})
$(document).on('change','.check-filter-all',function(){var value=$(this).val()
var typeFilter=$('.tab-items.active').data('type')
$("input:checkbox[name="+value+"]:checked").prop('checked',false)
if($(window).width()<992){return false}
param.remove(value)
var data=getDataFilter()
filter(data,1,typeFilter)})
$('.price-filter').click(function(){var fromPrice=$(this).data('from')
var toPrice=$(this).data('to')
var typeFilter=$('.tab-items.active').data('type')
if($(window).width()<992){return false}
var data=getDataFilter()
filter(data,1,typeFilter)})
$(document).on('click','.close-tag',function(){var name=$(this).data('name')
var type=$(this).data('type')
$('.'+name).removeClass('active')
$('#'+name).prop('checked',false)
$('.tag_'+name).remove()
var typeFilter=$('.tab-items.active').data('type')
var groupData=explode($("input:checkbox[name="+type+"]:checked"),',')
if(name=='price-filter'){param.remove('from')
param.remove('to')}
if(groupData==''){param.remove(type)
$('#all_'+type).prop('checked',true)}
var data=getDataFilter()
filter(data,1,typeFilter)})
$(document).on('click','.tab-items',function(){var type=$(this).data('type')
var data=getDataFilter()
filter(data,1,type,'noScroll')})
$(document).on('click','.btn-delete',function(){$('.check-filter-all').prop('checked',true)
$('.check-filter').prop('checked',false)
$(".fillter-tags").html('')
$('.price-filter').removeClass('active')
$('.filter-alphabet-item').removeClass('active')
checkTag()
var typeFilter=$('.tab-items.active').data('type')
var data=getDataFilter()
if(isInBrandPage()){data=getParamsUrl()
data=data.filter(item=>item.name==='hang_sx')}
var vanDeGioiTinh=param.value('van-de-gioi-tinh')
filter(data,1,typeFilter)
window.history.replaceState({},document.title,window.location.pathname)
if(vanDeGioiTinh){param.set('van-de-gioi-tinh',vanDeGioiTinh)}})
$(document).on("click",".js-changeview",function(){var typeFilter=$('.tab-items.active').data('type')
var isChecked=$(".toggle-input").prop("checked");var viewLayout=$('[aria-view="layout"]');var viewList=$('[aria-view="list"]');if(isChecked){viewLayout.addClass("checked");viewList.removeClass("checked");}else{viewLayout.removeClass("checked");viewList.addClass("checked");}
changeLayoutItem(typeFilter);});$('.filter-alphabet-item').click(function(){$('.filter-alphabet-item').removeClass('active')
$(this).addClass('active')
if($(window).width()<992){return false}
var data=getDataFilter()
var typeFilter=$('.tab-items.active').data('type')
filter(data,1,typeFilter)})
$(document).on('click','.tag_alphabet-filter',function(){var name=$(this).children().data('name')
$('.filter-alphabet-item-'+name).removeClass('active')
param.remove('alphabet')
var data=getDataFilter()
var typeFilter=$('.tab-items.active').data('type')
filter(data,1,typeFilter)})
$('.apply-filter-mobile').click(function(){var typeFilter=$('.tab-items.active').data('type')
var data=getDataFilter()
filter(data,1,typeFilter)})})
function filter(data,page=1,type='hotsale',isScroll=true)
{let elementHotSale=$('.cate-hotsale')
let elementCateList=$('.cate-lv1-list')
let btnLoadMoreCate=$('.load-more-attr')
$('.lc__load').show()
elementHotSale.show()
elementCateList.addClass('full')
if(data.length>0){elementHotSale.hide()
elementCateList.removeClass('full')}
if(isInBrandPage()&&data.find(e=>e.name==='hang_sx')==null){const dataBaseOnUrlParams=getParamsUrl()
data.push(dataBaseOnUrlParams.find(e=>e.name==='hang_sx'))}
window.history.replaceState({},document.title,location.href.replaceAll(/%2C/g,","))
var keyword=param.value('keyword')
$.ajax({url:window.location.pathname,type:"GET",data:{keyword:keyword??null,type:type,page:page,filter:1,data:data},success:function(response)
{if(response.status===200){var responseTotal=response.total
var elementListProducts=$('.list-products-'+type)
var totalPage=responseTotal/pageSize
var totalCount=responseTotal-pageSize
$('.load-more-products-'+type).hide()
if(page>1){var btnLoadMore=$('.load-more-products-'+type)
var inputPage=$('.page-'+type)
var elementTotalCount=$('.total-count-'+type)
var totalCount=parseInt(elementTotalCount.val())-pageSize
var currentPage=inputPage.val()
var inputTotalPage=$('.total-page')
inputPage.val(parseInt(currentPage)+1)
if(currentPage==inputTotalPage.val()){btnLoadMore.hide()}else{btnLoadMore.show()}
elementListProducts.append(response.html)
elementTotalCount.val(totalCount)}else{var btnLoadMore=$('.load-more-products-'+type)
var elementTotalCount=$('.total-count-'+type)
var inputTotalPage=$('.total-page')
var inputPage=$('.page-'+type)
inputPage.val(2)
elementTotalCount.val(responseTotal-pageSize)
elementListProducts.html(response.html)
elementListProducts.removeClass('row')
elementListProducts.removeClass('reset-row')
if(responseTotal>0){if(responseTotal>pageSize){btnLoadMore.show()}
elementListProducts.addClass('row')
elementListProducts.addClass('reset-row')}
if(isScroll!='noScroll'){scrollTo('.cate-highlight_title')}}
$('.count-load-more-'+type).text('Xem thêm '+totalCount+' sản phẩm')
inputTotalPage.val(Math.ceil(totalPage))
changeLayoutItem(type)
if($(window).width()<992){$('.filter-side').removeClass('active')
enableScroll()}
loadPromotion()
$('.lc__load').hide()}
if(response.status===500){var elementListProducts=$('.list-products-'+type)
elementListProducts.removeClass('row')
elementListProducts.removeClass('reset-row')
elementListProducts.html(response.html)
$('.lc__load').hide()}}})}
function getDataFilter()
{var data=[]
var element=document.querySelectorAll(".check-filter")
var itemPrice=$('.price-filter.active')
var fromPrice=itemPrice.data('from')
var toPrice=itemPrice.data('to')
let gioi_tinh=param.value('van-de-gioi-tinh')?param.value('van-de-gioi-tinh').split(','):[]
$('.tag-item').remove()
$('.btn-delete').remove()
$(element).each(function(index,value){var name=$(this).attr("name")
var val=$(this).val()
var text=$(this).parent().find('span').text()
if($(this).is(":checked")&&val!=''&&typeof name!='undefined'){data.push({name:name,value:val})
var stringData=explode($("input:checkbox[name="+name+"]:checked"),",")
if(!isInBrandPage()){param.set(name,stringData)
tag.create({openTag:`<span class="badge badge-outline-gray badge-circle badge-xs tag-item tag_${val} `+
name+'_'+val+
'">',closeTag:`<i class="ic-close fs-ui-14 icon-right close-tag" data-name="${val}" data-type="${name}"></i></span>`,elemantAppend:".fillter-tags",text:text,});}
if(isInBrandPage()&&name!=='hang_sx'){param.set(name,stringData)
tag.create({openTag:`<span class="badge badge-outline-gray badge-circle badge-xs tag-item tag_${val} `+
name+'_'+val+
'">',closeTag:`<i class="ic-close fs-ui-14 icon-right close-tag" data-name="${val}" data-type="${name}"></i></span>`,elemantAppend:".fillter-tags",text:text,});}}})
gioi_tinh.forEach(function(index,value){data.push({name:'van-de-gioi-tinh',value:index})})
param.remove('from')
param.remove('to')
if(fromPrice||toPrice){var text=itemPrice.text().trim()
tag.create({openTag:'<span class="badge badge-outline-gray badge-circle badge-xs tag-item tag_price-filter ">',closeTag:`<i class="ic-close fs-ui-14 icon-right close-tag" data-name="price-filter"></i></span>`,elemantAppend:".fillter-tags",text:text,})}
if(fromPrice&&fromPrice!=0){param.set('from',fromPrice)
data.push({name:'from_price',value:fromPrice})}
if(toPrice&&toPrice!=9000000000){param.set('to',toPrice)
data.push({name:'to_price',value:toPrice})}
var alphabet=$('.filter-alphabet-item.active').children().text().trim()
if(alphabet){param.remove('alphabet')
param.set('alphabet',alphabet)
tag.create({openTag:'<span class="badge badge-outline-gray badge-circle badge-xs tag-item tag_alphabet-filter">',closeTag:`<i class="ic-close fs-ui-14 icon-right close-tag" data-type="alphabet" data-name="${alphabet}"></i></span>`,elemantAppend:".fillter-tags",text:'Chữ cái '+alphabet,})
data.push({name:'alphabet',value:alphabet})}
checkTag()
return data}
function loadMoreGroupFilter()
{$('.action-show-more').showMoreItems({startNum:6,afterNum:5,original:true,moreText:'Xem thêm',customBtnShowMore:['<a class="link cs-btn">','</a>'],backMoreText:'Thu gọn'});}
function explode(input,character){var arrayChecked=[];input.each(function(){arrayChecked.push($(this).val());});var blkstr=[];$.each(arrayChecked,function(idx2,val2){blkstr.push(val2);});return blkstr.join(character);}
function scrollTo(element){$("html, body").animate({scrollTop:$(element).offset().top,},1000);}
function checkTag(){$(".lc_tag_filter").removeAttr("style");$(".clear-all-tags").remove();$(".fillter-tags").append('<a class="link f-w-500 m-l-8 m-b-8 btn-delete">Xoá hết</a>');var elementTagItem=$('.fillter-tags').children().length
if(elementTagItem==1){$(".lc_tag_filter").attr("style","display:none !important;");}}
function changeLayoutItem(type){var sectionHighlight=$('.cate-highlight_inner');var rowItem=$(".list-products-"+type);if($(".change-item.checked").attr("aria-view")=="list"){sectionHighlight.addClass("p-t-md-16");rowItem.addClass("list-layout");rowItem.children().addClass("col-12 col-md-12");rowItem.children().children().addClass("active");}else{sectionHighlight.removeClass("p-t-md-16");rowItem.removeClass("list-layout");rowItem.children().removeClass("col-12 col-md-12");rowItem.children().children().removeClass("active");}}
function getParamsUrl()
{let data=[]
let nuoc_sx=param.value('nuoc_sx')?param.value('nuoc_sx').split(','):[]
let hang_sx=param.value('hang_sx')?param.value('hang_sx').split(','):[]
let do_tuoi=param.value('do_tuoi')?param.value('do_tuoi').split(','):[]
let dang_bao_che=param.value('dang_bao_che')?param.value('dang_bao_che').split(','):[]
let doi_tuong=param.value('doi-tuong')?param.value('doi-tuong').split(','):[]
let gioi_tinh=param.value('van-de-gioi-tinh')?param.value('van-de-gioi-tinh').split(','):[]
let fromPrice=param.value('from')?param.value('from'):null
let toPrice=param.value('to')?param.value('to'):null
let alphabet=param.value('alphabet')?param.value('alphabet'):null
nuoc_sx.forEach(function(index,value){data.push({name:'nuoc_sx',value:index})})
hang_sx.forEach(function(index,value){data.push({name:'hang_sx',value:index})})
do_tuoi.forEach(function(index,value){data.push({name:'do_tuoi',value:index})})
dang_bao_che.forEach(function(index,value){data.push({name:'dang_bao_che',value:index})})
doi_tuong.forEach(function(index,value){data.push({name:'doi-tuong',value:index})})
gioi_tinh.forEach(function(index,value){data.push({name:'van-de-gioi-tinh',value:index})})
if(fromPrice){data.push({name:'from_price',value:fromPrice})}
if(toPrice){data.push({name:'to_price',value:toPrice})}
if(alphabet){$('.filter-alphabet-item-'+alphabet).addClass('active')
data.push({name:'alphabet',value:alphabet})}
if(isInBrandPage()&&data.find(e=>e.name==='hang_sx')==null){const brand=window.location.pathname.split("/").pop();if(brand.length>0){data.push({name:'hang_sx',value:brand})}}
return data}
function handleParamsFilter(data)
{var dataPrice=[]
data.forEach(function(value,index){if(value.name!='to_price'&&value.name!='from_price'){var input=$('#'+value.value)
var text=input.parent().find('span').text()
input.prop('checked',true)
$('#all_'+value.name).prop('checked',false)
if(value.name!='van-de-gioi-tinh'&&value.name!='alphabet'){if(!isInBrandPage()){tag.create({openTag:`<span class="badge badge-outline-gray badge-circle badge-xs tag-item tag_${value.value} `+
value.name+'_'+value.value+
'">',closeTag:`<i class="ic-close fs-ui-14 icon-right close-tag" data-name="${value.value}" data-type="${value.name}"></i></span>`,elemantAppend:".fillter-tags",text:text,})}
if(isInBrandPage()&&value.name!=='hang_sx'){tag.create({openTag:`<span class="badge badge-outline-gray badge-circle badge-xs tag-item tag_${value.value} `+
value.name+'_'+value.value+
'">',closeTag:`<i class="ic-close fs-ui-14 icon-right close-tag" data-name="${value.value}" data-type="${value.name}"></i></span>`,elemantAppend:".fillter-tags",text:text,})}}
if(value.name=='alphabet'){tag.create({openTag:'<span class="badge badge-outline-gray badge-circle badge-xs tag-item tag_alphabet-filter">',closeTag:`<i class="ic-close fs-ui-14 icon-right close-tag" data-type="alphabet" data-name="${value.value}"></i></span>`,elemantAppend:".fillter-tags",text:'Chữ cái '+value.value,})}}
else{dataPrice.push(value.value)}})
if(dataPrice.length){var itemPrice=$('.'+dataPrice.join('-'))
var text=itemPrice.text().trim()
itemPrice.addClass('active')
tag.create({openTag:'<span class="badge badge-outline-gray badge-circle badge-xs tag-item tag_price-filter ">',closeTag:`<i class="ic-close fs-ui-14 icon-right close-tag" data-name="price-filter"></i></span>`,elemantAppend:".fillter-tags",text:text,})}
checkTag()}
function enableScroll(){$('html').css({marginTop:0,}).removeClass('disable-scroll-safari');;}
function isInBrandPage(){const brandPrefix='/thuong-hieu/';return window.location.pathname.includes((brandPrefix));}