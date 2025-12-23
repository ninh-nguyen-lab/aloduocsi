$('body').on('click', function() {
	$('.lc-form-search-suggest').removeClass('show');
});

function checkForInput(element) {
	const $span = $(element).next();
	var iconTime = $span.children('.fa-times');
	var boxList = $(element).parent().next();
	var iconX = '<i class="fas fa-times"></i>';
	var iconS = '<i class="fas fa-search"></i>';
	let value = true;
	if ($(element).val().length > 0) {
		$span.attr("data-show", value);
		$span.html(iconX);
		$span.click(function(e) {
			e.preventDefault();
			$(element).val('');
			$span.attr("data-show", !value);
			$span.html(iconS);
			boxList.removeClass('show');
		});
	} else {
		$span.html(iconS);
		$span.attr("data-show", !value);
	}
}

function checkValueInput(element) {
	const $span = $(element).next();
	var boxList = $(element).parent().next();
	if ($span.attr('data-show') == 'true') {
		boxList.addClass('show');
	} else
		boxList.removeClass('show');
}
$('.lc-form-search-input input').each(function() {
	checkForInput(this);
	checkValueInput(this);
});
$('.lc-form-search-input input').keyup(function() {
	checkForInput(this);
	checkValueInput(this);
});

function myFunction(id) {
	document.getElementById(id).classList.toggle("show-expand");
}
var buttons = document.getElementsByClassName('dropdown-btn');
var contents = document.getElementsByClassName('dropdown-content');
for (var i = 0; i < buttons.length; i++) {
	buttons[i].addEventListener("click", function(event) {
		event.stopPropagation();
		var id = this.value;
		for (var i = 0; i < contents.length; i++) {
			contents[i].classList.remove("show-expand");
		}
		myFunction(id);
	});
}
window.addEventListener("click", function() {
	if (!event.target.matches('.dropdown-btn')) {
		for (var i = 0; i < contents.length; i++) {
			contents[i].classList.remove("show-expand");
		}
	}
});
$('select.cs-select-js').each(function() {
	var $this = $(this),
		numberOfOptions = $(this).children('option').length;
	$this.addClass('cs-select-hidden');
	$this.wrap('<div class="cs-select"></div>');
	$this.after('<div class="cs-select-styled"></div>');
	var $styledSelect = $this.next('div.cs-select-styled');
	$styledSelect.text($this.children('option').eq(0).text());
	var $list = $('<ul />', {
		'class': 'cs-select-options'
	}).insertAfter($styledSelect);
	for (var i = 0; i < numberOfOptions; i++) {
		$('<li />', {
			text: $this.children('option').eq(i).text(),
			rel: $this.children('option').eq(i).val()
		}).appendTo($list);
	}
	var $listItems = $list.children('li');
	$styledSelect.click(function(e) {
		e.stopPropagation();
		$('div.cs-select-styled.active').not(this).each(function() {
			$(this).removeClass('active').next('ul.cs-select-options').hide();
		});
		$(this).toggleClass('active').next('ul.cs-select-options').toggle();
	});
	$listItems.click(function(e) {
		e.stopPropagation();
		$styledSelect.text($(this).text()).removeClass('active');
		$this.val($(this).attr('rel'));
		$list.hide();
	});
	$(document).click(function() {
		$styledSelect.removeClass('active');
		$list.hide();
	});
});
$('#number').on('input', function() {
	var value = parseInt($(this).val());
	if (value == 1) {
		$('#decrease').addClass('disable');
		$('#increase').removeClass('disable');
	} else if (value == 999) {
		$('#increase').addClass('disable');
		$('#decrease').removeClass('disable');
	} else {
		$('#decrease').removeClass('disable');
		$('#increase').removeClass('disable');
	}
});
$('#decrease').click(function() {
	decreaseValue();
	var value = $('#number').val();
	if (value >= 999) {
		$('#increase').addClass('disable');
	} else {
		$('#increase').removeClass('disable');
	}
	if (value == 1) {
		$('#decrease').addClass('disable');
	}
});
$('#increase').click(function() {
	increaseValue();
	var value = $('#number').val();
	if (value <= 1) {
		$('#decrease').addClass('disable');
	} else {
		$('#decrease').removeClass('disable');
	}
	if (value == 999) {
		$('#increase').addClass('disable');
	}
});

