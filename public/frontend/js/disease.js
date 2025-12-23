const DEFAULT_CATE_ID = 16;
window.addEventListener('DOMContentLoaded', (event) => getDiseaseByCate(DEFAULT_CATE_ID, limit));
$(function() {
	$(document).ready(function() {
		// handleAjaxEvent();
		// handleBtnLoadMore();
		// bindEventClickTitle();
		handleTabBenh();
	});
});

function getVerticalScrollPercentage(elm) {
	var p = elm.parentNode
	return (elm.scrollTop || p.scrollTop) / (p.scrollHeight - p.clientHeight) * 100
}
(function handleLimitPageByDevice() {
	var listItems = document.querySelectorAll('ul.float li.sub-item');
	window['limit'] = 24;
	if ($(window).width() < 992) {
		window['limit'] = 10;
		$('.nut-btn[data-tab="body-content-item1"]').removeClass('active');
		document.getElementById('benh-mobile').style.display = 'block';
		document.getElementById('benh-desktop').remove();
		if (listItems.length > 8) {
			for (var i = 8; i < listItems.length; i++) {
				listItems[i].style.display = 'none';
			}
		}
	}
	console.log(limit);
})();

function generateBtnLoadMore(cate_id) {
	return `
        <div class="clearfix"></div>
        <div class="xemthem text-center">
            <a class="load-mores" data-cate-id="${cate_id}" data-next-page="2">
                Xem Thêm
            </a>
        </div>
    `;
}

function getDiseaseByCate(cate_id, limit, page = 1) {
	$.ajax({
		url: window.location.origin + '/benh/loadmore?cate_id=' + cate_id + '&limit=' + limit + '&page=' + page,
		type: 'GET',
		beforeSend: function() {
			$('#list-' + cate_id).html('<div class="text-center">Đang tải dữ liệu....</div>');
		},
		success: function(response) {
			if (response && response.view !== '') {
				var listCateIdElement = '#list-' + response.cate_id;
				$(listCateIdElement).empty().html(response.view);
				if (response.next_page > 0) {
					$(listCateIdElement).append(generateBtnLoadMore(cate_id));
				}
			}
		}
	});
};

function handleBtnLoadMore() {
	$(document).on('click', '.load-mores', function() {
		var self = $(this);
		var cate_id = self.data('cate-id');
		var page = self.data('next-page');
		$.ajax({
			url: window.location.origin + '/benh/loadmore',
			type: 'GET',
			data: {
				cate_id: cate_id,
				page: page,
				limit: limit
			},
			success: function(response) {
				if (response) {
					if (response.next_page === 0) {
						self.hide();
					}
					var listCateIdElement = '#list-' + response.cate_id;
					if (response.view !== '') {
						$(response.view).insertAfter($(listCateIdElement + ' .list-disease').last());
						self.data('next-page', response.next_page);
					}
				}
			}
		});
	});
}

function bindEventClickTitle() {
	$('.title').on('click', function() {
		var cate_id = $(this).data('cate-id');
		if (cate_id) {
			getDiseaseByCate(cate_id, limit);
		}
	});
}

function handleAjaxEvent() {
	$(document).ajaxStart(function() {
		$('.load-mores').addClass('not-active-click').text('Đang tải dữ liệu....');
	});
	$(document).ajaxStop(function() {
		$('.load-mores').removeClass('not-active-click').text('Xem thêm');
	});
}

function handleTabBenh() {
	$(".btn-bp a").click(function() {
		var tab_id = $(this).attr('data-tab');
		var el = $("#" + tab_id);
		$('a').removeClass('active');
		$(this).addClass("active");
		$('.tab-content').removeClass('current');
		$("#" + tab_id).addClass('current');
		if ($(window).innerWidth() <= 767) {
			$('.btn-bp').addClass("wrapping");
			$(".btn-main .xoa").addClass('delete');
			$(".btn-main").addClass('them');
			$(".btn-bp a ").removeClass("active1");
			$(this).addClass("active1");
			$(".body-content").fadeIn('them');
			$(".body-content").css("display", "inline-table");
			$(".ss-view-body h2 span").show();
		} else {
			return false;
		}
		if (el.children("a").length > 12) {
			$(el.children(".xemthem")).css("display", "block");
		}
		var e = $(".xemthem").click(function() {
			var tab_id = $(this).attr('data-tab');
			$("#" + tab_id).addClass('full row');
			$(this).fadeOut();
		});
		$(document).on('click', function(event) {
			if (!$(event.target).closest('.tab-content').length) {
				$(".tab-content").removeClass("full row");
				if (el.children("a").length > 12) {
					$(el.children(".xemthem")).fadeIn();
				}
			}
		});
	});
	$(".ss-group-benh .tab2 .title").click(function() {
		var tab_id = $(this).attr('data-tab');
		var el = $("#" + tab_id);
		var il = el.children().children();
		$('.title').removeClass('active active-h3');
		$(this).addClass("active");
		$('.tab-sub-item').removeClass('current current-h3');
		$("#" + tab_id).toggleClass("current");
		if ($(".ss-group-benh .tab2 .title h3").click) {
			$(this).addClass('active-h3');
			$('h3').css("color", "#414141");
			$('.tab-sub-item').removeClass('current-h3');
			$("#" + tab_id).addClass("current-h3");
		}
		$('html, body').animate({
			scrollTop: $(this).offset().top - 70
		}, 'slow');
		return false;
	});
}