function checkWhenClick() {
	var input_value = parseInt(document.getElementById('number').value);
	var inc = document.getElementById('increase');
	var dec = document.getElementById('decrease');
	if (input_value > 1) {
		dec.classList.remove('disable');
	} else if (input_value == 1) {
		dec.classList.add('disable');
	}
	if (input_value == 999)
		inc.classList.add('disable');
}

function increaseValue() {
	var value = parseInt(document.getElementById('number').value, 10);
	value = isNaN(value) ? 0 : value;
	value++;
	document.getElementById('number').value = value;
}

function decreaseValue() {
	var value = parseInt(document.getElementById('number').value, 10);
	value = isNaN(value) ? 0 : value;
	value < 1 ? value = 1 : '';
	value--;
	document.getElementById('number').value = value;
}
$('#number').each(function() {
	var value = parseInt($(this).val());
	if (value == 1) {
		$('#decrease').addClass('disable');
	}
	if (value == 999) {
		$('#increase').addClass('disable');
	}
});
var inputQuantity = [];
$("#number").each(function(i) {
	inputQuantity[i] = this.defaultValue;
	$(this).data("idx", i);
});
$("#number").on("keyup", function(e) {
	var $field = $(this),
		val = this.value,
		$thisIndex = parseInt($field.data("idx"), 10);
	if (this.validity && this.validity.badInput || isNaN(val) || $field.is(":invalid")) {
		this.value = inputQuantity[$thisIndex];
		return;
	}
	if (val.length > Number($field.attr("maxlength"))) {
		val = val.slice(0, 3);
		$field.val(val);
	}
	inputQuantity[$thisIndex] = val;
});
var lastId, topMenu = $("#nav-inside"),
	topMenuHeight = topMenu.outerHeight() + 15,
	menuItems = topMenu.find("a"),
	scrollItems = menuItems.map(function() {
		var item = $($(this).attr("href"));
		if (item.length) {
			return item;
		}
	});
var barMenu = $(".bar-collapse").find("a");
menuItems.first().addClass('active');
$('a[href*="#"]:not([href="#"])').click(function() {
	if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') || location.hostname == this.hostname) {
		var target = $(this.hash);
		target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
		if (target.length) {
			if ($(window).innerWidth() <= 992) {
				$('html,body').animate({
					scrollTop: target.offset().top - 120
				}, 700);
			} else {
				$('html,body').animate({
					scrollTop: target.offset().top - 10
				}, 700);
			}
			return false;
		}
	}
});
var docHeight = $(document).height();
$("body").append("<div class='overlay-bar'></div>");
$(".overlay-bar").height(docHeight).css({
	'display': 'none',
	'position': 'absolute',
	'top': 0,
	'left': 0,
	'background-color': 'rgba(0, 0, 0, 0.15)',
	'width': '100%',
	'z-index': 1
});
$('.overlay-bar').click(function() {
	$(".show-collapse").removeClass('show-collapse');
	$(this).removeClass('show-o');
	$('html').removeClass('disable-scroll');
});
$(".bar-control").click(function() {
	$(".bar-collapse").toggleClass("show-collapse");
	$(".overlay-bar").toggleClass("show-o");
	$('html').toggleClass('disable-scroll');
});
$(".bar-collapse ul li a").click(function() {
	$(".bar-collapse").removeClass("show-collapse");
	$(".overlay-bar, .show-collapse").hide();
	$('html').removeClass('disable-scroll');
});
var anchor_offset = $("h2[id*='section']").offset().top;
$(window).scroll(function() {
	if ($(window).innerWidth() <= 992) {
		var fromTop = $(this).scrollTop() + 180;
	} else {
		var fromTop = $(this).scrollTop() + 70;
	}
	if ($(window).innerWidth() > 768) {
		$("body").css({
			'overflow-x': 'unset'
		});
	}
	var cur = scrollItems.map(function() {
		if ($(this).offset().top < fromTop)
			return this;
	});
	var eleHeading = $("h2[id*='section']");
	$(".bar-dropdown").removeClass('show-bar');
	cur = cur[cur.length - 1];
	var id = cur && cur.length ? cur[0].id : "";
	if ($(window).scrollTop() > anchor_offset) {
		eleHeading.removeClass('active');
		$("#" + cur[0].id).addClass('active');
		var getText = menuItems.filter("[href='#" + id + "']").text();
		$(".bar-control .text").text(getText);
		$(barMenu).removeClass('active');
		$(barMenu).filter("[href='#" + id + "']").addClass('active');
	} else {
		eleHeading.removeClass('active');
	}
	if (eleHeading.hasClass("active")) {
		$(".bar-dropdown").addClass('show-bar');
		$(".overlay-bar").removeClass('show-o');
	} else
		$(".bar-dropdown").removeClass('show-bar');
	if (lastId !== id) {
		lastId = id;
		menuItems.parent().removeClass("current").end().filter("[href='#" + id + "']").parent().addClass("current");
	}
});
$('.drop-control').click(function() {
	$('.drop-collapse').slideToggle("slow");
});
$('.related-drugs .control').click(function() {
	$('.related-drugs #list-drugs').slideToggle("slow");
});
var widthScreen = $(window).width();
var heightScreen = $(".cs-thuoc-heading").outerHeight() + 16;
$('body').append('<style>.cs-thuoc-heading::before{width: ' + widthScreen + 'px; height: ' + heightScreen + 'px;}</style>');
var main = $('.content-main');
var info = $('.thuoc-info-detail');
var heading = $('.head-detail');
$('.cs-up-thuoc').each(function() {
	if ($(window).width() <= 768) {
		heading.prependTo(info);
	}
});
$(window).resize(function() {
	if ($(window).width() >= 1024) {
		heading.prependTo(main);
	} else {
		heading.prependTo(info);
	}
});
$(".list-inner").each(function() {
	var size_li = $(this).children().length;
	if ($(window).innerWidth() > 768) {
		var x = 12;
		if (size_li < 12) {
			$(this).next('.view').hide();
		}
		$(this).find('li:lt(' + x + ')').css('display', 'block');
		$(this).next('.view').click(function(e) {
			e.preventDefault();
			if (x < size_li) {
				x += 12;
				console.log(x);
			}
			if (x >= size_li) {
				$(this).hide();
			}
			$(this).prev().find('li:lt(' + x + ')').css('display', 'block');
		});
	} else {
		var x = 8;
		if (size_li < 8) {
			$(this).next('.view').hide();
		}
		$(this).find('li:lt(' + x + ')').css('display', 'block');
		$(this).next('.view').click(function(e) {
			e.preventDefault();
			if (x < size_li) {
				x += 8;
				console.log(x);
			}
			if (x >= size_li) {
				$(this).hide();
			}
			$(this).prev().find('li:lt(' + x + ')').css('display', 'block');
		});
	}
})
$('.int-control .icon').click(function() {
	if ($(window).innerWidth() <= 768) {
		$(this).toggleClass('active rotate-in-center');
		$(this).parent().next().toggleClass('current');
	} else {
		return false;
	}
});
$(".cs-base-custom iframe").wrap("<div class='cs-video-wrapper'></div>");

function openModal() {
	document.getElementById("cs-lightbox").style.display = "block";
	document.body.style.overflow = "hidden";
	document.body.style.position = "fixed";
	document.getElementById("tawkchat-container").style.display = "none";
}

function closeModal() {
	document.getElementById("cs-lightbox").style.display = "none";
	document.body.style.removeProperty('overflow');
	document.body.style.removeProperty('position');
	document.getElementById("tawkchat-container").style.display = "block";
}
$('.boxImg.ligthbox-cursor').click(function(e) {
	e.stopPropagation();
});
var slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
	showSlides(slideIndex += n);
}

function currentSlide(n) {
	showSlides(slideIndex = n);
}

function showSlides(n) {
	var i;
	var slides = document.getElementsByClassName("mainItem");
	var dots = document.getElementsByClassName("boxImg");
	var captionText = document.getElementById("caption");
	if (n > slides.length) {
		slideIndex = 1
	}
	if (n < 1) {
		slideIndex = slides.length
	}
	for (i = 0; i < slides.length; i++) {
		slides[i].style.display = "none";
	}
	for (i = 0; i < dots.length; i++) {
		dots[i].className = dots[i].className.replace(" active", "");
	}
	slides[slideIndex - 1].style.display = "block";
	dots[slideIndex - 1].className += " active";
}