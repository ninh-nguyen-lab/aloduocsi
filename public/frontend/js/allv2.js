function Util() {}
if (document.addEventListener("DOMContentLoaded", function(e) {
        var t = function(e) {
            this.element = e, this.triggers = document.querySelectorAll('[aria-controls="' + this.element.getAttribute("id") + '"]'), this.firstFocusable = null, this.lastFocusable = null, this.selectedTrigger = null, this.showClass = "modal--is-visible", this.initModal()
        };
        t.prototype.initModal = function() {
            var e = this;
            if (this.triggers)
                for (var t = 0; t < this.triggers.length; t++) this.triggers[t].addEventListener("click", function(t) {
                    t.preventDefault(), e.selectedTrigger = t.target, e.showModal(), e.initModalEvents(), e.innerHTML = "Hello World!"
                });
            this.element.addEventListener("openModal", function(t) {
                t.detail && (e.selectedTrigger = t.detail), e.showModal(), e.initModalEvents()
            })
        }, t.prototype.showModal = function() {
            var e = this;
            Util.addClass(this.element, this.showClass), this.getFocusableElements(), this.firstFocusable.focus(), this.element.addEventListener("transitionend", function t(c) {
                e.firstFocusable.focus(), e.element.removeEventListener("transitionend", t)
            }), this.emitModalEvents("modalIsOpen")
        }, t.prototype.closeModal = function() {
            Util.removeClass(this.element, this.showClass), this.firstFocusable = null, this.lastFocusable = null, this.selectedTrigger && this.selectedTrigger.focus(), this.cancelModalEvents(), this.emitModalEvents("modalIsClose")
        }, t.prototype.initModalEvents = function() {
            this.element.addEventListener("keydown", this), this.element.addEventListener("click", this)
        }, t.prototype.cancelModalEvents = function() {
            this.element.removeEventListener("keydown", this), this.element.removeEventListener("click", this)
        }, t.prototype.handleEvent = function(e) {
            switch (e.type) {
                case "click":
                    this.initClick(e);
                case "keydown":
                    this.initKeyDown(e)
            }
        }, t.prototype.initKeyDown = function(e) {
            e.keyCode && 27 == e.keyCode || e.key && "Escape" == e.key ? this.closeModal() : (e.keyCode && 9 == e.keyCode || e.key && "Tab" == e.key) && this.trapFocus(e)
        }, t.prototype.initClick = function(e) {
            (e.target.closest(".js-modal-close") || Util.hasClass(e.target, "js-modal")) && (e.preventDefault(), this.closeModal(), $("html,body").removeClass("disable-scroll"))
        }, t.prototype.trapFocus = function(e) {
            this.firstFocusable == document.activeElement && e.shiftKey && (e.preventDefault(), this.lastFocusable.focus()), this.lastFocusable != document.activeElement || e.shiftKey || (e.preventDefault(), this.firstFocusable.focus())
        }, t.prototype.getFocusableElements = function() {
            var e = this.element.querySelectorAll('[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), iframe, object, embed, [tabindex]:not([tabindex="-1"]), [contenteditable], audio[controls], video[controls], summary, span');
            this.getFirstVisible(e), this.getLastVisible(e)
        }, t.prototype.getFirstVisible = function(e) {
            for (var t = 0; t < e.length; t++)
                if (e[t].offsetWidth || e[t].offsetHeight || e[t].getClientRects().length) return this.firstFocusable = e[t], !0
        }, t.prototype.getLastVisible = function(e) {
            for (var t = e.length - 1; t >= 0; t--)
                if (e[t].offsetWidth || e[t].offsetHeight || e[t].getClientRects().length) return this.lastFocusable = e[t], !0
        }, t.prototype.emitModalEvents = function(e) {
            var t = new CustomEvent(e, {
                detail: this.selectedTrigger
            });
            this.element.dispatchEvent(t)
        };
        var c = document.getElementsByClassName("js-modal");
        if (c.length > 0)
            for (var i = 0; i < c.length; i++) ! function(e) {
                new t(c[e])
            }(i)
    }), Util.hasClass = function(e, t) {
        return e.classList ? e.classList.contains(t) : !!e.className.match(new RegExp("(\\s|^)" + t + "(\\s|$)"))
    }, Util.addClass = function(e, t) {
        var c = t.split(" ");
        e.classList ? e.classList.add(c[0]) : Util.hasClass(e, c[0]) || (e.className += " " + c[0]), c.length > 1 && Util.addClass(e, c.slice(1).join(" "))
    }, Util.removeClass = function(e, t) {
        var c = t.split(" ");
        if (e.classList) e.classList.remove(c[0]);
        else if (Util.hasClass(e, c[0])) {
            var i = new RegExp("(\\s|^)" + c[0] + "(\\s|$)");
            e.className = e.className.replace(i, " ")
        }
        c.length > 1 && Util.removeClass(e, c.slice(1).join(" "))
    }, Util.toggleClass = function(e, t, c) {
        c ? Util.addClass(e, t) : Util.removeClass(e, t)
    }, Util.setAttributes = function(e, t) {
        for (var c in t) e.setAttribute(c, t[c])
    }, Util.getChildrenByClassName = function(e, t) {
        e.children;
        for (var c = [], i = 0; i < e.children.length; i++) Util.hasClass(e.children[i], t) && c.push(e.children[i]);
        return c
    }, Util.is = function(e, t) {
        if (t.nodeType) return e === t;
        for (var c = "string" == typeof t ? document.querySelectorAll(t) : t, i = c.length; i--;)
            if (c[i] === e) return !0;
        return !1
    }, Util.setHeight = function(e, t, c, i, s) {
        var a = t - e,
            l = null,
            n = function(t) {
                l || (l = t);
                var r = t - l,
                    o = parseInt(r / i * a + e);
                c.style.height = o + "px", r < i ? window.requestAnimationFrame(n) : s()
            };
        c.style.height = e + "px", window.requestAnimationFrame(n)
    }, Util.scrollTo = function(e, t, c) {
        var i = window.scrollY || document.documentElement.scrollTop,
            s = null,
            a = function(l) {
                s || (s = l);
                var n = l - s;
                n > t && (n = t);
                var r = Math.easeInOutQuad(n, i, e - i, t);
                window.scrollTo(0, r), n < t ? window.requestAnimationFrame(a) : c && c()
            };
        window.requestAnimationFrame(a)
    }, Util.moveFocus = function(e) {
        e || (e = document.getElementsByTagName("body")[0]), e.focus(), document.activeElement !== e && (e.setAttribute("tabindex", "-1"), e.focus())
    }, Util.getIndexInArray = function(e, t) {
        return Array.prototype.indexOf.call(e, t)
    }, Util.cssSupports = function(e, t) {
        return "CSS" in window ? CSS.supports(e, t) : e.replace(/-([a-z])/g, function(e) {
            return e[1].toUpperCase()
        }) in document.body.style
    }, Util.extend = function() {
        var e = {},
            t = !1,
            c = 0,
            i = arguments.length;
        "[object Boolean]" === Object.prototype.toString.call(arguments[0]) && (t = arguments[0], c++);
        for (var s = function(c) {
                for (var i in c) Object.prototype.hasOwnProperty.call(c, i) && (t && "[object Object]" === Object.prototype.toString.call(c[i]) ? e[i] = extend(!0, e[i], c[i]) : e[i] = c[i])
            }; c < i; c++) {
            s(arguments[c])
        }
        return e
    }, Util.osHasReducedMotion = function() {
        if (!window.matchMedia) return !1;
        var e = window.matchMedia("(prefers-reduced-motion: reduce)");
        return !!e && e.matches
    }, Element.prototype.matches || (Element.prototype.matches = Element.prototype.msMatchesSelector || Element.prototype.webkitMatchesSelector), Element.prototype.closest || (Element.prototype.closest = function(e) {
        var t = this;
        if (!document.documentElement.contains(t)) return null;
        do {
            if (t.matches(e)) return t;
            t = t.parentElement || t.parentNode
        } while (null !== t && 1 === t.nodeType);
        return null
    }), "function" != typeof window.CustomEvent) {
    function CustomEvent(e, t) {
        t = t || {
            bubbles: !1,
            cancelable: !1,
            detail: void 0
        };
        var c = document.createEvent("CustomEvent");
        return c.initCustomEvent(e, t.bubbles, t.cancelable, t.detail), c
    }
    CustomEvent.prototype = window.Event.prototype, window.CustomEvent = CustomEvent
}

function lazyLoad() {
    let e = $(".limg").toArray();
    e.forEach(function(t, c) {
        var i = $(t);
        i && i.offset().top <= window.innerHeight + window.pageYOffset + 350 && i.offset().top > window.pageYOffset - 350 && (t.src = t.dataset.src, i.removeAttr("data-src"), i.removeData().removeClass("limg").removeAttr("style").addClass("loaded").parent().find(".loading__image").fadeOut(300).delay(300).remove(), delete e[c], i.off("scroll load"))
    })
}

function removeStyleJustify(e) {
    if (e.length > 0) {
        var t = e[0].nodeName;
        e.forEach(function(e) {
            e.style.textAlign = ""
        }), console.log('Removed style="text-align:justify;" of ' + t.toLowerCase() + " elements")
    }
}

function submitFormSearch() {
    var e = document.getElementById("global-search").value,
        t = document.getElementById("loai").textContent;
    ga("send", "event", {
        eventCategory: "Khung search",
        eventAction: t,
        eventLabel: e,
        eventValue: 2e3
    }), console.log("Binding search to tracking success")
}

function doTracking() {
    var e = document.getElementById("global-search").value;
    ga("send", "event", {
        eventCategory: "Khung search",
        eventAction: "Suggest",
        eventLabel: e,
        eventValue: 2e3
    }), console.log("Binding click to tracking success")
}

function onPromoClick(e) {
    dataLayer.push({
        event: "promotionClick",
        ecommerce: {
            promoClick: {
                promotions: [{
                    id: e.id,
                    name: e.name,
                    creative: e.creative,
                    position: e.pos
                }]
            }
        },
        eventCallback: function() {
            document.location = e.destinationUrl
        }
    }), console.log("Tracking promotion successfull with ID: " + e.id)
}

function stickyMenuTracking(e) {
    ga("send", "event", "Bệnh", "Click Sticky Menu", "Label:" + e), console.log("Tracking successfull: " + e)
}

function loadListShopCurrentLocation(e) {
    var t = {},
        c = {},
        i = $("#activeItemCart");
    c.pp = 300, c.view = 3, c.htdistrict = i.data("htdistrict"), c.htcity = i.data("htcity"), c.qty = i.data("qty"), c.name = i.data("name"), c.msp = i.data("msp"), c.dvt = i.data("dvt"), c.price = i.data("price"), e.find(".shopList").html("Đang tải..."), t.success = function(t, c, i) {
        e.find(".shopList").html(t.html), check_form(), vuLoadMoreShop()
    }, t.complete = function(e, t, c) {
        removeLoadingLC()
    }, sendSer("/support/ads/adsPlanningAtShop", c, null, t)
}

function initDataUserInfoToCookie() {
    var e = $("#ho_ten").val(),
        t = $("#phone").val(),
        c = $("#email").val();
    t && ($.cookie("ho_ten", e, {
        expires: 30
    }), $.cookie("phone", t, {
        expires: 30
    }), $.cookie("email", c, {
        expires: 30
    }))
}

function saveShopCode(e = null) {
    var t = {},
        c = {};
    if (!e) return console.log("send no param:" + e), void setCookieShopPlanningLatLongWhenDatHang();
    localStorage.setItem("shopCode", e), console.log("send param:" + e), t.shopCode = e, c.success = function(e, t, c) {
        console.log(e)
    }, c.complete = function(e, t, c) {}, sendSer("/support/customer/saveShopCode", t, null, c)
}

function vuLoadMoreShop() {
    var e = $(".js-loadMore");
    $(".feature__location-inner").each(function() {
        var t = $(this),
            c = t.find(".address-item");
        c.hide(), c.slice(0, 5).fadeIn();
        var i = t.find(".address-item:hidden").length;
        0 === i && $(this).find(".rs-view").css("cssText", "display : none !important"), $(this).find(e).children("span").text(parseInt(i))
    }), e.each(function() {
        $(this).closest(".feature__location-inner");
        e.click(function(e) {
            e.preventDefault();
            var t = $(this).closest(".feature__location-inner");
            $(t).find(".address-item:hidden").slice(0, 5).css("cssText", "display : block !important"), 0 === $(t).find(".address-item:hidden").length && $(this).parent().css("cssText", "display : none !important"), $(".feature__location-inner").animate({
                scrollTop: $(this).offset().top
            }, 1500), parseInt($(".address-item:hidden").length) > 0 ? $(this).find("span").text(parseInt($(".address-item:hidden").length)) : $(this).css("cssText", "display : none !important")
        })
    })
}

function check_form() {
    $(".check-form").each(function() {
        var e = $(this).find(".radio");
        e.click(function() {
            var t = $(this);
            e.removeClass("checked"), $(this).addClass("checked"), $(".shopList").find("input[type=radio]").removeAttr("checked");
            var c = t.find(".mapGG").val();
            c && $(".sectionMapGG").html(c), setTimeout(function() {
                t.find("input[type=radio]").attr("checked", "checked")
            }, 50)
        })
    })
}

function getLocation() {
    var e = $.cookie("lat"),
        t = $.cookie("long");
    e && t ? (console.log("Đã có long lat"), $("#lat").val(e), $("#long").val(t)) : (console.log("Chưa có long lat"), navigator.geolocation ? navigator.geolocation.getCurrentPosition(showPosition) : x.innerHTML = "Geolocation is not supported by this browser.")
}

function showPosition(e) {
    var t = e.coords.latitude,
        c = e.coords.longitude;
    $("#lat").val(t), $("#long").val(c), $.cookie("lat", t, {
        expires: 15 / 1440,
        path: "/"
    }), $.cookie("long", c, {
        expires: 15 / 1440,
        path: "/"
    }), console.log("Set cookie long lat")
}

function sendSer(e, t, c = "", i = {}) {
    i.debug && console.log(t), i.method = i.method ? i.method : "POST", i.begin && i.begin(c, t), t instanceof FormData || delete t.front;
    var s, a = {
        url: e,
        data: t,
        processData: !1,
        contentType: !1,
        type: i.method,
        xhr: function() {
            return (s = new window.XMLHttpRequest).upload.addEventListener("progress", function(e) {
                if (e.lengthComputable) {
                    var s = e.loaded / e.total;
                    s = parseInt(100 * s), i.xhr && i.xhr(s, c, t)
                }
            }, !1), s
        },
        success: function(e) {
            i.success && i.success(e, c, t)
        },
        error: function(e, s) {
            i.error && i.error(e, s, c, t)
        },
        complete: function(e) {
            i.complete && i.complete(e, c, t)
        }
    };
    return t instanceof FormData || (delete a.processData, delete a.contentType), $.ajax(a), s
}

function addLoandingLC() {
    if ($(".lc__load").length) $(".lc__load").show();
    else {
        $("body").append('\n      <div class="lc__load">\n          <div class="block-none">\n            <div class="spinner spinner-primary spinner-big">\n              <svg>\n                <circle cx="50%" cy="50%" r="30"></circle>\n              </svg>\n              <span class="spinner-text">Đang tải...</span>\n            </div>\n          </div>\n          <div class="none-block">\n            <div class="spinner spinner-primary">\n              <svg>\n                <circle cx="50%" cy="50%" r="18"></circle>\n              </svg>\n              <span class="spinner-text">Đang tải...</span>\n            </div>\n          </div>\n        </div>\n      ')
    }
}

function removeLoadingLC() {
    $(".lc__load").hide()
}

function lazyLoad() {
    let e = $(".limg").toArray();
    e.forEach(function(t, c) {
        var i = $(t);
        i && i.offset().top <= window.innerHeight + window.pageYOffset + 350 && i.offset().top > window.pageYOffset - 350 && (t.src = t.dataset.src, i.removeAttr("data-src"), i.removeData().removeClass("limg").removeAttr("style").addClass("loaded").parent().find(".loading__image").fadeOut(300).delay(300).remove(), delete e[c], i.off("scroll load"))
    })
}

function removeStyleJustify(e) {
    if (e.length > 0) {
        var t = e[0].nodeName;
        e.forEach(function(e) {
            e.style.textAlign = ""
        }), console.log('Removed style="text-align:justify;" of ' + t.toLowerCase() + " elements")
    }
}

function submitFormSearch() {
    var e = document.getElementById("global-search").value,
        t = document.getElementById("loai").textContent;
    ga("send", "event", {
        eventCategory: "Khung search",
        eventAction: t,
        eventLabel: e,
        eventValue: 2e3
    }), console.log("Binding search to tracking success")
}

function doTracking() {
    var e = document.getElementById("global-search").value;
    ga("send", "event", {
        eventCategory: "Khung search",
        eventAction: "Suggest",
        eventLabel: e,
        eventValue: 2e3
    }), console.log("Binding click to tracking success")
}

function onPromoClick(e) {
    dataLayer.push({
        event: "promotionClick",
        ecommerce: {
            promoClick: {
                promotions: [{
                    id: e.id,
                    name: e.name,
                    creative: e.creative,
                    position: e.pos
                }]
            }
        },
        eventCallback: function() {
            document.location = e.destinationUrl
        }
    }), console.log("Tracking promotion successfull with ID: " + e.id)
}

function stickyMenuTracking(e) {
    ga("send", "event", "Bệnh", "Click Sticky Menu", "Label:" + e), console.log("Tracking successfull: " + e)
}

function menuFooter() {
    $(".title-colapse").each(function() {
        $(this).on("click", function() {
            if (parseInt($(window).width()) < 768) {
                $(this).toggleClass("active");
                var e = $(this).next(),
                    t = $(this).next().css("display"),
                    c = $(this).parent().parent();
                "block" == t ? (e.slideUp(), c.removeClass("active")) : (e.slideDown(), c.addClass("active"))
            }
        })
    })
}

function sliderBuyLater() {
    new Swiper(".js-slide--later", {
        slidesPerView: 5,
        slidesPerGroup: 5,
        navigation: {
            nextEl: ".js-slide--later + .sw-btn-next",
            prevEl: ".js-slide--later + .sw-btn-next + .sw-btn-prev"
        },
        breakpoints: {
            992: {
                slidesPerView: "auto",
                slidesPerGroup: 2
            }
        }
    })
}

function removeItemBuyLater() {
    $(document).on("click", ".btnDeleteItemBuyLater", function() {
        var t = $(this),
            c = t.data(),
            i = (t.parent().parent().parent(), {}),
            s = t.closest(".itemBuyLater");
        e.preventDefault(), i.begin = function(e, t) {
            s.remove(), $(".itemBuyLater").length || $(".titleBuyLater").attr("style", "display:none !important")
        }, i.success = function(e, t, c) {}, sendSer("/cart/removeItemBuyLater", c, t, i)
    })
}

function recently() {
    new Swiper(".js-slide--later", {
        slidesPerView: 5,
        slidesPerGroup: 5,
        navigation: {
            nextEl: ".js-slide--later + .sw-btn-next",
            prevEl: ".js-slide--later + .sw-btn-next + .sw-btn-prev"
        },
        breakpoints: {
            992: {
                slidesPerView: "auto",
                slidesPerGroup: 2
            }
        }
    }), new Swiper(".js-slide--together", {
        slidesPerView: 5,
        slidesPerGroup: 5,
        navigation: {
            nextEl: ".js-slide--together +.sw-btn-next",
            prevEl: ".js-slide--together + .sw-btn-next + .sw-btn-prev"
        },
        breakpoints: {
            992: {
                slidesPerView: "auto",
                slidesPerGroup: 2
            }
        }
    })
}
Math.easeInOutQuad = function(e, t, c, i) {
        return (e /= i / 2) < 1 ? c / 2 * e * e + t : -c / 2 * (--e * (e - 2) - 1) + t
    },
    function() {
        var e = document.getElementsByClassName("js-tab-focus");
        if (e.length > 0) {
            function t() {
                i(!1), window.addEventListener("keydown", c), window.removeEventListener("mousedown", t)
            }

            function c(e) {
                9 === e.keyCode && (i(!0), window.removeEventListener("keydown", c), window.addEventListener("mousedown", t))
            }

            function i(t) {
                for (var c = t ? "" : "none", i = 0; i < e.length; i++) e[i].style.setProperty("outline", c)
            }
            window.addEventListener("mousedown", t)
        }
    }(),
    function(e) {
        e(document).ready(function() {
            e.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": e('meta[name="csrf-token"]').attr("content")
                }
            }), removeStyleJustify(document.querySelectorAll('p[style="text-align:justify;"]')), removeStyleJustify(document.querySelectorAll('li[style="text-align:justify;"]')), lazyLoad(), setTimeout(function() {
                window.addEventListener("scroll", lazyLoad), window.addEventListener("load", lazyLoad), window.addEventListener("mouseover", lazyLoad)
            }, 200)
        })
    }(window.jQuery), window.mobileCheck = function() {
        let e = !1;
        var t;
        return t = navigator.userAgent || navigator.vendor || window.opera, (/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(t) || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(t.substr(0, 4))) && (e = !0), e
    },
    function(e) {
        e(document).ready(function() {
            e.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": e('meta[name="csrf-token"]').attr("content")
                }
            }), removeStyleJustify(document.querySelectorAll('p[style="text-align:justify;"]')), removeStyleJustify(document.querySelectorAll('li[style="text-align:justify;"]')), lazyLoad(), setTimeout(function() {
                window.addEventListener("scroll", lazyLoad), window.addEventListener("load", lazyLoad), window.addEventListener("mouseover", lazyLoad)
            }, 200)
        })
    }(window.jQuery), $(document).ready(function() {
        sliderBuyLater(), menuFooter(), recently(), removeItemBuyLater(), $(document).on("click touch", ".close-md", function() {
            $(".notify-boxMB").removeClass("open"), $("#textSuccessHeaderMB").addClass("fade")
        }), $(".lch-menu-mb #show").click(function() {
            $("html,body").css("cssText", "overflow-y: hidden !important")
        }), $('#overlay-full, button[onclick="w3_close()"]').click(function() {
            $("html,body").css("cssText", "overflow-y: auto !important")
        })
    }), $("#show").click(function() {
        $("html").addClass("disable-scroll-safari")
    }), $("#close-menu-mb").click(function() {
        $("html").removeClass("disable-scroll-safari")
    }), $("#overlay-full").click(function() {
        $("html").removeClass("disable-scroll-safari")
    }),
    function(e, t) {
        "object" == typeof exports && "undefined" != typeof module ? module.exports = t() : "function" == typeof define && define.amd ? define(t) : (e = e || self).Swiper = t()
    }(this, function() {
        "use strict";
        var e = "undefined" == typeof document ? {
                body: {},
                addEventListener: function() {},
                removeEventListener: function() {},
                activeElement: {
                    blur: function() {},
                    nodeName: ""
                },
                querySelector: function() {
                    return null
                },
                querySelectorAll: function() {
                    return []
                },
                getElementById: function() {
                    return null
                },
                createEvent: function() {
                    return {
                        initEvent: function() {}
                    }
                },
                createElement: function() {
                    return {
                        children: [],
                        childNodes: [],
                        style: {},
                        setAttribute: function() {},
                        getElementsByTagName: function() {
                            return []
                        }
                    }
                },
                location: {
                    hash: ""
                }
            } : document,
            t = "undefined" == typeof window ? {
                document: e,
                navigator: {
                    userAgent: ""
                },
                location: {},
                history: {},
                CustomEvent: function() {
                    return this
                },
                addEventListener: function() {},
                removeEventListener: function() {},
                getComputedStyle: function() {
                    return {
                        getPropertyValue: function() {
                            return ""
                        }
                    }
                },
                Image: function() {},
                Date: function() {},
                screen: {},
                setTimeout: function() {},
                clearTimeout: function() {}
            } : window,
            c = function(e) {
                for (var t = 0; t < e.length; t += 1) this[t] = e[t];
                return this.length = e.length, this
            };

        function i(i, s) {
            var a = [],
                l = 0;
            if (i && !s && i instanceof c) return i;
            if (i)
                if ("string" == typeof i) {
                    var n, r, o = i.trim();
                    if (0 <= o.indexOf("<") && 0 <= o.indexOf(">")) {
                        var h = "div";
                        for (0 === o.indexOf("<li") && (h = "ul"), 0 === o.indexOf("<tr") && (h = "tbody"), 0 !== o.indexOf("<td") && 0 !== o.indexOf("<th") || (h = "tr"), 0 === o.indexOf("<tbody") && (h = "table"), 0 === o.indexOf("<option") && (h = "select"), (r = e.createElement(h)).innerHTML = o, l = 0; l < r.childNodes.length; l += 1) a.push(r.childNodes[l])
                    } else
                        for (n = s || "#" !== i[0] || i.match(/[ .<>:~]/) ? (s || e).querySelectorAll(i.trim()) : [e.getElementById(i.trim().split("#")[1])], l = 0; l < n.length; l += 1) n[l] && a.push(n[l])
                } else if (i.nodeType || i === t || i === e) a.push(i);
            else if (0 < i.length && i[0].nodeType)
                for (l = 0; l < i.length; l += 1) a.push(i[l]);
            return new c(a)
        }

        function s(e) {
            for (var t = [], c = 0; c < e.length; c += 1) - 1 === t.indexOf(e[c]) && t.push(e[c]);
            return t
        }
        i.fn = c.prototype, i.Class = c, i.Dom7 = c;
        var a = {
            addClass: function(e) {
                if (void 0 === e) return this;
                for (var t = e.split(" "), c = 0; c < t.length; c += 1)
                    for (var i = 0; i < this.length; i += 1) void 0 !== this[i] && void 0 !== this[i].classList && this[i].classList.add(t[c]);
                return this
            },
            removeClass: function(e) {
                for (var t = e.split(" "), c = 0; c < t.length; c += 1)
                    for (var i = 0; i < this.length; i += 1) void 0 !== this[i] && void 0 !== this[i].classList && this[i].classList.remove(t[c]);
                return this
            },
            hasClass: function(e) {
                return !!this[0] && this[0].classList.contains(e)
            },
            toggleClass: function(e) {
                for (var t = e.split(" "), c = 0; c < t.length; c += 1)
                    for (var i = 0; i < this.length; i += 1) void 0 !== this[i] && void 0 !== this[i].classList && this[i].classList.toggle(t[c]);
                return this
            },
            attr: function(e, t) {
                var c = arguments;
                if (1 === arguments.length && "string" == typeof e) return this[0] ? this[0].getAttribute(e) : void 0;
                for (var i = 0; i < this.length; i += 1)
                    if (2 === c.length) this[i].setAttribute(e, t);
                    else
                        for (var s in e) this[i][s] = e[s], this[i].setAttribute(s, e[s]);
                return this
            },
            removeAttr: function(e) {
                for (var t = 0; t < this.length; t += 1) this[t].removeAttribute(e);
                return this
            },
            data: function(e, t) {
                var c;
                if (void 0 !== t) {
                    for (var i = 0; i < this.length; i += 1)(c = this[i]).dom7ElementDataStorage || (c.dom7ElementDataStorage = {}), c.dom7ElementDataStorage[e] = t;
                    return this
                }
                if (c = this[0]) return c.dom7ElementDataStorage && e in c.dom7ElementDataStorage ? c.dom7ElementDataStorage[e] : c.getAttribute("data-" + e) || void 0
            },
            transform: function(e) {
                for (var t = 0; t < this.length; t += 1) {
                    var c = this[t].style;
                    c.webkitTransform = e, c.transform = e
                }
                return this
            },
            transition: function(e) {
                "string" != typeof e && (e += "ms");
                for (var t = 0; t < this.length; t += 1) {
                    var c = this[t].style;
                    c.webkitTransitionDuration = e, c.transitionDuration = e
                }
                return this
            },
            on: function() {
                for (var e, t = [], c = arguments.length; c--;) t[c] = arguments[c];
                var s = t[0],
                    a = t[1],
                    l = t[2],
                    n = t[3];

                function r(e) {
                    var t = e.target;
                    if (t) {
                        var c = e.target.dom7EventData || [];
                        if (c.indexOf(e) < 0 && c.unshift(e), i(t).is(a)) l.apply(t, c);
                        else
                            for (var s = i(t).parents(), n = 0; n < s.length; n += 1) i(s[n]).is(a) && l.apply(s[n], c)
                    }
                }

                function o(e) {
                    var t = e && e.target && e.target.dom7EventData || [];
                    t.indexOf(e) < 0 && t.unshift(e), l.apply(this, t)
                }
                "function" == typeof t[1] && (s = (e = t)[0], l = e[1], n = e[2], a = void 0), n = n || !1;
                for (var h, d = s.split(" "), v = 0; v < this.length; v += 1) {
                    var m = this[v];
                    if (a)
                        for (h = 0; h < d.length; h += 1) {
                            var u = d[h];
                            m.dom7LiveListeners || (m.dom7LiveListeners = {}), m.dom7LiveListeners[u] || (m.dom7LiveListeners[u] = []), m.dom7LiveListeners[u].push({
                                listener: l,
                                proxyListener: r
                            }), m.addEventListener(u, r, n)
                        } else
                            for (h = 0; h < d.length; h += 1) {
                                var p = d[h];
                                m.dom7Listeners || (m.dom7Listeners = {}), m.dom7Listeners[p] || (m.dom7Listeners[p] = []), m.dom7Listeners[p].push({
                                    listener: l,
                                    proxyListener: o
                                }), m.addEventListener(p, o, n)
                            }
                }
                return this
            },
            off: function() {
                for (var e, t = [], c = arguments.length; c--;) t[c] = arguments[c];
                var i = t[0],
                    s = t[1],
                    a = t[2],
                    l = t[3];
                "function" == typeof t[1] && (i = (e = t)[0], a = e[1], l = e[2], s = void 0), l = l || !1;
                for (var n = i.split(" "), r = 0; r < n.length; r += 1)
                    for (var o = n[r], h = 0; h < this.length; h += 1) {
                        var d = this[h],
                            v = void 0;
                        if (!s && d.dom7Listeners ? v = d.dom7Listeners[o] : s && d.dom7LiveListeners && (v = d.dom7LiveListeners[o]), v && v.length)
                            for (var m = v.length - 1; 0 <= m; m -= 1) {
                                var u = v[m];
                                a && u.listener === a ? (d.removeEventListener(o, u.proxyListener, l), v.splice(m, 1)) : a && u.listener && u.listener.dom7proxy && u.listener.dom7proxy === a ? (d.removeEventListener(o, u.proxyListener, l), v.splice(m, 1)) : a || (d.removeEventListener(o, u.proxyListener, l), v.splice(m, 1))
                            }
                    }
                return this
            },
            trigger: function() {
                for (var c = [], i = arguments.length; i--;) c[i] = arguments[i];
                for (var s = c[0].split(" "), a = c[1], l = 0; l < s.length; l += 1)
                    for (var n = s[l], r = 0; r < this.length; r += 1) {
                        var o = this[r],
                            h = void 0;
                        try {
                            h = new t.CustomEvent(n, {
                                detail: a,
                                bubbles: !0,
                                cancelable: !0
                            })
                        } catch (c) {
                            (h = e.createEvent("Event")).initEvent(n, !0, !0), h.detail = a
                        }
                        o.dom7EventData = c.filter(function(e, t) {
                            return 0 < t
                        }), o.dispatchEvent(h), o.dom7EventData = [], delete o.dom7EventData
                    }
                return this
            },
            transitionEnd: function(e) {
                var t, c = ["webkitTransitionEnd", "transitionend"],
                    i = this;

                function s(a) {
                    if (a.target === this)
                        for (e.call(this, a), t = 0; t < c.length; t += 1) i.off(c[t], s)
                }
                if (e)
                    for (t = 0; t < c.length; t += 1) i.on(c[t], s);
                return this
            },
            outerWidth: function(e) {
                if (0 < this.length) {
                    if (e) {
                        var t = this.styles();
                        return this[0].offsetWidth + parseFloat(t.getPropertyValue("margin-right")) + parseFloat(t.getPropertyValue("margin-left"))
                    }
                    return this[0].offsetWidth
                }
                return null
            },
            outerHeight: function(e) {
                if (0 < this.length) {
                    if (e) {
                        var t = this.styles();
                        return this[0].offsetHeight + parseFloat(t.getPropertyValue("margin-top")) + parseFloat(t.getPropertyValue("margin-bottom"))
                    }
                    return this[0].offsetHeight
                }
                return null
            },
            offset: function() {
                if (0 < this.length) {
                    var c = this[0],
                        i = c.getBoundingClientRect(),
                        s = e.body,
                        a = c.clientTop || s.clientTop || 0,
                        l = c.clientLeft || s.clientLeft || 0,
                        n = c === t ? t.scrollY : c.scrollTop,
                        r = c === t ? t.scrollX : c.scrollLeft;
                    return {
                        top: i.top + n - a,
                        left: i.left + r - l
                    }
                }
                return null
            },
            css: function(e, c) {
                var i;
                if (1 === arguments.length) {
                    if ("string" != typeof e) {
                        for (i = 0; i < this.length; i += 1)
                            for (var s in e) this[i].style[s] = e[s];
                        return this
                    }
                    if (this[0]) return t.getComputedStyle(this[0], null).getPropertyValue(e)
                }
                if (2 !== arguments.length || "string" != typeof e) return this;
                for (i = 0; i < this.length; i += 1) this[i].style[e] = c;
                return this
            },
            each: function(e) {
                if (!e) return this;
                for (var t = 0; t < this.length; t += 1)
                    if (!1 === e.call(this[t], t, this[t])) return this;
                return this
            },
            html: function(e) {
                if (void 0 === e) return this[0] ? this[0].innerHTML : void 0;
                for (var t = 0; t < this.length; t += 1) this[t].innerHTML = e;
                return this
            },
            text: function(e) {
                if (void 0 === e) return this[0] ? this[0].textContent.trim() : null;
                for (var t = 0; t < this.length; t += 1) this[t].textContent = e;
                return this
            },
            is: function(s) {
                var a, l, n = this[0];
                if (!n || void 0 === s) return !1;
                if ("string" == typeof s) {
                    if (n.matches) return n.matches(s);
                    if (n.webkitMatchesSelector) return n.webkitMatchesSelector(s);
                    if (n.msMatchesSelector) return n.msMatchesSelector(s);
                    for (a = i(s), l = 0; l < a.length; l += 1)
                        if (a[l] === n) return !0;
                    return !1
                }
                if (s === e) return n === e;
                if (s === t) return n === t;
                if (s.nodeType || s instanceof c) {
                    for (a = s.nodeType ? [s] : s, l = 0; l < a.length; l += 1)
                        if (a[l] === n) return !0;
                    return !1
                }
                return !1
            },
            index: function() {
                var e, t = this[0];
                if (t) {
                    for (e = 0; null !== (t = t.previousSibling);) 1 === t.nodeType && (e += 1);
                    return e
                }
            },
            eq: function(e) {
                if (void 0 === e) return this;
                var t, i = this.length;
                return new c(i - 1 < e ? [] : e < 0 ? (t = i + e) < 0 ? [] : [this[t]] : [this[e]])
            },
            append: function() {
                for (var t, i = [], s = arguments.length; s--;) i[s] = arguments[s];
                for (var a = 0; a < i.length; a += 1) {
                    t = i[a];
                    for (var l = 0; l < this.length; l += 1)
                        if ("string" == typeof t) {
                            var n = e.createElement("div");
                            for (n.innerHTML = t; n.firstChild;) this[l].appendChild(n.firstChild)
                        } else if (t instanceof c)
                        for (var r = 0; r < t.length; r += 1) this[l].appendChild(t[r]);
                    else this[l].appendChild(t)
                }
                return this
            },
            prepend: function(t) {
                var i, s;
                for (i = 0; i < this.length; i += 1)
                    if ("string" == typeof t) {
                        var a = e.createElement("div");
                        for (a.innerHTML = t, s = a.childNodes.length - 1; 0 <= s; s -= 1) this[i].insertBefore(a.childNodes[s], this[i].childNodes[0])
                    } else if (t instanceof c)
                    for (s = 0; s < t.length; s += 1) this[i].insertBefore(t[s], this[i].childNodes[0]);
                else this[i].insertBefore(t, this[i].childNodes[0]);
                return this
            },
            next: function(e) {
                return 0 < this.length ? e ? this[0].nextElementSibling && i(this[0].nextElementSibling).is(e) ? new c([this[0].nextElementSibling]) : new c([]) : this[0].nextElementSibling ? new c([this[0].nextElementSibling]) : new c([]) : new c([])
            },
            nextAll: function(e) {
                var t = [],
                    s = this[0];
                if (!s) return new c([]);
                for (; s.nextElementSibling;) {
                    var a = s.nextElementSibling;
                    e ? i(a).is(e) && t.push(a) : t.push(a), s = a
                }
                return new c(t)
            },
            prev: function(e) {
                if (0 < this.length) {
                    var t = this[0];
                    return e ? t.previousElementSibling && i(t.previousElementSibling).is(e) ? new c([t.previousElementSibling]) : new c([]) : t.previousElementSibling ? new c([t.previousElementSibling]) : new c([])
                }
                return new c([])
            },
            prevAll: function(e) {
                var t = [],
                    s = this[0];
                if (!s) return new c([]);
                for (; s.previousElementSibling;) {
                    var a = s.previousElementSibling;
                    e ? i(a).is(e) && t.push(a) : t.push(a), s = a
                }
                return new c(t)
            },
            parent: function(e) {
                for (var t = [], c = 0; c < this.length; c += 1) null !== this[c].parentNode && (e ? i(this[c].parentNode).is(e) && t.push(this[c].parentNode) : t.push(this[c].parentNode));
                return i(s(t))
            },
            parents: function(e) {
                for (var t = [], c = 0; c < this.length; c += 1)
                    for (var a = this[c].parentNode; a;) e ? i(a).is(e) && t.push(a) : t.push(a), a = a.parentNode;
                return i(s(t))
            },
            closest: function(e) {
                var t = this;
                return void 0 === e ? new c([]) : (t.is(e) || (t = t.parents(e).eq(0)), t)
            },
            find: function(e) {
                for (var t = [], i = 0; i < this.length; i += 1)
                    for (var s = this[i].querySelectorAll(e), a = 0; a < s.length; a += 1) t.push(s[a]);
                return new c(t)
            },
            children: function(e) {
                for (var t = [], a = 0; a < this.length; a += 1)
                    for (var l = this[a].childNodes, n = 0; n < l.length; n += 1) e ? 1 === l[n].nodeType && i(l[n]).is(e) && t.push(l[n]) : 1 === l[n].nodeType && t.push(l[n]);
                return new c(s(t))
            },
            remove: function() {
                for (var e = 0; e < this.length; e += 1) this[e].parentNode && this[e].parentNode.removeChild(this[e]);
                return this
            },
            add: function() {
                for (var e = [], t = arguments.length; t--;) e[t] = arguments[t];
                var c, s;
                for (c = 0; c < e.length; c += 1) {
                    var a = i(e[c]);
                    for (s = 0; s < a.length; s += 1) this[this.length] = a[s], this.length += 1
                }
                return this
            },
            styles: function() {
                return this[0] ? t.getComputedStyle(this[0], null) : {}
            }
        };

        function l(e) {
            void 0 === e && (e = {});
            var t = this;
            t.params = e, t.eventsListeners = {}, t.params && t.params.on && Object.keys(t.params.on).forEach(function(e) {
                t.on(e, t.params.on[e])
            })
        }
        Object.keys(a).forEach(function(e) {
            i.fn[e] = i.fn[e] || a[e]
        });
        var n, r, o, h, d = {
                deleteProps: function(e) {
                    var t = e;
                    Object.keys(t).forEach(function(e) {
                        try {
                            t[e] = null
                        } catch (e) {}
                        try {
                            delete t[e]
                        } catch (e) {}
                    })
                },
                nextTick: function(e, t) {
                    return void 0 === t && (t = 0), setTimeout(e, t)
                },
                now: function() {
                    return Date.now()
                },
                getTranslate: function(e, c) {
                    var i, s, a;
                    void 0 === c && (c = "x");
                    var l = t.getComputedStyle(e, null);
                    return t.WebKitCSSMatrix ? (6 < (s = l.transform || l.webkitTransform).split(",").length && (s = s.split(", ").map(function(e) {
                        return e.replace(",", ".")
                    }).join(", ")), a = new t.WebKitCSSMatrix("none" === s ? "" : s)) : i = (a = l.MozTransform || l.OTransform || l.MsTransform || l.msTransform || l.transform || l.getPropertyValue("transform").replace("translate(", "matrix(1, 0, 0, 1,")).toString().split(","), "x" === c && (s = t.WebKitCSSMatrix ? a.m41 : 16 === i.length ? parseFloat(i[12]) : parseFloat(i[4])), "y" === c && (s = t.WebKitCSSMatrix ? a.m42 : 16 === i.length ? parseFloat(i[13]) : parseFloat(i[5])), s || 0
                },
                parseUrlQuery: function(e) {
                    var c, i, s, a, l = {},
                        n = e || t.location.href;
                    if ("string" == typeof n && n.length)
                        for (a = (i = (n = -1 < n.indexOf("?") ? n.replace(/\S*\?/, "") : "").split("&").filter(function(e) {
                                return "" !== e
                            })).length, c = 0; c < a; c += 1) s = i[c].replace(/#\S+/g, "").split("="), l[decodeURIComponent(s[0])] = void 0 === s[1] ? void 0 : decodeURIComponent(s[1]) || "";
                    return l
                },
                isObject: function(e) {
                    return "object" == typeof e && null !== e && e.constructor && e.constructor === Object
                },
                extend: function() {
                    for (var e = [], t = arguments.length; t--;) e[t] = arguments[t];
                    for (var c = Object(e[0]), i = 1; i < e.length; i += 1) {
                        var s = e[i];
                        if (null != s)
                            for (var a = Object.keys(Object(s)), l = 0, n = a.length; l < n; l += 1) {
                                var r = a[l],
                                    o = Object.getOwnPropertyDescriptor(s, r);
                                void 0 !== o && o.enumerable && (d.isObject(c[r]) && d.isObject(s[r]) ? d.extend(c[r], s[r]) : !d.isObject(c[r]) && d.isObject(s[r]) ? (c[r] = {}, d.extend(c[r], s[r])) : c[r] = s[r])
                            }
                    }
                    return c
                }
            },
            v = (o = e.createElement("div"), {
                touch: t.Modernizr && !0 === t.Modernizr.touch || !!(0 < t.navigator.maxTouchPoints || "ontouchstart" in t || t.DocumentTouch && e instanceof t.DocumentTouch),
                pointerEvents: !!(t.navigator.pointerEnabled || t.PointerEvent || "maxTouchPoints" in t.navigator && 0 < t.navigator.maxTouchPoints),
                prefixedPointerEvents: !!t.navigator.msPointerEnabled,
                transition: (r = o.style, "transition" in r || "webkitTransition" in r || "MozTransition" in r),
                transforms3d: t.Modernizr && !0 === t.Modernizr.csstransforms3d || (n = o.style, "webkitPerspective" in n || "MozPerspective" in n || "OPerspective" in n || "MsPerspective" in n || "perspective" in n),
                flexbox: function() {
                    for (var e = o.style, t = "alignItems webkitAlignItems webkitBoxAlign msFlexAlign mozBoxAlign webkitFlexDirection msFlexDirection mozBoxDirection mozBoxOrient webkitBoxDirection webkitBoxOrient".split(" "), c = 0; c < t.length; c += 1)
                        if (t[c] in e) return !0;
                    return !1
                }(),
                observer: "MutationObserver" in t || "WebkitMutationObserver" in t,
                passiveListener: function() {
                    var e = !1;
                    try {
                        var c = Object.defineProperty({}, "passive", {
                            get: function() {
                                e = !0
                            }
                        });
                        t.addEventListener("testPassiveListener", null, c)
                    } catch (e) {}
                    return e
                }(),
                gestures: "ongesturestart" in t
            }),
            m = {
                isIE: !!t.navigator.userAgent.match(/Trident/g) || !!t.navigator.userAgent.match(/MSIE/g),
                isEdge: !!t.navigator.userAgent.match(/Edge/g),
                isSafari: (h = t.navigator.userAgent.toLowerCase(), 0 <= h.indexOf("safari") && h.indexOf("chrome") < 0 && h.indexOf("android") < 0),
                isUiWebView: /(iPhone|iPod|iPad).*AppleWebKit(?!.*Safari)/i.test(t.navigator.userAgent)
            },
            u = {
                components: {
                    configurable: !0
                }
            };
        l.prototype.on = function(e, t, c) {
            var i = this;
            if ("function" != typeof t) return i;
            var s = c ? "unshift" : "push";
            return e.split(" ").forEach(function(e) {
                i.eventsListeners[e] || (i.eventsListeners[e] = []), i.eventsListeners[e][s](t)
            }), i
        }, l.prototype.once = function(e, t, c) {
            var i = this;
            if ("function" != typeof t) return i;

            function s() {
                for (var c = [], a = arguments.length; a--;) c[a] = arguments[a];
                t.apply(i, c), i.off(e, s), s.f7proxy && delete s.f7proxy
            }
            return s.f7proxy = t, i.on(e, s, c)
        }, l.prototype.off = function(e, t) {
            var c = this;
            return c.eventsListeners && e.split(" ").forEach(function(e) {
                void 0 === t ? c.eventsListeners[e] = [] : c.eventsListeners[e] && c.eventsListeners[e].length && c.eventsListeners[e].forEach(function(i, s) {
                    (i === t || i.f7proxy && i.f7proxy === t) && c.eventsListeners[e].splice(s, 1)
                })
            }), c
        }, l.prototype.emit = function() {
            for (var e = [], t = arguments.length; t--;) e[t] = arguments[t];
            var c, i, s, a = this;
            return a.eventsListeners && (s = "string" == typeof e[0] || Array.isArray(e[0]) ? (c = e[0], i = e.slice(1, e.length), a) : (c = e[0].events, i = e[0].data, e[0].context || a), (Array.isArray(c) ? c : c.split(" ")).forEach(function(e) {
                if (a.eventsListeners && a.eventsListeners[e]) {
                    var t = [];
                    a.eventsListeners[e].forEach(function(e) {
                        t.push(e)
                    }), t.forEach(function(e) {
                        e.apply(s, i)
                    })
                }
            })), a
        }, l.prototype.useModulesParams = function(e) {
            var t = this;
            t.modules && Object.keys(t.modules).forEach(function(c) {
                var i = t.modules[c];
                i.params && d.extend(e, i.params)
            })
        }, l.prototype.useModules = function(e) {
            void 0 === e && (e = {});
            var t = this;
            t.modules && Object.keys(t.modules).forEach(function(c) {
                var i = t.modules[c],
                    s = e[c] || {};
                i.instance && Object.keys(i.instance).forEach(function(e) {
                    var c = i.instance[e];
                    t[e] = "function" == typeof c ? c.bind(t) : c
                }), i.on && t.on && Object.keys(i.on).forEach(function(e) {
                    t.on(e, i.on[e])
                }), i.create && i.create.bind(t)(s)
            })
        }, u.components.set = function(e) {
            this.use && this.use(e)
        }, l.installModule = function(e) {
            for (var t = [], c = arguments.length - 1; 0 < c--;) t[c] = arguments[c + 1];
            var i = this;
            i.prototype.modules || (i.prototype.modules = {});
            var s = e.name || Object.keys(i.prototype.modules).length + "_" + d.now();
            return (i.prototype.modules[s] = e).proto && Object.keys(e.proto).forEach(function(t) {
                i.prototype[t] = e.proto[t]
            }), e.static && Object.keys(e.static).forEach(function(t) {
                i[t] = e.static[t]
            }), e.install && e.install.apply(i, t), i
        }, l.use = function(e) {
            for (var t = [], c = arguments.length - 1; 0 < c--;) t[c] = arguments[c + 1];
            var i = this;
            return Array.isArray(e) ? (e.forEach(function(e) {
                return i.installModule(e)
            }), i) : i.installModule.apply(i, [e].concat(t))
        }, Object.defineProperties(l, u);
        var p = {
                updateSize: function() {
                    var e, t, c = this,
                        i = c.$el;
                    e = void 0 !== c.params.width ? c.params.width : i[0].clientWidth, t = void 0 !== c.params.height ? c.params.height : i[0].clientHeight, 0 === e && c.isHorizontal() || 0 === t && c.isVertical() || (e = e - parseInt(i.css("padding-left"), 10) - parseInt(i.css("padding-right"), 10), t = t - parseInt(i.css("padding-top"), 10) - parseInt(i.css("padding-bottom"), 10), d.extend(c, {
                        width: e,
                        height: t,
                        size: c.isHorizontal() ? e : t
                    }))
                },
                updateSlides: function() {
                    var e = this,
                        c = e.params,
                        i = e.$wrapperEl,
                        s = e.size,
                        a = e.rtlTranslate,
                        l = e.wrongRTL,
                        n = e.virtual && c.virtual.enabled,
                        r = n ? e.virtual.slides.length : e.slides.length,
                        o = i.children("." + e.params.slideClass),
                        h = n ? e.virtual.slides.length : o.length,
                        u = [],
                        p = [],
                        f = [],
                        g = c.slidesOffsetBefore;
                    "function" == typeof g && (g = c.slidesOffsetBefore.call(e));
                    var z = c.slidesOffsetAfter;
                    "function" == typeof z && (z = c.slidesOffsetAfter.call(e));
                    var C = e.snapGrid.length,
                        b = e.snapGrid.length,
                        M = c.spaceBetween,
                        y = -g,
                        w = 0,
                        H = 0;
                    if (void 0 !== s) {
                        var V, L;
                        "string" == typeof M && 0 <= M.indexOf("%") && (M = parseFloat(M.replace("%", "")) / 100 * s), e.virtualSize = -M, a ? o.css({
                            marginLeft: "",
                            marginTop: ""
                        }) : o.css({
                            marginRight: "",
                            marginBottom: ""
                        }), 1 < c.slidesPerColumn && (V = Math.floor(h / c.slidesPerColumn) === h / e.params.slidesPerColumn ? h : Math.ceil(h / c.slidesPerColumn) * c.slidesPerColumn, "auto" !== c.slidesPerView && "row" === c.slidesPerColumnFill && (V = Math.max(V, c.slidesPerView * c.slidesPerColumn)));
                        for (var x, S = c.slidesPerColumn, T = V / S, k = Math.floor(h / c.slidesPerColumn), E = 0; E < h; E += 1) {
                            L = 0;
                            var $ = o.eq(E);
                            if (1 < c.slidesPerColumn) {
                                var I = void 0,
                                    P = void 0,
                                    A = void 0;
                                if ("column" === c.slidesPerColumnFill || "row" === c.slidesPerColumnFill && 1 < c.slidesPerGroup) {
                                    if ("column" === c.slidesPerColumnFill) A = E - (P = Math.floor(E / S)) * S, (k < P || P === k && A === S - 1) && S <= (A += 1) && (A = 0, P += 1);
                                    else {
                                        var O = Math.floor(E / c.slidesPerGroup);
                                        P = E - (A = Math.floor(E / c.slidesPerView) - O * c.slidesPerColumn) * c.slidesPerView - O * c.slidesPerView
                                    }
                                    I = P + A * V / S, $.css({
                                        "-webkit-box-ordinal-group": I,
                                        "-moz-box-ordinal-group": I,
                                        "-ms-flex-order": I,
                                        "-webkit-order": I,
                                        order: I
                                    })
                                } else P = E - (A = Math.floor(E / T)) * T;
                                $.css("margin-" + (e.isHorizontal() ? "top" : "left"), 0 !== A && c.spaceBetween && c.spaceBetween + "px").attr("data-swiper-column", P).attr("data-swiper-row", A)
                            }
                            if ("none" !== $.css("display")) {
                                if ("auto" === c.slidesPerView) {
                                    var D = t.getComputedStyle($[0], null),
                                        B = $[0].style.transform,
                                        N = $[0].style.webkitTransform;
                                    if (B && ($[0].style.transform = "none"), N && ($[0].style.webkitTransform = "none"), c.roundLengths) L = e.isHorizontal() ? $.outerWidth(!0) : $.outerHeight(!0);
                                    else if (e.isHorizontal()) {
                                        var _ = parseFloat(D.getPropertyValue("width")),
                                            G = parseFloat(D.getPropertyValue("padding-left")),
                                            F = parseFloat(D.getPropertyValue("padding-right")),
                                            j = parseFloat(D.getPropertyValue("margin-left")),
                                            X = parseFloat(D.getPropertyValue("margin-right")),
                                            Y = D.getPropertyValue("box-sizing");
                                        L = Y && "border-box" === Y && !m.isIE ? _ + j + X : _ + G + F + j + X
                                    } else {
                                        var q = parseFloat(D.getPropertyValue("height")),
                                            R = parseFloat(D.getPropertyValue("padding-top")),
                                            W = parseFloat(D.getPropertyValue("padding-bottom")),
                                            U = parseFloat(D.getPropertyValue("margin-top")),
                                            K = parseFloat(D.getPropertyValue("margin-bottom")),
                                            Z = D.getPropertyValue("box-sizing");
                                        L = Z && "border-box" === Z && !m.isIE ? q + U + K : q + R + W + U + K
                                    }
                                    B && ($[0].style.transform = B), N && ($[0].style.webkitTransform = N), c.roundLengths && (L = Math.floor(L))
                                } else L = (s - (c.slidesPerView - 1) * M) / c.slidesPerView, c.roundLengths && (L = Math.floor(L)), o[E] && (e.isHorizontal() ? o[E].style.width = L + "px" : o[E].style.height = L + "px");
                                o[E] && (o[E].swiperSlideSize = L), f.push(L), c.centeredSlides ? (y = y + L / 2 + w / 2 + M, 0 === w && 0 !== E && (y = y - s / 2 - M), 0 === E && (y = y - s / 2 - M), Math.abs(y) < .001 && (y = 0), c.roundLengths && (y = Math.floor(y)), H % c.slidesPerGroup == 0 && u.push(y), p.push(y)) : (c.roundLengths && (y = Math.floor(y)), H % c.slidesPerGroup == 0 && u.push(y), p.push(y), y = y + L + M), e.virtualSize += L + M, w = L, H += 1
                            }
                        }
                        if (e.virtualSize = Math.max(e.virtualSize, s) + z, a && l && ("slide" === c.effect || "coverflow" === c.effect) && i.css({
                                width: e.virtualSize + c.spaceBetween + "px"
                            }), v.flexbox && !c.setWrapperSize || (e.isHorizontal() ? i.css({
                                width: e.virtualSize + c.spaceBetween + "px"
                            }) : i.css({
                                height: e.virtualSize + c.spaceBetween + "px"
                            })), 1 < c.slidesPerColumn && (e.virtualSize = (L + c.spaceBetween) * V, e.virtualSize = Math.ceil(e.virtualSize / c.slidesPerColumn) - c.spaceBetween, e.isHorizontal() ? i.css({
                                width: e.virtualSize + c.spaceBetween + "px"
                            }) : i.css({
                                height: e.virtualSize + c.spaceBetween + "px"
                            }), c.centeredSlides)) {
                            x = [];
                            for (var Q = 0; Q < u.length; Q += 1) {
                                var J = u[Q];
                                c.roundLengths && (J = Math.floor(J)), u[Q] < e.virtualSize + u[0] && x.push(J)
                            }
                            u = x
                        }
                        if (!c.centeredSlides) {
                            x = [];
                            for (var ee = 0; ee < u.length; ee += 1) {
                                var te = u[ee];
                                c.roundLengths && (te = Math.floor(te)), u[ee] <= e.virtualSize - s && x.push(te)
                            }
                            u = x, 1 < Math.floor(e.virtualSize - s) - Math.floor(u[u.length - 1]) && u.push(e.virtualSize - s)
                        }
                        if (0 === u.length && (u = [0]), 0 !== c.spaceBetween && (e.isHorizontal() ? a ? o.css({
                                marginLeft: M + "px"
                            }) : o.css({
                                marginRight: M + "px"
                            }) : o.css({
                                marginBottom: M + "px"
                            })), c.centerInsufficientSlides) {
                            var ce = 0;
                            if (f.forEach(function(e) {
                                    ce += e + (c.spaceBetween ? c.spaceBetween : 0)
                                }), (ce -= c.spaceBetween) < s) {
                                var ie = (s - ce) / 2;
                                u.forEach(function(e, t) {
                                    u[t] = e - ie
                                }), p.forEach(function(e, t) {
                                    p[t] = e + ie
                                })
                            }
                        }
                        d.extend(e, {
                            slides: o,
                            snapGrid: u,
                            slidesGrid: p,
                            slidesSizesGrid: f
                        }), h !== r && e.emit("slidesLengthChange"), u.length !== C && (e.params.watchOverflow && e.checkOverflow(), e.emit("snapGridLengthChange")), p.length !== b && e.emit("slidesGridLengthChange"), (c.watchSlidesProgress || c.watchSlidesVisibility) && e.updateSlidesOffset()
                    }
                },
                updateAutoHeight: function(e) {
                    var t, c = this,
                        i = [],
                        s = 0;
                    if ("number" == typeof e ? c.setTransition(e) : !0 === e && c.setTransition(c.params.speed), "auto" !== c.params.slidesPerView && 1 < c.params.slidesPerView)
                        for (t = 0; t < Math.ceil(c.params.slidesPerView); t += 1) {
                            var a = c.activeIndex + t;
                            if (a > c.slides.length) break;
                            i.push(c.slides.eq(a)[0])
                        } else i.push(c.slides.eq(c.activeIndex)[0]);
                    for (t = 0; t < i.length; t += 1)
                        if (void 0 !== i[t]) {
                            var l = i[t].offsetHeight;
                            s = s < l ? l : s
                        } s && c.$wrapperEl.css("height", s + "px")
                },
                updateSlidesOffset: function() {
                    for (var e = this.slides, t = 0; t < e.length; t += 1) e[t].swiperSlideOffset = this.isHorizontal() ? e[t].offsetLeft : e[t].offsetTop
                },
                updateSlidesProgress: function(e) {
                    void 0 === e && (e = this && this.translate || 0);
                    var t = this,
                        c = t.params,
                        s = t.slides,
                        a = t.rtlTranslate;
                    if (0 !== s.length) {
                        void 0 === s[0].swiperSlideOffset && t.updateSlidesOffset();
                        var l = -e;
                        a && (l = e), s.removeClass(c.slideVisibleClass), t.visibleSlidesIndexes = [], t.visibleSlides = [];
                        for (var n = 0; n < s.length; n += 1) {
                            var r = s[n],
                                o = (l + (c.centeredSlides ? t.minTranslate() : 0) - r.swiperSlideOffset) / (r.swiperSlideSize + c.spaceBetween);
                            if (c.watchSlidesVisibility) {
                                var h = -(l - r.swiperSlideOffset),
                                    d = h + t.slidesSizesGrid[n];
                                (0 <= h && h < t.size - 1 || 1 < d && d <= t.size || h <= 0 && d >= t.size) && (t.visibleSlides.push(r), t.visibleSlidesIndexes.push(n), s.eq(n).addClass(c.slideVisibleClass))
                            }
                            r.progress = a ? -o : o
                        }
                        t.visibleSlides = i(t.visibleSlides)
                    }
                },
                updateProgress: function(e) {
                    void 0 === e && (e = this && this.translate || 0);
                    var t = this,
                        c = t.params,
                        i = t.maxTranslate() - t.minTranslate(),
                        s = t.progress,
                        a = t.isBeginning,
                        l = t.isEnd,
                        n = a,
                        r = l;
                    l = 0 == i ? a = !(s = 0) : (a = (s = (e - t.minTranslate()) / i) <= 0, 1 <= s), d.extend(t, {
                        progress: s,
                        isBeginning: a,
                        isEnd: l
                    }), (c.watchSlidesProgress || c.watchSlidesVisibility) && t.updateSlidesProgress(e), a && !n && t.emit("reachBeginning toEdge"), l && !r && t.emit("reachEnd toEdge"), (n && !a || r && !l) && t.emit("fromEdge"), t.emit("progress", s)
                },
                updateSlidesClasses: function() {
                    var e, t = this,
                        c = t.slides,
                        i = t.params,
                        s = t.$wrapperEl,
                        a = t.activeIndex,
                        l = t.realIndex,
                        n = t.virtual && i.virtual.enabled;
                    c.removeClass(i.slideActiveClass + " " + i.slideNextClass + " " + i.slidePrevClass + " " + i.slideDuplicateActiveClass + " " + i.slideDuplicateNextClass + " " + i.slideDuplicatePrevClass), (e = n ? t.$wrapperEl.find("." + i.slideClass + '[data-swiper-slide-index="' + a + '"]') : c.eq(a)).addClass(i.slideActiveClass), i.loop && (e.hasClass(i.slideDuplicateClass) ? s.children("." + i.slideClass + ":not(." + i.slideDuplicateClass + ')[data-swiper-slide-index="' + l + '"]').addClass(i.slideDuplicateActiveClass) : s.children("." + i.slideClass + "." + i.slideDuplicateClass + '[data-swiper-slide-index="' + l + '"]').addClass(i.slideDuplicateActiveClass));
                    var r = e.nextAll("." + i.slideClass).eq(0).addClass(i.slideNextClass);
                    i.loop && 0 === r.length && (r = c.eq(0)).addClass(i.slideNextClass);
                    var o = e.prevAll("." + i.slideClass).eq(0).addClass(i.slidePrevClass);
                    i.loop && 0 === o.length && (o = c.eq(-1)).addClass(i.slidePrevClass), i.loop && (r.hasClass(i.slideDuplicateClass) ? s.children("." + i.slideClass + ":not(." + i.slideDuplicateClass + ')[data-swiper-slide-index="' + r.attr("data-swiper-slide-index") + '"]').addClass(i.slideDuplicateNextClass) : s.children("." + i.slideClass + "." + i.slideDuplicateClass + '[data-swiper-slide-index="' + r.attr("data-swiper-slide-index") + '"]').addClass(i.slideDuplicateNextClass), o.hasClass(i.slideDuplicateClass) ? s.children("." + i.slideClass + ":not(." + i.slideDuplicateClass + ')[data-swiper-slide-index="' + o.attr("data-swiper-slide-index") + '"]').addClass(i.slideDuplicatePrevClass) : s.children("." + i.slideClass + "." + i.slideDuplicateClass + '[data-swiper-slide-index="' + o.attr("data-swiper-slide-index") + '"]').addClass(i.slideDuplicatePrevClass))
                },
                updateActiveIndex: function(e) {
                    var t, c = this,
                        i = c.rtlTranslate ? c.translate : -c.translate,
                        s = c.slidesGrid,
                        a = c.snapGrid,
                        l = c.params,
                        n = c.activeIndex,
                        r = c.realIndex,
                        o = c.snapIndex,
                        h = e;
                    if (void 0 === h) {
                        for (var v = 0; v < s.length; v += 1) void 0 !== s[v + 1] ? i >= s[v] && i < s[v + 1] - (s[v + 1] - s[v]) / 2 ? h = v : i >= s[v] && i < s[v + 1] && (h = v + 1) : i >= s[v] && (h = v);
                        l.normalizeSlideIndex && (h < 0 || void 0 === h) && (h = 0)
                    }
                    if ((t = 0 <= a.indexOf(i) ? a.indexOf(i) : Math.floor(h / l.slidesPerGroup)) >= a.length && (t = a.length - 1), h !== n) {
                        var m = parseInt(c.slides.eq(h).attr("data-swiper-slide-index") || h, 10);
                        d.extend(c, {
                            snapIndex: t,
                            realIndex: m,
                            previousIndex: n,
                            activeIndex: h
                        }), c.emit("activeIndexChange"), c.emit("snapIndexChange"), r !== m && c.emit("realIndexChange"), (c.initialized || c.runCallbacksOnInit) && c.emit("slideChange")
                    } else t !== o && (c.snapIndex = t, c.emit("snapIndexChange"))
                },
                updateClickedSlide: function(e) {
                    var t = this,
                        c = t.params,
                        s = i(e.target).closest("." + c.slideClass)[0],
                        a = !1;
                    if (s)
                        for (var l = 0; l < t.slides.length; l += 1) t.slides[l] === s && (a = !0);
                    if (!s || !a) return t.clickedSlide = void 0, void(t.clickedIndex = void 0);
                    t.clickedSlide = s, t.virtual && t.params.virtual.enabled ? t.clickedIndex = parseInt(i(s).attr("data-swiper-slide-index"), 10) : t.clickedIndex = i(s).index(), c.slideToClickedSlide && void 0 !== t.clickedIndex && t.clickedIndex !== t.activeIndex && t.slideToClickedSlide()
                }
            },
            f = {
                getTranslate: function(e) {
                    void 0 === e && (e = this.isHorizontal() ? "x" : "y");
                    var t = this.params,
                        c = this.rtlTranslate,
                        i = this.translate,
                        s = this.$wrapperEl;
                    if (t.virtualTranslate) return c ? -i : i;
                    var a = d.getTranslate(s[0], e);
                    return c && (a = -a), a || 0
                },
                setTranslate: function(e, t) {
                    var c = this,
                        i = c.rtlTranslate,
                        s = c.params,
                        a = c.$wrapperEl,
                        l = c.progress,
                        n = 0,
                        r = 0;
                    c.isHorizontal() ? n = i ? -e : e : r = e, s.roundLengths && (n = Math.floor(n), r = Math.floor(r)), s.virtualTranslate || (v.transforms3d ? a.transform("translate3d(" + n + "px, " + r + "px, 0px)") : a.transform("translate(" + n + "px, " + r + "px)")), c.previousTranslate = c.translate, c.translate = c.isHorizontal() ? n : r;
                    var o = c.maxTranslate() - c.minTranslate();
                    (0 == o ? 0 : (e - c.minTranslate()) / o) !== l && c.updateProgress(e), c.emit("setTranslate", c.translate, t)
                },
                minTranslate: function() {
                    return -this.snapGrid[0]
                },
                maxTranslate: function() {
                    return -this.snapGrid[this.snapGrid.length - 1]
                }
            },
            g = {
                slideTo: function(e, t, c, i) {
                    void 0 === e && (e = 0), void 0 === t && (t = this.params.speed), void 0 === c && (c = !0);
                    var s = this,
                        a = e;
                    a < 0 && (a = 0);
                    var l = s.params,
                        n = s.snapGrid,
                        r = s.slidesGrid,
                        o = s.previousIndex,
                        h = s.activeIndex,
                        d = s.rtlTranslate;
                    if (s.animating && l.preventInteractionOnTransition) return !1;
                    var m = Math.floor(a / l.slidesPerGroup);
                    m >= n.length && (m = n.length - 1), (h || l.initialSlide || 0) === (o || 0) && c && s.emit("beforeSlideChangeStart");
                    var u, p = -n[m];
                    if (s.updateProgress(p), l.normalizeSlideIndex)
                        for (var f = 0; f < r.length; f += 1) - Math.floor(100 * p) >= Math.floor(100 * r[f]) && (a = f);
                    if (s.initialized && a !== h) {
                        if (!s.allowSlideNext && p < s.translate && p < s.minTranslate()) return !1;
                        if (!s.allowSlidePrev && p > s.translate && p > s.maxTranslate() && (h || 0) !== a) return !1
                    }
                    return u = h < a ? "next" : a < h ? "prev" : "reset", d && -p === s.translate || !d && p === s.translate ? (s.updateActiveIndex(a), l.autoHeight && s.updateAutoHeight(), s.updateSlidesClasses(), "slide" !== l.effect && s.setTranslate(p), "reset" !== u && (s.transitionStart(c, u), s.transitionEnd(c, u)), !1) : (0 !== t && v.transition ? (s.setTransition(t), s.setTranslate(p), s.updateActiveIndex(a), s.updateSlidesClasses(), s.emit("beforeTransitionStart", t, i), s.transitionStart(c, u), s.animating || (s.animating = !0, s.onSlideToWrapperTransitionEnd || (s.onSlideToWrapperTransitionEnd = function(e) {
                        s && !s.destroyed && e.target === this && (s.$wrapperEl[0].removeEventListener("transitionend", s.onSlideToWrapperTransitionEnd), s.$wrapperEl[0].removeEventListener("webkitTransitionEnd", s.onSlideToWrapperTransitionEnd), s.onSlideToWrapperTransitionEnd = null, delete s.onSlideToWrapperTransitionEnd, s.transitionEnd(c, u))
                    }), s.$wrapperEl[0].addEventListener("transitionend", s.onSlideToWrapperTransitionEnd), s.$wrapperEl[0].addEventListener("webkitTransitionEnd", s.onSlideToWrapperTransitionEnd))) : (s.setTransition(0), s.setTranslate(p), s.updateActiveIndex(a), s.updateSlidesClasses(), s.emit("beforeTransitionStart", t, i), s.transitionStart(c, u), s.transitionEnd(c, u)), !0)
                },
                slideToLoop: function(e, t, c, i) {
                    void 0 === e && (e = 0), void 0 === t && (t = this.params.speed), void 0 === c && (c = !0);
                    var s = e;
                    return this.params.loop && (s += this.loopedSlides), this.slideTo(s, t, c, i)
                },
                slideNext: function(e, t, c) {
                    void 0 === e && (e = this.params.speed), void 0 === t && (t = !0);
                    var i = this,
                        s = i.params,
                        a = i.animating;
                    return s.loop ? !a && (i.loopFix(), i._clientLeft = i.$wrapperEl[0].clientLeft, i.slideTo(i.activeIndex + s.slidesPerGroup, e, t, c)) : i.slideTo(i.activeIndex + s.slidesPerGroup, e, t, c)
                },
                slidePrev: function(e, t, c) {
                    void 0 === e && (e = this.params.speed), void 0 === t && (t = !0);
                    var i = this,
                        s = i.params,
                        a = i.animating,
                        l = i.snapGrid,
                        n = i.slidesGrid,
                        r = i.rtlTranslate;
                    if (s.loop) {
                        if (a) return !1;
                        i.loopFix(), i._clientLeft = i.$wrapperEl[0].clientLeft
                    }

                    function o(e) {
                        return e < 0 ? -Math.floor(Math.abs(e)) : Math.floor(e)
                    }
                    var h, d = o(r ? i.translate : -i.translate),
                        v = l.map(function(e) {
                            return o(e)
                        }),
                        m = (n.map(function(e) {
                            return o(e)
                        }), l[v.indexOf(d)], l[v.indexOf(d) - 1]);
                    return void 0 !== m && (h = n.indexOf(m)) < 0 && (h = i.activeIndex - 1), i.slideTo(h, e, t, c)
                },
                slideReset: function(e, t, c) {
                    return void 0 === e && (e = this.params.speed), void 0 === t && (t = !0), this.slideTo(this.activeIndex, e, t, c)
                },
                slideToClosest: function(e, t, c) {
                    void 0 === e && (e = this.params.speed), void 0 === t && (t = !0);
                    var i = this,
                        s = i.activeIndex,
                        a = Math.floor(s / i.params.slidesPerGroup);
                    if (a < i.snapGrid.length - 1) {
                        var l = i.rtlTranslate ? i.translate : -i.translate,
                            n = i.snapGrid[a];
                        (i.snapGrid[a + 1] - n) / 2 < l - n && (s = i.params.slidesPerGroup)
                    }
                    return i.slideTo(s, e, t, c)
                },
                slideToClickedSlide: function() {
                    var e, t = this,
                        c = t.params,
                        s = t.$wrapperEl,
                        a = "auto" === c.slidesPerView ? t.slidesPerViewDynamic() : c.slidesPerView,
                        l = t.clickedIndex;
                    if (c.loop) {
                        if (t.animating) return;
                        e = parseInt(i(t.clickedSlide).attr("data-swiper-slide-index"), 10), c.centeredSlides ? l < t.loopedSlides - a / 2 || l > t.slides.length - t.loopedSlides + a / 2 ? (t.loopFix(), l = s.children("." + c.slideClass + '[data-swiper-slide-index="' + e + '"]:not(.' + c.slideDuplicateClass + ")").eq(0).index(), d.nextTick(function() {
                            t.slideTo(l)
                        })) : t.slideTo(l) : l > t.slides.length - a ? (t.loopFix(), l = s.children("." + c.slideClass + '[data-swiper-slide-index="' + e + '"]:not(.' + c.slideDuplicateClass + ")").eq(0).index(), d.nextTick(function() {
                            t.slideTo(l)
                        })) : t.slideTo(l)
                    } else t.slideTo(l)
                }
            },
            z = {
                loopCreate: function() {
                    var t = this,
                        c = t.params,
                        s = t.$wrapperEl;
                    s.children("." + c.slideClass + "." + c.slideDuplicateClass).remove();
                    var a = s.children("." + c.slideClass);
                    if (c.loopFillGroupWithBlank) {
                        var l = c.slidesPerGroup - a.length % c.slidesPerGroup;
                        if (l !== c.slidesPerGroup) {
                            for (var n = 0; n < l; n += 1) {
                                var r = i(e.createElement("div")).addClass(c.slideClass + " " + c.slideBlankClass);
                                s.append(r)
                            }
                            a = s.children("." + c.slideClass)
                        }
                    }
                    "auto" !== c.slidesPerView || c.loopedSlides || (c.loopedSlides = a.length), t.loopedSlides = parseInt(c.loopedSlides || c.slidesPerView, 10), t.loopedSlides += c.loopAdditionalSlides, t.loopedSlides > a.length && (t.loopedSlides = a.length);
                    var o = [],
                        h = [];
                    a.each(function(e, c) {
                        var s = i(c);
                        e < t.loopedSlides && h.push(c), e < a.length && e >= a.length - t.loopedSlides && o.push(c), s.attr("data-swiper-slide-index", e)
                    });
                    for (var d = 0; d < h.length; d += 1) s.append(i(h[d].cloneNode(!0)).addClass(c.slideDuplicateClass));
                    for (var v = o.length - 1; 0 <= v; v -= 1) s.prepend(i(o[v].cloneNode(!0)).addClass(c.slideDuplicateClass))
                },
                loopFix: function() {
                    var e, t = this,
                        c = t.params,
                        i = t.activeIndex,
                        s = t.slides,
                        a = t.loopedSlides,
                        l = t.allowSlidePrev,
                        n = t.allowSlideNext,
                        r = t.snapGrid,
                        o = t.rtlTranslate;
                    t.allowSlidePrev = !0, t.allowSlideNext = !0;
                    var h = -r[i] - t.getTranslate();
                    i < a ? (e = s.length - 3 * a + i, e += a, t.slideTo(e, 0, !1, !0) && 0 != h && t.setTranslate((o ? -t.translate : t.translate) - h)) : ("auto" === c.slidesPerView && 2 * a <= i || i >= s.length - a) && (e = -s.length + i + a, e += a, t.slideTo(e, 0, !1, !0) && 0 != h && t.setTranslate((o ? -t.translate : t.translate) - h)), t.allowSlidePrev = l, t.allowSlideNext = n
                },
                loopDestroy: function() {
                    var e = this.$wrapperEl,
                        t = this.params,
                        c = this.slides;
                    e.children("." + t.slideClass + "." + t.slideDuplicateClass + ",." + t.slideClass + "." + t.slideBlankClass).remove(), c.removeAttr("data-swiper-slide-index")
                }
            },
            C = {
                setGrabCursor: function(e) {
                    if (!(v.touch || !this.params.simulateTouch || this.params.watchOverflow && this.isLocked)) {
                        var t = this.el;
                        t.style.cursor = "move", t.style.cursor = e ? "-webkit-grabbing" : "-webkit-grab", t.style.cursor = e ? "-moz-grabbin" : "-moz-grab", t.style.cursor = e ? "grabbing" : "grab"
                    }
                },
                unsetGrabCursor: function() {
                    v.touch || this.params.watchOverflow && this.isLocked || (this.el.style.cursor = "")
                }
            },
            b = {
                appendSlide: function(e) {
                    var t = this,
                        c = t.$wrapperEl,
                        i = t.params;
                    if (i.loop && t.loopDestroy(), "object" == typeof e && "length" in e)
                        for (var s = 0; s < e.length; s += 1) e[s] && c.append(e[s]);
                    else c.append(e);
                    i.loop && t.loopCreate(), i.observer && v.observer || t.update()
                },
                prependSlide: function(e) {
                    var t = this,
                        c = t.params,
                        i = t.$wrapperEl,
                        s = t.activeIndex;
                    c.loop && t.loopDestroy();
                    var a = s + 1;
                    if ("object" == typeof e && "length" in e) {
                        for (var l = 0; l < e.length; l += 1) e[l] && i.prepend(e[l]);
                        a = s + e.length
                    } else i.prepend(e);
                    c.loop && t.loopCreate(), c.observer && v.observer || t.update(), t.slideTo(a, 0, !1)
                },
                addSlide: function(e, t) {
                    var c = this,
                        i = c.$wrapperEl,
                        s = c.params,
                        a = c.activeIndex;
                    s.loop && (a -= c.loopedSlides, c.loopDestroy(), c.slides = i.children("." + s.slideClass));
                    var l = c.slides.length;
                    if (e <= 0) c.prependSlide(t);
                    else if (l <= e) c.appendSlide(t);
                    else {
                        for (var n = e < a ? a + 1 : a, r = [], o = l - 1; e <= o; o -= 1) {
                            var h = c.slides.eq(o);
                            h.remove(), r.unshift(h)
                        }
                        if ("object" == typeof t && "length" in t) {
                            for (var d = 0; d < t.length; d += 1) t[d] && i.append(t[d]);
                            n = e < a ? a + t.length : a
                        } else i.append(t);
                        for (var m = 0; m < r.length; m += 1) i.append(r[m]);
                        s.loop && c.loopCreate(), s.observer && v.observer || c.update(), s.loop ? c.slideTo(n + c.loopedSlides, 0, !1) : c.slideTo(n, 0, !1)
                    }
                },
                removeSlide: function(e) {
                    var t = this,
                        c = t.params,
                        i = t.$wrapperEl,
                        s = t.activeIndex;
                    c.loop && (s -= t.loopedSlides, t.loopDestroy(), t.slides = i.children("." + c.slideClass));
                    var a, l = s;
                    if ("object" == typeof e && "length" in e) {
                        for (var n = 0; n < e.length; n += 1) a = e[n], t.slides[a] && t.slides.eq(a).remove(), a < l && (l -= 1);
                        l = Math.max(l, 0)
                    } else a = e, t.slides[a] && t.slides.eq(a).remove(), a < l && (l -= 1), l = Math.max(l, 0);
                    c.loop && t.loopCreate(), c.observer && v.observer || t.update(), c.loop ? t.slideTo(l + t.loopedSlides, 0, !1) : t.slideTo(l, 0, !1)
                },
                removeAllSlides: function() {
                    for (var e = [], t = 0; t < this.slides.length; t += 1) e.push(t);
                    this.removeSlide(e)
                }
            },
            M = function() {
                var c = t.navigator.userAgent,
                    i = {
                        ios: !1,
                        android: !1,
                        androidChrome: !1,
                        desktop: !1,
                        windows: !1,
                        iphone: !1,
                        ipod: !1,
                        ipad: !1,
                        cordova: t.cordova || t.phonegap,
                        phonegap: t.cordova || t.phonegap
                    },
                    s = c.match(/(Windows Phone);?[\s\/]+([\d.]+)?/),
                    a = c.match(/(Android);?[\s\/]+([\d.]+)?/),
                    l = c.match(/(iPad).*OS\s([\d_]+)/),
                    n = c.match(/(iPod)(.*OS\s([\d_]+))?/),
                    r = !l && c.match(/(iPhone\sOS|iOS)\s([\d_]+)/);
                if (s && (i.os = "windows", i.osVersion = s[2], i.windows = !0), a && !s && (i.os = "android", i.osVersion = a[2], i.android = !0, i.androidChrome = 0 <= c.toLowerCase().indexOf("chrome")), (l || r || n) && (i.os = "ios", i.ios = !0), r && !n && (i.osVersion = r[2].replace(/_/g, "."), i.iphone = !0), l && (i.osVersion = l[2].replace(/_/g, "."), i.ipad = !0), n && (i.osVersion = n[3] ? n[3].replace(/_/g, ".") : null, i.iphone = !0), i.ios && i.osVersion && 0 <= c.indexOf("Version/") && "10" === i.osVersion.split(".")[0] && (i.osVersion = c.toLowerCase().split("version/")[1].split(" ")[0]), i.desktop = !(i.os || i.android || i.webView), i.webView = (r || l || n) && c.match(/.*AppleWebKit(?!.*Safari)/i), i.os && "ios" === i.os) {
                    var o = i.osVersion.split("."),
                        h = e.querySelector('meta[name="viewport"]');
                    i.minimalUi = !i.webView && (n || r) && (1 * o[0] == 7 ? 1 <= 1 * o[1] : 7 < 1 * o[0]) && h && 0 <= h.getAttribute("content").indexOf("minimal-ui")
                }
                return i.pixelRatio = t.devicePixelRatio || 1, i
            }();

        function y() {
            var e = this,
                t = e.params,
                c = e.el;
            if (!c || 0 !== c.offsetWidth) {
                t.breakpoints && e.setBreakpoint();
                var i = e.allowSlideNext,
                    s = e.allowSlidePrev,
                    a = e.snapGrid;
                if (e.allowSlideNext = !0, e.allowSlidePrev = !0, e.updateSize(), e.updateSlides(), t.freeMode) {
                    var l = Math.min(Math.max(e.translate, e.maxTranslate()), e.minTranslate());
                    e.setTranslate(l), e.updateActiveIndex(), e.updateSlidesClasses(), t.autoHeight && e.updateAutoHeight()
                } else e.updateSlidesClasses(), ("auto" === t.slidesPerView || 1 < t.slidesPerView) && e.isEnd && !e.params.centeredSlides ? e.slideTo(e.slides.length - 1, 0, !1, !0) : e.slideTo(e.activeIndex, 0, !1, !0);
                e.autoplay && e.autoplay.running && e.autoplay.paused && e.autoplay.run(), e.allowSlidePrev = s, e.allowSlideNext = i, e.params.watchOverflow && a !== e.snapGrid && e.checkOverflow()
            }
        }
        var w = {
                init: !0,
                direction: "horizontal",
                touchEventsTarget: "container",
                initialSlide: 0,
                speed: 300,
                preventInteractionOnTransition: !1,
                edgeSwipeDetection: !1,
                edgeSwipeThreshold: 20,
                freeMode: !1,
                freeModeMomentum: !0,
                freeModeMomentumRatio: 1,
                freeModeMomentumBounce: !0,
                freeModeMomentumBounceRatio: 1,
                freeModeMomentumVelocityRatio: 1,
                freeModeSticky: !1,
                freeModeMinimumVelocity: .02,
                autoHeight: !1,
                setWrapperSize: !1,
                virtualTranslate: !1,
                effect: "slide",
                breakpoints: void 0,
                breakpointsInverse: !1,
                spaceBetween: 0,
                slidesPerView: 1,
                slidesPerColumn: 1,
                slidesPerColumnFill: "column",
                slidesPerGroup: 1,
                centeredSlides: !1,
                slidesOffsetBefore: 0,
                slidesOffsetAfter: 0,
                normalizeSlideIndex: !0,
                centerInsufficientSlides: !1,
                watchOverflow: !1,
                roundLengths: !1,
                touchRatio: 1,
                touchAngle: 45,
                simulateTouch: !0,
                shortSwipes: !0,
                longSwipes: !0,
                longSwipesRatio: .5,
                longSwipesMs: 300,
                followFinger: !0,
                allowTouchMove: !0,
                threshold: 0,
                touchMoveStopPropagation: !0,
                touchStartPreventDefault: !0,
                touchStartForcePreventDefault: !1,
                touchReleaseOnEdges: !1,
                uniqueNavElements: !0,
                resistance: !0,
                resistanceRatio: .85,
                watchSlidesProgress: !1,
                watchSlidesVisibility: !1,
                grabCursor: !1,
                preventClicks: !0,
                preventClicksPropagation: !0,
                slideToClickedSlide: !1,
                preloadImages: !0,
                updateOnImagesReady: !0,
                loop: !1,
                loopAdditionalSlides: 0,
                loopedSlides: null,
                loopFillGroupWithBlank: !1,
                allowSlidePrev: !0,
                allowSlideNext: !0,
                swipeHandler: null,
                noSwiping: !0,
                noSwipingClass: "swiper-no-swiping",
                noSwipingSelector: null,
                passiveListeners: !0,
                containerModifierClass: "swiper-container-",
                slideClass: "swiper-slide",
                slideBlankClass: "swiper-slide-invisible-blank",
                slideActiveClass: "swiper-slide-active",
                slideDuplicateActiveClass: "swiper-slide-duplicate-active",
                slideVisibleClass: "swiper-slide-visible",
                slideDuplicateClass: "swiper-slide-duplicate",
                slideNextClass: "swiper-slide-next",
                slideDuplicateNextClass: "swiper-slide-duplicate-next",
                slidePrevClass: "swiper-slide-prev",
                slideDuplicatePrevClass: "swiper-slide-duplicate-prev",
                wrapperClass: "swiper-wrapper",
                runCallbacksOnInit: !0
            },
            H = {
                update: p,
                translate: f,
                transition: {
                    setTransition: function(e, t) {
                        this.$wrapperEl.transition(e), this.emit("setTransition", e, t)
                    },
                    transitionStart: function(e, t) {
                        void 0 === e && (e = !0);
                        var c = this,
                            i = c.activeIndex,
                            s = c.params,
                            a = c.previousIndex;
                        s.autoHeight && c.updateAutoHeight();
                        var l = t;
                        if (l = l || (a < i ? "next" : i < a ? "prev" : "reset"), c.emit("transitionStart"), e && i !== a) {
                            if ("reset" === l) return void c.emit("slideResetTransitionStart");
                            c.emit("slideChangeTransitionStart"), "next" === l ? c.emit("slideNextTransitionStart") : c.emit("slidePrevTransitionStart")
                        }
                    },
                    transitionEnd: function(e, t) {
                        void 0 === e && (e = !0);
                        var c = this,
                            i = c.activeIndex,
                            s = c.previousIndex;
                        c.animating = !1, c.setTransition(0);
                        var a = t;
                        if (a = a || (s < i ? "next" : i < s ? "prev" : "reset"), c.emit("transitionEnd"), e && i !== s) {
                            if ("reset" === a) return void c.emit("slideResetTransitionEnd");
                            c.emit("slideChangeTransitionEnd"), "next" === a ? c.emit("slideNextTransitionEnd") : c.emit("slidePrevTransitionEnd")
                        }
                    }
                },
                slide: g,
                loop: z,
                grabCursor: C,
                manipulation: b,
                events: {
                    attachEvents: function() {
                        var c = this,
                            s = c.params,
                            a = c.touchEvents,
                            l = c.el,
                            n = c.wrapperEl;
                        c.onTouchStart = function(c) {
                            var s = this,
                                a = s.touchEventsData,
                                l = s.params,
                                n = s.touches;
                            if (!s.animating || !l.preventInteractionOnTransition) {
                                var r = c;
                                if (r.originalEvent && (r = r.originalEvent), a.isTouchEvent = "touchstart" === r.type, (a.isTouchEvent || !("which" in r) || 3 !== r.which) && !(!a.isTouchEvent && "button" in r && 0 < r.button || a.isTouched && a.isMoved))
                                    if (l.noSwiping && i(r.target).closest(l.noSwipingSelector ? l.noSwipingSelector : "." + l.noSwipingClass)[0]) s.allowClick = !0;
                                    else if (!l.swipeHandler || i(r).closest(l.swipeHandler)[0]) {
                                    n.currentX = "touchstart" === r.type ? r.targetTouches[0].pageX : r.pageX, n.currentY = "touchstart" === r.type ? r.targetTouches[0].pageY : r.pageY;
                                    var o = n.currentX,
                                        h = n.currentY,
                                        v = l.edgeSwipeDetection || l.iOSEdgeSwipeDetection,
                                        m = l.edgeSwipeThreshold || l.iOSEdgeSwipeThreshold;
                                    if (!v || !(o <= m || o >= t.screen.width - m)) {
                                        if (d.extend(a, {
                                                isTouched: !0,
                                                isMoved: !1,
                                                allowTouchCallbacks: !0,
                                                isScrolling: void 0,
                                                startMoving: void 0
                                            }), n.startX = o, n.startY = h, a.touchStartTime = d.now(), s.allowClick = !0, s.updateSize(), s.swipeDirection = void 0, 0 < l.threshold && (a.allowThresholdMove = !1), "touchstart" !== r.type) {
                                            var u = !0;
                                            i(r.target).is(a.formElements) && (u = !1), e.activeElement && i(e.activeElement).is(a.formElements) && e.activeElement !== r.target && e.activeElement.blur();
                                            var p = u && s.allowTouchMove && l.touchStartPreventDefault;
                                            (l.touchStartForcePreventDefault || p) && r.preventDefault()
                                        }
                                        s.emit("touchStart", r)
                                    }
                                }
                            }
                        }.bind(c), c.onTouchMove = function(t) {
                            var c = this,
                                s = c.touchEventsData,
                                a = c.params,
                                l = c.touches,
                                n = c.rtlTranslate,
                                r = t;
                            if (r.originalEvent && (r = r.originalEvent), s.isTouched) {
                                if (!s.isTouchEvent || "mousemove" !== r.type) {
                                    var o = "touchmove" === r.type ? r.targetTouches[0].pageX : r.pageX,
                                        h = "touchmove" === r.type ? r.targetTouches[0].pageY : r.pageY;
                                    if (r.preventedByNestedSwiper) return l.startX = o, void(l.startY = h);
                                    if (!c.allowTouchMove) return c.allowClick = !1, void(s.isTouched && (d.extend(l, {
                                        startX: o,
                                        startY: h,
                                        currentX: o,
                                        currentY: h
                                    }), s.touchStartTime = d.now()));
                                    if (s.isTouchEvent && a.touchReleaseOnEdges && !a.loop)
                                        if (c.isVertical()) {
                                            if (h < l.startY && c.translate <= c.maxTranslate() || h > l.startY && c.translate >= c.minTranslate()) return s.isTouched = !1, void(s.isMoved = !1)
                                        } else if (o < l.startX && c.translate <= c.maxTranslate() || o > l.startX && c.translate >= c.minTranslate()) return;
                                    if (s.isTouchEvent && e.activeElement && r.target === e.activeElement && i(r.target).is(s.formElements)) return s.isMoved = !0, void(c.allowClick = !1);
                                    if (s.allowTouchCallbacks && c.emit("touchMove", r), !(r.targetTouches && 1 < r.targetTouches.length)) {
                                        l.currentX = o, l.currentY = h;
                                        var v, m = l.currentX - l.startX,
                                            u = l.currentY - l.startY;
                                        if (!(c.params.threshold && Math.sqrt(Math.pow(m, 2) + Math.pow(u, 2)) < c.params.threshold))
                                            if (void 0 === s.isScrolling && (c.isHorizontal() && l.currentY === l.startY || c.isVertical() && l.currentX === l.startX ? s.isScrolling = !1 : 25 <= m * m + u * u && (v = 180 * Math.atan2(Math.abs(u), Math.abs(m)) / Math.PI, s.isScrolling = c.isHorizontal() ? v > a.touchAngle : 90 - v > a.touchAngle)), s.isScrolling && c.emit("touchMoveOpposite", r), void 0 === s.startMoving && (l.currentX === l.startX && l.currentY === l.startY || (s.startMoving = !0)), s.isScrolling) s.isTouched = !1;
                                            else if (s.startMoving) {
                                            c.allowClick = !1, r.preventDefault(), a.touchMoveStopPropagation && !a.nested && r.stopPropagation(), s.isMoved || (a.loop && c.loopFix(), s.startTranslate = c.getTranslate(), c.setTransition(0), c.animating && c.$wrapperEl.trigger("webkitTransitionEnd transitionend"), s.allowMomentumBounce = !1, !a.grabCursor || !0 !== c.allowSlideNext && !0 !== c.allowSlidePrev || c.setGrabCursor(!0), c.emit("sliderFirstMove", r)), c.emit("sliderMove", r), s.isMoved = !0;
                                            var p = c.isHorizontal() ? m : u;
                                            l.diff = p, p *= a.touchRatio, n && (p = -p), c.swipeDirection = 0 < p ? "prev" : "next", s.currentTranslate = p + s.startTranslate;
                                            var f = !0,
                                                g = a.resistanceRatio;
                                            if (a.touchReleaseOnEdges && (g = 0), 0 < p && s.currentTranslate > c.minTranslate() ? (f = !1, a.resistance && (s.currentTranslate = c.minTranslate() - 1 + Math.pow(-c.minTranslate() + s.startTranslate + p, g))) : p < 0 && s.currentTranslate < c.maxTranslate() && (f = !1, a.resistance && (s.currentTranslate = c.maxTranslate() + 1 - Math.pow(c.maxTranslate() - s.startTranslate - p, g))), f && (r.preventedByNestedSwiper = !0), !c.allowSlideNext && "next" === c.swipeDirection && s.currentTranslate < s.startTranslate && (s.currentTranslate = s.startTranslate), !c.allowSlidePrev && "prev" === c.swipeDirection && s.currentTranslate > s.startTranslate && (s.currentTranslate = s.startTranslate), 0 < a.threshold) {
                                                if (!(Math.abs(p) > a.threshold || s.allowThresholdMove)) return void(s.currentTranslate = s.startTranslate);
                                                if (!s.allowThresholdMove) return s.allowThresholdMove = !0, l.startX = l.currentX, l.startY = l.currentY, s.currentTranslate = s.startTranslate, void(l.diff = c.isHorizontal() ? l.currentX - l.startX : l.currentY - l.startY)
                                            }
                                            a.followFinger && ((a.freeMode || a.watchSlidesProgress || a.watchSlidesVisibility) && (c.updateActiveIndex(), c.updateSlidesClasses()), a.freeMode && (0 === s.velocities.length && s.velocities.push({
                                                position: l[c.isHorizontal() ? "startX" : "startY"],
                                                time: s.touchStartTime
                                            }), s.velocities.push({
                                                position: l[c.isHorizontal() ? "currentX" : "currentY"],
                                                time: d.now()
                                            })), c.updateProgress(s.currentTranslate), c.setTranslate(s.currentTranslate))
                                        }
                                    }
                                }
                            } else s.startMoving && s.isScrolling && c.emit("touchMoveOpposite", r)
                        }.bind(c), c.onTouchEnd = function(e) {
                            var t = this,
                                c = t.touchEventsData,
                                i = t.params,
                                s = t.touches,
                                a = t.rtlTranslate,
                                l = t.$wrapperEl,
                                n = t.slidesGrid,
                                r = t.snapGrid,
                                o = e;
                            if (o.originalEvent && (o = o.originalEvent), c.allowTouchCallbacks && t.emit("touchEnd", o), c.allowTouchCallbacks = !1, !c.isTouched) return c.isMoved && i.grabCursor && t.setGrabCursor(!1), c.isMoved = !1, void(c.startMoving = !1);
                            i.grabCursor && c.isMoved && c.isTouched && (!0 === t.allowSlideNext || !0 === t.allowSlidePrev) && t.setGrabCursor(!1);
                            var h, v = d.now(),
                                m = v - c.touchStartTime;
                            if (t.allowClick && (t.updateClickedSlide(o), t.emit("tap", o), m < 300 && 300 < v - c.lastClickTime && (c.clickTimeout && clearTimeout(c.clickTimeout), c.clickTimeout = d.nextTick(function() {
                                    t && !t.destroyed && t.emit("click", o)
                                }, 300)), m < 300 && v - c.lastClickTime < 300 && (c.clickTimeout && clearTimeout(c.clickTimeout), t.emit("doubleTap", o))), c.lastClickTime = d.now(), d.nextTick(function() {
                                    t.destroyed || (t.allowClick = !0)
                                }), !c.isTouched || !c.isMoved || !t.swipeDirection || 0 === s.diff || c.currentTranslate === c.startTranslate) return c.isTouched = !1, c.isMoved = !1, void(c.startMoving = !1);
                            if (c.isTouched = !1, c.isMoved = !1, c.startMoving = !1, h = i.followFinger ? a ? t.translate : -t.translate : -c.currentTranslate, i.freeMode) {
                                if (h < -t.minTranslate()) return void t.slideTo(t.activeIndex);
                                if (h > -t.maxTranslate()) return void(t.slides.length < r.length ? t.slideTo(r.length - 1) : t.slideTo(t.slides.length - 1));
                                if (i.freeModeMomentum) {
                                    if (1 < c.velocities.length) {
                                        var u = c.velocities.pop(),
                                            p = c.velocities.pop(),
                                            f = u.position - p.position,
                                            g = u.time - p.time;
                                        t.velocity = f / g, t.velocity /= 2, Math.abs(t.velocity) < i.freeModeMinimumVelocity && (t.velocity = 0), (150 < g || 300 < d.now() - u.time) && (t.velocity = 0)
                                    } else t.velocity = 0;
                                    t.velocity *= i.freeModeMomentumVelocityRatio, c.velocities.length = 0;
                                    var z = 1e3 * i.freeModeMomentumRatio,
                                        C = t.velocity * z,
                                        b = t.translate + C;
                                    a && (b = -b);
                                    var M, y, w = !1,
                                        H = 20 * Math.abs(t.velocity) * i.freeModeMomentumBounceRatio;
                                    if (b < t.maxTranslate()) i.freeModeMomentumBounce ? (b + t.maxTranslate() < -H && (b = t.maxTranslate() - H), M = t.maxTranslate(), w = !0, c.allowMomentumBounce = !0) : b = t.maxTranslate(), i.loop && i.centeredSlides && (y = !0);
                                    else if (b > t.minTranslate()) i.freeModeMomentumBounce ? (b - t.minTranslate() > H && (b = t.minTranslate() + H), M = t.minTranslate(), w = !0, c.allowMomentumBounce = !0) : b = t.minTranslate(), i.loop && i.centeredSlides && (y = !0);
                                    else if (i.freeModeSticky) {
                                        for (var V, L = 0; L < r.length; L += 1)
                                            if (r[L] > -b) {
                                                V = L;
                                                break
                                            } b = -(b = Math.abs(r[V] - b) < Math.abs(r[V - 1] - b) || "next" === t.swipeDirection ? r[V] : r[V - 1])
                                    }
                                    if (y && t.once("transitionEnd", function() {
                                            t.loopFix()
                                        }), 0 !== t.velocity) z = a ? Math.abs((-b - t.translate) / t.velocity) : Math.abs((b - t.translate) / t.velocity);
                                    else if (i.freeModeSticky) return void t.slideToClosest();
                                    i.freeModeMomentumBounce && w ? (t.updateProgress(M), t.setTransition(z), t.setTranslate(b), t.transitionStart(!0, t.swipeDirection), t.animating = !0, l.transitionEnd(function() {
                                        t && !t.destroyed && c.allowMomentumBounce && (t.emit("momentumBounce"), t.setTransition(i.speed), t.setTranslate(M), l.transitionEnd(function() {
                                            t && !t.destroyed && t.transitionEnd()
                                        }))
                                    })) : t.velocity ? (t.updateProgress(b), t.setTransition(z), t.setTranslate(b), t.transitionStart(!0, t.swipeDirection), t.animating || (t.animating = !0, l.transitionEnd(function() {
                                        t && !t.destroyed && t.transitionEnd()
                                    }))) : t.updateProgress(b), t.updateActiveIndex(), t.updateSlidesClasses()
                                } else if (i.freeModeSticky) return void t.slideToClosest();
                                (!i.freeModeMomentum || m >= i.longSwipesMs) && (t.updateProgress(), t.updateActiveIndex(), t.updateSlidesClasses())
                            } else {
                                for (var x = 0, S = t.slidesSizesGrid[0], T = 0; T < n.length; T += i.slidesPerGroup) void 0 !== n[T + i.slidesPerGroup] ? h >= n[T] && h < n[T + i.slidesPerGroup] && (S = n[(x = T) + i.slidesPerGroup] - n[T]) : h >= n[T] && (x = T, S = n[n.length - 1] - n[n.length - 2]);
                                var k = (h - n[x]) / S;
                                if (m > i.longSwipesMs) {
                                    if (!i.longSwipes) return void t.slideTo(t.activeIndex);
                                    "next" === t.swipeDirection && (k >= i.longSwipesRatio ? t.slideTo(x + i.slidesPerGroup) : t.slideTo(x)), "prev" === t.swipeDirection && (k > 1 - i.longSwipesRatio ? t.slideTo(x + i.slidesPerGroup) : t.slideTo(x))
                                } else {
                                    if (!i.shortSwipes) return void t.slideTo(t.activeIndex);
                                    "next" === t.swipeDirection && t.slideTo(x + i.slidesPerGroup), "prev" === t.swipeDirection && t.slideTo(x)
                                }
                            }
                        }.bind(c), c.onClick = function(e) {
                            this.allowClick || (this.params.preventClicks && e.preventDefault(), this.params.preventClicksPropagation && this.animating && (e.stopPropagation(), e.stopImmediatePropagation()))
                        }.bind(c);
                        var r = "container" === s.touchEventsTarget ? l : n,
                            o = !!s.nested;
                        if (v.touch || !v.pointerEvents && !v.prefixedPointerEvents) {
                            if (v.touch) {
                                var h = !("touchstart" !== a.start || !v.passiveListener || !s.passiveListeners) && {
                                    passive: !0,
                                    capture: !1
                                };
                                r.addEventListener(a.start, c.onTouchStart, h), r.addEventListener(a.move, c.onTouchMove, v.passiveListener ? {
                                    passive: !1,
                                    capture: o
                                } : o), r.addEventListener(a.end, c.onTouchEnd, h)
                            }(s.simulateTouch && !M.ios && !M.android || s.simulateTouch && !v.touch && M.ios) && (r.addEventListener("mousedown", c.onTouchStart, !1), e.addEventListener("mousemove", c.onTouchMove, o), e.addEventListener("mouseup", c.onTouchEnd, !1))
                        } else r.addEventListener(a.start, c.onTouchStart, !1), e.addEventListener(a.move, c.onTouchMove, o), e.addEventListener(a.end, c.onTouchEnd, !1);
                        (s.preventClicks || s.preventClicksPropagation) && r.addEventListener("click", c.onClick, !0), c.on(M.ios || M.android ? "resize orientationchange observerUpdate" : "resize observerUpdate", y, !0)
                    },
                    detachEvents: function() {
                        var t = this,
                            c = t.params,
                            i = t.touchEvents,
                            s = t.el,
                            a = t.wrapperEl,
                            l = "container" === c.touchEventsTarget ? s : a,
                            n = !!c.nested;
                        if (v.touch || !v.pointerEvents && !v.prefixedPointerEvents) {
                            if (v.touch) {
                                var r = !("onTouchStart" !== i.start || !v.passiveListener || !c.passiveListeners) && {
                                    passive: !0,
                                    capture: !1
                                };
                                l.removeEventListener(i.start, t.onTouchStart, r), l.removeEventListener(i.move, t.onTouchMove, n), l.removeEventListener(i.end, t.onTouchEnd, r)
                            }(c.simulateTouch && !M.ios && !M.android || c.simulateTouch && !v.touch && M.ios) && (l.removeEventListener("mousedown", t.onTouchStart, !1), e.removeEventListener("mousemove", t.onTouchMove, n), e.removeEventListener("mouseup", t.onTouchEnd, !1))
                        } else l.removeEventListener(i.start, t.onTouchStart, !1), e.removeEventListener(i.move, t.onTouchMove, n), e.removeEventListener(i.end, t.onTouchEnd, !1);
                        (c.preventClicks || c.preventClicksPropagation) && l.removeEventListener("click", t.onClick, !0), t.off(M.ios || M.android ? "resize orientationchange observerUpdate" : "resize observerUpdate", y)
                    }
                },
                breakpoints: {
                    setBreakpoint: function() {
                        var e = this,
                            t = e.activeIndex,
                            c = e.initialized,
                            i = e.loopedSlides;
                        void 0 === i && (i = 0);
                        var s = e.params,
                            a = s.breakpoints;
                        if (a && (!a || 0 !== Object.keys(a).length)) {
                            var l = e.getBreakpoint(a);
                            if (l && e.currentBreakpoint !== l) {
                                var n = l in a ? a[l] : void 0;
                                n && ["slidesPerView", "spaceBetween", "slidesPerGroup"].forEach(function(e) {
                                    var t = n[e];
                                    void 0 !== t && (n[e] = "slidesPerView" !== e || "AUTO" !== t && "auto" !== t ? "slidesPerView" === e ? parseFloat(t) : parseInt(t, 10) : "auto")
                                });
                                var r = n || e.originalParams,
                                    o = r.direction && r.direction !== s.direction,
                                    h = s.loop && (r.slidesPerView !== s.slidesPerView || o);
                                o && c && e.changeDirection(), d.extend(e.params, r), d.extend(e, {
                                    allowTouchMove: e.params.allowTouchMove,
                                    allowSlideNext: e.params.allowSlideNext,
                                    allowSlidePrev: e.params.allowSlidePrev
                                }), e.currentBreakpoint = l, h && c && (e.loopDestroy(), e.loopCreate(), e.updateSlides(), e.slideTo(t - i + e.loopedSlides, 0, !1)), e.emit("breakpoint", r)
                            }
                        }
                    },
                    getBreakpoint: function(e) {
                        if (e) {
                            var c = !1,
                                i = [];
                            Object.keys(e).forEach(function(e) {
                                i.push(e)
                            }), i.sort(function(e, t) {
                                return parseInt(e, 10) - parseInt(t, 10)
                            });
                            for (var s = 0; s < i.length; s += 1) {
                                var a = i[s];
                                this.params.breakpointsInverse ? a <= t.innerWidth && (c = a) : a >= t.innerWidth && !c && (c = a)
                            }
                            return c || "max"
                        }
                    }
                },
                checkOverflow: {
                    checkOverflow: function() {
                        var e = this,
                            t = e.isLocked;
                        e.isLocked = 1 === e.snapGrid.length, e.allowSlideNext = !e.isLocked, e.allowSlidePrev = !e.isLocked, t !== e.isLocked && e.emit(e.isLocked ? "lock" : "unlock"), t && t !== e.isLocked && (e.isEnd = !1, e.navigation.update())
                    }
                },
                classes: {
                    addClasses: function() {
                        var e = this.classNames,
                            t = this.params,
                            c = this.rtl,
                            i = this.$el,
                            s = [];
                        s.push("initialized"), s.push(t.direction), t.freeMode && s.push("free-mode"), v.flexbox || s.push("no-flexbox"), t.autoHeight && s.push("autoheight"), c && s.push("rtl"), 1 < t.slidesPerColumn && s.push("multirow"), M.android && s.push("android"), M.ios && s.push("ios"), (m.isIE || m.isEdge) && (v.pointerEvents || v.prefixedPointerEvents) && s.push("wp8-" + t.direction), s.forEach(function(c) {
                            e.push(t.containerModifierClass + c)
                        }), i.addClass(e.join(" "))
                    },
                    removeClasses: function() {
                        var e = this.$el,
                            t = this.classNames;
                        e.removeClass(t.join(" "))
                    }
                },
                images: {
                    loadImage: function(e, c, i, s, a, l) {
                        var n;

                        function r() {
                            l && l()
                        }
                        e.complete && a ? r() : c ? ((n = new t.Image).onload = r, n.onerror = r, s && (n.sizes = s), i && (n.srcset = i), c && (n.src = c)) : r()
                    },
                    preloadImages: function() {
                        var e = this;

                        function t() {
                            null != e && e && !e.destroyed && (void 0 !== e.imagesLoaded && (e.imagesLoaded += 1), e.imagesLoaded === e.imagesToLoad.length && (e.params.updateOnImagesReady && e.update(), e.emit("imagesReady")))
                        }
                        e.imagesToLoad = e.$el.find("img");
                        for (var c = 0; c < e.imagesToLoad.length; c += 1) {
                            var i = e.imagesToLoad[c];
                            e.loadImage(i, i.currentSrc || i.getAttribute("src"), i.srcset || i.getAttribute("srcset"), i.sizes || i.getAttribute("sizes"), !0, t)
                        }
                    }
                }
            },
            V = {},
            L = function(e) {
                function t() {
                    for (var c, s, a, l = [], n = arguments.length; n--;) l[n] = arguments[n];
                    a = (a = 1 === l.length && l[0].constructor && l[0].constructor === Object ? l[0] : (s = (c = l)[0], c[1])) || {}, a = d.extend({}, a), s && !a.el && (a.el = s), e.call(this, a), Object.keys(H).forEach(function(e) {
                        Object.keys(H[e]).forEach(function(c) {
                            t.prototype[c] || (t.prototype[c] = H[e][c])
                        })
                    });
                    var r = this;
                    void 0 === r.modules && (r.modules = {}), Object.keys(r.modules).forEach(function(e) {
                        var t = r.modules[e];
                        if (t.params) {
                            var c = Object.keys(t.params)[0],
                                i = t.params[c];
                            if ("object" != typeof i || null === i) return;
                            if (!(c in a && "enabled" in i)) return;
                            !0 === a[c] && (a[c] = {
                                enabled: !0
                            }), "object" != typeof a[c] || "enabled" in a[c] || (a[c].enabled = !0), a[c] || (a[c] = {
                                enabled: !1
                            })
                        }
                    });
                    var o = d.extend({}, w);
                    r.useModulesParams(o), r.params = d.extend({}, o, V, a), r.originalParams = d.extend({}, r.params), r.passedParams = d.extend({}, a);
                    var h = (r.$ = i)(r.params.el);
                    if (s = h[0]) {
                        if (1 < h.length) {
                            var m = [];
                            return h.each(function(e, c) {
                                var i = d.extend({}, a, {
                                    el: c
                                });
                                m.push(new t(i))
                            }), m
                        }
                        s.swiper = r, h.data("swiper", r);
                        var u, p, f = h.children("." + r.params.wrapperClass);
                        return d.extend(r, {
                            $el: h,
                            el: s,
                            $wrapperEl: f,
                            wrapperEl: f[0],
                            classNames: [],
                            slides: i(),
                            slidesGrid: [],
                            snapGrid: [],
                            slidesSizesGrid: [],
                            isHorizontal: function() {
                                return "horizontal" === r.params.direction
                            },
                            isVertical: function() {
                                return "vertical" === r.params.direction
                            },
                            rtl: "rtl" === s.dir.toLowerCase() || "rtl" === h.css("direction"),
                            rtlTranslate: "horizontal" === r.params.direction && ("rtl" === s.dir.toLowerCase() || "rtl" === h.css("direction")),
                            wrongRTL: "-webkit-box" === f.css("display"),
                            activeIndex: 0,
                            realIndex: 0,
                            isBeginning: !0,
                            isEnd: !1,
                            translate: 0,
                            previousTranslate: 0,
                            progress: 0,
                            velocity: 0,
                            animating: !1,
                            allowSlideNext: r.params.allowSlideNext,
                            allowSlidePrev: r.params.allowSlidePrev,
                            touchEvents: (u = ["touchstart", "touchmove", "touchend"], p = ["mousedown", "mousemove", "mouseup"], v.pointerEvents ? p = ["pointerdown", "pointermove", "pointerup"] : v.prefixedPointerEvents && (p = ["MSPointerDown", "MSPointerMove", "MSPointerUp"]), r.touchEventsTouch = {
                                start: u[0],
                                move: u[1],
                                end: u[2]
                            }, r.touchEventsDesktop = {
                                start: p[0],
                                move: p[1],
                                end: p[2]
                            }, v.touch || !r.params.simulateTouch ? r.touchEventsTouch : r.touchEventsDesktop),
                            touchEventsData: {
                                isTouched: void 0,
                                isMoved: void 0,
                                allowTouchCallbacks: void 0,
                                touchStartTime: void 0,
                                isScrolling: void 0,
                                currentTranslate: void 0,
                                startTranslate: void 0,
                                allowThresholdMove: void 0,
                                formElements: "input, select, option, textarea, button, video",
                                lastClickTime: d.now(),
                                clickTimeout: void 0,
                                velocities: [],
                                allowMomentumBounce: void 0,
                                isTouchEvent: void 0,
                                startMoving: void 0
                            },
                            allowClick: !0,
                            allowTouchMove: r.params.allowTouchMove,
                            touches: {
                                startX: 0,
                                startY: 0,
                                currentX: 0,
                                currentY: 0,
                                diff: 0
                            },
                            imagesToLoad: [],
                            imagesLoaded: 0
                        }), r.useModules(), r.params.init && r.init(), r
                    }
                }
                e && (t.__proto__ = e);
                var c = {
                    extendedDefaults: {
                        configurable: !0
                    },
                    defaults: {
                        configurable: !0
                    },
                    Class: {
                        configurable: !0
                    },
                    $: {
                        configurable: !0
                    }
                };
                return ((t.prototype = Object.create(e && e.prototype)).constructor = t).prototype.slidesPerViewDynamic = function() {
                    var e = this,
                        t = e.params,
                        c = e.slides,
                        i = e.slidesGrid,
                        s = e.size,
                        a = e.activeIndex,
                        l = 1;
                    if (t.centeredSlides) {
                        for (var n, r = c[a].swiperSlideSize, o = a + 1; o < c.length; o += 1) c[o] && !n && (l += 1, s < (r += c[o].swiperSlideSize) && (n = !0));
                        for (var h = a - 1; 0 <= h; h -= 1) c[h] && !n && (l += 1, s < (r += c[h].swiperSlideSize) && (n = !0))
                    } else
                        for (var d = a + 1; d < c.length; d += 1) i[d] - i[a] < s && (l += 1);
                    return l
                }, t.prototype.update = function() {
                    var e = this;
                    if (e && !e.destroyed) {
                        var t = e.snapGrid,
                            c = e.params;
                        c.breakpoints && e.setBreakpoint(), e.updateSize(), e.updateSlides(), e.updateProgress(), e.updateSlidesClasses(), e.params.freeMode ? (i(), e.params.autoHeight && e.updateAutoHeight()) : (("auto" === e.params.slidesPerView || 1 < e.params.slidesPerView) && e.isEnd && !e.params.centeredSlides ? e.slideTo(e.slides.length - 1, 0, !1, !0) : e.slideTo(e.activeIndex, 0, !1, !0)) || i(), c.watchOverflow && t !== e.snapGrid && e.checkOverflow(), e.emit("update")
                    }

                    function i() {
                        var t = e.rtlTranslate ? -1 * e.translate : e.translate,
                            c = Math.min(Math.max(t, e.maxTranslate()), e.minTranslate());
                        e.setTranslate(c), e.updateActiveIndex(), e.updateSlidesClasses()
                    }
                }, t.prototype.changeDirection = function(e, t) {
                    void 0 === t && (t = !0);
                    var c = this,
                        i = c.params.direction;
                    return (e = e || ("horizontal" === i ? "vertical" : "horizontal")) === i || "horizontal" !== e && "vertical" !== e || (c.$el.removeClass("" + c.params.containerModifierClass + i + " wp8-" + i).addClass("" + c.params.containerModifierClass + e), (m.isIE || m.isEdge) && (v.pointerEvents || v.prefixedPointerEvents) && c.$el.addClass(c.params.containerModifierClass + "wp8-" + e), c.params.direction = e, c.slides.each(function(t, c) {
                        "vertical" === e ? c.style.width = "" : c.style.height = ""
                    }), c.emit("changeDirection"), t && c.update()), c
                }, t.prototype.init = function() {
                    var e = this;
                    e.initialized || (e.emit("beforeInit"), e.params.breakpoints && e.setBreakpoint(), e.addClasses(), e.params.loop && e.loopCreate(), e.updateSize(), e.updateSlides(), e.params.watchOverflow && e.checkOverflow(), e.params.grabCursor && e.setGrabCursor(), e.params.preloadImages && e.preloadImages(), e.params.loop ? e.slideTo(e.params.initialSlide + e.loopedSlides, 0, e.params.runCallbacksOnInit) : e.slideTo(e.params.initialSlide, 0, e.params.runCallbacksOnInit), e.attachEvents(), e.initialized = !0, e.emit("init"))
                }, t.prototype.destroy = function(e, t) {
                    void 0 === e && (e = !0), void 0 === t && (t = !0);
                    var c = this,
                        i = c.params,
                        s = c.$el,
                        a = c.$wrapperEl,
                        l = c.slides;
                    return void 0 === c.params || c.destroyed || (c.emit("beforeDestroy"), c.initialized = !1, c.detachEvents(), i.loop && c.loopDestroy(), t && (c.removeClasses(), s.removeAttr("style"), a.removeAttr("style"), l && l.length && l.removeClass([i.slideVisibleClass, i.slideActiveClass, i.slideNextClass, i.slidePrevClass].join(" ")).removeAttr("style").removeAttr("data-swiper-slide-index").removeAttr("data-swiper-column").removeAttr("data-swiper-row")), c.emit("destroy"), Object.keys(c.eventsListeners).forEach(function(e) {
                        c.off(e)
                    }), !1 !== e && (c.$el[0].swiper = null, c.$el.data("swiper", null), d.deleteProps(c)), c.destroyed = !0), null
                }, t.extendDefaults = function(e) {
                    d.extend(V, e)
                }, c.extendedDefaults.get = function() {
                    return V
                }, c.defaults.get = function() {
                    return w
                }, c.Class.get = function() {
                    return e
                }, c.$.get = function() {
                    return i
                }, Object.defineProperties(t, c), t
            }(l),
            x = {
                name: "device",
                proto: {
                    device: M
                },
                static: {
                    device: M
                }
            },
            S = {
                name: "support",
                proto: {
                    support: v
                },
                static: {
                    support: v
                }
            },
            T = {
                name: "browser",
                proto: {
                    browser: m
                },
                static: {
                    browser: m
                }
            },
            k = {
                name: "resize",
                create: function() {
                    var e = this;
                    d.extend(e, {
                        resize: {
                            resizeHandler: function() {
                                e && !e.destroyed && e.initialized && (e.emit("beforeResize"), e.emit("resize"))
                            },
                            orientationChangeHandler: function() {
                                e && !e.destroyed && e.initialized && e.emit("orientationchange")
                            }
                        }
                    })
                },
                on: {
                    init: function() {
                        t.addEventListener("resize", this.resize.resizeHandler), t.addEventListener("orientationchange", this.resize.orientationChangeHandler)
                    },
                    destroy: function() {
                        t.removeEventListener("resize", this.resize.resizeHandler), t.removeEventListener("orientationchange", this.resize.orientationChangeHandler)
                    }
                }
            },
            E = {
                func: t.MutationObserver || t.WebkitMutationObserver,
                attach: function(e, c) {
                    void 0 === c && (c = {});
                    var i = this,
                        s = new E.func(function(e) {
                            if (1 !== e.length) {
                                var c = function() {
                                    i.emit("observerUpdate", e[0])
                                };
                                t.requestAnimationFrame ? t.requestAnimationFrame(c) : t.setTimeout(c, 0)
                            } else i.emit("observerUpdate", e[0])
                        });
                    s.observe(e, {
                        attributes: void 0 === c.attributes || c.attributes,
                        childList: void 0 === c.childList || c.childList,
                        characterData: void 0 === c.characterData || c.characterData
                    }), i.observer.observers.push(s)
                },
                init: function() {
                    var e = this;
                    if (v.observer && e.params.observer) {
                        if (e.params.observeParents)
                            for (var t = e.$el.parents(), c = 0; c < t.length; c += 1) e.observer.attach(t[c]);
                        e.observer.attach(e.$el[0], {
                            childList: e.params.observeSlideChildren
                        }), e.observer.attach(e.$wrapperEl[0], {
                            attributes: !1
                        })
                    }
                },
                destroy: function() {
                    this.observer.observers.forEach(function(e) {
                        e.disconnect()
                    }), this.observer.observers = []
                }
            },
            $ = {
                name: "observer",
                params: {
                    observer: !1,
                    observeParents: !1,
                    observeSlideChildren: !1
                },
                create: function() {
                    d.extend(this, {
                        observer: {
                            init: E.init.bind(this),
                            attach: E.attach.bind(this),
                            destroy: E.destroy.bind(this),
                            observers: []
                        }
                    })
                },
                on: {
                    init: function() {
                        this.observer.init()
                    },
                    destroy: function() {
                        this.observer.destroy()
                    }
                }
            },
            I = {
                update: function(e) {
                    var t = this,
                        c = t.params,
                        i = c.slidesPerView,
                        s = c.slidesPerGroup,
                        a = c.centeredSlides,
                        l = t.params.virtual,
                        n = l.addSlidesBefore,
                        r = l.addSlidesAfter,
                        o = t.virtual,
                        h = o.from,
                        v = o.to,
                        m = o.slides,
                        u = o.slidesGrid,
                        p = o.renderSlide,
                        f = o.offset;
                    t.updateActiveIndex();
                    var g, z, C, b = t.activeIndex || 0;
                    g = t.rtlTranslate ? "right" : t.isHorizontal() ? "left" : "top", C = a ? (z = Math.floor(i / 2) + s + n, Math.floor(i / 2) + s + r) : (z = i + (s - 1) + n, s + r);
                    var M = Math.max((b || 0) - C, 0),
                        y = Math.min((b || 0) + z, m.length - 1),
                        w = (t.slidesGrid[M] || 0) - (t.slidesGrid[0] || 0);

                    function H() {
                        t.updateSlides(), t.updateProgress(), t.updateSlidesClasses(), t.lazy && t.params.lazy.enabled && t.lazy.load()
                    }
                    if (d.extend(t.virtual, {
                            from: M,
                            to: y,
                            offset: w,
                            slidesGrid: t.slidesGrid
                        }), h === M && v === y && !e) return t.slidesGrid !== u && w !== f && t.slides.css(g, w + "px"), void t.updateProgress();
                    if (t.params.virtual.renderExternal) return t.params.virtual.renderExternal.call(t, {
                        offset: w,
                        from: M,
                        to: y,
                        slides: function() {
                            for (var e = [], t = M; t <= y; t += 1) e.push(m[t]);
                            return e
                        }()
                    }), void H();
                    var V = [],
                        L = [];
                    if (e) t.$wrapperEl.find("." + t.params.slideClass).remove();
                    else
                        for (var x = h; x <= v; x += 1)(x < M || y < x) && t.$wrapperEl.find("." + t.params.slideClass + '[data-swiper-slide-index="' + x + '"]').remove();
                    for (var S = 0; S < m.length; S += 1) M <= S && S <= y && (void 0 === v || e ? L.push(S) : (v < S && L.push(S), S < h && V.push(S)));
                    L.forEach(function(e) {
                        t.$wrapperEl.append(p(m[e], e))
                    }), V.sort(function(e, t) {
                        return t - e
                    }).forEach(function(e) {
                        t.$wrapperEl.prepend(p(m[e], e))
                    }), t.$wrapperEl.children(".swiper-slide").css(g, w + "px"), H()
                },
                renderSlide: function(e, t) {
                    var c = this,
                        s = c.params.virtual;
                    if (s.cache && c.virtual.cache[t]) return c.virtual.cache[t];
                    var a = s.renderSlide ? i(s.renderSlide.call(c, e, t)) : i('<div class="' + c.params.slideClass + '" data-swiper-slide-index="' + t + '">' + e + "</div>");
                    return a.attr("data-swiper-slide-index") || a.attr("data-swiper-slide-index", t), s.cache && (c.virtual.cache[t] = a), a
                },
                appendSlide: function(e) {
                    if ("object" == typeof e && "length" in e)
                        for (var t = 0; t < e.length; t += 1) e[t] && this.virtual.slides.push(e[t]);
                    else this.virtual.slides.push(e);
                    this.virtual.update(!0)
                },
                prependSlide: function(e) {
                    var t = this,
                        c = t.activeIndex,
                        i = c + 1,
                        s = 1;
                    if (Array.isArray(e)) {
                        for (var a = 0; a < e.length; a += 1) e[a] && t.virtual.slides.unshift(e[a]);
                        i = c + e.length, s = e.length
                    } else t.virtual.slides.unshift(e);
                    if (t.params.virtual.cache) {
                        var l = t.virtual.cache,
                            n = {};
                        Object.keys(l).forEach(function(e) {
                            n[parseInt(e, 10) + s] = l[e]
                        }), t.virtual.cache = n
                    }
                    t.virtual.update(!0), t.slideTo(i, 0)
                },
                removeSlide: function(e) {
                    var t = this;
                    if (null != e) {
                        var c = t.activeIndex;
                        if (Array.isArray(e))
                            for (var i = e.length - 1; 0 <= i; i -= 1) t.virtual.slides.splice(e[i], 1), t.params.virtual.cache && delete t.virtual.cache[e[i]], e[i] < c && (c -= 1), c = Math.max(c, 0);
                        else t.virtual.slides.splice(e, 1), t.params.virtual.cache && delete t.virtual.cache[e], e < c && (c -= 1), c = Math.max(c, 0);
                        t.virtual.update(!0), t.slideTo(c, 0)
                    }
                },
                removeAllSlides: function() {
                    var e = this;
                    e.virtual.slides = [], e.params.virtual.cache && (e.virtual.cache = {}), e.virtual.update(!0), e.slideTo(0, 0)
                }
            },
            P = {
                name: "virtual",
                params: {
                    virtual: {
                        enabled: !1,
                        slides: [],
                        cache: !0,
                        renderSlide: null,
                        renderExternal: null,
                        addSlidesBefore: 0,
                        addSlidesAfter: 0
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        virtual: {
                            update: I.update.bind(e),
                            appendSlide: I.appendSlide.bind(e),
                            prependSlide: I.prependSlide.bind(e),
                            removeSlide: I.removeSlide.bind(e),
                            removeAllSlides: I.removeAllSlides.bind(e),
                            renderSlide: I.renderSlide.bind(e),
                            slides: e.params.virtual.slides,
                            cache: {}
                        }
                    })
                },
                on: {
                    beforeInit: function() {
                        var e = this;
                        if (e.params.virtual.enabled) {
                            e.classNames.push(e.params.containerModifierClass + "virtual");
                            var t = {
                                watchSlidesProgress: !0
                            };
                            d.extend(e.params, t), d.extend(e.originalParams, t), e.params.initialSlide || e.virtual.update()
                        }
                    },
                    setTranslate: function() {
                        this.params.virtual.enabled && this.virtual.update()
                    }
                }
            },
            A = {
                handle: function(c) {
                    var i = this,
                        s = i.rtlTranslate,
                        a = c;
                    a.originalEvent && (a = a.originalEvent);
                    var l = a.keyCode || a.charCode;
                    if (!i.allowSlideNext && (i.isHorizontal() && 39 === l || i.isVertical() && 40 === l || 34 === l)) return !1;
                    if (!i.allowSlidePrev && (i.isHorizontal() && 37 === l || i.isVertical() && 38 === l || 33 === l)) return !1;
                    if (!(a.shiftKey || a.altKey || a.ctrlKey || a.metaKey || e.activeElement && e.activeElement.nodeName && ("input" === e.activeElement.nodeName.toLowerCase() || "textarea" === e.activeElement.nodeName.toLowerCase()))) {
                        if (i.params.keyboard.onlyInViewport && (33 === l || 34 === l || 37 === l || 39 === l || 38 === l || 40 === l)) {
                            var n = !1;
                            if (0 < i.$el.parents("." + i.params.slideClass).length && 0 === i.$el.parents("." + i.params.slideActiveClass).length) return;
                            var r = t.innerWidth,
                                o = t.innerHeight,
                                h = i.$el.offset();
                            s && (h.left -= i.$el[0].scrollLeft);
                            for (var d = [
                                    [h.left, h.top],
                                    [h.left + i.width, h.top],
                                    [h.left, h.top + i.height],
                                    [h.left + i.width, h.top + i.height]
                                ], v = 0; v < d.length; v += 1) {
                                var m = d[v];
                                0 <= m[0] && m[0] <= r && 0 <= m[1] && m[1] <= o && (n = !0)
                            }
                            if (!n) return
                        }
                        i.isHorizontal() ? (33 !== l && 34 !== l && 37 !== l && 39 !== l || (a.preventDefault ? a.preventDefault() : a.returnValue = !1), (34 !== l && 39 !== l || s) && (33 !== l && 37 !== l || !s) || i.slideNext(), (33 !== l && 37 !== l || s) && (34 !== l && 39 !== l || !s) || i.slidePrev()) : (33 !== l && 34 !== l && 38 !== l && 40 !== l || (a.preventDefault ? a.preventDefault() : a.returnValue = !1), 34 !== l && 40 !== l || i.slideNext(), 33 !== l && 38 !== l || i.slidePrev()), i.emit("keyPress", l)
                    }
                },
                enable: function() {
                    this.keyboard.enabled || (i(e).on("keydown", this.keyboard.handle), this.keyboard.enabled = !0)
                },
                disable: function() {
                    this.keyboard.enabled && (i(e).off("keydown", this.keyboard.handle), this.keyboard.enabled = !1)
                }
            },
            O = {
                name: "keyboard",
                params: {
                    keyboard: {
                        enabled: !1,
                        onlyInViewport: !0
                    }
                },
                create: function() {
                    d.extend(this, {
                        keyboard: {
                            enabled: !1,
                            enable: A.enable.bind(this),
                            disable: A.disable.bind(this),
                            handle: A.handle.bind(this)
                        }
                    })
                },
                on: {
                    init: function() {
                        this.params.keyboard.enabled && this.keyboard.enable()
                    },
                    destroy: function() {
                        this.keyboard.enabled && this.keyboard.disable()
                    }
                }
            },
            D = {
                lastScrollTime: d.now(),
                event: -1 < t.navigator.userAgent.indexOf("firefox") ? "DOMMouseScroll" : function() {
                    var t = "onwheel",
                        c = t in e;
                    if (!c) {
                        var i = e.createElement("div");
                        i.setAttribute(t, "return;"), c = "function" == typeof i[t]
                    }
                    return !c && e.implementation && e.implementation.hasFeature && !0 !== e.implementation.hasFeature("", "") && (c = e.implementation.hasFeature("Events.wheel", "3.0")), c
                }() ? "wheel" : "mousewheel",
                normalize: function(e) {
                    var t = 0,
                        c = 0,
                        i = 0,
                        s = 0;
                    return "detail" in e && (c = e.detail), "wheelDelta" in e && (c = -e.wheelDelta / 120), "wheelDeltaY" in e && (c = -e.wheelDeltaY / 120), "wheelDeltaX" in e && (t = -e.wheelDeltaX / 120), "axis" in e && e.axis === e.HORIZONTAL_AXIS && (t = c, c = 0), i = 10 * t, s = 10 * c, "deltaY" in e && (s = e.deltaY), "deltaX" in e && (i = e.deltaX), (i || s) && e.deltaMode && (1 === e.deltaMode ? (i *= 40, s *= 40) : (i *= 800, s *= 800)), i && !t && (t = i < 1 ? -1 : 1), s && !c && (c = s < 1 ? -1 : 1), {
                        spinX: t,
                        spinY: c,
                        pixelX: i,
                        pixelY: s
                    }
                },
                handleMouseEnter: function() {
                    this.mouseEntered = !0
                },
                handleMouseLeave: function() {
                    this.mouseEntered = !1
                },
                handle: function(e) {
                    var c = e,
                        i = this,
                        s = i.params.mousewheel;
                    if (!i.mouseEntered && !s.releaseOnEdges) return !0;
                    c.originalEvent && (c = c.originalEvent);
                    var a = 0,
                        l = i.rtlTranslate ? -1 : 1,
                        n = D.normalize(c);
                    if (s.forceToAxis)
                        if (i.isHorizontal()) {
                            if (!(Math.abs(n.pixelX) > Math.abs(n.pixelY))) return !0;
                            a = n.pixelX * l
                        } else {
                            if (!(Math.abs(n.pixelY) > Math.abs(n.pixelX))) return !0;
                            a = n.pixelY
                        }
                    else a = Math.abs(n.pixelX) > Math.abs(n.pixelY) ? -n.pixelX * l : -n.pixelY;
                    if (0 === a) return !0;
                    if (s.invert && (a = -a), i.params.freeMode) {
                        i.params.loop && i.loopFix();
                        var r = i.getTranslate() + a * s.sensitivity,
                            o = i.isBeginning,
                            h = i.isEnd;
                        if (r >= i.minTranslate() && (r = i.minTranslate()), r <= i.maxTranslate() && (r = i.maxTranslate()), i.setTransition(0), i.setTranslate(r), i.updateProgress(), i.updateActiveIndex(), i.updateSlidesClasses(), (!o && i.isBeginning || !h && i.isEnd) && i.updateSlidesClasses(), i.params.freeModeSticky && (clearTimeout(i.mousewheel.timeout), i.mousewheel.timeout = d.nextTick(function() {
                                i.slideToClosest()
                            }, 300)), i.emit("scroll", c), i.params.autoplay && i.params.autoplayDisableOnInteraction && i.autoplay.stop(), r === i.minTranslate() || r === i.maxTranslate()) return !0
                    } else {
                        if (60 < d.now() - i.mousewheel.lastScrollTime)
                            if (a < 0)
                                if (i.isEnd && !i.params.loop || i.animating) {
                                    if (s.releaseOnEdges) return !0
                                } else i.slideNext(), i.emit("scroll", c);
                        else if (i.isBeginning && !i.params.loop || i.animating) {
                            if (s.releaseOnEdges) return !0
                        } else i.slidePrev(), i.emit("scroll", c);
                        i.mousewheel.lastScrollTime = (new t.Date).getTime()
                    }
                    return c.preventDefault ? c.preventDefault() : c.returnValue = !1, !1
                },
                enable: function() {
                    var e = this;
                    if (!D.event) return !1;
                    if (e.mousewheel.enabled) return !1;
                    var t = e.$el;
                    return "container" !== e.params.mousewheel.eventsTarged && (t = i(e.params.mousewheel.eventsTarged)), t.on("mouseenter", e.mousewheel.handleMouseEnter), t.on("mouseleave", e.mousewheel.handleMouseLeave), t.on(D.event, e.mousewheel.handle), e.mousewheel.enabled = !0
                },
                disable: function() {
                    var e = this;
                    if (!D.event) return !1;
                    if (!e.mousewheel.enabled) return !1;
                    var t = e.$el;
                    return "container" !== e.params.mousewheel.eventsTarged && (t = i(e.params.mousewheel.eventsTarged)), t.off(D.event, e.mousewheel.handle), !(e.mousewheel.enabled = !1)
                }
            },
            B = {
                update: function() {
                    var e = this,
                        t = e.params.navigation;
                    if (!e.params.loop) {
                        var c = e.navigation,
                            i = c.$nextEl,
                            s = c.$prevEl;
                        s && 0 < s.length && (e.isBeginning ? s.addClass(t.disabledClass) : s.removeClass(t.disabledClass), s[e.params.watchOverflow && e.isLocked ? "addClass" : "removeClass"](t.lockClass)), i && 0 < i.length && (e.isEnd ? i.addClass(t.disabledClass) : i.removeClass(t.disabledClass), i[e.params.watchOverflow && e.isLocked ? "addClass" : "removeClass"](t.lockClass))
                    }
                },
                onPrevClick: function(e) {
                    e.preventDefault(), this.isBeginning && !this.params.loop || this.slidePrev()
                },
                onNextClick: function(e) {
                    e.preventDefault(), this.isEnd && !this.params.loop || this.slideNext()
                },
                init: function() {
                    var e, t, c = this,
                        s = c.params.navigation;
                    (s.nextEl || s.prevEl) && (s.nextEl && (e = i(s.nextEl), c.params.uniqueNavElements && "string" == typeof s.nextEl && 1 < e.length && 1 === c.$el.find(s.nextEl).length && (e = c.$el.find(s.nextEl))), s.prevEl && (t = i(s.prevEl), c.params.uniqueNavElements && "string" == typeof s.prevEl && 1 < t.length && 1 === c.$el.find(s.prevEl).length && (t = c.$el.find(s.prevEl))), e && 0 < e.length && e.on("click", c.navigation.onNextClick), t && 0 < t.length && t.on("click", c.navigation.onPrevClick), d.extend(c.navigation, {
                        $nextEl: e,
                        nextEl: e && e[0],
                        $prevEl: t,
                        prevEl: t && t[0]
                    }))
                },
                destroy: function() {
                    var e = this,
                        t = e.navigation,
                        c = t.$nextEl,
                        i = t.$prevEl;
                    c && c.length && (c.off("click", e.navigation.onNextClick), c.removeClass(e.params.navigation.disabledClass)), i && i.length && (i.off("click", e.navigation.onPrevClick), i.removeClass(e.params.navigation.disabledClass))
                }
            },
            N = {
                update: function() {
                    var e = this,
                        t = e.rtl,
                        c = e.params.pagination;
                    if (c.el && e.pagination.el && e.pagination.$el && 0 !== e.pagination.$el.length) {
                        var s, a = e.virtual && e.params.virtual.enabled ? e.virtual.slides.length : e.slides.length,
                            l = e.pagination.$el,
                            n = e.params.loop ? Math.ceil((a - 2 * e.loopedSlides) / e.params.slidesPerGroup) : e.snapGrid.length;
                        if (e.params.loop ? ((s = Math.ceil((e.activeIndex - e.loopedSlides) / e.params.slidesPerGroup)) > a - 1 - 2 * e.loopedSlides && (s -= a - 2 * e.loopedSlides), n - 1 < s && (s -= n), s < 0 && "bullets" !== e.params.paginationType && (s = n + s)) : s = void 0 !== e.snapIndex ? e.snapIndex : e.activeIndex || 0, "bullets" === c.type && e.pagination.bullets && 0 < e.pagination.bullets.length) {
                            var r, o, h, d = e.pagination.bullets;
                            if (c.dynamicBullets && (e.pagination.bulletSize = d.eq(0)[e.isHorizontal() ? "outerWidth" : "outerHeight"](!0), l.css(e.isHorizontal() ? "width" : "height", e.pagination.bulletSize * (c.dynamicMainBullets + 4) + "px"), 1 < c.dynamicMainBullets && void 0 !== e.previousIndex && (e.pagination.dynamicBulletIndex += s - e.previousIndex, e.pagination.dynamicBulletIndex > c.dynamicMainBullets - 1 ? e.pagination.dynamicBulletIndex = c.dynamicMainBullets - 1 : e.pagination.dynamicBulletIndex < 0 && (e.pagination.dynamicBulletIndex = 0)), r = s - e.pagination.dynamicBulletIndex, h = ((o = r + (Math.min(d.length, c.dynamicMainBullets) - 1)) + r) / 2), d.removeClass(c.bulletActiveClass + " " + c.bulletActiveClass + "-next " + c.bulletActiveClass + "-next-next " + c.bulletActiveClass + "-prev " + c.bulletActiveClass + "-prev-prev " + c.bulletActiveClass + "-main"), 1 < l.length) d.each(function(e, t) {
                                var a = i(t),
                                    l = a.index();
                                l === s && a.addClass(c.bulletActiveClass), c.dynamicBullets && (r <= l && l <= o && a.addClass(c.bulletActiveClass + "-main"), l === r && a.prev().addClass(c.bulletActiveClass + "-prev").prev().addClass(c.bulletActiveClass + "-prev-prev"), l === o && a.next().addClass(c.bulletActiveClass + "-next").next().addClass(c.bulletActiveClass + "-next-next"))
                            });
                            else if (d.eq(s).addClass(c.bulletActiveClass), c.dynamicBullets) {
                                for (var v = d.eq(r), m = d.eq(o), u = r; u <= o; u += 1) d.eq(u).addClass(c.bulletActiveClass + "-main");
                                v.prev().addClass(c.bulletActiveClass + "-prev").prev().addClass(c.bulletActiveClass + "-prev-prev"), m.next().addClass(c.bulletActiveClass + "-next").next().addClass(c.bulletActiveClass + "-next-next")
                            }
                            if (c.dynamicBullets) {
                                var p = Math.min(d.length, c.dynamicMainBullets + 4),
                                    f = (e.pagination.bulletSize * p - e.pagination.bulletSize) / 2 - h * e.pagination.bulletSize,
                                    g = t ? "right" : "left";
                                d.css(e.isHorizontal() ? g : "top", f + "px")
                            }
                        }
                        if ("fraction" === c.type && (l.find("." + c.currentClass).text(c.formatFractionCurrent(s + 1)), l.find("." + c.totalClass).text(c.formatFractionTotal(n))), "progressbar" === c.type) {
                            var z;
                            z = c.progressbarOpposite ? e.isHorizontal() ? "vertical" : "horizontal" : e.isHorizontal() ? "horizontal" : "vertical";
                            var C = (s + 1) / n,
                                b = 1,
                                M = 1;
                            "horizontal" === z ? b = C : M = C, l.find("." + c.progressbarFillClass).transform("translate3d(0,0,0) scaleX(" + b + ") scaleY(" + M + ")").transition(e.params.speed)
                        }
                        "custom" === c.type && c.renderCustom ? (l.html(c.renderCustom(e, s + 1, n)), e.emit("paginationRender", e, l[0])) : e.emit("paginationUpdate", e, l[0]), l[e.params.watchOverflow && e.isLocked ? "addClass" : "removeClass"](c.lockClass)
                    }
                },
                render: function() {
                    var e = this,
                        t = e.params.pagination;
                    if (t.el && e.pagination.el && e.pagination.$el && 0 !== e.pagination.$el.length) {
                        var c = e.virtual && e.params.virtual.enabled ? e.virtual.slides.length : e.slides.length,
                            i = e.pagination.$el,
                            s = "";
                        if ("bullets" === t.type) {
                            for (var a = e.params.loop ? Math.ceil((c - 2 * e.loopedSlides) / e.params.slidesPerGroup) : e.snapGrid.length, l = 0; l < a; l += 1) t.renderBullet ? s += t.renderBullet.call(e, l, t.bulletClass) : s += "<" + t.bulletElement + ' class="' + t.bulletClass + '"></' + t.bulletElement + ">";
                            i.html(s), e.pagination.bullets = i.find("." + t.bulletClass)
                        }
                        "fraction" === t.type && (s = t.renderFraction ? t.renderFraction.call(e, t.currentClass, t.totalClass) : '<span class="' + t.currentClass + '"></span> / <span class="' + t.totalClass + '"></span>', i.html(s)), "progressbar" === t.type && (s = t.renderProgressbar ? t.renderProgressbar.call(e, t.progressbarFillClass) : '<span class="' + t.progressbarFillClass + '"></span>', i.html(s)), "custom" !== t.type && e.emit("paginationRender", e.pagination.$el[0])
                    }
                },
                init: function() {
                    var e = this,
                        t = e.params.pagination;
                    if (t.el) {
                        var c = i(t.el);
                        0 !== c.length && (e.params.uniqueNavElements && "string" == typeof t.el && 1 < c.length && 1 === e.$el.find(t.el).length && (c = e.$el.find(t.el)), "bullets" === t.type && t.clickable && c.addClass(t.clickableClass), c.addClass(t.modifierClass + t.type), "bullets" === t.type && t.dynamicBullets && (c.addClass("" + t.modifierClass + t.type + "-dynamic"), e.pagination.dynamicBulletIndex = 0, t.dynamicMainBullets < 1 && (t.dynamicMainBullets = 1)), "progressbar" === t.type && t.progressbarOpposite && c.addClass(t.progressbarOppositeClass), t.clickable && c.on("click", "." + t.bulletClass, function(t) {
                            t.preventDefault();
                            var c = i(this).index() * e.params.slidesPerGroup;
                            e.params.loop && (c += e.loopedSlides), e.slideTo(c)
                        }), d.extend(e.pagination, {
                            $el: c,
                            el: c[0]
                        }))
                    }
                },
                destroy: function() {
                    var e = this,
                        t = e.params.pagination;
                    if (t.el && e.pagination.el && e.pagination.$el && 0 !== e.pagination.$el.length) {
                        var c = e.pagination.$el;
                        c.removeClass(t.hiddenClass), c.removeClass(t.modifierClass + t.type), e.pagination.bullets && e.pagination.bullets.removeClass(t.bulletActiveClass), t.clickable && c.off("click", "." + t.bulletClass)
                    }
                }
            },
            _ = {
                setTranslate: function() {
                    var e = this;
                    if (e.params.scrollbar.el && e.scrollbar.el) {
                        var t = e.scrollbar,
                            c = e.rtlTranslate,
                            i = e.progress,
                            s = t.dragSize,
                            a = t.trackSize,
                            l = t.$dragEl,
                            n = t.$el,
                            r = e.params.scrollbar,
                            o = s,
                            h = (a - s) * i;
                        c ? 0 < (h = -h) ? (o = s - h, h = 0) : a < -h + s && (o = a + h) : h < 0 ? (o = s + h, h = 0) : a < h + s && (o = a - h), e.isHorizontal() ? (v.transforms3d ? l.transform("translate3d(" + h + "px, 0, 0)") : l.transform("translateX(" + h + "px)"), l[0].style.width = o + "px") : (v.transforms3d ? l.transform("translate3d(0px, " + h + "px, 0)") : l.transform("translateY(" + h + "px)"), l[0].style.height = o + "px"), r.hide && (clearTimeout(e.scrollbar.timeout), n[0].style.opacity = 1, e.scrollbar.timeout = setTimeout(function() {
                            n[0].style.opacity = 0, n.transition(400)
                        }, 1e3))
                    }
                },
                setTransition: function(e) {
                    this.params.scrollbar.el && this.scrollbar.el && this.scrollbar.$dragEl.transition(e)
                },
                updateSize: function() {
                    var e = this;
                    if (e.params.scrollbar.el && e.scrollbar.el) {
                        var t = e.scrollbar,
                            c = t.$dragEl,
                            i = t.$el;
                        c[0].style.width = "", c[0].style.height = "";
                        var s, a = e.isHorizontal() ? i[0].offsetWidth : i[0].offsetHeight,
                            l = e.size / e.virtualSize,
                            n = l * (a / e.size);
                        s = "auto" === e.params.scrollbar.dragSize ? a * l : parseInt(e.params.scrollbar.dragSize, 10), e.isHorizontal() ? c[0].style.width = s + "px" : c[0].style.height = s + "px", i[0].style.display = 1 <= l ? "none" : "", e.params.scrollbar.hide && (i[0].style.opacity = 0), d.extend(t, {
                            trackSize: a,
                            divider: l,
                            moveDivider: n,
                            dragSize: s
                        }), t.$el[e.params.watchOverflow && e.isLocked ? "addClass" : "removeClass"](e.params.scrollbar.lockClass)
                    }
                },
                getPointerPosition: function(e) {
                    return this.isHorizontal() ? "touchstart" === e.type || "touchmove" === e.type ? e.targetTouches[0].pageX : e.pageX || e.clientX : "touchstart" === e.type || "touchmove" === e.type ? e.targetTouches[0].pageY : e.pageY || e.clientY
                },
                setDragPosition: function(e) {
                    var t, c = this,
                        i = c.scrollbar,
                        s = c.rtlTranslate,
                        a = i.$el,
                        l = i.dragSize,
                        n = i.trackSize,
                        r = i.dragStartPos;
                    t = (i.getPointerPosition(e) - a.offset()[c.isHorizontal() ? "left" : "top"] - (null !== r ? r : l / 2)) / (n - l), t = Math.max(Math.min(t, 1), 0), s && (t = 1 - t);
                    var o = c.minTranslate() + (c.maxTranslate() - c.minTranslate()) * t;
                    c.updateProgress(o), c.setTranslate(o), c.updateActiveIndex(), c.updateSlidesClasses()
                },
                onDragStart: function(e) {
                    var t = this,
                        c = t.params.scrollbar,
                        i = t.scrollbar,
                        s = t.$wrapperEl,
                        a = i.$el,
                        l = i.$dragEl;
                    t.scrollbar.isTouched = !0, t.scrollbar.dragStartPos = e.target === l[0] || e.target === l ? i.getPointerPosition(e) - e.target.getBoundingClientRect()[t.isHorizontal() ? "left" : "top"] : null, e.preventDefault(), e.stopPropagation(), s.transition(100), l.transition(100), i.setDragPosition(e), clearTimeout(t.scrollbar.dragTimeout), a.transition(0), c.hide && a.css("opacity", 1), t.emit("scrollbarDragStart", e)
                },
                onDragMove: function(e) {
                    var t = this.scrollbar,
                        c = this.$wrapperEl,
                        i = t.$el,
                        s = t.$dragEl;
                    this.scrollbar.isTouched && (e.preventDefault ? e.preventDefault() : e.returnValue = !1, t.setDragPosition(e), c.transition(0), i.transition(0), s.transition(0), this.emit("scrollbarDragMove", e))
                },
                onDragEnd: function(e) {
                    var t = this,
                        c = t.params.scrollbar,
                        i = t.scrollbar.$el;
                    t.scrollbar.isTouched && (t.scrollbar.isTouched = !1, c.hide && (clearTimeout(t.scrollbar.dragTimeout), t.scrollbar.dragTimeout = d.nextTick(function() {
                        i.css("opacity", 0), i.transition(400)
                    }, 1e3)), t.emit("scrollbarDragEnd", e), c.snapOnRelease && t.slideToClosest())
                },
                enableDraggable: function() {
                    var t = this;
                    if (t.params.scrollbar.el) {
                        var c = t.scrollbar,
                            i = t.touchEventsTouch,
                            s = t.touchEventsDesktop,
                            a = t.params,
                            l = c.$el[0],
                            n = !(!v.passiveListener || !a.passiveListeners) && {
                                passive: !1,
                                capture: !1
                            },
                            r = !(!v.passiveListener || !a.passiveListeners) && {
                                passive: !0,
                                capture: !1
                            };
                        v.touch ? (l.addEventListener(i.start, t.scrollbar.onDragStart, n), l.addEventListener(i.move, t.scrollbar.onDragMove, n), l.addEventListener(i.end, t.scrollbar.onDragEnd, r)) : (l.addEventListener(s.start, t.scrollbar.onDragStart, n), e.addEventListener(s.move, t.scrollbar.onDragMove, n), e.addEventListener(s.end, t.scrollbar.onDragEnd, r))
                    }
                },
                disableDraggable: function() {
                    var t = this;
                    if (t.params.scrollbar.el) {
                        var c = t.scrollbar,
                            i = t.touchEventsTouch,
                            s = t.touchEventsDesktop,
                            a = t.params,
                            l = c.$el[0],
                            n = !(!v.passiveListener || !a.passiveListeners) && {
                                passive: !1,
                                capture: !1
                            },
                            r = !(!v.passiveListener || !a.passiveListeners) && {
                                passive: !0,
                                capture: !1
                            };
                        v.touch ? (l.removeEventListener(i.start, t.scrollbar.onDragStart, n), l.removeEventListener(i.move, t.scrollbar.onDragMove, n), l.removeEventListener(i.end, t.scrollbar.onDragEnd, r)) : (l.removeEventListener(s.start, t.scrollbar.onDragStart, n), e.removeEventListener(s.move, t.scrollbar.onDragMove, n), e.removeEventListener(s.end, t.scrollbar.onDragEnd, r))
                    }
                },
                init: function() {
                    var e = this;
                    if (e.params.scrollbar.el) {
                        var t = e.scrollbar,
                            c = e.$el,
                            s = e.params.scrollbar,
                            a = i(s.el);
                        e.params.uniqueNavElements && "string" == typeof s.el && 1 < a.length && 1 === c.find(s.el).length && (a = c.find(s.el));
                        var l = a.find("." + e.params.scrollbar.dragClass);
                        0 === l.length && (l = i('<div class="' + e.params.scrollbar.dragClass + '"></div>'), a.append(l)), d.extend(t, {
                            $el: a,
                            el: a[0],
                            $dragEl: l,
                            dragEl: l[0]
                        }), s.draggable && t.enableDraggable()
                    }
                },
                destroy: function() {
                    this.scrollbar.disableDraggable()
                }
            },
            G = {
                setTransform: function(e, t) {
                    var c = this.rtl,
                        s = i(e),
                        a = c ? -1 : 1,
                        l = s.attr("data-swiper-parallax") || "0",
                        n = s.attr("data-swiper-parallax-x"),
                        r = s.attr("data-swiper-parallax-y"),
                        o = s.attr("data-swiper-parallax-scale"),
                        h = s.attr("data-swiper-parallax-opacity");
                    if (n || r ? (n = n || "0", r = r || "0") : this.isHorizontal() ? (n = l, r = "0") : (r = l, n = "0"), n = 0 <= n.indexOf("%") ? parseInt(n, 10) * t * a + "%" : n * t * a + "px", r = 0 <= r.indexOf("%") ? parseInt(r, 10) * t + "%" : r * t + "px", null != h) {
                        var d = h - (h - 1) * (1 - Math.abs(t));
                        s[0].style.opacity = d
                    }
                    if (null == o) s.transform("translate3d(" + n + ", " + r + ", 0px)");
                    else {
                        var v = o - (o - 1) * (1 - Math.abs(t));
                        s.transform("translate3d(" + n + ", " + r + ", 0px) scale(" + v + ")")
                    }
                },
                setTranslate: function() {
                    var e = this,
                        t = e.$el,
                        c = e.slides,
                        s = e.progress,
                        a = e.snapGrid;
                    t.children("[data-swiper-parallax], [data-swiper-parallax-x], [data-swiper-parallax-y], [data-swiper-parallax-opacity], [data-swiper-parallax-scale]").each(function(t, c) {
                        e.parallax.setTransform(c, s)
                    }), c.each(function(t, c) {
                        var l = c.progress;
                        1 < e.params.slidesPerGroup && "auto" !== e.params.slidesPerView && (l += Math.ceil(t / 2) - s * (a.length - 1)), l = Math.min(Math.max(l, -1), 1), i(c).find("[data-swiper-parallax], [data-swiper-parallax-x], [data-swiper-parallax-y], [data-swiper-parallax-opacity], [data-swiper-parallax-scale]").each(function(t, c) {
                            e.parallax.setTransform(c, l)
                        })
                    })
                },
                setTransition: function(e) {
                    void 0 === e && (e = this.params.speed), this.$el.find("[data-swiper-parallax], [data-swiper-parallax-x], [data-swiper-parallax-y], [data-swiper-parallax-opacity], [data-swiper-parallax-scale]").each(function(t, c) {
                        var s = i(c),
                            a = parseInt(s.attr("data-swiper-parallax-duration"), 10) || e;
                        0 === e && (a = 0), s.transition(a)
                    })
                }
            },
            F = {
                getDistanceBetweenTouches: function(e) {
                    if (e.targetTouches.length < 2) return 1;
                    var t = e.targetTouches[0].pageX,
                        c = e.targetTouches[0].pageY,
                        i = e.targetTouches[1].pageX,
                        s = e.targetTouches[1].pageY;
                    return Math.sqrt(Math.pow(i - t, 2) + Math.pow(s - c, 2))
                },
                onGestureStart: function(e) {
                    var t = this,
                        c = t.params.zoom,
                        s = t.zoom,
                        a = s.gesture;
                    if (s.fakeGestureTouched = !1, s.fakeGestureMoved = !1, !v.gestures) {
                        if ("touchstart" !== e.type || "touchstart" === e.type && e.targetTouches.length < 2) return;
                        s.fakeGestureTouched = !0, a.scaleStart = F.getDistanceBetweenTouches(e)
                    }
                    a.$slideEl && a.$slideEl.length || (a.$slideEl = i(e.target).closest(".swiper-slide"), 0 === a.$slideEl.length && (a.$slideEl = t.slides.eq(t.activeIndex)), a.$imageEl = a.$slideEl.find("img, svg, canvas"), a.$imageWrapEl = a.$imageEl.parent("." + c.containerClass), a.maxRatio = a.$imageWrapEl.attr("data-swiper-zoom") || c.maxRatio, 0 !== a.$imageWrapEl.length) ? (a.$imageEl.transition(0), t.zoom.isScaling = !0) : a.$imageEl = void 0
                },
                onGestureChange: function(e) {
                    var t = this.params.zoom,
                        c = this.zoom,
                        i = c.gesture;
                    if (!v.gestures) {
                        if ("touchmove" !== e.type || "touchmove" === e.type && e.targetTouches.length < 2) return;
                        c.fakeGestureMoved = !0, i.scaleMove = F.getDistanceBetweenTouches(e)
                    }
                    i.$imageEl && 0 !== i.$imageEl.length && (c.scale = v.gestures ? e.scale * c.currentScale : i.scaleMove / i.scaleStart * c.currentScale, c.scale > i.maxRatio && (c.scale = i.maxRatio - 1 + Math.pow(c.scale - i.maxRatio + 1, .5)), c.scale < t.minRatio && (c.scale = t.minRatio + 1 - Math.pow(t.minRatio - c.scale + 1, .5)), i.$imageEl.transform("translate3d(0,0,0) scale(" + c.scale + ")"))
                },
                onGestureEnd: function(e) {
                    var t = this.params.zoom,
                        c = this.zoom,
                        i = c.gesture;
                    if (!v.gestures) {
                        if (!c.fakeGestureTouched || !c.fakeGestureMoved) return;
                        if ("touchend" !== e.type || "touchend" === e.type && e.changedTouches.length < 2 && !M.android) return;
                        c.fakeGestureTouched = !1, c.fakeGestureMoved = !1
                    }
                    i.$imageEl && 0 !== i.$imageEl.length && (c.scale = Math.max(Math.min(c.scale, i.maxRatio), t.minRatio), i.$imageEl.transition(this.params.speed).transform("translate3d(0,0,0) scale(" + c.scale + ")"), c.currentScale = c.scale, c.isScaling = !1, 1 === c.scale && (i.$slideEl = void 0))
                },
                onTouchStart: function(e) {
                    var t = this.zoom,
                        c = t.gesture,
                        i = t.image;
                    c.$imageEl && 0 !== c.$imageEl.length && (i.isTouched || (M.android && e.preventDefault(), i.isTouched = !0, i.touchesStart.x = "touchstart" === e.type ? e.targetTouches[0].pageX : e.pageX, i.touchesStart.y = "touchstart" === e.type ? e.targetTouches[0].pageY : e.pageY))
                },
                onTouchMove: function(e) {
                    var t = this,
                        c = t.zoom,
                        i = c.gesture,
                        s = c.image,
                        a = c.velocity;
                    if (i.$imageEl && 0 !== i.$imageEl.length && (t.allowClick = !1, s.isTouched && i.$slideEl)) {
                        s.isMoved || (s.width = i.$imageEl[0].offsetWidth, s.height = i.$imageEl[0].offsetHeight, s.startX = d.getTranslate(i.$imageWrapEl[0], "x") || 0, s.startY = d.getTranslate(i.$imageWrapEl[0], "y") || 0, i.slideWidth = i.$slideEl[0].offsetWidth, i.slideHeight = i.$slideEl[0].offsetHeight, i.$imageWrapEl.transition(0), t.rtl && (s.startX = -s.startX, s.startY = -s.startY));
                        var l = s.width * c.scale,
                            n = s.height * c.scale;
                        if (!(l < i.slideWidth && n < i.slideHeight)) {
                            if (s.minX = Math.min(i.slideWidth / 2 - l / 2, 0), s.maxX = -s.minX, s.minY = Math.min(i.slideHeight / 2 - n / 2, 0), s.maxY = -s.minY, s.touchesCurrent.x = "touchmove" === e.type ? e.targetTouches[0].pageX : e.pageX, s.touchesCurrent.y = "touchmove" === e.type ? e.targetTouches[0].pageY : e.pageY, !s.isMoved && !c.isScaling) {
                                if (t.isHorizontal() && (Math.floor(s.minX) === Math.floor(s.startX) && s.touchesCurrent.x < s.touchesStart.x || Math.floor(s.maxX) === Math.floor(s.startX) && s.touchesCurrent.x > s.touchesStart.x)) return void(s.isTouched = !1);
                                if (!t.isHorizontal() && (Math.floor(s.minY) === Math.floor(s.startY) && s.touchesCurrent.y < s.touchesStart.y || Math.floor(s.maxY) === Math.floor(s.startY) && s.touchesCurrent.y > s.touchesStart.y)) return void(s.isTouched = !1)
                            }
                            e.preventDefault(), e.stopPropagation(), s.isMoved = !0, s.currentX = s.touchesCurrent.x - s.touchesStart.x + s.startX, s.currentY = s.touchesCurrent.y - s.touchesStart.y + s.startY, s.currentX < s.minX && (s.currentX = s.minX + 1 - Math.pow(s.minX - s.currentX + 1, .8)), s.currentX > s.maxX && (s.currentX = s.maxX - 1 + Math.pow(s.currentX - s.maxX + 1, .8)), s.currentY < s.minY && (s.currentY = s.minY + 1 - Math.pow(s.minY - s.currentY + 1, .8)), s.currentY > s.maxY && (s.currentY = s.maxY - 1 + Math.pow(s.currentY - s.maxY + 1, .8)), a.prevPositionX || (a.prevPositionX = s.touchesCurrent.x), a.prevPositionY || (a.prevPositionY = s.touchesCurrent.y), a.prevTime || (a.prevTime = Date.now()), a.x = (s.touchesCurrent.x - a.prevPositionX) / (Date.now() - a.prevTime) / 2, a.y = (s.touchesCurrent.y - a.prevPositionY) / (Date.now() - a.prevTime) / 2, Math.abs(s.touchesCurrent.x - a.prevPositionX) < 2 && (a.x = 0), Math.abs(s.touchesCurrent.y - a.prevPositionY) < 2 && (a.y = 0), a.prevPositionX = s.touchesCurrent.x, a.prevPositionY = s.touchesCurrent.y, a.prevTime = Date.now(), i.$imageWrapEl.transform("translate3d(" + s.currentX + "px, " + s.currentY + "px,0)")
                        }
                    }
                },
                onTouchEnd: function() {
                    var e = this.zoom,
                        t = e.gesture,
                        c = e.image,
                        i = e.velocity;
                    if (t.$imageEl && 0 !== t.$imageEl.length) {
                        if (!c.isTouched || !c.isMoved) return c.isTouched = !1, void(c.isMoved = !1);
                        c.isTouched = !1, c.isMoved = !1;
                        var s = 300,
                            a = 300,
                            l = i.x * s,
                            n = c.currentX + l,
                            r = i.y * a,
                            o = c.currentY + r;
                        0 !== i.x && (s = Math.abs((n - c.currentX) / i.x)), 0 !== i.y && (a = Math.abs((o - c.currentY) / i.y));
                        var h = Math.max(s, a);
                        c.currentX = n, c.currentY = o;
                        var d = c.width * e.scale,
                            v = c.height * e.scale;
                        c.minX = Math.min(t.slideWidth / 2 - d / 2, 0), c.maxX = -c.minX, c.minY = Math.min(t.slideHeight / 2 - v / 2, 0), c.maxY = -c.minY, c.currentX = Math.max(Math.min(c.currentX, c.maxX), c.minX), c.currentY = Math.max(Math.min(c.currentY, c.maxY), c.minY), t.$imageWrapEl.transition(h).transform("translate3d(" + c.currentX + "px, " + c.currentY + "px,0)")
                    }
                },
                onTransitionEnd: function() {
                    var e = this.zoom,
                        t = e.gesture;
                    t.$slideEl && this.previousIndex !== this.activeIndex && (t.$imageEl.transform("translate3d(0,0,0) scale(1)"), t.$imageWrapEl.transform("translate3d(0,0,0)"), e.scale = 1, e.currentScale = 1, t.$slideEl = void 0, t.$imageEl = void 0, t.$imageWrapEl = void 0)
                },
                toggle: function(e) {
                    var t = this.zoom;
                    t.scale && 1 !== t.scale ? t.out() : t.in(e)
                },
                in: function(e) {
                    var t, c, s, a, l, n, r, o, h, d, v, m, u, p, f, g, z = this,
                        C = z.zoom,
                        b = z.params.zoom,
                        M = C.gesture,
                        y = C.image;
                    M.$slideEl || (M.$slideEl = z.clickedSlide ? i(z.clickedSlide) : z.slides.eq(z.activeIndex), M.$imageEl = M.$slideEl.find("img, svg, canvas"), M.$imageWrapEl = M.$imageEl.parent("." + b.containerClass)), M.$imageEl && 0 !== M.$imageEl.length && (M.$slideEl.addClass("" + b.zoomedSlideClass), c = void 0 === y.touchesStart.x && e ? (t = "touchend" === e.type ? e.changedTouches[0].pageX : e.pageX, "touchend" === e.type ? e.changedTouches[0].pageY : e.pageY) : (t = y.touchesStart.x, y.touchesStart.y), C.scale = M.$imageWrapEl.attr("data-swiper-zoom") || b.maxRatio, C.currentScale = M.$imageWrapEl.attr("data-swiper-zoom") || b.maxRatio, e ? (f = M.$slideEl[0].offsetWidth, g = M.$slideEl[0].offsetHeight, s = M.$slideEl.offset().left + f / 2 - t, a = M.$slideEl.offset().top + g / 2 - c, r = M.$imageEl[0].offsetWidth, o = M.$imageEl[0].offsetHeight, h = r * C.scale, d = o * C.scale, u = -(v = Math.min(f / 2 - h / 2, 0)), p = -(m = Math.min(g / 2 - d / 2, 0)), (l = s * C.scale) < v && (l = v), u < l && (l = u), (n = a * C.scale) < m && (n = m), p < n && (n = p)) : n = l = 0, M.$imageWrapEl.transition(300).transform("translate3d(" + l + "px, " + n + "px,0)"), M.$imageEl.transition(300).transform("translate3d(0,0,0) scale(" + C.scale + ")"))
                },
                out: function() {
                    var e = this,
                        t = e.zoom,
                        c = e.params.zoom,
                        s = t.gesture;
                    s.$slideEl || (s.$slideEl = e.clickedSlide ? i(e.clickedSlide) : e.slides.eq(e.activeIndex), s.$imageEl = s.$slideEl.find("img, svg, canvas"), s.$imageWrapEl = s.$imageEl.parent("." + c.containerClass)), s.$imageEl && 0 !== s.$imageEl.length && (t.scale = 1, t.currentScale = 1, s.$imageWrapEl.transition(300).transform("translate3d(0,0,0)"), s.$imageEl.transition(300).transform("translate3d(0,0,0) scale(1)"), s.$slideEl.removeClass("" + c.zoomedSlideClass), s.$slideEl = void 0)
                },
                enable: function() {
                    var e = this,
                        t = e.zoom;
                    if (!t.enabled) {
                        t.enabled = !0;
                        var c = !("touchstart" !== e.touchEvents.start || !v.passiveListener || !e.params.passiveListeners) && {
                            passive: !0,
                            capture: !1
                        };
                        v.gestures ? (e.$wrapperEl.on("gesturestart", ".swiper-slide", t.onGestureStart, c), e.$wrapperEl.on("gesturechange", ".swiper-slide", t.onGestureChange, c), e.$wrapperEl.on("gestureend", ".swiper-slide", t.onGestureEnd, c)) : "touchstart" === e.touchEvents.start && (e.$wrapperEl.on(e.touchEvents.start, ".swiper-slide", t.onGestureStart, c), e.$wrapperEl.on(e.touchEvents.move, ".swiper-slide", t.onGestureChange, c), e.$wrapperEl.on(e.touchEvents.end, ".swiper-slide", t.onGestureEnd, c)), e.$wrapperEl.on(e.touchEvents.move, "." + e.params.zoom.containerClass, t.onTouchMove)
                    }
                },
                disable: function() {
                    var e = this,
                        t = e.zoom;
                    if (t.enabled) {
                        e.zoom.enabled = !1;
                        var c = !("touchstart" !== e.touchEvents.start || !v.passiveListener || !e.params.passiveListeners) && {
                            passive: !0,
                            capture: !1
                        };
                        v.gestures ? (e.$wrapperEl.off("gesturestart", ".swiper-slide", t.onGestureStart, c), e.$wrapperEl.off("gesturechange", ".swiper-slide", t.onGestureChange, c), e.$wrapperEl.off("gestureend", ".swiper-slide", t.onGestureEnd, c)) : "touchstart" === e.touchEvents.start && (e.$wrapperEl.off(e.touchEvents.start, ".swiper-slide", t.onGestureStart, c), e.$wrapperEl.off(e.touchEvents.move, ".swiper-slide", t.onGestureChange, c), e.$wrapperEl.off(e.touchEvents.end, ".swiper-slide", t.onGestureEnd, c)), e.$wrapperEl.off(e.touchEvents.move, "." + e.params.zoom.containerClass, t.onTouchMove)
                    }
                }
            },
            j = {
                loadInSlide: function(e, t) {
                    void 0 === t && (t = !0);
                    var c = this,
                        s = c.params.lazy;
                    if (void 0 !== e && 0 !== c.slides.length) {
                        var a = c.virtual && c.params.virtual.enabled ? c.$wrapperEl.children("." + c.params.slideClass + '[data-swiper-slide-index="' + e + '"]') : c.slides.eq(e),
                            l = a.find("." + s.elementClass + ":not(." + s.loadedClass + "):not(." + s.loadingClass + ")");
                        !a.hasClass(s.elementClass) || a.hasClass(s.loadedClass) || a.hasClass(s.loadingClass) || (l = l.add(a[0])), 0 !== l.length && l.each(function(e, l) {
                            var n = i(l);
                            n.addClass(s.loadingClass);
                            var r = n.attr("data-background"),
                                o = n.attr("data-src"),
                                h = n.attr("data-srcset"),
                                d = n.attr("data-sizes");
                            c.loadImage(n[0], o || r, h, d, !1, function() {
                                if (null != c && c && (!c || c.params) && !c.destroyed) {
                                    if (r ? (n.css("background-image", 'url("' + r + '")'), n.removeAttr("data-background")) : (h && (n.attr("srcset", h), n.removeAttr("data-srcset")), d && (n.attr("sizes", d), n.removeAttr("data-sizes")), o && (n.attr("src", o), n.removeAttr("data-src"))), n.addClass(s.loadedClass).removeClass(s.loadingClass), a.find("." + s.preloaderClass).remove(), c.params.loop && t) {
                                        var e = a.attr("data-swiper-slide-index");
                                        if (a.hasClass(c.params.slideDuplicateClass)) {
                                            var i = c.$wrapperEl.children('[data-swiper-slide-index="' + e + '"]:not(.' + c.params.slideDuplicateClass + ")");
                                            c.lazy.loadInSlide(i.index(), !1)
                                        } else {
                                            var l = c.$wrapperEl.children("." + c.params.slideDuplicateClass + '[data-swiper-slide-index="' + e + '"]');
                                            c.lazy.loadInSlide(l.index(), !1)
                                        }
                                    }
                                    c.emit("lazyImageReady", a[0], n[0])
                                }
                            }), c.emit("lazyImageLoad", a[0], n[0])
                        })
                    }
                },
                load: function() {
                    var e = this,
                        t = e.$wrapperEl,
                        c = e.params,
                        s = e.slides,
                        a = e.activeIndex,
                        l = e.virtual && c.virtual.enabled,
                        n = c.lazy,
                        r = c.slidesPerView;

                    function o(e) {
                        if (l) {
                            if (t.children("." + c.slideClass + '[data-swiper-slide-index="' + e + '"]').length) return !0
                        } else if (s[e]) return !0;
                        return !1
                    }

                    function h(e) {
                        return l ? i(e).attr("data-swiper-slide-index") : i(e).index()
                    }
                    if ("auto" === r && (r = 0), e.lazy.initialImageLoaded || (e.lazy.initialImageLoaded = !0), e.params.watchSlidesVisibility) t.children("." + c.slideVisibleClass).each(function(t, c) {
                        var s = l ? i(c).attr("data-swiper-slide-index") : i(c).index();
                        e.lazy.loadInSlide(s)
                    });
                    else if (1 < r)
                        for (var d = a; d < a + r; d += 1) o(d) && e.lazy.loadInSlide(d);
                    else e.lazy.loadInSlide(a);
                    if (n.loadPrevNext)
                        if (1 < r || n.loadPrevNextAmount && 1 < n.loadPrevNextAmount) {
                            for (var v = n.loadPrevNextAmount, m = r, u = Math.min(a + m + Math.max(v, m), s.length), p = Math.max(a - Math.max(m, v), 0), f = a + r; f < u; f += 1) o(f) && e.lazy.loadInSlide(f);
                            for (var g = p; g < a; g += 1) o(g) && e.lazy.loadInSlide(g)
                        } else {
                            var z = t.children("." + c.slideNextClass);
                            0 < z.length && e.lazy.loadInSlide(h(z));
                            var C = t.children("." + c.slidePrevClass);
                            0 < C.length && e.lazy.loadInSlide(h(C))
                        }
                }
            },
            X = {
                LinearSpline: function(e, t) {
                    var c, i, s, a, l;
                    return this.x = e, this.y = t, this.lastIndex = e.length - 1, this.interpolate = function(e) {
                        return e ? (l = function(e, t) {
                            for (i = -1, c = e.length; 1 < c - i;) e[s = c + i >> 1] <= t ? i = s : c = s;
                            return c
                        }(this.x, e), a = l - 1, (e - this.x[a]) * (this.y[l] - this.y[a]) / (this.x[l] - this.x[a]) + this.y[a]) : 0
                    }, this
                },
                getInterpolateFunction: function(e) {
                    var t = this;
                    t.controller.spline || (t.controller.spline = t.params.loop ? new X.LinearSpline(t.slidesGrid, e.slidesGrid) : new X.LinearSpline(t.snapGrid, e.snapGrid))
                },
                setTranslate: function(e, t) {
                    var c, i, s = this,
                        a = s.controller.control;

                    function l(e) {
                        var t = s.rtlTranslate ? -s.translate : s.translate;
                        "slide" === s.params.controller.by && (s.controller.getInterpolateFunction(e), i = -s.controller.spline.interpolate(-t)), i && "container" !== s.params.controller.by || (c = (e.maxTranslate() - e.minTranslate()) / (s.maxTranslate() - s.minTranslate()), i = (t - s.minTranslate()) * c + e.minTranslate()), s.params.controller.inverse && (i = e.maxTranslate() - i), e.updateProgress(i), e.setTranslate(i, s), e.updateActiveIndex(), e.updateSlidesClasses()
                    }
                    if (Array.isArray(a))
                        for (var n = 0; n < a.length; n += 1) a[n] !== t && a[n] instanceof L && l(a[n]);
                    else a instanceof L && t !== a && l(a)
                },
                setTransition: function(e, t) {
                    var c, i = this,
                        s = i.controller.control;

                    function a(t) {
                        t.setTransition(e, i), 0 !== e && (t.transitionStart(), t.params.autoHeight && d.nextTick(function() {
                            t.updateAutoHeight()
                        }), t.$wrapperEl.transitionEnd(function() {
                            s && (t.params.loop && "slide" === i.params.controller.by && t.loopFix(), t.transitionEnd())
                        }))
                    }
                    if (Array.isArray(s))
                        for (c = 0; c < s.length; c += 1) s[c] !== t && s[c] instanceof L && a(s[c]);
                    else s instanceof L && t !== s && a(s)
                }
            },
            Y = {
                makeElFocusable: function(e) {
                    return e.attr("tabIndex", "0"), e
                },
                addElRole: function(e, t) {
                    return e.attr("role", t), e
                },
                addElLabel: function(e, t) {
                    return e.attr("aria-label", t), e
                },
                disableEl: function(e) {
                    return e.attr("aria-disabled", !0), e
                },
                enableEl: function(e) {
                    return e.attr("aria-disabled", !1), e
                },
                onEnterKey: function(e) {
                    var t = this,
                        c = t.params.a11y;
                    if (13 === e.keyCode) {
                        var s = i(e.target);
                        t.navigation && t.navigation.$nextEl && s.is(t.navigation.$nextEl) && (t.isEnd && !t.params.loop || t.slideNext(), t.isEnd ? t.a11y.notify(c.lastSlideMessage) : t.a11y.notify(c.nextSlideMessage)), t.navigation && t.navigation.$prevEl && s.is(t.navigation.$prevEl) && (t.isBeginning && !t.params.loop || t.slidePrev(), t.isBeginning ? t.a11y.notify(c.firstSlideMessage) : t.a11y.notify(c.prevSlideMessage)), t.pagination && s.is("." + t.params.pagination.bulletClass) && s[0].click()
                    }
                },
                notify: function(e) {
                    var t = this.a11y.liveRegion;
                    0 !== t.length && (t.html(""), t.html(e))
                },
                updateNavigation: function() {
                    var e = this;
                    if (!e.params.loop) {
                        var t = e.navigation,
                            c = t.$nextEl,
                            i = t.$prevEl;
                        i && 0 < i.length && (e.isBeginning ? e.a11y.disableEl(i) : e.a11y.enableEl(i)), c && 0 < c.length && (e.isEnd ? e.a11y.disableEl(c) : e.a11y.enableEl(c))
                    }
                },
                updatePagination: function() {
                    var e = this,
                        t = e.params.a11y;
                    e.pagination && e.params.pagination.clickable && e.pagination.bullets && e.pagination.bullets.length && e.pagination.bullets.each(function(c, s) {
                        var a = i(s);
                        e.a11y.makeElFocusable(a), e.a11y.addElRole(a, "button"), e.a11y.addElLabel(a, t.paginationBulletMessage.replace(/{{index}}/, a.index() + 1))
                    })
                },
                init: function() {
                    var e = this;
                    e.$el.append(e.a11y.liveRegion);
                    var t, c, i = e.params.a11y;
                    e.navigation && e.navigation.$nextEl && (t = e.navigation.$nextEl), e.navigation && e.navigation.$prevEl && (c = e.navigation.$prevEl), t && (e.a11y.makeElFocusable(t), e.a11y.addElRole(t, "button"), e.a11y.addElLabel(t, i.nextSlideMessage), t.on("keydown", e.a11y.onEnterKey)), c && (e.a11y.makeElFocusable(c), e.a11y.addElRole(c, "button"), e.a11y.addElLabel(c, i.prevSlideMessage), c.on("keydown", e.a11y.onEnterKey)), e.pagination && e.params.pagination.clickable && e.pagination.bullets && e.pagination.bullets.length && e.pagination.$el.on("keydown", "." + e.params.pagination.bulletClass, e.a11y.onEnterKey)
                },
                destroy: function() {
                    var e, t, c = this;
                    c.a11y.liveRegion && 0 < c.a11y.liveRegion.length && c.a11y.liveRegion.remove(), c.navigation && c.navigation.$nextEl && (e = c.navigation.$nextEl), c.navigation && c.navigation.$prevEl && (t = c.navigation.$prevEl), e && e.off("keydown", c.a11y.onEnterKey), t && t.off("keydown", c.a11y.onEnterKey), c.pagination && c.params.pagination.clickable && c.pagination.bullets && c.pagination.bullets.length && c.pagination.$el.off("keydown", "." + c.params.pagination.bulletClass, c.a11y.onEnterKey)
                }
            },
            q = {
                init: function() {
                    var e = this;
                    if (e.params.history) {
                        if (!t.history || !t.history.pushState) return e.params.history.enabled = !1, void(e.params.hashNavigation.enabled = !0);
                        var c = e.history;
                        c.initialized = !0, c.paths = q.getPathValues(), (c.paths.key || c.paths.value) && (c.scrollToSlide(0, c.paths.value, e.params.runCallbacksOnInit), e.params.history.replaceState || t.addEventListener("popstate", e.history.setHistoryPopState))
                    }
                },
                destroy: function() {
                    this.params.history.replaceState || t.removeEventListener("popstate", this.history.setHistoryPopState)
                },
                setHistoryPopState: function() {
                    this.history.paths = q.getPathValues(), this.history.scrollToSlide(this.params.speed, this.history.paths.value, !1)
                },
                getPathValues: function() {
                    var e = t.location.pathname.slice(1).split("/").filter(function(e) {
                            return "" !== e
                        }),
                        c = e.length;
                    return {
                        key: e[c - 2],
                        value: e[c - 1]
                    }
                },
                setHistory: function(e, c) {
                    if (this.history.initialized && this.params.history.enabled) {
                        var i = this.slides.eq(c),
                            s = q.slugify(i.attr("data-history"));
                        t.location.pathname.includes(e) || (s = e + "/" + s);
                        var a = t.history.state;
                        a && a.value === s || (this.params.history.replaceState ? t.history.replaceState({
                            value: s
                        }, null, s) : t.history.pushState({
                            value: s
                        }, null, s))
                    }
                },
                slugify: function(e) {
                    return e.toString().replace(/\s+/g, "-").replace(/[^\w-]+/g, "").replace(/--+/g, "-").replace(/^-+/, "").replace(/-+$/, "")
                },
                scrollToSlide: function(e, t, c) {
                    var i = this;
                    if (t)
                        for (var s = 0, a = i.slides.length; s < a; s += 1) {
                            var l = i.slides.eq(s);
                            if (q.slugify(l.attr("data-history")) === t && !l.hasClass(i.params.slideDuplicateClass)) {
                                var n = l.index();
                                i.slideTo(n, e, c)
                            }
                        } else i.slideTo(0, e, c)
                }
            },
            R = {
                onHashCange: function() {
                    var t = this,
                        c = e.location.hash.replace("#", "");
                    if (c !== t.slides.eq(t.activeIndex).attr("data-hash")) {
                        var i = t.$wrapperEl.children("." + t.params.slideClass + '[data-hash="' + c + '"]').index();
                        if (void 0 === i) return;
                        t.slideTo(i)
                    }
                },
                setHash: function() {
                    var c = this;
                    if (c.hashNavigation.initialized && c.params.hashNavigation.enabled)
                        if (c.params.hashNavigation.replaceState && t.history && t.history.replaceState) t.history.replaceState(null, null, "#" + c.slides.eq(c.activeIndex).attr("data-hash") || "");
                        else {
                            var i = c.slides.eq(c.activeIndex),
                                s = i.attr("data-hash") || i.attr("data-history");
                            e.location.hash = s || ""
                        }
                },
                init: function() {
                    var c = this;
                    if (!(!c.params.hashNavigation.enabled || c.params.history && c.params.history.enabled)) {
                        c.hashNavigation.initialized = !0;
                        var s = e.location.hash.replace("#", "");
                        if (s)
                            for (var a = 0, l = c.slides.length; a < l; a += 1) {
                                var n = c.slides.eq(a);
                                if ((n.attr("data-hash") || n.attr("data-history")) === s && !n.hasClass(c.params.slideDuplicateClass)) {
                                    var r = n.index();
                                    c.slideTo(r, 0, c.params.runCallbacksOnInit, !0)
                                }
                            }
                        c.params.hashNavigation.watchState && i(t).on("hashchange", c.hashNavigation.onHashCange)
                    }
                },
                destroy: function() {
                    this.params.hashNavigation.watchState && i(t).off("hashchange", this.hashNavigation.onHashCange)
                }
            },
            W = {
                run: function() {
                    var e = this,
                        t = e.slides.eq(e.activeIndex),
                        c = e.params.autoplay.delay;
                    t.attr("data-swiper-autoplay") && (c = t.attr("data-swiper-autoplay") || e.params.autoplay.delay), clearTimeout(e.autoplay.timeout), e.autoplay.timeout = d.nextTick(function() {
                        e.params.autoplay.reverseDirection ? e.params.loop ? (e.loopFix(), e.slidePrev(e.params.speed, !0, !0), e.emit("autoplay")) : e.isBeginning ? e.params.autoplay.stopOnLastSlide ? e.autoplay.stop() : (e.slideTo(e.slides.length - 1, e.params.speed, !0, !0), e.emit("autoplay")) : (e.slidePrev(e.params.speed, !0, !0), e.emit("autoplay")) : e.params.loop ? (e.loopFix(), e.slideNext(e.params.speed, !0, !0), e.emit("autoplay")) : e.isEnd ? e.params.autoplay.stopOnLastSlide ? e.autoplay.stop() : (e.slideTo(0, e.params.speed, !0, !0), e.emit("autoplay")) : (e.slideNext(e.params.speed, !0, !0), e.emit("autoplay"))
                    }, c)
                },
                start: function() {
                    var e = this;
                    return void 0 === e.autoplay.timeout && !e.autoplay.running && (e.autoplay.running = !0, e.emit("autoplayStart"), e.autoplay.run(), !0)
                },
                stop: function() {
                    var e = this;
                    return !!e.autoplay.running && void 0 !== e.autoplay.timeout && (e.autoplay.timeout && (clearTimeout(e.autoplay.timeout), e.autoplay.timeout = void 0), e.autoplay.running = !1, e.emit("autoplayStop"), !0)
                },
                pause: function(e) {
                    var t = this;
                    t.autoplay.running && (t.autoplay.paused || (t.autoplay.timeout && clearTimeout(t.autoplay.timeout), t.autoplay.paused = !0, 0 !== e && t.params.autoplay.waitForTransition ? (t.$wrapperEl[0].addEventListener("transitionend", t.autoplay.onTransitionEnd), t.$wrapperEl[0].addEventListener("webkitTransitionEnd", t.autoplay.onTransitionEnd)) : (t.autoplay.paused = !1, t.autoplay.run())))
                }
            },
            U = {
                setTranslate: function() {
                    for (var e = this, t = e.slides, c = 0; c < t.length; c += 1) {
                        var i = e.slides.eq(c),
                            s = -i[0].swiperSlideOffset;
                        e.params.virtualTranslate || (s -= e.translate);
                        var a = 0;
                        e.isHorizontal() || (a = s, s = 0);
                        var l = e.params.fadeEffect.crossFade ? Math.max(1 - Math.abs(i[0].progress), 0) : 1 + Math.min(Math.max(i[0].progress, -1), 0);
                        i.css({
                            opacity: l
                        }).transform("translate3d(" + s + "px, " + a + "px, 0px)")
                    }
                },
                setTransition: function(e) {
                    var t = this,
                        c = t.slides,
                        i = t.$wrapperEl;
                    if (c.transition(e), t.params.virtualTranslate && 0 !== e) {
                        var s = !1;
                        c.transitionEnd(function() {
                            if (!s && t && !t.destroyed) {
                                s = !0, t.animating = !1;
                                for (var e = ["webkitTransitionEnd", "transitionend"], c = 0; c < e.length; c += 1) i.trigger(e[c])
                            }
                        })
                    }
                }
            },
            K = {
                setTranslate: function() {
                    var e, t = this,
                        c = t.$el,
                        s = t.$wrapperEl,
                        a = t.slides,
                        l = t.width,
                        n = t.height,
                        r = t.rtlTranslate,
                        o = t.size,
                        h = t.params.cubeEffect,
                        d = t.isHorizontal(),
                        v = t.virtual && t.params.virtual.enabled,
                        u = 0;
                    h.shadow && (d ? (0 === (e = s.find(".swiper-cube-shadow")).length && (e = i('<div class="swiper-cube-shadow"></div>'), s.append(e)), e.css({
                        height: l + "px"
                    })) : 0 === (e = c.find(".swiper-cube-shadow")).length && (e = i('<div class="swiper-cube-shadow"></div>'), c.append(e)));
                    for (var p = 0; p < a.length; p += 1) {
                        var f = a.eq(p),
                            g = p;
                        v && (g = parseInt(f.attr("data-swiper-slide-index"), 10));
                        var z = 90 * g,
                            C = Math.floor(z / 360);
                        r && (z = -z, C = Math.floor(-z / 360));
                        var b = Math.max(Math.min(f[0].progress, 1), -1),
                            M = 0,
                            y = 0,
                            w = 0;
                        g % 4 == 0 ? (M = 4 * -C * o, w = 0) : (g - 1) % 4 == 0 ? (M = 0, w = 4 * -C * o) : (g - 2) % 4 == 0 ? (M = o + 4 * C * o, w = o) : (g - 3) % 4 == 0 && (M = -o, w = 3 * o + 4 * o * C), r && (M = -M), d || (y = M, M = 0);
                        var H = "rotateX(" + (d ? 0 : -z) + "deg) rotateY(" + (d ? z : 0) + "deg) translate3d(" + M + "px, " + y + "px, " + w + "px)";
                        if (b <= 1 && -1 < b && (u = 90 * g + 90 * b, r && (u = 90 * -g - 90 * b)), f.transform(H), h.slideShadows) {
                            var V = d ? f.find(".swiper-slide-shadow-left") : f.find(".swiper-slide-shadow-top"),
                                L = d ? f.find(".swiper-slide-shadow-right") : f.find(".swiper-slide-shadow-bottom");
                            0 === V.length && (V = i('<div class="swiper-slide-shadow-' + (d ? "left" : "top") + '"></div>'), f.append(V)), 0 === L.length && (L = i('<div class="swiper-slide-shadow-' + (d ? "right" : "bottom") + '"></div>'), f.append(L)), V.length && (V[0].style.opacity = Math.max(-b, 0)), L.length && (L[0].style.opacity = Math.max(b, 0))
                        }
                    }
                    if (s.css({
                            "-webkit-transform-origin": "50% 50% -" + o / 2 + "px",
                            "-moz-transform-origin": "50% 50% -" + o / 2 + "px",
                            "-ms-transform-origin": "50% 50% -" + o / 2 + "px",
                            "transform-origin": "50% 50% -" + o / 2 + "px"
                        }), h.shadow)
                        if (d) e.transform("translate3d(0px, " + (l / 2 + h.shadowOffset) + "px, " + -l / 2 + "px) rotateX(90deg) rotateZ(0deg) scale(" + h.shadowScale + ")");
                        else {
                            var x = Math.abs(u) - 90 * Math.floor(Math.abs(u) / 90),
                                S = 1.5 - (Math.sin(2 * x * Math.PI / 360) / 2 + Math.cos(2 * x * Math.PI / 360) / 2),
                                T = h.shadowScale,
                                k = h.shadowScale / S,
                                E = h.shadowOffset;
                            e.transform("scale3d(" + T + ", 1, " + k + ") translate3d(0px, " + (n / 2 + E) + "px, " + -n / 2 / k + "px) rotateX(-90deg)")
                        } var $ = m.isSafari || m.isUiWebView ? -o / 2 : 0;
                    s.transform("translate3d(0px,0," + $ + "px) rotateX(" + (t.isHorizontal() ? 0 : u) + "deg) rotateY(" + (t.isHorizontal() ? -u : 0) + "deg)")
                },
                setTransition: function(e) {
                    var t = this.$el;
                    this.slides.transition(e).find(".swiper-slide-shadow-top, .swiper-slide-shadow-right, .swiper-slide-shadow-bottom, .swiper-slide-shadow-left").transition(e), this.params.cubeEffect.shadow && !this.isHorizontal() && t.find(".swiper-cube-shadow").transition(e)
                }
            },
            Z = {
                setTranslate: function() {
                    for (var e = this, t = e.slides, c = e.rtlTranslate, s = 0; s < t.length; s += 1) {
                        var a = t.eq(s),
                            l = a[0].progress;
                        e.params.flipEffect.limitRotation && (l = Math.max(Math.min(a[0].progress, 1), -1));
                        var n = -180 * l,
                            r = 0,
                            o = -a[0].swiperSlideOffset,
                            h = 0;
                        if (e.isHorizontal() ? c && (n = -n) : (h = o, r = -n, n = o = 0), a[0].style.zIndex = -Math.abs(Math.round(l)) + t.length, e.params.flipEffect.slideShadows) {
                            var d = e.isHorizontal() ? a.find(".swiper-slide-shadow-left") : a.find(".swiper-slide-shadow-top"),
                                v = e.isHorizontal() ? a.find(".swiper-slide-shadow-right") : a.find(".swiper-slide-shadow-bottom");
                            0 === d.length && (d = i('<div class="swiper-slide-shadow-' + (e.isHorizontal() ? "left" : "top") + '"></div>'), a.append(d)), 0 === v.length && (v = i('<div class="swiper-slide-shadow-' + (e.isHorizontal() ? "right" : "bottom") + '"></div>'), a.append(v)), d.length && (d[0].style.opacity = Math.max(-l, 0)), v.length && (v[0].style.opacity = Math.max(l, 0))
                        }
                        a.transform("translate3d(" + o + "px, " + h + "px, 0px) rotateX(" + r + "deg) rotateY(" + n + "deg)")
                    }
                },
                setTransition: function(e) {
                    var t = this,
                        c = t.slides,
                        i = t.activeIndex,
                        s = t.$wrapperEl;
                    if (c.transition(e).find(".swiper-slide-shadow-top, .swiper-slide-shadow-right, .swiper-slide-shadow-bottom, .swiper-slide-shadow-left").transition(e), t.params.virtualTranslate && 0 !== e) {
                        var a = !1;
                        c.eq(i).transitionEnd(function() {
                            if (!a && t && !t.destroyed) {
                                a = !0, t.animating = !1;
                                for (var e = ["webkitTransitionEnd", "transitionend"], c = 0; c < e.length; c += 1) s.trigger(e[c])
                            }
                        })
                    }
                }
            },
            Q = {
                setTranslate: function() {
                    for (var e = this, t = e.width, c = e.height, s = e.slides, a = e.$wrapperEl, l = e.slidesSizesGrid, n = e.params.coverflowEffect, r = e.isHorizontal(), o = e.translate, h = r ? t / 2 - o : c / 2 - o, d = r ? n.rotate : -n.rotate, m = n.depth, u = 0, p = s.length; u < p; u += 1) {
                        var f = s.eq(u),
                            g = l[u],
                            z = (h - f[0].swiperSlideOffset - g / 2) / g * n.modifier,
                            C = r ? d * z : 0,
                            b = r ? 0 : d * z,
                            M = -m * Math.abs(z),
                            y = r ? 0 : n.stretch * z,
                            w = r ? n.stretch * z : 0;
                        Math.abs(w) < .001 && (w = 0), Math.abs(y) < .001 && (y = 0), Math.abs(M) < .001 && (M = 0), Math.abs(C) < .001 && (C = 0), Math.abs(b) < .001 && (b = 0);
                        var H = "translate3d(" + w + "px," + y + "px," + M + "px)  rotateX(" + b + "deg) rotateY(" + C + "deg)";
                        if (f.transform(H), f[0].style.zIndex = 1 - Math.abs(Math.round(z)), n.slideShadows) {
                            var V = r ? f.find(".swiper-slide-shadow-left") : f.find(".swiper-slide-shadow-top"),
                                L = r ? f.find(".swiper-slide-shadow-right") : f.find(".swiper-slide-shadow-bottom");
                            0 === V.length && (V = i('<div class="swiper-slide-shadow-' + (r ? "left" : "top") + '"></div>'), f.append(V)), 0 === L.length && (L = i('<div class="swiper-slide-shadow-' + (r ? "right" : "bottom") + '"></div>'), f.append(L)), V.length && (V[0].style.opacity = 0 < z ? z : 0), L.length && (L[0].style.opacity = 0 < -z ? -z : 0)
                        }
                    }(v.pointerEvents || v.prefixedPointerEvents) && (a[0].style.perspectiveOrigin = h + "px 50%")
                },
                setTransition: function(e) {
                    this.slides.transition(e).find(".swiper-slide-shadow-top, .swiper-slide-shadow-right, .swiper-slide-shadow-bottom, .swiper-slide-shadow-left").transition(e)
                }
            },
            J = {
                init: function() {
                    var e = this,
                        t = e.params.thumbs,
                        c = e.constructor;
                    t.swiper instanceof c ? (e.thumbs.swiper = t.swiper, d.extend(e.thumbs.swiper.originalParams, {
                        watchSlidesProgress: !0,
                        slideToClickedSlide: !1
                    }), d.extend(e.thumbs.swiper.params, {
                        watchSlidesProgress: !0,
                        slideToClickedSlide: !1
                    })) : d.isObject(t.swiper) && (e.thumbs.swiper = new c(d.extend({}, t.swiper, {
                        watchSlidesVisibility: !0,
                        watchSlidesProgress: !0,
                        slideToClickedSlide: !1
                    })), e.thumbs.swiperCreated = !0), e.thumbs.swiper.$el.addClass(e.params.thumbs.thumbsContainerClass), e.thumbs.swiper.on("tap", e.thumbs.onThumbClick)
                },
                onThumbClick: function() {
                    var e = this,
                        t = e.thumbs.swiper;
                    if (t) {
                        var c = t.clickedIndex,
                            s = t.clickedSlide;
                        if (!(s && i(s).hasClass(e.params.thumbs.slideThumbActiveClass) || null == c)) {
                            var a;
                            if (a = t.params.loop ? parseInt(i(t.clickedSlide).attr("data-swiper-slide-index"), 10) : c, e.params.loop) {
                                var l = e.activeIndex;
                                e.slides.eq(l).hasClass(e.params.slideDuplicateClass) && (e.loopFix(), e._clientLeft = e.$wrapperEl[0].clientLeft, l = e.activeIndex);
                                var n = e.slides.eq(l).prevAll('[data-swiper-slide-index="' + a + '"]').eq(0).index(),
                                    r = e.slides.eq(l).nextAll('[data-swiper-slide-index="' + a + '"]').eq(0).index();
                                a = void 0 === n ? r : void 0 === r ? n : r - l < l - n ? r : n
                            }
                            e.slideTo(a)
                        }
                    }
                },
                update: function(e) {
                    var t = this,
                        c = t.thumbs.swiper;
                    if (c) {
                        var i = "auto" === c.params.slidesPerView ? c.slidesPerViewDynamic() : c.params.slidesPerView;
                        if (t.realIndex !== c.realIndex) {
                            var s, a = c.activeIndex;
                            if (c.params.loop) {
                                c.slides.eq(a).hasClass(c.params.slideDuplicateClass) && (c.loopFix(), c._clientLeft = c.$wrapperEl[0].clientLeft, a = c.activeIndex);
                                var l = c.slides.eq(a).prevAll('[data-swiper-slide-index="' + t.realIndex + '"]').eq(0).index(),
                                    n = c.slides.eq(a).nextAll('[data-swiper-slide-index="' + t.realIndex + '"]').eq(0).index();
                                s = void 0 === l ? n : void 0 === n ? l : n - a == a - l ? a : n - a < a - l ? n : l
                            } else s = t.realIndex;
                            c.visibleSlidesIndexes && c.visibleSlidesIndexes.indexOf(s) < 0 && (c.params.centeredSlides ? s = a < s ? s - Math.floor(i / 2) + 1 : s + Math.floor(i / 2) - 1 : a < s && (s = s - i + 1), c.slideTo(s, e ? 0 : void 0))
                        }
                        var r = 1,
                            o = t.params.thumbs.slideThumbActiveClass;
                        if (1 < t.params.slidesPerView && !t.params.centeredSlides && (r = t.params.slidesPerView), c.slides.removeClass(o), c.params.loop || c.params.virtual)
                            for (var h = 0; h < r; h += 1) c.$wrapperEl.children('[data-swiper-slide-index="' + (t.realIndex + h) + '"]').addClass(o);
                        else
                            for (var d = 0; d < r; d += 1) c.slides.eq(t.realIndex + d).addClass(o)
                    }
                }
            },
            ee = [x, S, T, k, $, P, O, {
                name: "mousewheel",
                params: {
                    mousewheel: {
                        enabled: !1,
                        releaseOnEdges: !1,
                        invert: !1,
                        forceToAxis: !1,
                        sensitivity: 1,
                        eventsTarged: "container"
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        mousewheel: {
                            enabled: !1,
                            enable: D.enable.bind(e),
                            disable: D.disable.bind(e),
                            handle: D.handle.bind(e),
                            handleMouseEnter: D.handleMouseEnter.bind(e),
                            handleMouseLeave: D.handleMouseLeave.bind(e),
                            lastScrollTime: d.now()
                        }
                    })
                },
                on: {
                    init: function() {
                        this.params.mousewheel.enabled && this.mousewheel.enable()
                    },
                    destroy: function() {
                        this.mousewheel.enabled && this.mousewheel.disable()
                    }
                }
            }, {
                name: "navigation",
                params: {
                    navigation: {
                        nextEl: null,
                        prevEl: null,
                        hideOnClick: !1,
                        disabledClass: "swiper-button-disabled",
                        hiddenClass: "swiper-button-hidden",
                        lockClass: "swiper-button-lock"
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        navigation: {
                            init: B.init.bind(e),
                            update: B.update.bind(e),
                            destroy: B.destroy.bind(e),
                            onNextClick: B.onNextClick.bind(e),
                            onPrevClick: B.onPrevClick.bind(e)
                        }
                    })
                },
                on: {
                    init: function() {
                        this.navigation.init(), this.navigation.update()
                    },
                    toEdge: function() {
                        this.navigation.update()
                    },
                    fromEdge: function() {
                        this.navigation.update()
                    },
                    destroy: function() {
                        this.navigation.destroy()
                    },
                    click: function(e) {
                        var t, c = this,
                            s = c.navigation,
                            a = s.$nextEl,
                            l = s.$prevEl;
                        !c.params.navigation.hideOnClick || i(e.target).is(l) || i(e.target).is(a) || (a ? t = a.hasClass(c.params.navigation.hiddenClass) : l && (t = l.hasClass(c.params.navigation.hiddenClass)), !0 === t ? c.emit("navigationShow", c) : c.emit("navigationHide", c), a && a.toggleClass(c.params.navigation.hiddenClass), l && l.toggleClass(c.params.navigation.hiddenClass))
                    }
                }
            }, {
                name: "pagination",
                params: {
                    pagination: {
                        el: null,
                        bulletElement: "span",
                        clickable: !1,
                        hideOnClick: !1,
                        renderBullet: null,
                        renderProgressbar: null,
                        renderFraction: null,
                        renderCustom: null,
                        progressbarOpposite: !1,
                        type: "bullets",
                        dynamicBullets: !1,
                        dynamicMainBullets: 1,
                        formatFractionCurrent: function(e) {
                            return e
                        },
                        formatFractionTotal: function(e) {
                            return e
                        },
                        bulletClass: "swiper-pagination-bullet",
                        bulletActiveClass: "swiper-pagination-bullet-active",
                        modifierClass: "swiper-pagination-",
                        currentClass: "swiper-pagination-current",
                        totalClass: "swiper-pagination-total",
                        hiddenClass: "swiper-pagination-hidden",
                        progressbarFillClass: "swiper-pagination-progressbar-fill",
                        progressbarOppositeClass: "swiper-pagination-progressbar-opposite",
                        clickableClass: "swiper-pagination-clickable",
                        lockClass: "swiper-pagination-lock"
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        pagination: {
                            init: N.init.bind(e),
                            render: N.render.bind(e),
                            update: N.update.bind(e),
                            destroy: N.destroy.bind(e),
                            dynamicBulletIndex: 0
                        }
                    })
                },
                on: {
                    init: function() {
                        this.pagination.init(), this.pagination.render(), this.pagination.update()
                    },
                    activeIndexChange: function() {
                        this.params.loop ? this.pagination.update() : void 0 === this.snapIndex && this.pagination.update()
                    },
                    snapIndexChange: function() {
                        this.params.loop || this.pagination.update()
                    },
                    slidesLengthChange: function() {
                        this.params.loop && (this.pagination.render(), this.pagination.update())
                    },
                    snapGridLengthChange: function() {
                        this.params.loop || (this.pagination.render(), this.pagination.update())
                    },
                    destroy: function() {
                        this.pagination.destroy()
                    },
                    click: function(e) {
                        var t = this;
                        t.params.pagination.el && t.params.pagination.hideOnClick && 0 < t.pagination.$el.length && !i(e.target).hasClass(t.params.pagination.bulletClass) && (!0 === t.pagination.$el.hasClass(t.params.pagination.hiddenClass) ? t.emit("paginationShow", t) : t.emit("paginationHide", t), t.pagination.$el.toggleClass(t.params.pagination.hiddenClass))
                    }
                }
            }, {
                name: "scrollbar",
                params: {
                    scrollbar: {
                        el: null,
                        dragSize: "auto",
                        hide: !1,
                        draggable: !1,
                        snapOnRelease: !0,
                        lockClass: "swiper-scrollbar-lock",
                        dragClass: "swiper-scrollbar-drag"
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        scrollbar: {
                            init: _.init.bind(e),
                            destroy: _.destroy.bind(e),
                            updateSize: _.updateSize.bind(e),
                            setTranslate: _.setTranslate.bind(e),
                            setTransition: _.setTransition.bind(e),
                            enableDraggable: _.enableDraggable.bind(e),
                            disableDraggable: _.disableDraggable.bind(e),
                            setDragPosition: _.setDragPosition.bind(e),
                            getPointerPosition: _.getPointerPosition.bind(e),
                            onDragStart: _.onDragStart.bind(e),
                            onDragMove: _.onDragMove.bind(e),
                            onDragEnd: _.onDragEnd.bind(e),
                            isTouched: !1,
                            timeout: null,
                            dragTimeout: null
                        }
                    })
                },
                on: {
                    init: function() {
                        this.scrollbar.init(), this.scrollbar.updateSize(), this.scrollbar.setTranslate()
                    },
                    update: function() {
                        this.scrollbar.updateSize()
                    },
                    resize: function() {
                        this.scrollbar.updateSize()
                    },
                    observerUpdate: function() {
                        this.scrollbar.updateSize()
                    },
                    setTranslate: function() {
                        this.scrollbar.setTranslate()
                    },
                    setTransition: function(e) {
                        this.scrollbar.setTransition(e)
                    },
                    destroy: function() {
                        this.scrollbar.destroy()
                    }
                }
            }, {
                name: "parallax",
                params: {
                    parallax: {
                        enabled: !1
                    }
                },
                create: function() {
                    d.extend(this, {
                        parallax: {
                            setTransform: G.setTransform.bind(this),
                            setTranslate: G.setTranslate.bind(this),
                            setTransition: G.setTransition.bind(this)
                        }
                    })
                },
                on: {
                    beforeInit: function() {
                        this.params.parallax.enabled && (this.params.watchSlidesProgress = !0, this.originalParams.watchSlidesProgress = !0)
                    },
                    init: function() {
                        this.params.parallax.enabled && this.parallax.setTranslate()
                    },
                    setTranslate: function() {
                        this.params.parallax.enabled && this.parallax.setTranslate()
                    },
                    setTransition: function(e) {
                        this.params.parallax.enabled && this.parallax.setTransition(e)
                    }
                }
            }, {
                name: "zoom",
                params: {
                    zoom: {
                        enabled: !1,
                        maxRatio: 3,
                        minRatio: 1,
                        toggle: !0,
                        containerClass: "swiper-zoom-container",
                        zoomedSlideClass: "swiper-slide-zoomed"
                    }
                },
                create: function() {
                    var e = this,
                        t = {
                            enabled: !1,
                            scale: 1,
                            currentScale: 1,
                            isScaling: !1,
                            gesture: {
                                $slideEl: void 0,
                                slideWidth: void 0,
                                slideHeight: void 0,
                                $imageEl: void 0,
                                $imageWrapEl: void 0,
                                maxRatio: 3
                            },
                            image: {
                                isTouched: void 0,
                                isMoved: void 0,
                                currentX: void 0,
                                currentY: void 0,
                                minX: void 0,
                                minY: void 0,
                                maxX: void 0,
                                maxY: void 0,
                                width: void 0,
                                height: void 0,
                                startX: void 0,
                                startY: void 0,
                                touchesStart: {},
                                touchesCurrent: {}
                            },
                            velocity: {
                                x: void 0,
                                y: void 0,
                                prevPositionX: void 0,
                                prevPositionY: void 0,
                                prevTime: void 0
                            }
                        };
                    "onGestureStart onGestureChange onGestureEnd onTouchStart onTouchMove onTouchEnd onTransitionEnd toggle enable disable in out".split(" ").forEach(function(c) {
                        t[c] = F[c].bind(e)
                    }), d.extend(e, {
                        zoom: t
                    });
                    var c = 1;
                    Object.defineProperty(e.zoom, "scale", {
                        get: function() {
                            return c
                        },
                        set: function(t) {
                            if (c !== t) {
                                var i = e.zoom.gesture.$imageEl ? e.zoom.gesture.$imageEl[0] : void 0,
                                    s = e.zoom.gesture.$slideEl ? e.zoom.gesture.$slideEl[0] : void 0;
                                e.emit("zoomChange", t, i, s)
                            }
                            c = t
                        }
                    })
                },
                on: {
                    init: function() {
                        this.params.zoom.enabled && this.zoom.enable()
                    },
                    destroy: function() {
                        this.zoom.disable()
                    },
                    touchStart: function(e) {
                        this.zoom.enabled && this.zoom.onTouchStart(e)
                    },
                    touchEnd: function(e) {
                        this.zoom.enabled && this.zoom.onTouchEnd(e)
                    },
                    doubleTap: function(e) {
                        this.params.zoom.enabled && this.zoom.enabled && this.params.zoom.toggle && this.zoom.toggle(e)
                    },
                    transitionEnd: function() {
                        this.zoom.enabled && this.params.zoom.enabled && this.zoom.onTransitionEnd()
                    }
                }
            }, {
                name: "lazy",
                params: {
                    lazy: {
                        enabled: !1,
                        loadPrevNext: !1,
                        loadPrevNextAmount: 1,
                        loadOnTransitionStart: !1,
                        elementClass: "swiper-lazy",
                        loadingClass: "swiper-lazy-loading",
                        loadedClass: "swiper-lazy-loaded",
                        preloaderClass: "swiper-lazy-preloader"
                    }
                },
                create: function() {
                    d.extend(this, {
                        lazy: {
                            initialImageLoaded: !1,
                            load: j.load.bind(this),
                            loadInSlide: j.loadInSlide.bind(this)
                        }
                    })
                },
                on: {
                    beforeInit: function() {
                        this.params.lazy.enabled && this.params.preloadImages && (this.params.preloadImages = !1)
                    },
                    init: function() {
                        this.params.lazy.enabled && !this.params.loop && 0 === this.params.initialSlide && this.lazy.load()
                    },
                    scroll: function() {
                        this.params.freeMode && !this.params.freeModeSticky && this.lazy.load()
                    },
                    resize: function() {
                        this.params.lazy.enabled && this.lazy.load()
                    },
                    scrollbarDragMove: function() {
                        this.params.lazy.enabled && this.lazy.load()
                    },
                    transitionStart: function() {
                        var e = this;
                        e.params.lazy.enabled && (!e.params.lazy.loadOnTransitionStart && (e.params.lazy.loadOnTransitionStart || e.lazy.initialImageLoaded) || e.lazy.load())
                    },
                    transitionEnd: function() {
                        this.params.lazy.enabled && !this.params.lazy.loadOnTransitionStart && this.lazy.load()
                    }
                }
            }, {
                name: "controller",
                params: {
                    controller: {
                        control: void 0,
                        inverse: !1,
                        by: "slide"
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        controller: {
                            control: e.params.controller.control,
                            getInterpolateFunction: X.getInterpolateFunction.bind(e),
                            setTranslate: X.setTranslate.bind(e),
                            setTransition: X.setTransition.bind(e)
                        }
                    })
                },
                on: {
                    update: function() {
                        this.controller.control && this.controller.spline && (this.controller.spline = void 0, delete this.controller.spline)
                    },
                    resize: function() {
                        this.controller.control && this.controller.spline && (this.controller.spline = void 0, delete this.controller.spline)
                    },
                    observerUpdate: function() {
                        this.controller.control && this.controller.spline && (this.controller.spline = void 0, delete this.controller.spline)
                    },
                    setTranslate: function(e, t) {
                        this.controller.control && this.controller.setTranslate(e, t)
                    },
                    setTransition: function(e, t) {
                        this.controller.control && this.controller.setTransition(e, t)
                    }
                }
            }, {
                name: "a11y",
                params: {
                    a11y: {
                        enabled: !0,
                        notificationClass: "swiper-notification",
                        prevSlideMessage: "Previous slide",
                        nextSlideMessage: "Next slide",
                        firstSlideMessage: "This is the first slide",
                        lastSlideMessage: "This is the last slide",
                        paginationBulletMessage: "Go to slide {{index}}"
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        a11y: {
                            liveRegion: i('<span class="' + e.params.a11y.notificationClass + '" aria-live="assertive" aria-atomic="true"></span>')
                        }
                    }), Object.keys(Y).forEach(function(t) {
                        e.a11y[t] = Y[t].bind(e)
                    })
                },
                on: {
                    init: function() {
                        this.params.a11y.enabled && (this.a11y.init(), this.a11y.updateNavigation())
                    },
                    toEdge: function() {
                        this.params.a11y.enabled && this.a11y.updateNavigation()
                    },
                    fromEdge: function() {
                        this.params.a11y.enabled && this.a11y.updateNavigation()
                    },
                    paginationUpdate: function() {
                        this.params.a11y.enabled && this.a11y.updatePagination()
                    },
                    destroy: function() {
                        this.params.a11y.enabled && this.a11y.destroy()
                    }
                }
            }, {
                name: "history",
                params: {
                    history: {
                        enabled: !1,
                        replaceState: !1,
                        key: "slides"
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        history: {
                            init: q.init.bind(e),
                            setHistory: q.setHistory.bind(e),
                            setHistoryPopState: q.setHistoryPopState.bind(e),
                            scrollToSlide: q.scrollToSlide.bind(e),
                            destroy: q.destroy.bind(e)
                        }
                    })
                },
                on: {
                    init: function() {
                        this.params.history.enabled && this.history.init()
                    },
                    destroy: function() {
                        this.params.history.enabled && this.history.destroy()
                    },
                    transitionEnd: function() {
                        this.history.initialized && this.history.setHistory(this.params.history.key, this.activeIndex)
                    }
                }
            }, {
                name: "hash-navigation",
                params: {
                    hashNavigation: {
                        enabled: !1,
                        replaceState: !1,
                        watchState: !1
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        hashNavigation: {
                            initialized: !1,
                            init: R.init.bind(e),
                            destroy: R.destroy.bind(e),
                            setHash: R.setHash.bind(e),
                            onHashCange: R.onHashCange.bind(e)
                        }
                    })
                },
                on: {
                    init: function() {
                        this.params.hashNavigation.enabled && this.hashNavigation.init()
                    },
                    destroy: function() {
                        this.params.hashNavigation.enabled && this.hashNavigation.destroy()
                    },
                    transitionEnd: function() {
                        this.hashNavigation.initialized && this.hashNavigation.setHash()
                    }
                }
            }, {
                name: "autoplay",
                params: {
                    autoplay: {
                        enabled: !1,
                        delay: 3e3,
                        waitForTransition: !0,
                        disableOnInteraction: !0,
                        stopOnLastSlide: !1,
                        reverseDirection: !1
                    }
                },
                create: function() {
                    var e = this;
                    d.extend(e, {
                        autoplay: {
                            running: !1,
                            paused: !1,
                            run: W.run.bind(e),
                            start: W.start.bind(e),
                            stop: W.stop.bind(e),
                            pause: W.pause.bind(e),
                            onTransitionEnd: function(t) {
                                e && !e.destroyed && e.$wrapperEl && t.target === this && (e.$wrapperEl[0].removeEventListener("transitionend", e.autoplay.onTransitionEnd), e.$wrapperEl[0].removeEventListener("webkitTransitionEnd", e.autoplay.onTransitionEnd), e.autoplay.paused = !1, e.autoplay.running ? e.autoplay.run() : e.autoplay.stop())
                            }
                        }
                    })
                },
                on: {
                    init: function() {
                        this.params.autoplay.enabled && this.autoplay.start()
                    },
                    beforeTransitionStart: function(e, t) {
                        this.autoplay.running && (t || !this.params.autoplay.disableOnInteraction ? this.autoplay.pause(e) : this.autoplay.stop())
                    },
                    sliderFirstMove: function() {
                        this.autoplay.running && (this.params.autoplay.disableOnInteraction ? this.autoplay.stop() : this.autoplay.pause())
                    },
                    destroy: function() {
                        this.autoplay.running && this.autoplay.stop()
                    }
                }
            }, {
                name: "effect-fade",
                params: {
                    fadeEffect: {
                        crossFade: !1
                    }
                },
                create: function() {
                    d.extend(this, {
                        fadeEffect: {
                            setTranslate: U.setTranslate.bind(this),
                            setTransition: U.setTransition.bind(this)
                        }
                    })
                },
                on: {
                    beforeInit: function() {
                        var e = this;
                        if ("fade" === e.params.effect) {
                            e.classNames.push(e.params.containerModifierClass + "fade");
                            var t = {
                                slidesPerView: 1,
                                slidesPerColumn: 1,
                                slidesPerGroup: 1,
                                watchSlidesProgress: !0,
                                spaceBetween: 0,
                                virtualTranslate: !0
                            };
                            d.extend(e.params, t), d.extend(e.originalParams, t)
                        }
                    },
                    setTranslate: function() {
                        "fade" === this.params.effect && this.fadeEffect.setTranslate()
                    },
                    setTransition: function(e) {
                        "fade" === this.params.effect && this.fadeEffect.setTransition(e)
                    }
                }
            }, {
                name: "effect-cube",
                params: {
                    cubeEffect: {
                        slideShadows: !0,
                        shadow: !0,
                        shadowOffset: 20,
                        shadowScale: .94
                    }
                },
                create: function() {
                    d.extend(this, {
                        cubeEffect: {
                            setTranslate: K.setTranslate.bind(this),
                            setTransition: K.setTransition.bind(this)
                        }
                    })
                },
                on: {
                    beforeInit: function() {
                        var e = this;
                        if ("cube" === e.params.effect) {
                            e.classNames.push(e.params.containerModifierClass + "cube"), e.classNames.push(e.params.containerModifierClass + "3d");
                            var t = {
                                slidesPerView: 1,
                                slidesPerColumn: 1,
                                slidesPerGroup: 1,
                                watchSlidesProgress: !0,
                                resistanceRatio: 0,
                                spaceBetween: 0,
                                centeredSlides: !1,
                                virtualTranslate: !0
                            };
                            d.extend(e.params, t), d.extend(e.originalParams, t)
                        }
                    },
                    setTranslate: function() {
                        "cube" === this.params.effect && this.cubeEffect.setTranslate()
                    },
                    setTransition: function(e) {
                        "cube" === this.params.effect && this.cubeEffect.setTransition(e)
                    }
                }
            }, {
                name: "effect-flip",
                params: {
                    flipEffect: {
                        slideShadows: !0,
                        limitRotation: !0
                    }
                },
                create: function() {
                    d.extend(this, {
                        flipEffect: {
                            setTranslate: Z.setTranslate.bind(this),
                            setTransition: Z.setTransition.bind(this)
                        }
                    })
                },
                on: {
                    beforeInit: function() {
                        var e = this;
                        if ("flip" === e.params.effect) {
                            e.classNames.push(e.params.containerModifierClass + "flip"), e.classNames.push(e.params.containerModifierClass + "3d");
                            var t = {
                                slidesPerView: 1,
                                slidesPerColumn: 1,
                                slidesPerGroup: 1,
                                watchSlidesProgress: !0,
                                spaceBetween: 0,
                                virtualTranslate: !0
                            };
                            d.extend(e.params, t), d.extend(e.originalParams, t)
                        }
                    },
                    setTranslate: function() {
                        "flip" === this.params.effect && this.flipEffect.setTranslate()
                    },
                    setTransition: function(e) {
                        "flip" === this.params.effect && this.flipEffect.setTransition(e)
                    }
                }
            }, {
                name: "effect-coverflow",
                params: {
                    coverflowEffect: {
                        rotate: 50,
                        stretch: 0,
                        depth: 100,
                        modifier: 1,
                        slideShadows: !0
                    }
                },
                create: function() {
                    d.extend(this, {
                        coverflowEffect: {
                            setTranslate: Q.setTranslate.bind(this),
                            setTransition: Q.setTransition.bind(this)
                        }
                    })
                },
                on: {
                    beforeInit: function() {
                        var e = this;
                        "coverflow" === e.params.effect && (e.classNames.push(e.params.containerModifierClass + "coverflow"), e.classNames.push(e.params.containerModifierClass + "3d"), e.params.watchSlidesProgress = !0, e.originalParams.watchSlidesProgress = !0)
                    },
                    setTranslate: function() {
                        "coverflow" === this.params.effect && this.coverflowEffect.setTranslate()
                    },
                    setTransition: function(e) {
                        "coverflow" === this.params.effect && this.coverflowEffect.setTransition(e)
                    }
                }
            }, {
                name: "thumbs",
                params: {
                    thumbs: {
                        swiper: null,
                        slideThumbActiveClass: "swiper-slide-thumb-active",
                        thumbsContainerClass: "swiper-container-thumbs"
                    }
                },
                create: function() {
                    d.extend(this, {
                        thumbs: {
                            swiper: null,
                            init: J.init.bind(this),
                            update: J.update.bind(this),
                            onThumbClick: J.onThumbClick.bind(this)
                        }
                    })
                },
                on: {
                    beforeInit: function() {
                        var e = this.params.thumbs;
                        e && e.swiper && (this.thumbs.init(), this.thumbs.update(!0))
                    },
                    slideChange: function() {
                        this.thumbs.swiper && this.thumbs.update()
                    },
                    update: function() {
                        this.thumbs.swiper && this.thumbs.update()
                    },
                    resize: function() {
                        this.thumbs.swiper && this.thumbs.update()
                    },
                    observerUpdate: function() {
                        this.thumbs.swiper && this.thumbs.update()
                    },
                    setTransition: function(e) {
                        var t = this.thumbs.swiper;
                        t && t.setTransition(e)
                    },
                    beforeDestroy: function() {
                        var e = this.thumbs.swiper;
                        e && this.thumbs.swiperCreated && e && e.destroy()
                    }
                }
            }];
        return void 0 === L.use && (L.use = L.Class.use, L.installModule = L.Class.installModule), L.use(ee), L
    }),
    function(e, t) {
        "object" == typeof exports && "undefined" != typeof module ? module.exports = t() : "function" == typeof define && define.amd ? define(t) : (e = "undefined" != typeof globalThis ? globalThis : e || self).lightGallery = t()
    }(this, function() {
        "use strict";
        var e = function() {
            return (e = Object.assign || function(e) {
                for (var t, c = 1, i = arguments.length; c < i; c++)
                    for (var s in t = arguments[c]) Object.prototype.hasOwnProperty.call(t, s) && (e[s] = t[s]);
                return e
            }).apply(this, arguments)
        };
        ! function() {
            if ("function" == typeof window.CustomEvent) return !1;
            window.CustomEvent = function(e, t) {
                t = t || {
                    bubbles: !1,
                    cancelable: !1,
                    detail: null
                };
                var c = document.createEvent("CustomEvent");
                return c.initCustomEvent(e, t.bubbles, t.cancelable, t.detail), c
            }
        }(), Element.prototype.matches || (Element.prototype.matches = Element.prototype.msMatchesSelector || Element.prototype.webkitMatchesSelector);
        var t = function() {
            function e(e) {
                return this.cssVenderPrefixes = ["TransitionDuration", "TransitionTimingFunction", "Transform", "Transition"], this.selector = this._getSelector(e), this.firstElement = this._getFirstEl(), this
            }
            return e.generateUUID = function() {
                return "xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx".replace(/[xy]/g, function(e) {
                    var t = 16 * Math.random() | 0;
                    return ("x" == e ? t : 3 & t | 8).toString(16)
                })
            }, e.prototype._getSelector = function(e, t) {
                return void 0 === t && (t = document), "string" != typeof e ? e : (t = t || document, "#" === e.substring(0, 1) ? t.querySelector(e) : t.querySelectorAll(e))
            }, e.prototype._each = function(e) {
                return this.selector ? (void 0 !== this.selector.length ? [].forEach.call(this.selector, e) : e(this.selector, 0), this) : this
            }, e.prototype._setCssVendorPrefix = function(e, t, c) {
                var i = t.replace(/-([a-z])/gi, function(e, t) {
                    return t.toUpperCase()
                }); - 1 !== this.cssVenderPrefixes.indexOf(i) ? (e.style[i.charAt(0).toLowerCase() + i.slice(1)] = c, e.style["webkit" + i] = c, e.style["moz" + i] = c, e.style["ms" + i] = c, e.style["o" + i] = c) : e.style[i] = c
            }, e.prototype._getFirstEl = function() {
                return this.selector && void 0 !== this.selector.length ? this.selector[0] : this.selector
            }, e.prototype.isEventMatched = function(e, t) {
                var c = t.split(".");
                return e.split(".").filter(function(e) {
                    return e
                }).every(function(e) {
                    return -1 !== c.indexOf(e)
                })
            }, e.prototype.attr = function(e, t) {
                return void 0 === t ? this.firstElement ? this.firstElement.getAttribute(e) : "" : (this._each(function(c) {
                    c.setAttribute(e, t)
                }), this)
            }, e.prototype.find = function(e) {
                return c(this._getSelector(e, this.selector))
            }, e.prototype.first = function() {
                return this.selector && void 0 !== this.selector.length ? c(this.selector[0]) : c(this.selector)
            }, e.prototype.eq = function(e) {
                return c(this.selector[e])
            }, e.prototype.parent = function() {
                return c(this.selector.parentElement)
            }, e.prototype.get = function() {
                return this._getFirstEl()
            }, e.prototype.removeAttr = function(e) {
                var t = e.split(" ");
                return this._each(function(e) {
                    t.forEach(function(t) {
                        return e.removeAttribute(t)
                    })
                }), this
            }, e.prototype.wrap = function(e) {
                if (!this.firstElement) return this;
                var t = document.createElement("div");
                return t.className = e, this.firstElement.parentNode.insertBefore(t, this.firstElement), this.firstElement.parentNode.removeChild(this.firstElement), t.appendChild(this.firstElement), this
            }, e.prototype.addClass = function(e) {
                return void 0 === e && (e = ""), this._each(function(t) {
                    e.split(" ").forEach(function(e) {
                        t.classList.add(e)
                    })
                }), this
            }, e.prototype.removeClass = function(e) {
                return this._each(function(t) {
                    e.split(" ").forEach(function(e) {
                        t.classList.remove(e)
                    })
                }), this
            }, e.prototype.hasClass = function(e) {
                return !!this.firstElement && this.firstElement.classList.contains(e)
            }, e.prototype.hasAttribute = function(e) {
                return !!this.firstElement && this.firstElement.hasAttribute(e)
            }, e.prototype.toggleClass = function(e) {
                return this.firstElement ? (this.hasClass(e) ? this.removeClass(e) : this.addClass(e), this) : this
            }, e.prototype.css = function(e, t) {
                var c = this;
                return this._each(function(i) {
                    c._setCssVendorPrefix(i, e, t)
                }), this
            }, e.prototype.on = function(t, c) {
                var i = this;
                return this.selector ? (t.split(" ").forEach(function(t) {
                    Array.isArray(e.eventListeners[t]) || (e.eventListeners[t] = []), e.eventListeners[t].push(c), i.selector.addEventListener(t.split(".")[0], c)
                }), this) : this
            }, e.prototype.once = function(e, t) {
                var c = this;
                return this.on(e, function() {
                    c.off(e), t(e)
                }), this
            }, e.prototype.off = function(t) {
                var c = this;
                return this.selector ? (Object.keys(e.eventListeners).forEach(function(i) {
                    c.isEventMatched(t, i) && (e.eventListeners[i].forEach(function(e) {
                        c.selector.removeEventListener(i.split(".")[0], e)
                    }), e.eventListeners[i] = [])
                }), this) : this
            }, e.prototype.trigger = function(e, t) {
                if (!this.firstElement) return this;
                var c = new CustomEvent(e.split(".")[0], {
                    detail: t || null
                });
                return this.firstElement.dispatchEvent(c), this
            }, e.prototype.load = function(e) {
                var t = this;
                return fetch(e).then(function(e) {
                    t.selector.innerHTML = e
                }), this
            }, e.prototype.html = function(e) {
                return void 0 === e ? this.firstElement ? this.firstElement.innerHTML : "" : (this._each(function(t) {
                    t.innerHTML = e
                }), this)
            }, e.prototype.append = function(e) {
                return this._each(function(t) {
                    "string" == typeof e ? t.insertAdjacentHTML("beforeend", e) : t.appendChild(e)
                }), this
            }, e.prototype.prepend = function(e) {
                return this._each(function(t) {
                    t.insertAdjacentHTML("afterbegin", e)
                }), this
            }, e.prototype.remove = function() {
                return this._each(function(e) {
                    e.parentNode.removeChild(e)
                }), this
            }, e.prototype.empty = function() {
                return this._each(function(e) {
                    e.innerHTML = ""
                }), this
            }, e.prototype.scrollTop = function(e) {
                return void 0 !== e ? (document.body.scrollTop = e, document.documentElement.scrollTop = e, this) : window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0
            }, e.prototype.scrollLeft = function(e) {
                return void 0 !== e ? (document.body.scrollLeft = e, document.documentElement.scrollLeft = e, this) : window.pageXOffset || document.documentElement.scrollLeft || document.body.scrollLeft || 0
            }, e.prototype.offset = function() {
                if (!this.firstElement) return {
                    left: 0,
                    top: 0
                };
                var e = this.firstElement.getBoundingClientRect(),
                    t = c("body").style().marginLeft;
                return {
                    left: e.left - parseFloat(t) + this.scrollLeft(),
                    top: e.top + this.scrollTop()
                }
            }, e.prototype.style = function() {
                return this.firstElement ? this.firstElement.currentStyle || window.getComputedStyle(this.firstElement) : {}
            }, e.prototype.width = function() {
                var e = this.style();
                return this.firstElement.clientWidth - parseFloat(e.paddingLeft) - parseFloat(e.paddingRight)
            }, e.prototype.height = function() {
                var e = this.style();
                return this.firstElement.clientHeight - parseFloat(e.paddingTop) - parseFloat(e.paddingBottom)
            }, e.eventListeners = {}, e
        }();

        function c(e) {
            return new t(e)
        }
        var i = ["src", "sources", "subHtml", "subHtmlUrl", "html", "video", "poster", "slideName", "responsive", "srcset", "sizes", "iframe", "downloadUrl", "download", "width", "facebookShareUrl", "tweetText", "iframeTitle", "twitterShareUrl", "pinterestShareUrl", "pinterestText", "fbHtml", "disqusIdentifier", "disqusUrl"];

        function s(e) {
            return "href" === e ? "src" : e = (e = (e = e.replace("data-", "")).charAt(0).toLowerCase() + e.slice(1)).replace(/-([a-z])/g, function(e) {
                return e[1].toUpperCase()
            })
        }
        var a = function(e, t, i, s, a) {
                void 0 === i && (i = 0);
                var l = c(e).attr("data-lg-size") || a;
                if (l && !s) {
                    var n = l.split(",");
                    if (n[1])
                        for (var r = window.innerWidth, o = 0; o < n.length; o++) {
                            var h = n[o];
                            if (parseInt(h.split("-")[2], 10) > r) {
                                l = h;
                                break
                            }
                            o === n.length - 1 && (l = h)
                        }
                    var d = l.split("-"),
                        v = parseInt(d[0], 10),
                        m = parseInt(d[1], 10),
                        u = t.width(),
                        p = t.height() - i,
                        f = Math.min(u, v),
                        g = Math.min(p, m),
                        z = Math.min(f / v, g / m);
                    return {
                        width: v * z,
                        height: m * z
                    }
                }
            },
            l = function(e, t, i, s, a) {
                if (a) {
                    var l = c(e).find("img").first();
                    if (l.get()) {
                        var n = t.get().getBoundingClientRect(),
                            r = n.width,
                            o = t.height() - (i + s),
                            h = l.width(),
                            d = l.height(),
                            v = l.style(),
                            m = (r - h) / 2 - l.offset().left + (parseFloat(v.paddingLeft) || 0) + (parseFloat(v.borderLeft) || 0) + c(window).scrollLeft() + n.left,
                            u = (o - d) / 2 - l.offset().top + (parseFloat(v.paddingTop) || 0) + (parseFloat(v.borderTop) || 0) + c(window).scrollTop() + i;
                        return "translate3d(" + (m *= -1) + "px, " + (u *= -1) + "px, 0) scale3d(" + h / a.width + ", " + d / a.height + ", 1)"
                    }
                }
            },
            n = function(e, t, c, i, s, a) {
                var l = "<img " + c + " " + (i ? 'srcset="' + i + '"' : "") + "  " + (s ? 'sizes="' + s + '"' : "") + ' class="lg-object lg-image" data-index="' + e + '" src="' + t + '" />',
                    n = "";
                return a && (n = ("string" == typeof a ? JSON.parse(a) : a).map(function(e) {
                    var t = "";
                    return Object.keys(e).forEach(function(c) {
                        t += " " + c + '="' + e[c] + '"'
                    }), "<source " + t + "></source>"
                })), "" + n + l
            },
            r = function(e, t, a, l) {
                var n = [],
                    r = function() {
                        for (var e = 0, t = 0, c = arguments.length; t < c; t++) e += arguments[t].length;
                        var i = Array(e),
                            s = 0;
                        for (t = 0; t < c; t++)
                            for (var a = arguments[t], l = 0, n = a.length; l < n; l++, s++) i[s] = a[l];
                        return i
                    }(i, t);
                return [].forEach.call(e, function(e) {
                    for (var t = {}, i = 0; i < e.attributes.length; i++) {
                        var o = e.attributes[i];
                        if (o.specified) {
                            var h = s(o.name),
                                d = "";
                            r.indexOf(h) > -1 && (d = h), d && (t[d] = o.value)
                        }
                    }
                    var v = c(e),
                        m = v.find("img").first().attr("alt"),
                        u = v.attr("title"),
                        p = l ? v.attr(l) : v.find("img").first().attr("src");
                    t.thumb = p, a && !t.subHtml && (t.subHtml = u || m || ""), t.alt = m || u || "", n.push(t)
                }), n
            },
            o = {
                mode: "lg-slide",
                easing: "ease",
                speed: 400,
                licenseKey: "0000-0000-000-0000",
                height: "100%",
                width: "100%",
                addClass: "",
                startClass: "lg-start-zoom",
                backdropDuration: 300,
                container: document.body,
                startAnimationDuration: 400,
                zoomFromOrigin: !0,
                hideBarsDelay: 0,
                showBarsAfter: 1e4,
                slideDelay: 0,
                supportLegacyBrowser: !0,
                allowMediaOverlap: !1,
                videoMaxSize: "1280-720",
                defaultCaptionHeight: 0,
                ariaLabelledby: "",
                ariaDescribedby: "",
                closable: !0,
                swipeToClose: !0,
                closeOnTap: !0,
                showCloseIcon: !0,
                showMaximizeIcon: !1,
                loop: !0,
                escKey: !0,
                keyPress: !0,
                controls: !0,
                slideEndAnimation: !0,
                hideControlOnEnd: !1,
                mousewheel: !1,
                getCaptionFromTitleOrAlt: !0,
                appendSubHtmlTo: ".lg-sub-html",
                subHtmlSelectorRelative: !1,
                preload: 2,
                numberOfSlideItemsInDom: 10,
                showAfterLoad: !0,
                selector: "",
                selectWithin: "",
                nextHtml: "",
                prevHtml: "",
                index: 0,
                iframeWidth: "100%",
                iframeHeight: "100%",
                download: !0,
                counter: !0,
                appendCounterTo: ".lg-toolbar",
                swipeThreshold: 50,
                enableSwipe: !0,
                enableDrag: !0,
                dynamic: !1,
                dynamicEl: [],
                extraProps: [],
                exThumbImage: "",
                isMobile: void 0,
                mobileSettings: {
                    controls: !1,
                    showCloseIcon: !1,
                    download: !1
                },
                plugins: []
            },
            h = "lgUpdateSlides",
            d = "lgSlideItemLoad",
            v = "lgPosterClick",
            m = "lgBeforeNextSlide",
            u = "lgBeforePrevSlide",
            p = 0,
            f = function() {
                function i(e, t) {
                    if (this.lgOpened = !1, this.index = 0, this.plugins = [], this.lGalleryOn = !1, this.lgBusy = !1, this.currentItemsInDom = [], this.prevScrollTop = 0, this.isDummyImageRemoved = !1, this.dragOrSwipeEnabled = !1, this.mediaContainerPosition = {
                            top: 0,
                            bottom: 0
                        }, !e) return this;
                    if (p++, this.lgId = p, this.el = e, this.LGel = c(e), this.generateSettings(t), this.buildModules(), this.settings.dynamic && void 0 !== this.settings.dynamicEl && !Array.isArray(this.settings.dynamicEl)) throw "When using dynamic mode, you must also define dynamicEl as an Array.";
                    return this.galleryItems = this.getItems(), this.normalizeSettings(), this.init(), this.validateLicense(), this
                }
                return i.prototype.generateSettings = function(t) {
                    if (this.settings = e(e({}, o), t), this.settings.isMobile && "function" == typeof this.settings.isMobile ? this.settings.isMobile() : /iPhone|iPad|iPod|Android/i.test(navigator.userAgent)) {
                        var c = e(e({}, this.settings.mobileSettings), this.settings.mobileSettings);
                        this.settings = e(e({}, this.settings), c)
                    }
                }, i.prototype.normalizeSettings = function() {
                    this.settings.slideEndAnimation && (this.settings.hideControlOnEnd = !1), this.settings.closable || (this.settings.swipeToClose = !1), this.zoomFromOrigin = this.settings.zoomFromOrigin, this.settings.dynamic && (this.zoomFromOrigin = !1), this.settings.container || (this.settings.container = document.body), this.settings.preload = Math.min(this.settings.preload, this.galleryItems.length)
                }, i.prototype.init = function() {
                    var e = this;
                    this.addSlideVideoInfo(this.galleryItems), this.buildStructure(), this.LGel.trigger("lgInit", {
                        instance: this
                    }), this.settings.keyPress && this.keyPress(), setTimeout(function() {
                        e.enableDrag(), e.enableSwipe(), e.triggerPosterClick()
                    }, 50), this.arrow(), this.settings.mousewheel && this.mousewheel(), this.settings.dynamic || this.openGalleryOnItemClick()
                }, i.prototype.openGalleryOnItemClick = function() {
                    for (var e = this, i = function(i) {
                            var a = s.items[i],
                                l = c(a),
                                n = t.generateUUID();
                            l.attr("data-lg-id", n).on("click.lgcustom-item-" + n, function(t) {
                                t.preventDefault();
                                var c = e.settings.index || i;
                                e.openGallery(c, a)
                            })
                        }, s = this, a = 0; a < this.items.length; a++) i(a)
                }, i.prototype.buildModules = function() {
                    var e = this;
                    this.settings.plugins.forEach(function(t) {
                        e.plugins.push(new t(e, c))
                    })
                }, i.prototype.validateLicense = function() {
                    this.settings.licenseKey ? "0000-0000-000-0000" === this.settings.licenseKey && console.warn("lightGallery: " + this.settings.licenseKey + " license key is not valid for production use") : console.error("Please provide a valid license key")
                }, i.prototype.getSlideItem = function(e) {
                    return c(this.getSlideItemId(e))
                }, i.prototype.getSlideItemId = function(e) {
                    return "#lg-item-" + this.lgId + "-" + e
                }, i.prototype.getIdName = function(e) {
                    return e + "-" + this.lgId
                }, i.prototype.getElementById = function(e) {
                    return c("#" + this.getIdName(e))
                }, i.prototype.manageSingleSlideClassName = function() {
                    this.galleryItems.length < 2 ? this.outer.addClass("lg-single-item") : this.outer.removeClass("lg-single-item")
                }, i.prototype.buildStructure = function() {
                    var e = this;
                    if (!this.$container || !this.$container.get()) {
                        var t = "",
                            i = "";
                        this.settings.controls && (t = '<button type="button" id="' + this.getIdName("lg-prev") + '" aria-label="Previous slide" class="lg-prev lg-icon"> ' + this.settings.prevHtml + ' </button>\n                <button type="button" id="' + this.getIdName("lg-next") + '" aria-label="Next slide" class="lg-next lg-icon"> ' + this.settings.nextHtml + " </button>"), ".lg-item" !== this.settings.appendSubHtmlTo && (i = '<div class="lg-sub-html" role="status" aria-live="polite"></div>');
                        var s = "";
                        this.settings.allowMediaOverlap && (s += "lg-media-overlap ");
                        var a = this.settings.ariaLabelledby ? 'aria-labelledby="' + this.settings.ariaLabelledby + '"' : "",
                            l = this.settings.ariaDescribedby ? 'aria-describedby="' + this.settings.ariaDescribedby + '"' : "",
                            n = "lg-container " + this.settings.addClass + " " + (document.body !== this.settings.container ? "lg-inline" : ""),
                            r = this.settings.closable && this.settings.showCloseIcon ? '<button type="button" aria-label="Close gallery" id="' + this.getIdName("lg-close") + '" class="lg-close lg-icon"></button>' : "",
                            o = this.settings.showMaximizeIcon ? '<button type="button" aria-label="Toggle maximize" id="' + this.getIdName("lg-maximize") + '" class="lg-maximize lg-icon"></button>' : "",
                            h = '\n        <div class="' + n + '" id="' + this.getIdName("lg-container") + '" tabindex="-1" aria-modal="true" ' + a + " " + l + ' role="dialog"\n        >\n            <div id="' + this.getIdName("lg-backdrop") + '" class="lg-backdrop"></div>\n\n            <div id="' + this.getIdName("lg-outer") + '" class="lg-outer lg-use-css3 lg-css3 lg-hide-items ' + s + ' ">\n\n              <div id="' + this.getIdName("lg-content") + '" class="lg-content">\n                <div id="' + this.getIdName("lg-inner") + '" class="lg-inner">\n                </div>\n                ' + t + '\n              </div>\n                <div id="' + this.getIdName("lg-toolbar") + '" class="lg-toolbar lg-group">\n                    ' + o + "\n                    " + r + "\n                    </div>\n                    " + (".lg-outer" === this.settings.appendSubHtmlTo ? i : "") + '\n                <div id="' + this.getIdName("lg-components") + '" class="lg-components">\n                    ' + (".lg-sub-html" === this.settings.appendSubHtmlTo ? i : "") + "\n                </div>\n            </div>\n        </div>\n        ";
                        c(this.settings.container).css("position", "relative").append(h), this.outer = this.getElementById("lg-outer"), this.$lgComponents = this.getElementById("lg-components"), this.$backdrop = this.getElementById("lg-backdrop"), this.$container = this.getElementById("lg-container"), this.$inner = this.getElementById("lg-inner"), this.$content = this.getElementById("lg-content"), this.$toolbar = this.getElementById("lg-toolbar"), this.$backdrop.css("transition-duration", this.settings.backdropDuration + "ms");
                        var d = this.settings.mode + " ";
                        this.manageSingleSlideClassName(), this.settings.enableDrag && (d += "lg-grab "), this.settings.showAfterLoad && (d += "lg-show-after-load"), this.outer.addClass(d), this.$inner.css("transition-timing-function", this.settings.easing), this.$inner.css("transition-duration", this.settings.speed + "ms"), this.settings.download && this.$toolbar.append('<a id="' + this.getIdName("lg-download") + '" target="_blank" rel="noopener" aria-label="Download" download class="lg-download lg-icon"></a>'), this.counter(), c(window).on("resize.lg.global" + this.lgId + " orientationchange.lg.global" + this.lgId, function() {
                            e.refreshOnResize()
                        }), this.hideBars(), this.manageCloseGallery(), this.toggleMaximize(), this.initModules()
                    }
                }, i.prototype.refreshOnResize = function() {
                    if (this.lgOpened) {
                        var e = this.galleryItems[this.index],
                            t = e.__slideVideoInfo,
                            c = e.poster;
                        this.mediaContainerPosition = this.getMediaContainerPosition();
                        var i = this.mediaContainerPosition,
                            s = i.top,
                            l = i.bottom;
                        if (this.currentImageSize = a(this.items[this.index], this.outer, s + l, t && !c, t && this.settings.videoMaxSize), t && this.resizeVideoSlide(this.index, this.currentImageSize), this.zoomFromOrigin && !this.isDummyImageRemoved) {
                            var n = this.getDummyImgStyles(this.currentImageSize);
                            this.outer.find(".lg-current .lg-dummy-img").first().attr("style", n)
                        }
                        this.LGel.trigger("lgContainerResize")
                    }
                }, i.prototype.resizeVideoSlide = function(e, t) {
                    var c = this.getVideoContStyle(t);
                    this.getSlideItem(e).find(".lg-video-cont").attr("style", c)
                }, i.prototype.updateSlides = function(e, t) {
                    if (this.index > e.length - 1 && (this.index = e.length - 1), 1 === e.length && (this.index = 0), e.length) {
                        var c = this.galleryItems[t].src;
                        this.galleryItems = e, this.updateControls(), this.$inner.empty(), this.currentItemsInDom = [];
                        var i = 0;
                        this.galleryItems.some(function(e, t) {
                            return e.src === c && (i = t, !0)
                        }), this.currentItemsInDom = this.organizeSlideItems(i, -1), this.loadContent(i, !0), this.getSlideItem(i).addClass("lg-current"), this.index = i, this.updateCurrentCounter(i), this.LGel.trigger(h)
                    } else this.closeGallery()
                }, i.prototype.getItems = function() {
                    if (this.items = [], this.settings.dynamic) return this.settings.dynamicEl || [];
                    if ("this" === this.settings.selector) this.items.push(this.el);
                    else if (this.settings.selector)
                        if ("string" == typeof this.settings.selector)
                            if (this.settings.selectWithin) {
                                var e = c(this.settings.selectWithin);
                                this.items = e.find(this.settings.selector).get()
                            } else this.items = this.el.querySelectorAll(this.settings.selector);
                    else this.items = this.settings.selector;
                    else this.items = this.el.children;
                    return r(this.items, this.settings.extraProps, this.settings.getCaptionFromTitleOrAlt, this.settings.exThumbImage)
                }, i.prototype.openGallery = function(e, t) {
                    var i = this;
                    if (void 0 === e && (e = this.settings.index), !this.lgOpened) {
                        this.lgOpened = !0, this.outer.get().focus(), this.outer.removeClass("lg-hide-items"), this.$container.addClass("lg-show");
                        var s = this.getItemsToBeInsertedToDom(e, e);
                        this.currentItemsInDom = s;
                        var n = "";
                        s.forEach(function(e) {
                            n = n + '<div id="' + e + '" class="lg-item"></div>'
                        }), this.$inner.append(n), this.addHtml(e);
                        var r = "";
                        this.mediaContainerPosition = this.getMediaContainerPosition();
                        var o = this.mediaContainerPosition,
                            h = o.top,
                            d = o.bottom;
                        this.settings.allowMediaOverlap || this.setMediaContainerPosition(h, d);
                        var v = this.galleryItems[e],
                            m = v.__slideVideoInfo,
                            u = v.poster;
                        this.zoomFromOrigin && t && (this.currentImageSize = a(t, this.outer, h + d, m && !u, m && this.settings.videoMaxSize), r = l(t, this.outer, h, d, this.currentImageSize)), this.zoomFromOrigin && r || (this.outer.addClass(this.settings.startClass), this.getSlideItem(e).removeClass("lg-complete"));
                        var p = this.settings.zoomFromOrigin ? 100 : this.settings.backdropDuration;
                        setTimeout(function() {
                            i.outer.addClass("lg-components-open")
                        }, p), this.index = e, this.LGel.trigger("lgBeforeOpen"), this.getSlideItem(e).addClass("lg-current"), this.lGalleryOn = !1, this.prevScrollTop = c(window).scrollTop(), setTimeout(function() {
                            if (i.zoomFromOrigin && r) {
                                var t = i.getSlideItem(e);
                                t.css("transform", r), setTimeout(function() {
                                    t.addClass("lg-start-progress lg-start-end-progress").css("transition-duration", i.settings.startAnimationDuration + "ms"), i.outer.addClass("lg-zoom-from-image")
                                }), setTimeout(function() {
                                    t.css("transform", "translate3d(0, 0, 0)")
                                }, 100)
                            }
                            setTimeout(function() {
                                i.$backdrop.addClass("in"), i.$container.addClass("lg-show-in")
                            }, 10), i.zoomFromOrigin && r || setTimeout(function() {
                                i.outer.addClass("lg-visible")
                            }, i.settings.backdropDuration), i.slide(e, !1, !1, !1), i.LGel.trigger("lgAfterOpen")
                        }), document.body === this.settings.container && c("html").addClass("lg-on")
                    }
                }, i.prototype.getMediaContainerPosition = function() {
                    if (this.settings.allowMediaOverlap) return {
                        top: 0,
                        bottom: 0
                    };
                    var e = this.$toolbar.get().clientHeight || 0,
                        t = this.outer.find(".lg-components .lg-sub-html").get(),
                        c = this.settings.defaultCaptionHeight || t && t.clientHeight || 0,
                        i = this.outer.find(".lg-thumb-outer").get();
                    return {
                        top: e,
                        bottom: (i ? i.clientHeight : 0) + c
                    }
                }, i.prototype.setMediaContainerPosition = function(e, t) {
                    void 0 === e && (e = 0), void 0 === t && (t = 0), this.$content.css("top", e + "px").css("bottom", t + "px")
                }, i.prototype.hideBars = function() {
                    var e = this;
                    setTimeout(function() {
                        e.outer.removeClass("lg-hide-items"), e.settings.hideBarsDelay > 0 && (e.outer.on("mousemove.lg click.lg touchstart.lg", function() {
                            e.outer.removeClass("lg-hide-items"), clearTimeout(e.hideBarTimeout), e.hideBarTimeout = setTimeout(function() {
                                e.outer.addClass("lg-hide-items")
                            }, e.settings.hideBarsDelay)
                        }), e.outer.trigger("mousemove.lg"))
                    }, this.settings.showBarsAfter)
                }, i.prototype.initPictureFill = function(e) {
                    if (this.settings.supportLegacyBrowser) try {
                        picturefill({
                            elements: [e.get()]
                        })
                    } catch (e) {
                        console.warn("lightGallery :- If you want srcset or picture tag to be supported for older browser please include picturefil javascript library in your document.")
                    }
                }, i.prototype.counter = function() {
                    if (this.settings.counter) {
                        var e = '<div class="lg-counter" role="status" aria-live="polite">\n                <span id="' + this.getIdName("lg-counter-current") + '" class="lg-counter-current">' + (this.index + 1) + ' </span> /\n                <span id="' + this.getIdName("lg-counter-all") + '" class="lg-counter-all">' + this.galleryItems.length + " </span></div>";
                        this.outer.find(this.settings.appendCounterTo).append(e)
                    }
                }, i.prototype.addHtml = function(e) {
                    var t, i;
                    if (this.galleryItems[e].subHtmlUrl ? i = this.galleryItems[e].subHtmlUrl : t = this.galleryItems[e].subHtml, !i)
                        if (t) {
                            var s = t.substring(0, 1);
                            "." !== s && "#" !== s || (t = this.settings.subHtmlSelectorRelative && !this.settings.dynamic ? c(this.items).eq(e).find(t).first().html() : c(t).first().html())
                        } else t = "";
                    if (".lg-item" !== this.settings.appendSubHtmlTo) i ? this.outer.find(".lg-sub-html").load(i) : this.outer.find(".lg-sub-html").html(t);
                    else {
                        var a = c(this.getSlideItemId(e));
                        i ? a.load(i) : a.append('<div class="lg-sub-html">' + t + "</div>")
                    }
                    null != t && ("" === t ? this.outer.find(this.settings.appendSubHtmlTo).addClass("lg-empty-html") : this.outer.find(this.settings.appendSubHtmlTo).removeClass("lg-empty-html")), this.LGel.trigger("lgAfterAppendSubHtml", {
                        index: e
                    })
                }, i.prototype.preload = function(e) {
                    for (var t = 1; t <= this.settings.preload && !(t >= this.galleryItems.length - e); t++) this.loadContent(e + t, !1);
                    for (var c = 1; c <= this.settings.preload && !(e - c < 0); c++) this.loadContent(e - c, !1)
                }, i.prototype.getDummyImgStyles = function(e) {
                    return e ? "width:" + e.width + "px;\n                margin-left: -" + e.width / 2 + "px;\n                margin-top: -" + e.height / 2 + "px;\n                height:" + e.height + "px" : ""
                }, i.prototype.getVideoContStyle = function(e) {
                    return e ? "width:" + e.width + "px;\n                height:" + e.height + "px" : ""
                }, i.prototype.getDummyImageContent = function(e, t, i) {
                    var s;
                    if (this.settings.dynamic || (s = c(this.items).eq(t)), s) {
                        var a;
                        if (!(a = this.settings.exThumbImage ? s.attr(this.settings.exThumbImage) : s.find("img").first().attr("src"))) return "";
                        var l = "<img " + i + ' style="' + this.getDummyImgStyles(this.currentImageSize) + '" class="lg-dummy-img" src="' + a + '" />';
                        return e.addClass("lg-first-slide"), this.outer.addClass("lg-first-slide-loading"), l
                    }
                    return ""
                }, i.prototype.setImgMarkup = function(e, t, c) {
                    var i = this.galleryItems[c],
                        s = i.alt,
                        a = i.srcset,
                        l = i.sizes,
                        r = i.sources,
                        o = s ? 'alt="' + s + '"' : "",
                        h = '<picture class="lg-img-wrap"> ' + (!this.lGalleryOn && this.zoomFromOrigin && this.currentImageSize ? this.getDummyImageContent(t, c, o) : n(c, e, o, a, l, r)) + "</picture>";
                    t.prepend(h)
                }, i.prototype.onLgObjectLoad = function(e, t, c, i, s, a) {
                    var l = this;
                    s && this.LGel.trigger(d, {
                        index: t,
                        delay: c || 0,
                        isFirstSlide: a
                    }), e.find(".lg-object").first().on("load.lg", function() {
                        l.handleLgObjectLoad(e, t, c, i, s, a)
                    }), setTimeout(function() {
                        e.find(".lg-object").first().on("error.lg", function() {
                            e.addClass("lg-complete lg-complete_"), e.html('<span class="lg-error-msg">Oops... Failed to load content...</span>')
                        })
                    }, i)
                }, i.prototype.handleLgObjectLoad = function(e, t, c, i, s, a) {
                    var l = this;
                    setTimeout(function() {
                        e.addClass("lg-complete lg-complete_"), s || l.LGel.trigger(d, {
                            index: t,
                            delay: c || 0,
                            isFirstSlide: a
                        })
                    }, i)
                }, i.prototype.isVideo = function(e, t) {
                    if (!e) return this.galleryItems[t].video ? {
                        html5: !0
                    } : void console.error("lightGallery :- data-src is not provided on slide item " + (t + 1) + ". Please make sure the selector property is properly configured. More info - https://www.lightgalleryjs.com/demos/html-markup/");
                    var c = e.match(/\/\/(?:www\.)?youtu(?:\.be|be\.com|be-nocookie\.com)\/(?:watch\?v=|embed\/)?([a-z0-9\-\_\%]+)([\&|?][\S]*)*/i),
                        i = e.match(/\/\/(?:www\.)?(?:player\.)?vimeo.com\/(?:video\/)?([0-9a-z\-_]+)/i),
                        s = e.match(/https?:\/\/(.+)?(wistia\.com|wi\.st)\/(medias|embed)\/([0-9a-z\-_]+)(.*)/);
                    return c ? {
                        youtube: c
                    } : i ? {
                        vimeo: i
                    } : s ? {
                        wistia: s
                    } : void 0
                }, i.prototype.addSlideVideoInfo = function(e) {
                    var t = this;
                    e.forEach(function(e, c) {
                        e.__slideVideoInfo = t.isVideo(e.src, c)
                    })
                }, i.prototype.loadContent = function(e, t) {
                    var i = this,
                        s = this.galleryItems[e],
                        l = c(this.getSlideItemId(e)),
                        r = s.poster,
                        o = s.srcset,
                        h = s.sizes,
                        d = s.sources,
                        v = s.src,
                        m = s.video,
                        u = m && "string" == typeof m ? JSON.parse(m) : m;
                    if (s.responsive) {
                        var p = s.responsive.split(",");
                        v = function(e) {
                            for (var t = [], c = [], i = "", s = 0; s < e.length; s++) {
                                var a = e[s].split(" ");
                                "" === a[0] && a.splice(0, 1), c.push(a[0]), t.push(a[1])
                            }
                            for (var l = window.innerWidth, n = 0; n < t.length; n++)
                                if (parseInt(t[n], 10) > l) {
                                    i = c[n];
                                    break
                                } return i
                        }(p) || v
                    }
                    var f = s.__slideVideoInfo,
                        g = "",
                        z = !!s.iframe,
                        C = !this.lGalleryOn,
                        b = 0;
                    if (C && (b = this.zoomFromOrigin && this.currentImageSize ? this.settings.startAnimationDuration + 10 : this.settings.backdropDuration + 10), !l.hasClass("lg-loaded")) {
                        if (f) {
                            var M = this.mediaContainerPosition,
                                y = M.top,
                                w = M.bottom,
                                H = a(this.items[e], this.outer, y + w, !1, f && this.settings.videoMaxSize);
                            g = this.getVideoContStyle(H)
                        }
                        if (z) {
                            var V = function(e, t, c, i) {
                                return '<div class="lg-video-cont lg-has-iframe" style="width:' + e + "; height: " + t + '">\n                    <iframe class="lg-object" frameborder="0" ' + (i ? 'title="' + i + '"' : "") + ' src="' + c + '"  allowfullscreen="true"></iframe>\n                </div>'
                            }(this.settings.iframeWidth, this.settings.iframeHeight, v, s.iframeTitle);
                            l.prepend(V)
                        } else if (r) {
                            var L = "";
                            C && this.zoomFromOrigin && this.currentImageSize && (L = this.getDummyImageContent(l, e, "")), V = function(e, t, c, i) {
                                return '<div class="lg-video-cont ' + (i && i.youtube ? "lg-has-youtube" : i && i.vimeo ? "lg-has-vimeo" : "lg-has-html5") + '" style="' + c + '">\n                <div class="lg-video-play-button">\n                <svg\n                    viewBox="0 0 20 20"\n                    preserveAspectRatio="xMidYMid"\n                    focusable="false"\n                    aria-labelledby="Play video"\n                    role="img"\n                    class="lg-video-play-icon"\n                >\n                    <title>Play video</title>\n                    <polygon class="lg-video-play-icon-inner" points="1,0 20,10 1,20"></polygon>\n                </svg>\n                <svg class="lg-video-play-icon-bg" viewBox="0 0 50 50" focusable="false">\n                    <circle cx="50%" cy="50%" r="20"></circle></svg>\n                <svg class="lg-video-play-icon-circle" viewBox="0 0 50 50" focusable="false">\n                    <circle cx="50%" cy="50%" r="20"></circle>\n                </svg>\n            </div>\n            ' + (t || "") + '\n            <img class="lg-object lg-video-poster" src="' + e + '" />\n        </div>'
                            }(r, L || "", g, f), l.prepend(V)
                        } else if (f) V = '<div class="lg-video-cont " style="' + g + '"></div>', l.prepend(V);
                        else if (this.setImgMarkup(v, l, e), o || d) {
                            var x = l.find(".lg-object");
                            this.initPictureFill(x)
                        }(r || f) && this.LGel.trigger("lgHasVideo", {
                            index: e,
                            src: v,
                            html5Video: u,
                            hasPoster: !!r,
                            isFirstSlide: C
                        }), this.LGel.trigger("lgAfterAppendSlide", {
                            index: e
                        }), this.lGalleryOn && ".lg-item" === this.settings.appendSubHtmlTo && this.addHtml(e)
                    }
                    var S = 0;
                    b && !c(document.body).hasClass("lg-from-hash") && (S = b), !this.lGalleryOn && this.zoomFromOrigin && this.currentImageSize && (setTimeout(function() {
                        l.removeClass("lg-start-end-progress lg-start-progress").removeAttr("style")
                    }, this.settings.startAnimationDuration + 100), l.hasClass("lg-loaded") || setTimeout(function() {
                        if (l.find(".lg-img-wrap").append(n(e, v, "", o, h, s.sources)), o || d) {
                            var t = l.find(".lg-object");
                            i.initPictureFill(t)
                        }
                        i.onLgObjectLoad(l, e, b, S, !0, !0);
                        var c = l.find(".lg-object").first();
                        ! function(e) {
                            return !!e && !!e.complete && 0 !== e.naturalWidth
                        }(c.get()) ? c.on("load.lg error.lg", function() {
                            i.loadContentOnLoad(e, l, S)
                        }): i.loadContentOnLoad(e, l, S)
                    }, this.settings.startAnimationDuration + 100)), l.addClass("lg-loaded"), this.onLgObjectLoad(l, e, b, S, !1, C), f && f.html5 && !r && l.addClass("lg-complete lg-complete_"), this.zoomFromOrigin && this.currentImageSize || !l.hasClass("lg-complete_") || this.lGalleryOn || setTimeout(function() {
                        l.addClass("lg-complete")
                    }, this.settings.backdropDuration), this.lGalleryOn = !0, !0 === t && (l.hasClass("lg-complete_") ? this.preload(e) : l.find(".lg-object").first().on("load.lg error.lg", function() {
                        i.preload(e)
                    }))
                }, i.prototype.loadContentOnLoad = function(e, t, c) {
                    var i = this;
                    setTimeout(function() {
                        t.find(".lg-dummy-img").remove(), t.removeClass("lg-first-slide"), i.outer.removeClass("lg-first-slide-loading"), i.isDummyImageRemoved = !0, i.preload(e)
                    }, c + 300)
                }, i.prototype.getItemsToBeInsertedToDom = function(e, t, c) {
                    var i = this;
                    void 0 === c && (c = 0);
                    var s = [],
                        a = Math.max(c, 3);
                    a = Math.min(a, this.galleryItems.length);
                    var l = "lg-item-" + this.lgId + "-" + t;
                    if (this.galleryItems.length <= 3) return this.galleryItems.forEach(function(e, t) {
                        s.push("lg-item-" + i.lgId + "-" + t)
                    }), s;
                    if (e < (this.galleryItems.length - 1) / 2) {
                        for (var n = e; n > e - a / 2 && n >= 0; n--) s.push("lg-item-" + this.lgId + "-" + n);
                        var r = s.length;
                        for (n = 0; n < a - r; n++) s.push("lg-item-" + this.lgId + "-" + (e + n + 1))
                    } else {
                        for (n = e; n <= this.galleryItems.length - 1 && n < e + a / 2; n++) s.push("lg-item-" + this.lgId + "-" + n);
                        for (r = s.length, n = 0; n < a - r; n++) s.push("lg-item-" + this.lgId + "-" + (e - n - 1))
                    }
                    return this.settings.loop && (e === this.galleryItems.length - 1 ? s.push("lg-item-" + this.lgId + "-0") : 0 === e && s.push("lg-item-" + this.lgId + "-" + (this.galleryItems.length - 1))), -1 === s.indexOf(l) && s.push("lg-item-" + this.lgId + "-" + t), s
                }, i.prototype.organizeSlideItems = function(e, t) {
                    var i = this,
                        s = this.getItemsToBeInsertedToDom(e, t, this.settings.numberOfSlideItemsInDom);
                    return s.forEach(function(e) {
                        -1 === i.currentItemsInDom.indexOf(e) && i.$inner.append('<div id="' + e + '" class="lg-item"></div>')
                    }), this.currentItemsInDom.forEach(function(e) {
                        -1 === s.indexOf(e) && c("#" + e).remove()
                    }), s
                }, i.prototype.getPreviousSlideIndex = function() {
                    var e = 0;
                    try {
                        var t = this.outer.find(".lg-current").first().attr("id");
                        e = parseInt(t.split("-")[3]) || 0
                    } catch (t) {
                        e = 0
                    }
                    return e
                }, i.prototype.setDownloadValue = function(e) {
                    if (this.settings.download) {
                        var t = this.galleryItems[e];
                        if (!1 === t.downloadUrl || "false" === t.downloadUrl) this.outer.addClass("lg-hide-download");
                        else {
                            var c = this.getElementById("lg-download");
                            this.outer.removeClass("lg-hide-download"), c.attr("href", t.downloadUrl || t.src), t.download && c.attr("download", t.download)
                        }
                    }
                }, i.prototype.makeSlideAnimation = function(e, t, c) {
                    var i = this;
                    this.lGalleryOn && c.addClass("lg-slide-progress"), setTimeout(function() {
                        i.outer.addClass("lg-no-trans"), i.outer.find(".lg-item").removeClass("lg-prev-slide lg-next-slide"), "prev" === e ? (t.addClass("lg-prev-slide"), c.addClass("lg-next-slide")) : (t.addClass("lg-next-slide"), c.addClass("lg-prev-slide")), setTimeout(function() {
                            i.outer.find(".lg-item").removeClass("lg-current"), t.addClass("lg-current"), i.outer.removeClass("lg-no-trans")
                        }, 50)
                    }, this.lGalleryOn ? this.settings.slideDelay : 0)
                }, i.prototype.slide = function(e, t, c, i) {
                    var s = this,
                        l = this.getPreviousSlideIndex();
                    if (this.currentItemsInDom = this.organizeSlideItems(e, l), !this.lGalleryOn || l !== e) {
                        var n = this.galleryItems.length;
                        if (!this.lgBusy) {
                            this.settings.counter && this.updateCurrentCounter(e);
                            var r = this.getSlideItem(e),
                                o = this.getSlideItem(l),
                                h = this.galleryItems[e],
                                d = h.__slideVideoInfo;
                            if (this.outer.attr("data-lg-slide-type", this.getSlideType(h)), this.setDownloadValue(e), d) {
                                var v = this.mediaContainerPosition,
                                    m = v.top,
                                    u = v.bottom,
                                    p = a(this.items[e], this.outer, m + u, !1, d && this.settings.videoMaxSize);
                                this.resizeVideoSlide(e, p)
                            }
                            if (this.LGel.trigger("lgBeforeSlide", {
                                    prevIndex: l,
                                    index: e,
                                    fromTouch: !!t,
                                    fromThumb: !!c
                                }), this.lgBusy = !0, clearTimeout(this.hideBarTimeout), this.arrowDisable(e), i || (e < l ? i = "prev" : e > l && (i = "next")), t) {
                                this.outer.find(".lg-item").removeClass("lg-prev-slide lg-current lg-next-slide");
                                var f = void 0,
                                    g = void 0;
                                n > 2 ? (f = e - 1, g = e + 1, (0 === e && l === n - 1 || e === n - 1 && 0 === l) && (g = 0, f = n - 1)) : (f = 0, g = 1), "prev" === i ? this.getSlideItem(g).addClass("lg-next-slide") : this.getSlideItem(f).addClass("lg-prev-slide"), r.addClass("lg-current")
                            } else this.makeSlideAnimation(i, r, o);
                            this.lGalleryOn || this.loadContent(e, !0), setTimeout(function() {
                                s.lGalleryOn && s.loadContent(e, !0), ".lg-item" !== s.settings.appendSubHtmlTo && s.addHtml(e)
                            }, (this.lGalleryOn ? this.settings.speed + 50 : 50) + (t ? 0 : this.settings.slideDelay)), setTimeout(function() {
                                s.lgBusy = !1, o.removeClass("lg-slide-progress"), s.LGel.trigger("lgAfterSlide", {
                                    prevIndex: l,
                                    index: e,
                                    fromTouch: t,
                                    fromThumb: c
                                })
                            }, (this.lGalleryOn ? this.settings.speed + 100 : 100) + (t ? 0 : this.settings.slideDelay))
                        }
                        this.index = e
                    }
                }, i.prototype.updateCurrentCounter = function(e) {
                    this.getElementById("lg-counter-current").html(e + 1 + "")
                }, i.prototype.updateCounterTotal = function() {
                    this.getElementById("lg-counter-all").html(this.galleryItems.length + "")
                }, i.prototype.getSlideType = function(e) {
                    return e.__slideVideoInfo ? "video" : e.iframe ? "iframe" : "image"
                }, i.prototype.touchMove = function(e, t, c) {
                    var i = t.pageX - e.pageX,
                        s = t.pageY - e.pageY,
                        a = !1;
                    if (this.swipeDirection ? a = !0 : Math.abs(i) > 15 ? (this.swipeDirection = "horizontal", a = !0) : Math.abs(s) > 15 && (this.swipeDirection = "vertical", a = !0), a) {
                        var l = this.getSlideItem(this.index);
                        if ("horizontal" === this.swipeDirection) {
                            null == c || c.preventDefault(), this.outer.addClass("lg-dragging"), this.setTranslate(l, i, 0);
                            var n = l.get().offsetWidth,
                                r = 15 * n / 100 - Math.abs(10 * i / 100);
                            this.setTranslate(this.outer.find(".lg-prev-slide").first(), -n + i - r, 0), this.setTranslate(this.outer.find(".lg-next-slide").first(), n + i + r, 0)
                        } else if ("vertical" === this.swipeDirection && this.settings.swipeToClose) {
                            null == c || c.preventDefault(), this.$container.addClass("lg-dragging-vertical");
                            var o = 1 - Math.abs(s) / window.innerHeight;
                            this.$backdrop.css("opacity", o);
                            var h = 1 - Math.abs(s) / (2 * window.innerWidth);
                            this.setTranslate(l, 0, s, h, h), Math.abs(s) > 100 && this.outer.addClass("lg-hide-items").removeClass("lg-components-open")
                        }
                    }
                }, i.prototype.touchEnd = function(e, t, i) {
                    var s, a = this;
                    "lg-slide" !== this.settings.mode && this.outer.addClass("lg-slide"), setTimeout(function() {
                        a.$container.removeClass("lg-dragging-vertical"), a.outer.removeClass("lg-dragging lg-hide-items").addClass("lg-components-open");
                        var l = !0;
                        if ("horizontal" === a.swipeDirection) {
                            s = e.pageX - t.pageX;
                            var n = Math.abs(e.pageX - t.pageX);
                            s < 0 && n > a.settings.swipeThreshold ? (a.goToNextSlide(!0), l = !1) : s > 0 && n > a.settings.swipeThreshold && (a.goToPrevSlide(!0), l = !1)
                        } else if ("vertical" === a.swipeDirection) {
                            if (s = Math.abs(e.pageY - t.pageY), a.settings.closable && a.settings.swipeToClose && s > 100) return void a.closeGallery();
                            a.$backdrop.css("opacity", 1)
                        }
                        if (a.outer.find(".lg-item").removeAttr("style"), l && Math.abs(e.pageX - t.pageX) < 5) {
                            var r = c(i.target);
                            a.isPosterElement(r) && a.LGel.trigger(v)
                        }
                        a.swipeDirection = void 0
                    }), setTimeout(function() {
                        a.outer.hasClass("lg-dragging") || "lg-slide" === a.settings.mode || a.outer.removeClass("lg-slide")
                    }, this.settings.speed + 100)
                }, i.prototype.enableSwipe = function() {
                    var e = this,
                        t = {},
                        i = {},
                        s = !1,
                        a = !1;
                    this.settings.enableSwipe && (this.$inner.on("touchstart.lg", function(i) {
                        e.dragOrSwipeEnabled = !0;
                        var s = e.getSlideItem(e.index);
                        !c(i.target).hasClass("lg-item") && !s.get().contains(i.target) || e.outer.hasClass("lg-zoomed") || e.lgBusy || 1 !== i.targetTouches.length || (a = !0, e.touchAction = "swipe", e.manageSwipeClass(), t = {
                            pageX: i.targetTouches[0].pageX,
                            pageY: i.targetTouches[0].pageY
                        })
                    }), this.$inner.on("touchmove.lg", function(c) {
                        a && "swipe" === e.touchAction && 1 === c.targetTouches.length && (i = {
                            pageX: c.targetTouches[0].pageX,
                            pageY: c.targetTouches[0].pageY
                        }, e.touchMove(t, i, c), s = !0)
                    }), this.$inner.on("touchend.lg", function(l) {
                        if ("swipe" === e.touchAction) {
                            if (s) s = !1, e.touchEnd(i, t, l);
                            else if (a) {
                                var n = c(l.target);
                                e.isPosterElement(n) && e.LGel.trigger(v)
                            }
                            e.touchAction = void 0, a = !1
                        }
                    }))
                }, i.prototype.enableDrag = function() {
                    var e = this,
                        t = {},
                        i = {},
                        s = !1,
                        a = !1;
                    this.settings.enableDrag && (this.outer.on("mousedown.lg", function(i) {
                        e.dragOrSwipeEnabled = !0;
                        var a = e.getSlideItem(e.index);
                        (c(i.target).hasClass("lg-item") || a.get().contains(i.target)) && (e.outer.hasClass("lg-zoomed") || e.lgBusy || (i.preventDefault(), e.lgBusy || (e.manageSwipeClass(), t = {
                            pageX: i.pageX,
                            pageY: i.pageY
                        }, s = !0, e.outer.get().scrollLeft += 1, e.outer.get().scrollLeft -= 1, e.outer.removeClass("lg-grab").addClass("lg-grabbing"), e.LGel.trigger("lgDragStart"))))
                    }), c(window).on("mousemove.lg.global" + this.lgId, function(c) {
                        s && e.lgOpened && (a = !0, i = {
                            pageX: c.pageX,
                            pageY: c.pageY
                        }, e.touchMove(t, i), e.LGel.trigger("lgDragMove"))
                    }), c(window).on("mouseup.lg.global" + this.lgId, function(l) {
                        if (e.lgOpened) {
                            var n = c(l.target);
                            a ? (a = !1, e.touchEnd(i, t, l), e.LGel.trigger("lgDragEnd")) : e.isPosterElement(n) && e.LGel.trigger(v), s && (s = !1, e.outer.removeClass("lg-grabbing").addClass("lg-grab"))
                        }
                    }))
                }, i.prototype.triggerPosterClick = function() {
                    var e = this;
                    this.$inner.on("click.lg", function(t) {
                        !e.dragOrSwipeEnabled && e.isPosterElement(c(t.target)) && e.LGel.trigger(v)
                    })
                }, i.prototype.manageSwipeClass = function() {
                    var e = this.index + 1,
                        t = this.index - 1;
                    this.settings.loop && this.galleryItems.length > 2 && (0 === this.index ? t = this.galleryItems.length - 1 : this.index === this.galleryItems.length - 1 && (e = 0)), this.outer.find(".lg-item").removeClass("lg-next-slide lg-prev-slide"), t > -1 && this.getSlideItem(t).addClass("lg-prev-slide"), this.getSlideItem(e).addClass("lg-next-slide")
                }, i.prototype.goToNextSlide = function(e) {
                    var t = this,
                        c = this.settings.loop;
                    e && this.galleryItems.length < 3 && (c = !1), this.lgBusy || (this.index + 1 < this.galleryItems.length ? (this.index++, this.LGel.trigger(m, {
                        index: this.index
                    }), this.slide(this.index, !!e, !1, "next")) : c ? (this.index = 0, this.LGel.trigger(m, {
                        index: this.index
                    }), this.slide(this.index, !!e, !1, "next")) : this.settings.slideEndAnimation && !e && (this.outer.addClass("lg-right-end"), setTimeout(function() {
                        t.outer.removeClass("lg-right-end")
                    }, 400)))
                }, i.prototype.goToPrevSlide = function(e) {
                    var t = this,
                        c = this.settings.loop;
                    e && this.galleryItems.length < 3 && (c = !1), this.lgBusy || (this.index > 0 ? (this.index--, this.LGel.trigger(u, {
                        index: this.index,
                        fromTouch: e
                    }), this.slide(this.index, !!e, !1, "prev")) : c ? (this.index = this.galleryItems.length - 1, this.LGel.trigger(u, {
                        index: this.index,
                        fromTouch: e
                    }), this.slide(this.index, !!e, !1, "prev")) : this.settings.slideEndAnimation && !e && (this.outer.addClass("lg-left-end"), setTimeout(function() {
                        t.outer.removeClass("lg-left-end")
                    }, 400)))
                }, i.prototype.keyPress = function() {
                    var e = this;
                    c(window).on("keydown.lg.global" + this.lgId, function(t) {
                        e.lgOpened && !0 === e.settings.escKey && 27 === t.keyCode && (t.preventDefault(), e.settings.allowMediaOverlap && e.outer.hasClass("lg-can-toggle") && e.outer.hasClass("lg-components-open") ? e.outer.removeClass("lg-components-open") : e.closeGallery()), e.lgOpened && e.galleryItems.length > 1 && (37 === t.keyCode && (t.preventDefault(), e.goToPrevSlide()), 39 === t.keyCode && (t.preventDefault(), e.goToNextSlide()))
                    })
                }, i.prototype.arrow = function() {
                    var e = this;
                    this.getElementById("lg-prev").on("click.lg", function() {
                        e.goToPrevSlide()
                    }), this.getElementById("lg-next").on("click.lg", function() {
                        e.goToNextSlide()
                    })
                }, i.prototype.arrowDisable = function(e) {
                    if (!this.settings.loop && this.settings.hideControlOnEnd) {
                        var t = this.getElementById("lg-prev"),
                            c = this.getElementById("lg-next");
                        e + 1 === this.galleryItems.length ? c.attr("disabled", "disabled").addClass("disabled") : c.removeAttr("disabled").removeClass("disabled"), 0 === e ? t.attr("disabled", "disabled").addClass("disabled") : t.removeAttr("disabled").removeClass("disabled")
                    }
                }, i.prototype.setTranslate = function(e, t, c, i, s) {
                    void 0 === i && (i = 1), void 0 === s && (s = 1), e.css("transform", "translate3d(" + t + "px, " + c + "px, 0px) scale3d(" + i + ", " + s + ", 1)")
                }, i.prototype.mousewheel = function() {
                    var e = this;
                    this.outer.on("mousewheel.lg", function(t) {
                        !t.deltaY || e.galleryItems.length < 2 || (t.deltaY > 0 ? e.goToPrevSlide() : e.goToNextSlide(), t.preventDefault())
                    })
                }, i.prototype.isSlideElement = function(e) {
                    return e.hasClass("lg-outer") || e.hasClass("lg-item") || e.hasClass("lg-img-wrap")
                }, i.prototype.isPosterElement = function(e) {
                    var t = this.getSlideItem(this.index).find(".lg-video-play-button").get();
                    return e.hasClass("lg-video-poster") || e.hasClass("lg-video-play-button") || t && t.contains(e.get())
                }, i.prototype.toggleMaximize = function() {
                    var e = this;
                    this.getElementById("lg-maximize").on("click.lg", function() {
                        e.$container.toggleClass("lg-inline"), e.refreshOnResize()
                    })
                }, i.prototype.invalidateItems = function() {
                    for (var e = 0; e < this.items.length; e++) {
                        var t = c(this.items[e]);
                        t.off("click.lgcustom-item-" + t.attr("data-lg-id"))
                    }
                }, i.prototype.manageCloseGallery = function() {
                    var e = this;
                    if (this.settings.closable) {
                        var t = !1;
                        this.getElementById("lg-close").on("click.lg", function() {
                            e.closeGallery()
                        }), this.settings.closeOnTap && (this.outer.on("mousedown.lg", function(i) {
                            var s = c(i.target);
                            t = !!e.isSlideElement(s)
                        }), this.outer.on("mousemove.lg", function() {
                            t = !1
                        }), this.outer.on("mouseup.lg", function(i) {
                            var s = c(i.target);
                            e.isSlideElement(s) && t && (e.outer.hasClass("lg-dragging") || e.closeGallery())
                        }))
                    }
                }, i.prototype.closeGallery = function(e) {
                    var t = this;
                    if (!this.lgOpened || !this.settings.closable && !e) return 0;
                    this.LGel.trigger("lgBeforeClose"), c(window).scrollTop(this.prevScrollTop);
                    var i, s = this.items[this.index];
                    if (this.zoomFromOrigin && s) {
                        var n = this.mediaContainerPosition,
                            r = n.top,
                            o = n.bottom,
                            h = this.galleryItems[this.index],
                            d = h.__slideVideoInfo,
                            v = h.poster,
                            m = a(s, this.outer, r + o, d && !v, d && v && this.settings.videoMaxSize);
                        i = l(s, this.outer, r, o, m)
                    }
                    this.zoomFromOrigin && i ? (this.outer.addClass("lg-closing lg-zoom-from-image"), this.getSlideItem(this.index).addClass("lg-start-end-progress").css("transition-duration", this.settings.startAnimationDuration + "ms").css("transform", i)) : (this.outer.addClass("lg-hide-items"), this.outer.removeClass("lg-zoom-from-image")), this.destroyModules(), this.lGalleryOn = !1, this.isDummyImageRemoved = !1, this.zoomFromOrigin = this.settings.zoomFromOrigin, clearTimeout(this.hideBarTimeout), this.hideBarTimeout = !1, c("html").removeClass("lg-on"), this.outer.removeClass("lg-visible lg-components-open"), this.$backdrop.removeClass("in").css("opacity", 0);
                    var u = this.zoomFromOrigin && i ? Math.max(this.settings.startAnimationDuration, this.settings.backdropDuration) : this.settings.backdropDuration;
                    return this.$container.removeClass("lg-show-in"), setTimeout(function() {
                        t.zoomFromOrigin && i && t.outer.removeClass("lg-zoom-from-image"), t.$container.removeClass("lg-show"), t.$backdrop.removeAttr("style").css("transition-duration", t.settings.backdropDuration + "ms"), t.outer.removeClass("lg-closing " + t.settings.startClass), t.getSlideItem(t.index).removeClass("lg-start-end-progress"), t.$inner.empty(), t.lgOpened && t.LGel.trigger("lgAfterClose", {
                            instance: t
                        }), t.outer.get() && t.outer.get().blur(), t.lgOpened = !1
                    }, u + 100), u + 100
                }, i.prototype.initModules = function() {
                    this.plugins.forEach(function(e) {
                        try {
                            e.init()
                        } catch (e) {
                            console.warn("lightGallery:- make sure lightGallery module is properly initiated")
                        }
                    })
                }, i.prototype.destroyModules = function(e) {
                    this.plugins.forEach(function(t) {
                        try {
                            e ? t.destroy() : t.closeGallery && t.closeGallery()
                        } catch (e) {
                            console.warn("lightGallery:- make sure lightGallery module is properly destroyed")
                        }
                    })
                }, i.prototype.refresh = function(e) {
                    this.settings.dynamic || this.invalidateItems(), this.galleryItems = e || this.getItems(), this.updateControls(), this.openGalleryOnItemClick(), this.LGel.trigger(h)
                }, i.prototype.updateControls = function() {
                    this.addSlideVideoInfo(this.galleryItems), this.updateCounterTotal(), this.manageSingleSlideClassName()
                }, i.prototype.destroy = function() {
                    var e = this,
                        t = this.closeGallery(!0);
                    return setTimeout(function() {
                        e.destroyModules(!0), e.settings.dynamic || e.invalidateItems(), c(window).off(".lg.global" + e.lgId), e.LGel.off(".lg"), e.$container.remove()
                    }, t), t
                }, i
            }();
        return function(e, t) {
            return new f(e, t)
        }
    }),
    function(e, t) {
        "object" == typeof exports && "undefined" != typeof module ? module.exports = t() : "function" == typeof define && define.amd ? define(t) : (e = "undefined" != typeof globalThis ? globalThis : e || self).lgThumbnail = t()
    }(this, function() {
        "use strict";
        var e = function() {
                return (e = Object.assign || function(e) {
                    for (var t, c = 1, i = arguments.length; c < i; c++)
                        for (var s in t = arguments[c]) Object.prototype.hasOwnProperty.call(t, s) && (e[s] = t[s]);
                    return e
                }).apply(this, arguments)
            },
            t = {
                thumbnail: !0,
                animateThumb: !0,
                currentPagerPosition: "middle",
                alignThumbnails: "middle",
                thumbWidth: 100,
                thumbHeight: "80px",
                thumbMargin: 5,
                appendThumbnailsTo: ".lg-components",
                toggleThumb: !1,
                enableThumbDrag: !0,
                enableThumbSwipe: !0,
                thumbnailSwipeThreshold: 10,
                loadYouTubeThumbnail: !0,
                youTubeThumbSize: 1
            },
            c = "lgBeforeSlide";
        return function() {
            function i(e, t) {
                return this.thumbOuterWidth = 0, this.thumbTotalWidth = 0, this.translateX = 0, this.thumbClickable = !1, this.core = e, this.$LG = t, this
            }
            return i.prototype.init = function() {
                this.settings = e(e({}, t), this.core.settings), this.thumbOuterWidth = 0, this.thumbTotalWidth = this.core.galleryItems.length * (this.settings.thumbWidth + this.settings.thumbMargin), this.translateX = 0, this.setAnimateThumbStyles(), this.core.settings.allowMediaOverlap || (this.settings.toggleThumb = !1), this.settings.thumbnail && (this.build(), this.settings.animateThumb ? (this.settings.enableThumbDrag && this.enableThumbDrag(), this.settings.enableThumbSwipe && this.enableThumbSwipe(), this.thumbClickable = !1) : this.thumbClickable = !0, this.toggleThumbBar(), this.thumbKeyPress())
            }, i.prototype.build = function() {
                var e = this;
                this.setThumbMarkup(), this.manageActiveClassOnSlideChange(), this.$lgThumb.first().on("click.lg touchend.lg", function(t) {
                    var c = e.$LG(t.target);
                    c.hasAttribute("data-lg-item-id") && setTimeout(function() {
                        if (e.thumbClickable && !e.core.lgBusy) {
                            var t = parseInt(c.attr("data-lg-item-id"));
                            e.core.slide(t, !1, !0, !1)
                        }
                    }, 50)
                }), this.core.LGel.on(c + ".thumb", function(t) {
                    var c = t.detail.index;
                    e.animateThumb(c)
                }), this.core.LGel.on("lgBeforeOpen.thumb", function() {
                    e.thumbOuterWidth = e.core.outer.get().offsetWidth
                }), this.core.LGel.on("lgUpdateSlides.thumb", function() {
                    e.rebuildThumbnails()
                }), this.core.LGel.on("lgContainerResize.thumb", function() {
                    e.core.lgOpened && setTimeout(function() {
                        e.thumbOuterWidth = e.core.outer.get().offsetWidth, e.animateThumb(e.core.index), e.thumbOuterWidth = e.core.outer.get().offsetWidth
                    }, 50)
                })
            }, i.prototype.setThumbMarkup = function() {
                var e = "lg-thumb-outer ";
                this.settings.alignThumbnails && (e += "lg-thumb-align-" + this.settings.alignThumbnails);
                var t = '<div class="' + e + '">\n        <div class="lg-thumb lg-group">\n        </div>\n        </div>';
                this.core.outer.addClass("lg-has-thumb"), ".lg-components" === this.settings.appendThumbnailsTo ? this.core.$lgComponents.append(t) : this.core.outer.append(t), this.$thumbOuter = this.core.outer.find(".lg-thumb-outer").first(), this.$lgThumb = this.core.outer.find(".lg-thumb").first(), this.settings.animateThumb && this.core.outer.find(".lg-thumb").css("transition-duration", this.core.settings.speed + "ms").css("width", this.thumbTotalWidth + "px").css("position", "relative"), this.setThumbItemHtml(this.core.galleryItems)
            }, i.prototype.enableThumbDrag = function() {
                var e = this,
                    t = {
                        cords: {
                            startX: 0,
                            endX: 0
                        },
                        isMoved: !1,
                        newTranslateX: 0,
                        startTime: new Date,
                        endTime: new Date,
                        touchMoveTime: 0
                    },
                    c = !1;
                this.$thumbOuter.addClass("lg-grab"), this.core.outer.find(".lg-thumb").first().on("mousedown.lg.thumb", function(i) {
                    e.thumbTotalWidth > e.thumbOuterWidth && (i.preventDefault(), t.cords.startX = i.pageX, t.startTime = new Date, e.thumbClickable = !1, c = !0, e.core.outer.get().scrollLeft += 1, e.core.outer.get().scrollLeft -= 1, e.$thumbOuter.removeClass("lg-grab").addClass("lg-grabbing"))
                }), this.$LG(window).on("mousemove.lg.thumb.global" + this.core.lgId, function(i) {
                    e.core.lgOpened && c && (t.cords.endX = i.pageX, t = e.onThumbTouchMove(t))
                }), this.$LG(window).on("mouseup.lg.thumb.global" + this.core.lgId, function() {
                    e.core.lgOpened && (t.isMoved ? t = e.onThumbTouchEnd(t) : e.thumbClickable = !0, c && (c = !1, e.$thumbOuter.removeClass("lg-grabbing").addClass("lg-grab")))
                })
            }, i.prototype.enableThumbSwipe = function() {
                var e = this,
                    t = {
                        cords: {
                            startX: 0,
                            endX: 0
                        },
                        isMoved: !1,
                        newTranslateX: 0,
                        startTime: new Date,
                        endTime: new Date,
                        touchMoveTime: 0
                    };
                this.$lgThumb.on("touchstart.lg", function(c) {
                    e.thumbTotalWidth > e.thumbOuterWidth && (c.preventDefault(), t.cords.startX = c.targetTouches[0].pageX, e.thumbClickable = !1, t.startTime = new Date)
                }), this.$lgThumb.on("touchmove.lg", function(c) {
                    e.thumbTotalWidth > e.thumbOuterWidth && (c.preventDefault(), t.cords.endX = c.targetTouches[0].pageX, t = e.onThumbTouchMove(t))
                }), this.$lgThumb.on("touchend.lg", function() {
                    t.isMoved ? t = e.onThumbTouchEnd(t) : e.thumbClickable = !0
                })
            }, i.prototype.rebuildThumbnails = function() {
                var e = this;
                this.$thumbOuter.addClass("lg-rebuilding-thumbnails"), setTimeout(function() {
                    e.thumbTotalWidth = e.core.galleryItems.length * (e.settings.thumbWidth + e.settings.thumbMargin), e.$lgThumb.css("width", e.thumbTotalWidth + "px"), e.$lgThumb.empty(), e.setThumbItemHtml(e.core.galleryItems), e.animateThumb(e.core.index)
                }, 50), setTimeout(function() {
                    e.$thumbOuter.removeClass("lg-rebuilding-thumbnails")
                }, 200)
            }, i.prototype.setTranslate = function(e) {
                this.$lgThumb.css("transform", "translate3d(-" + e + "px, 0px, 0px)")
            }, i.prototype.getPossibleTransformX = function(e) {
                return e > this.thumbTotalWidth - this.thumbOuterWidth && (e = this.thumbTotalWidth - this.thumbOuterWidth), e < 0 && (e = 0), e
            }, i.prototype.animateThumb = function(e) {
                if (this.$lgThumb.css("transition-duration", this.core.settings.speed + "ms"), this.settings.animateThumb) {
                    var t = 0;
                    switch (this.settings.currentPagerPosition) {
                        case "left":
                            t = 0;
                            break;
                        case "middle":
                            t = this.thumbOuterWidth / 2 - this.settings.thumbWidth / 2;
                            break;
                        case "right":
                            t = this.thumbOuterWidth - this.settings.thumbWidth
                    }
                    this.translateX = (this.settings.thumbWidth + this.settings.thumbMargin) * e - 1 - t, this.translateX > this.thumbTotalWidth - this.thumbOuterWidth && (this.translateX = this.thumbTotalWidth - this.thumbOuterWidth), this.translateX < 0 && (this.translateX = 0), this.setTranslate(this.translateX)
                }
            }, i.prototype.onThumbTouchMove = function(e) {
                return e.newTranslateX = this.translateX, e.isMoved = !0, e.touchMoveTime = (new Date).valueOf(), e.newTranslateX -= e.cords.endX - e.cords.startX, e.newTranslateX = this.getPossibleTransformX(e.newTranslateX), this.setTranslate(e.newTranslateX), this.$thumbOuter.addClass("lg-dragging"), e
            }, i.prototype.onThumbTouchEnd = function(e) {
                e.isMoved = !1, e.endTime = new Date, this.$thumbOuter.removeClass("lg-dragging");
                var t = e.endTime.valueOf() - e.startTime.valueOf(),
                    c = e.cords.endX - e.cords.startX,
                    i = Math.abs(c) / t;
                return i > .15 && e.endTime.valueOf() - e.touchMoveTime < 30 ? ((i += 1) > 2 && (i += 1), i += i * (Math.abs(c) / this.thumbOuterWidth), this.$lgThumb.css("transition-duration", Math.min(i - 1, 2) + "settings"), c *= i, this.translateX = this.getPossibleTransformX(this.translateX - c), this.setTranslate(this.translateX)) : this.translateX = e.newTranslateX, Math.abs(e.cords.endX - e.cords.startX) < this.settings.thumbnailSwipeThreshold && (this.thumbClickable = !0), e
            }, i.prototype.getThumbHtml = function(e, t) {
                var c, i = this.core.galleryItems[t].__slideVideoInfo || {};
                return c = i.youtube && this.settings.loadYouTubeThumbnail ? "//img.youtube.com/vi/" + i.youtube[1] + "/" + this.settings.youTubeThumbSize + ".jpg" : e, '<div data-lg-item-id="' + t + '" class="lg-thumb-item ' + (t === this.core.index ? " active" : "") + '" \n        style="width:' + this.settings.thumbWidth + "px; height: " + this.settings.thumbHeight + ";\n            margin-right: " + this.settings.thumbMargin + 'px;">\n            <img data-lg-item-id="' + t + '" src="' + c + '" />\n        </div>'
            }, i.prototype.getThumbItemHtml = function(e) {
                for (var t = "", c = 0; c < e.length; c++) t += this.getThumbHtml(e[c].thumb, c);
                return t
            }, i.prototype.setThumbItemHtml = function(e) {
                var t = this.getThumbItemHtml(e);
                this.$lgThumb.html(t)
            }, i.prototype.setAnimateThumbStyles = function() {
                this.settings.animateThumb && this.core.outer.addClass("lg-animate-thumb")
            }, i.prototype.manageActiveClassOnSlideChange = function() {
                var e = this;
                this.core.LGel.on(c + ".thumb", function(t) {
                    var c = e.core.outer.find(".lg-thumb-item"),
                        i = t.detail.index;
                    c.removeClass("active"), c.eq(i).addClass("active")
                })
            }, i.prototype.toggleThumbBar = function() {
                var e = this;
                this.settings.toggleThumb && (this.core.outer.addClass("lg-can-toggle"), this.core.$toolbar.append('<button type="button" aria-label="Toggle thumbnails" class="lg-toggle-thumb lg-icon"></button>'), this.core.outer.find(".lg-toggle-thumb").first().on("click.lg", function() {
                    e.core.outer.toggleClass("lg-components-open")
                }))
            }, i.prototype.thumbKeyPress = function() {
                var e = this;
                this.$LG(window).on("keydown.lg.thumb.global" + this.core.lgId, function(t) {
                    e.core.lgOpened && e.settings.toggleThumb && (38 === t.keyCode ? (t.preventDefault(), e.core.outer.addClass("lg-components-open")) : 40 === t.keyCode && (t.preventDefault(), e.core.outer.removeClass("lg-components-open")))
                })
            }, i.prototype.destroy = function() {
                this.settings.thumbnail && (this.$LG(window).off(".lg.thumb.global" + this.core.lgId), this.core.LGel.off(".lg.thumb"), this.core.LGel.off(".thumb"), this.$thumbOuter.remove(), this.core.outer.removeClass("lg-has-thumb"))
            }, i
        }()
    }),
    function(e, t) {
        "object" == typeof exports && "undefined" != typeof module ? module.exports = t() : "function" == typeof define && define.amd ? define(t) : (e = "undefined" != typeof globalThis ? globalThis : e || self).lgZoom = t()
    }(this, function() {
        "use strict";
        var e = function() {
                return (e = Object.assign || function(e) {
                    for (var t, c = 1, i = arguments.length; c < i; c++)
                        for (var s in t = arguments[c]) Object.prototype.hasOwnProperty.call(t, s) && (e[s] = t[s]);
                    return e
                }).apply(this, arguments)
            },
            t = {
                scale: 1,
                zoom: !0,
                actualSize: !0,
                showZoomInOutIcons: !1,
                actualSizeIcons: {
                    zoomIn: "lg-zoom-in",
                    zoomOut: "lg-zoom-out"
                },
                enableZoomAfter: 300
            };
        return function() {
            function c(c, i) {
                return this.core = c, this.$LG = i, this.settings = e(e({}, t), this.core.settings), this
            }
            return c.prototype.buildTemplates = function() {
                var e = this.settings.showZoomInOutIcons ? '<button id="' + this.core.getIdName("lg-zoom-in") + '" type="button" aria-label="Zoom in" class="lg-zoom-in lg-icon"></button><button id="' + this.core.getIdName("lg-zoom-out") + '" type="button" aria-label="Zoom out" class="lg-zoom-out lg-icon"></button>' : "";
                this.settings.actualSize && (e += '<button id="' + this.core.getIdName("lg-actual-size") + '" type="button" aria-label="View actual size" class="' + this.settings.actualSizeIcons.zoomIn + ' lg-icon"></button>'), this.core.outer.addClass("lg-use-transition-for-zoom"), this.core.$toolbar.first().append(e)
            }, c.prototype.enableZoom = function(e) {
                var t = this,
                    c = this.settings.enableZoomAfter + e.detail.delay;
                this.$LG("body").first().hasClass("lg-from-hash") && e.detail.delay ? c = 0 : this.$LG("body").first().removeClass("lg-from-hash"), this.zoomableTimeout = setTimeout(function() {
                    t.isImageSlide() && (t.core.getSlideItem(e.detail.index).addClass("lg-zoomable"), e.detail.index === t.core.index && t.setZoomEssentials())
                }, c + 30)
            }, c.prototype.enableZoomOnSlideItemLoad = function() {
                this.core.LGel.on("lgSlideItemLoad.zoom", this.enableZoom.bind(this))
            }, c.prototype.getModifier = function(e, t, c) {
                var i = e;
                e = Math.abs(e);
                var s = this.getCurrentTransform(c);
                if (!s) return 1;
                var a = 1;
                if ("X" === t) {
                    var l = Math.sign(parseFloat(s[0]));
                    0 === e || 180 === e ? a = 1 : 90 === e && (a = -90 === i && 1 === l || 90 === i && -1 === l ? -1 : 1), a *= l
                } else {
                    var n = Math.sign(parseFloat(s[3]));
                    if (0 === e || 180 === e) a = 1;
                    else if (90 === e) {
                        var r = parseFloat(s[1]),
                            o = parseFloat(s[2]);
                        a = Math.sign(r * o * i * n)
                    }
                    a *= n
                }
                return a
            }, c.prototype.getImageSize = function(e, t, c) {
                return 90 === Math.abs(t) && (c = "x" === c ? "y" : "x"), e[{
                    y: "offsetHeight",
                    x: "offsetWidth"
                } [c]]
            }, c.prototype.getDragCords = function(e, t) {
                return 90 === t ? {
                    x: e.pageY,
                    y: e.pageX
                } : {
                    x: e.pageX,
                    y: e.pageY
                }
            }, c.prototype.getSwipeCords = function(e, t) {
                var c = e.targetTouches[0].pageX,
                    i = e.targetTouches[0].pageY;
                return 90 === t ? {
                    x: i,
                    y: c
                } : {
                    x: c,
                    y: i
                }
            }, c.prototype.getDragAllowedAxises = function(e, t) {
                t = t || this.scale || 1;
                var c = this.imageYSize * t > this.containerRect.height,
                    i = this.imageXSize * t > this.containerRect.width;
                return 90 === e ? {
                    allowX: c,
                    allowY: i
                } : {
                    allowX: i,
                    allowY: c
                }
            }, c.prototype.getCurrentTransform = function(e) {
                if (e) {
                    var t = window.getComputedStyle(e, null),
                        c = t.getPropertyValue("-webkit-transform") || t.getPropertyValue("-moz-transform") || t.getPropertyValue("-ms-transform") || t.getPropertyValue("-o-transform") || t.getPropertyValue("transform") || "none";
                    return "none" !== c ? c.split("(")[1].split(")")[0].split(",") : void 0
                }
            }, c.prototype.getCurrentRotation = function(e) {
                if (!e) return 0;
                var t = this.getCurrentTransform(e);
                return t ? Math.round(Math.atan2(parseFloat(t[1]), parseFloat(t[0])) * (180 / Math.PI)) : 0
            }, c.prototype.setZoomEssentials = function() {
                var e = this.core.getSlideItem(this.core.index).find(".lg-image").first(),
                    t = this.core.getSlideItem(this.core.index).find(".lg-img-rotate").first().get();
                this.rotateValue = this.getCurrentRotation(t), this.imageYSize = this.getImageSize(e.get(), this.rotateValue, "y"), this.imageXSize = this.getImageSize(e.get(), this.rotateValue, "x"), this.containerRect = this.core.outer.get().getBoundingClientRect(), this.modifierX = this.getModifier(this.rotateValue, "X", t), this.modifierY = this.getModifier(this.rotateValue, "Y", t)
            }, c.prototype.zoomImage = function(e) {
                var t, c, i = (this.containerRect.width - this.imageXSize) / 2 + this.containerRect.left,
                    s = this.core.mediaContainerPosition,
                    a = s.top,
                    l = s.bottom,
                    n = Math.abs(a - l) / 2,
                    r = (this.containerRect.height - this.imageYSize - n * this.modifierX) / 2 + this.scrollTop + this.containerRect.top;
                1 === e && (this.positionChanged = !1);
                var o = this.getDragAllowedAxises(Math.abs(this.rotateValue), e),
                    h = o.allowY,
                    d = o.allowX;
                this.positionChanged && (t = this.left / (this.scale - 1), c = this.top / (this.scale - 1), this.pageX = Math.abs(t) + i, this.pageY = Math.abs(c) + r, this.positionChanged = !1);
                var v = this.getPossibleSwipeDragCords(this.rotateValue, e),
                    m = (e - 1) * (i - this.pageX),
                    u = (e - 1) * (r - this.pageY);
                d ? this.isBeyondPossibleLeft(m, v.minX) ? m = v.minX : this.isBeyondPossibleRight(m, v.maxX) && (m = v.maxX) : e > 1 && (m < v.minX ? m = v.minX : m > v.maxX && (m = v.maxX)), h ? this.isBeyondPossibleTop(u, v.minY) ? u = v.minY : this.isBeyondPossibleBottom(u, v.maxY) && (u = v.maxY) : e > 1 && (u < v.minY ? u = v.minY : u > v.maxY && (u = v.maxY)), this.setZoomStyles({
                    x: m,
                    y: u,
                    scale: e
                })
            }, c.prototype.setZoomStyles = function(e) {
                var t = this.core.getSlideItem(this.core.index).find(".lg-image").first(),
                    c = this.core.outer.find(".lg-current .lg-dummy-img").first(),
                    i = t.parent();
                this.scale = e.scale, t.css("transform", "scale3d(" + e.scale + ", " + e.scale + ", 1)"), c.css("transform", "scale3d(" + e.scale + ", " + e.scale + ", 1)");
                var s = "translate3d(" + e.x + "px, " + e.y + "px, 0)";
                i.css("transform", s), this.left = e.x, this.top = e.y
            }, c.prototype.setActualSize = function(e, t) {
                var c = this;
                if (this.core.galleryItems[this.core.index].src && !this.core.outer.hasClass("lg-first-slide-loading")) {
                    var i = this.getCurrentImageActualSizeScale();
                    this.core.outer.hasClass("lg-zoomed") ? this.scale = 1 : this.scale = this.getScale(i), this.setPageCords(t), this.beginZoom(this.scale), this.zoomImage(this.scale), setTimeout(function() {
                        c.core.outer.removeClass("lg-grabbing").addClass("lg-grab")
                    }, 10)
                }
            }, c.prototype.getNaturalWidth = function(e) {
                var t = this.core.getSlideItem(e).find(".lg-image").first(),
                    c = this.core.galleryItems[e].width;
                return c ? parseFloat(c) : t.get().naturalWidth
            }, c.prototype.getActualSizeScale = function(e, t) {
                return e > t ? e / t || 2 : 1
            }, c.prototype.getCurrentImageActualSizeScale = function() {
                var e = this.core.getSlideItem(this.core.index).find(".lg-image").first().get().offsetWidth,
                    t = this.getNaturalWidth(this.core.index) || e;
                return this.getActualSizeScale(t, e)
            }, c.prototype.getPageCords = function(e) {
                var t = {};
                if (e) t.x = e.pageX || e.targetTouches[0].pageX, t.y = e.pageY || e.targetTouches[0].pageY;
                else {
                    var c = this.core.outer.get().getBoundingClientRect();
                    t.x = c.width / 2 + c.left, t.y = c.height / 2 + this.scrollTop + c.top
                }
                return t
            }, c.prototype.setPageCords = function(e) {
                var t = this.getPageCords(e);
                this.pageX = t.x, this.pageY = t.y
            }, c.prototype.beginZoom = function(e) {
                return this.core.outer.removeClass("lg-zoom-drag-transition lg-zoom-dragging"), e > 1 ? (this.core.outer.addClass("lg-zoomed"), this.core.getElementById("lg-actual-size").removeClass(this.settings.actualSizeIcons.zoomIn).addClass(this.settings.actualSizeIcons.zoomOut)) : this.resetZoom(), e > 1
            }, c.prototype.getScale = function(e) {
                var t = this.getCurrentImageActualSizeScale();
                return e < 1 ? e = 1 : e > t && (e = t), e
            }, c.prototype.init = function() {
                var e = this;
                if (this.settings.zoom) {
                    this.buildTemplates(), this.enableZoomOnSlideItemLoad();
                    var t = null;
                    this.core.outer.on("dblclick.lg", function(t) {
                        e.$LG(t.target).hasClass("lg-image") && e.setActualSize(e.core.index, t)
                    }), this.core.outer.on("touchstart.lg", function(c) {
                        var i = e.$LG(c.target);
                        1 === c.targetTouches.length && i.hasClass("lg-image") && (t ? (clearTimeout(t), t = null, c.preventDefault(), e.setActualSize(e.core.index, c)) : t = setTimeout(function() {
                            t = null
                        }, 300))
                    }), this.core.LGel.on("lgContainerResize.zoom lgRotateRight.zoom lgRotateLeft.zoom lgFlipHorizontal.zoom lgFlipVertical.zoom", function() {
                        e.core.lgOpened && e.isImageSlide() && (e.setPageCords(), e.setZoomEssentials(), e.zoomImage(e.scale))
                    }), this.$LG(window).on("scroll.lg.zoom.global" + this.core.lgId, function() {
                        e.core.lgOpened && (e.scrollTop = e.$LG(window).scrollTop())
                    }), this.core.getElementById("lg-zoom-out").on("click.lg", function() {
                        e.core.outer.find(".lg-current .lg-image").get() && (e.scale -= e.settings.scale, e.scale = e.getScale(e.scale), e.beginZoom(e.scale), e.zoomImage(e.scale))
                    }), this.core.getElementById("lg-zoom-in").on("click.lg", function() {
                        e.zoomIn()
                    }), this.core.getElementById("lg-actual-size").on("click.lg", function() {
                        e.setActualSize(e.core.index)
                    }), this.core.LGel.on("lgBeforeOpen.zoom", function() {
                        e.core.outer.find(".lg-item").removeClass("lg-zoomable")
                    }), this.core.LGel.on("lgAfterOpen.zoom", function() {
                        e.scrollTop = e.$LG(window).scrollTop(), e.pageX = e.core.outer.width() / 2, e.pageY = e.core.outer.height() / 2 + e.scrollTop, e.scale = 1
                    }), this.core.LGel.on("lgAfterSlide.zoom", function(t) {
                        var c = t.detail.prevIndex;
                        e.scale = 1, e.positionChanged = !1, e.resetZoom(c), e.isImageSlide() && e.setZoomEssentials()
                    }), this.zoomDrag(), this.pinchZoom(), this.zoomSwipe(), this.zoomableTimeout = !1, this.positionChanged = !1
                }
            }, c.prototype.zoomIn = function(e) {
                this.core.galleryItems[this.core.index].src && (e ? this.scale = e : this.scale += this.settings.scale, this.scale = this.getScale(this.scale), this.beginZoom(this.scale), this.zoomImage(this.scale))
            }, c.prototype.resetZoom = function(e) {
                this.core.outer.removeClass("lg-zoomed lg-zoom-drag-transition");
                var t = this.core.getElementById("lg-actual-size"),
                    c = this.core.getSlideItem(void 0 !== e ? e : this.core.index);
                t.removeClass(this.settings.actualSizeIcons.zoomOut).addClass(this.settings.actualSizeIcons.zoomIn), c.find(".lg-img-wrap").first().removeAttr("style"), c.find(".lg-image").first().removeAttr("style"), this.scale = 1, this.left = 0, this.top = 0, this.setPageCords()
            }, c.prototype.getTouchDistance = function(e) {
                return Math.sqrt((e.targetTouches[0].pageX - e.targetTouches[1].pageX) * (e.targetTouches[0].pageX - e.targetTouches[1].pageX) + (e.targetTouches[0].pageY - e.targetTouches[1].pageY) * (e.targetTouches[0].pageY - e.targetTouches[1].pageY))
            }, c.prototype.pinchZoom = function() {
                var e = this,
                    t = 0,
                    c = !1,
                    i = 1,
                    s = this.core.getSlideItem(this.core.index);
                this.core.$inner.on("touchstart.lg", function(c) {
                    s = e.core.getSlideItem(e.core.index), 2 !== c.targetTouches.length || e.core.outer.hasClass("lg-first-slide-loading") || !e.$LG(c.target).hasClass("lg-item") && !s.get().contains(c.target) || (i = e.scale || 1, e.core.outer.removeClass("lg-zoom-drag-transition lg-zoom-dragging"), e.core.touchAction = "pinch", t = e.getTouchDistance(c))
                }), this.core.$inner.on("touchmove.lg", function(a) {
                    if (2 === a.targetTouches.length && "pinch" === e.core.touchAction && (e.$LG(a.target).hasClass("lg-item") || s.get().contains(a.target))) {
                        a.preventDefault();
                        var l = e.getTouchDistance(a),
                            n = t - l;
                        !c && Math.abs(n) > 5 && (c = !0), c && (e.scale = Math.max(1, i + .008 * -n), e.zoomImage(e.scale))
                    }
                }), this.core.$inner.on("touchend.lg", function(i) {
                    "pinch" === e.core.touchAction && (e.$LG(i.target).hasClass("lg-item") || s.get().contains(i.target)) && (c = !1, t = 0, e.scale <= 1 ? e.resetZoom() : (e.scale = e.getScale(e.scale), e.zoomImage(e.scale), e.core.outer.addClass("lg-zoomed")), e.core.touchAction = void 0)
                })
            }, c.prototype.touchendZoom = function(e, t, c, i, s, a) {
                var l = t.x - e.x,
                    n = t.y - e.y,
                    r = Math.abs(l) / s + 1,
                    o = Math.abs(n) / s + 1;
                r > 2 && (r += 1), o > 2 && (o += 1), l *= r, n *= o;
                var h = this.core.getSlideItem(this.core.index).find(".lg-img-wrap").first(),
                    d = {};
                d.x = this.left + l * this.modifierX, d.y = this.top + n * this.modifierY;
                var v = this.getPossibleSwipeDragCords(a);
                (Math.abs(l) > 15 || Math.abs(n) > 15) && (i && (this.isBeyondPossibleTop(d.y, v.minY) ? d.y = v.minY : this.isBeyondPossibleBottom(d.y, v.maxY) && (d.y = v.maxY)), c && (this.isBeyondPossibleLeft(d.x, v.minX) ? d.x = v.minX : this.isBeyondPossibleRight(d.x, v.maxX) && (d.x = v.maxX)), i ? this.top = d.y : d.y = this.top, c ? this.left = d.x : d.x = this.left, this.setZoomSwipeStyles(h, d), this.positionChanged = !0)
            }, c.prototype.getZoomSwipeCords = function(e, t, c, i, s) {
                var a = {};
                if (i) {
                    if (a.y = this.top + (t.y - e.y) * this.modifierY, this.isBeyondPossibleTop(a.y, s.minY)) {
                        var l = s.minY - a.y;
                        a.y = s.minY - l / 6
                    } else if (this.isBeyondPossibleBottom(a.y, s.maxY)) {
                        var n = a.y - s.maxY;
                        a.y = s.maxY + n / 6
                    }
                } else a.y = this.top;
                if (c) {
                    if (a.x = this.left + (t.x - e.x) * this.modifierX, this.isBeyondPossibleLeft(a.x, s.minX)) {
                        var r = s.minX - a.x;
                        a.x = s.minX - r / 6
                    } else if (this.isBeyondPossibleRight(a.x, s.maxX)) {
                        var o = a.x - s.maxX;
                        a.x = s.maxX + o / 6
                    }
                } else a.x = this.left;
                return a
            }, c.prototype.isBeyondPossibleLeft = function(e, t) {
                return e >= t
            }, c.prototype.isBeyondPossibleRight = function(e, t) {
                return e <= t
            }, c.prototype.isBeyondPossibleTop = function(e, t) {
                return e >= t
            }, c.prototype.isBeyondPossibleBottom = function(e, t) {
                return e <= t
            }, c.prototype.isImageSlide = function() {
                var e = this.core.galleryItems[this.core.index];
                return "image" === this.core.getSlideType(e)
            }, c.prototype.getPossibleSwipeDragCords = function(e, t) {
                var c = t || this.scale || 1,
                    i = Math.abs(c),
                    s = this.core.mediaContainerPosition,
                    a = s.top,
                    l = s.bottom,
                    n = Math.abs(a - l) / 2,
                    r = (this.imageYSize - this.containerRect.height) / 2 + n * this.modifierX,
                    o = this.containerRect.height - this.imageYSize * i + r,
                    h = (this.imageXSize - this.containerRect.width) / 2,
                    d = this.containerRect.width - this.imageXSize * i + h,
                    v = {
                        minY: r,
                        maxY: o,
                        minX: h,
                        maxX: d
                    };
                return 90 === Math.abs(e) && (v = {
                    minY: h,
                    maxY: d,
                    minX: r,
                    maxX: o
                }), v
            }, c.prototype.setZoomSwipeStyles = function(e, t) {
                e.css("transform", "translate3d(" + t.x + "px, " + t.y + "px, 0)")
            }, c.prototype.zoomSwipe = function() {
                var e, t, c = this,
                    i = {},
                    s = {},
                    a = !1,
                    l = !1,
                    n = !1,
                    r = new Date,
                    o = (new Date, this.core.getSlideItem(this.core.index));
                this.core.$inner.on("touchstart.lg", function(s) {
                    if (c.core.galleryItems[c.core.index].src && (o = c.core.getSlideItem(c.core.index), (c.$LG(s.target).hasClass("lg-item") || o.get().contains(s.target)) && 1 === s.targetTouches.length && c.core.outer.hasClass("lg-zoomed"))) {
                        s.preventDefault(), r = new Date, c.core.touchAction = "zoomSwipe", t = c.core.getSlideItem(c.core.index).find(".lg-img-wrap").first();
                        var a = c.getDragAllowedAxises(Math.abs(c.rotateValue));
                        n = a.allowY, ((l = a.allowX) || n) && (i = c.getSwipeCords(s, Math.abs(c.rotateValue))), e = c.getPossibleSwipeDragCords(c.rotateValue), c.core.outer.addClass("lg-zoom-dragging lg-zoom-drag-transition")
                    }
                }), this.core.$inner.on("touchmove.lg", function(r) {
                    if (1 === r.targetTouches.length && "zoomSwipe" === c.core.touchAction && (c.$LG(r.target).hasClass("lg-item") || o.get().contains(r.target))) {
                        r.preventDefault(), c.core.touchAction = "zoomSwipe", s = c.getSwipeCords(r, Math.abs(c.rotateValue));
                        var h = c.getZoomSwipeCords(i, s, l, n, e);
                        (Math.abs(s.x - i.x) > 15 || Math.abs(s.y - i.y) > 15) && (a = !0, c.setZoomSwipeStyles(t, h))
                    }
                }), this.core.$inner.on("touchend.lg", function(e) {
                    if ("zoomSwipe" === c.core.touchAction && (c.$LG(e.target).hasClass("lg-item") || o.get().contains(e.target))) {
                        if (c.core.touchAction = void 0, c.core.outer.removeClass("lg-zoom-dragging"), !a) return;
                        a = !1;
                        var t = (new Date).valueOf() - r.valueOf();
                        c.touchendZoom(i, s, l, n, t, c.rotateValue)
                    }
                })
            }, c.prototype.zoomDrag = function() {
                var e, t, c, i, s = this,
                    a = {},
                    l = {},
                    n = !1,
                    r = !1,
                    o = !1,
                    h = !1;
                this.core.outer.on("mousedown.lg.zoom", function(t) {
                    if (s.core.galleryItems[s.core.index].src) {
                        var l = s.core.getSlideItem(s.core.index);
                        if (s.$LG(t.target).hasClass("lg-item") || l.get().contains(t.target)) {
                            e = new Date, i = s.core.getSlideItem(s.core.index).find(".lg-img-wrap").first();
                            var r = s.getDragAllowedAxises(Math.abs(s.rotateValue));
                            h = r.allowY, o = r.allowX, s.core.outer.hasClass("lg-zoomed") && s.$LG(t.target).hasClass("lg-object") && (o || h) && (t.preventDefault(), a = s.getDragCords(t, Math.abs(s.rotateValue)), c = s.getPossibleSwipeDragCords(s.rotateValue), n = !0, s.core.outer.get().scrollLeft += 1, s.core.outer.get().scrollLeft -= 1, s.core.outer.removeClass("lg-grab").addClass("lg-grabbing lg-zoom-drag-transition lg-zoom-dragging"))
                        }
                    }
                }), this.$LG(window).on("mousemove.lg.zoom.global" + this.core.lgId, function(e) {
                    if (n) {
                        r = !0, l = s.getDragCords(e, Math.abs(s.rotateValue));
                        var t = s.getZoomSwipeCords(a, l, o, h, c);
                        s.setZoomSwipeStyles(i, t)
                    }
                }), this.$LG(window).on("mouseup.lg.zoom.global" + this.core.lgId, function(c) {
                    if (n) {
                        if (t = new Date, n = !1, s.core.outer.removeClass("lg-zoom-dragging"), r && (a.x !== l.x || a.y !== l.y)) {
                            l = s.getDragCords(c, Math.abs(s.rotateValue));
                            var i = t.valueOf() - e.valueOf();
                            s.touchendZoom(a, l, o, h, i, s.rotateValue)
                        }
                        r = !1
                    }
                    s.core.outer.removeClass("lg-grabbing").addClass("lg-grab")
                })
            }, c.prototype.closeGallery = function() {
                this.resetZoom()
            }, c.prototype.destroy = function() {
                this.$LG(window).off(".lg.zoom.global" + this.core.lgId), this.core.LGel.off(".lg.zoom"), this.core.LGel.off(".zoom"), clearTimeout(this.zoomableTimeout), this.zoomableTimeout = !1
            }, c
        }()
    }),
    function(e, t) {
        "object" == typeof exports && "undefined" != typeof module ? module.exports = t() : "function" == typeof define && define.amd ? define(t) : (e = "undefined" != typeof globalThis ? globalThis : e || self).lgFullscreen = t()
    }(this, function() {
        "use strict";
        var e = function() {
                return (e = Object.assign || function(e) {
                    for (var t, c = 1, i = arguments.length; c < i; c++)
                        for (var s in t = arguments[c]) Object.prototype.hasOwnProperty.call(t, s) && (e[s] = t[s]);
                    return e
                }).apply(this, arguments)
            },
            t = {
                fullScreen: !0
            };
        return function() {
            function c(c, i) {
                return this.core = c, this.$LG = i, this.settings = e(e({}, t), this.core.settings), this
            }
            return c.prototype.init = function() {
                var e = "";
                if (this.settings.fullScreen) {
                    if (!(document.fullscreenEnabled || document.webkitFullscreenEnabled || document.mozFullScreenEnabled || document.msFullscreenEnabled)) return;
                    e = '<button type="button" aria-label="Toggle fullscreen" class="lg-fullscreen lg-icon"></button>', this.core.$toolbar.append(e), this.fullScreen()
                }
            }, c.prototype.isFullScreen = function() {
                return document.fullscreenElement || document.mozFullScreenElement || document.webkitFullscreenElement || document.msFullscreenElement
            }, c.prototype.requestFullscreen = function() {
                var e = document.documentElement;
                e.requestFullscreen ? e.requestFullscreen() : e.msRequestFullscreen ? e.msRequestFullscreen() : e.mozRequestFullScreen ? e.mozRequestFullScreen() : e.webkitRequestFullscreen && e.webkitRequestFullscreen()
            }, c.prototype.exitFullscreen = function() {
                document.exitFullscreen ? document.exitFullscreen() : document.msExitFullscreen ? document.msExitFullscreen() : document.mozCancelFullScreen ? document.mozCancelFullScreen() : document.webkitExitFullscreen && document.webkitExitFullscreen()
            }, c.prototype.fullScreen = function() {
                var e = this;
                this.$LG(document).on("fullscreenchange.lg.global" + this.core.lgId + " \n            webkitfullscreenchange.lg.global" + this.core.lgId + " \n            mozfullscreenchange.lg.global" + this.core.lgId + " \n            MSFullscreenChange.lg.global" + this.core.lgId, function() {
                    e.core.lgOpened && e.core.outer.toggleClass("lg-fullscreen-on")
                }), this.core.outer.find(".lg-fullscreen").first().on("click.lg", function() {
                    e.isFullScreen() ? e.exitFullscreen() : e.requestFullscreen()
                })
            }, c.prototype.closeGallery = function() {
                this.isFullScreen() && this.exitFullscreen()
            }, c.prototype.destroy = function() {
                this.$LG(document).off("fullscreenchange.lg.global" + this.core.lgId + " \n            webkitfullscreenchange.lg.global" + this.core.lgId + " \n            mozfullscreenchange.lg.global" + this.core.lgId + " \n            MSFullscreenChange.lg.global" + this.core.lgId)
            }, c
        }()
    }),
    function(e, t) {
        "object" == typeof exports && "undefined" != typeof module ? module.exports = t() : "function" == typeof define && define.amd ? define(t) : (e = "undefined" != typeof globalThis ? globalThis : e || self).lgRelativeCaption = t()
    }(this, function() {
        "use strict";
        var e = function() {
                return (e = Object.assign || function(e) {
                    for (var t, c = 1, i = arguments.length; c < i; c++)
                        for (var s in t = arguments[c]) Object.prototype.hasOwnProperty.call(t, s) && (e[s] = t[s]);
                    return e
                }).apply(this, arguments)
            },
            t = {
                relativeCaption: !1
            };
        return function() {
            function c(c) {
                this.core = c;
                var i = {
                    addClass: this.core.settings.addClass + " lg-relative-caption"
                };
                return this.core.settings = e(e({}, this.core.settings), i), this.settings = e(e(e({}, t), this.core.settings), i), this
            }
            return c.prototype.init = function() {
                var e = this;
                this.settings.relativeCaption && (this.core.LGel.on("lgSlideItemLoad.caption", function(t) {
                    var c = t.detail,
                        i = c.index,
                        s = c.delay;
                    setTimeout(function() {
                        i === e.core.index && e.setRelativeCaption(i)
                    }, s)
                }), this.core.LGel.on("lgAfterSlide.caption", function(t) {
                    var c = t.detail.index;
                    setTimeout(function() {
                        e.core.getSlideItem(c).hasClass("lg-complete") && e.setRelativeCaption(c)
                    })
                }), this.core.LGel.on("lgBeforeSlide.caption", function(t) {
                    var c = t.detail.index;
                    setTimeout(function() {
                        e.core.getSlideItem(c).removeClass("lg-show-caption")
                    })
                }), this.core.LGel.on("lgContainerResize.caption", function(t) {
                    e.setRelativeCaption(e.core.index)
                }))
            }, c.prototype.setCaptionStyle = function(e, t, c) {
                var i = this.core.getSlideItem(e).find(".lg-relative-caption-item"),
                    s = this.core.getSlideItem(e).find(".lg-sub-html");
                s.css("width", t.width + "px").css("left", t.left + "px");
                var a = i.get().getBoundingClientRect(),
                    l = c.bottom - t.bottom - a.height;
                s.css("top", "auto").css("bottom", Math.max(l, 0) + "px")
            }, c.prototype.setRelativeCaption = function(e) {
                var t = this.core.getSlideItem(e);
                if (t.hasClass("lg-current")) {
                    var c = this.core.getSlideItem(e).find(".lg-object").get().getBoundingClientRect(),
                        i = this.core.getSlideItem(e).get().getBoundingClientRect();
                    this.setCaptionStyle(e, c, i), t.addClass("lg-show-caption")
                }
            }, c.prototype.destroy = function() {
                this.core.LGel.off(".caption")
            }, c
        }()
    }),
    function(e, t) {
        "object" == typeof exports && "undefined" != typeof module ? module.exports = t() : "function" == typeof define && define.amd ? define(t) : (e = "undefined" != typeof globalThis ? globalThis : e || self).lgAutoplay = t()
    }(this, function() {
        "use strict";
        var e = function() {
                return (e = Object.assign || function(e) {
                    for (var t, c = 1, i = arguments.length; c < i; c++)
                        for (var s in t = arguments[c]) Object.prototype.hasOwnProperty.call(t, s) && (e[s] = t[s]);
                    return e
                }).apply(this, arguments)
            },
            t = {
                autoplay: !0,
                slideShowAutoplay: !1,
                slideShowInterval: 5e3,
                progressBar: !0,
                forceSlideShowAutoplay: !1,
                autoplayControls: !0,
                appendAutoplayControlsTo: ".lg-toolbar"
            };
        return function() {
            function c(c) {
                return this.core = c, this.settings = e(e({}, t), this.core.settings), this
            }
            return c.prototype.init = function() {
                var e = this;
                this.settings.autoplay && (this.interval = !1, this.fromAuto = !0, this.pausedOnTouchDrag = !1, this.pausedOnSlideChange = !1, this.settings.autoplayControls && this.controls(), this.settings.progressBar && this.core.outer.append('<div class="lg-progress-bar"><div class="lg-progress"></div></div>'), this.settings.slideShowAutoplay && this.core.LGel.once("lgSlideItemLoad.autoplay", function() {
                    e.startAuto()
                }), this.core.LGel.on("lgDragStart.autoplay touchstart.lg.autoplay", function() {
                    e.interval && (e.cancelAuto(), e.pausedOnTouchDrag = !0)
                }), this.core.LGel.on("lgDragEnd.autoplay touchend.lg.autoplay", function() {
                    !e.interval && e.pausedOnTouchDrag && (e.startAuto(), e.pausedOnTouchDrag = !1)
                }), this.core.LGel.on("lgBeforeSlide.autoplay", function() {
                    e.showProgressBar(), !e.fromAuto && e.interval ? (e.cancelAuto(), e.pausedOnSlideChange = !0) : e.pausedOnSlideChange = !1, e.fromAuto = !1
                }), this.core.LGel.on("lgAfterSlide.autoplay", function() {
                    e.pausedOnSlideChange && !e.interval && e.settings.forceSlideShowAutoplay && (e.startAuto(), e.pausedOnSlideChange = !1)
                }), this.showProgressBar())
            }, c.prototype.showProgressBar = function() {
                var e = this;
                if (this.settings.progressBar && this.fromAuto) {
                    var t = this.core.outer.find(".lg-progress-bar"),
                        c = this.core.outer.find(".lg-progress");
                    this.interval && (c.removeAttr("style"), t.removeClass("lg-start"), setTimeout(function() {
                        c.css("transition", "width " + (e.core.settings.speed + e.settings.slideShowInterval) + "ms ease 0s"), t.addClass("lg-start")
                    }, 20))
                }
            }, c.prototype.controls = function() {
                var e = this;
                this.core.outer.find(this.settings.appendAutoplayControlsTo).append('<button aria-label="Toggle autoplay" type="button" class="lg-autoplay-button lg-icon"></button>'), this.core.outer.find(".lg-autoplay-button").first().on("click.lg.autoplay", function() {
                    e.core.outer.hasClass("lg-show-autoplay") ? e.cancelAuto() : e.interval || e.startAuto()
                })
            }, c.prototype.startAuto = function() {
                var e = this;
                this.core.outer.find(".lg-progress").css("transition", "width " + (this.core.settings.speed + this.settings.slideShowInterval) + "ms ease 0s"), this.core.outer.addClass("lg-show-autoplay"), this.core.outer.find(".lg-progress-bar").addClass("lg-start"), this.interval = setInterval(function() {
                    e.core.index + 1 < e.core.galleryItems.length ? e.core.index++ : e.core.index = 0, e.fromAuto = !0, e.core.slide(e.core.index, !1, !1, "next")
                }, this.core.settings.speed + this.settings.slideShowInterval)
            }, c.prototype.cancelAuto = function() {
                this.interval && (this.core.outer.find(".lg-progress").removeAttr("style"), this.core.outer.removeClass("lg-show-autoplay"), this.core.outer.find(".lg-progress-bar").removeClass("lg-start")), clearInterval(this.interval), this.interval = !1
            }, c.prototype.closeGallery = function() {
                this.cancelAuto()
            }, c.prototype.destroy = function() {
                this.settings.autoplay && this.core.outer.find(".lg-progress-bar").remove(), this.core.LGel.off(".lg.autoplay"), this.core.LGel.off(".autoplay")
            }, c
        }()
    });
const SEARCH_TIME_OUT = 500,
    PRODUCTS = [0, 3, 5, 6, 7],
    POSTS = [1],
    DISEASES = [2],
    SEARCH_HISTORY_LOCAL_STORAGE_KEY = "keywords-history",
    MAX_SIZE_SEARCH_HISTORY = 10,
    MIN_LENGTH_SEARCH = 2,
    MAX_LENGTH_SEARCH = 250,
    MAX_LENGTH_INPUT_ON_MOBILE = 45,
    MAX_LENGTH_INPUT_ON_DESKTOP = 80;

function isMobile() {
    return void 0 !== window.orientation || -1 !== navigator.userAgent.indexOf("IEMobile")
}

function formatPrice(e) {
    return null == e ? "0" : (e = "string" != typeof e ? e.toString() : parseFloat(e).toString()).replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.")
}

function trimSpace(e) {
    return e.replace(/(?:(?:^|\n)\s+|\s+(?:$|\n))/g, "").replace(/\s+/g, " ")
}

function trimSpecialCharacter(e) {
    return e.replace(/[!@$%^*()+=<>?\/,.:' "&#\[]/g, " ")
}

function highlight(e, t) {
    t = (t = trimSpace(t)).split(" ").join("|");
    var c = new RegExp("(" + t + ")", "gi");
    return e.replace(c, "<em class='highlight'>$1</em>")
}

function showImage(e) {
    return new RegExp("(thuoc.png)", "g").exec(e) ? "" : e
}

function bindEventClickLiElement() {
    $(".lch-suggest-text, .lch-suggest-his, .lch-suggest-cate").find("li").on("click", function(e) {
        var t = $(this).find("a");
        window.location.href = t.attr("href")
    })
}
var removeChar = function(e) {
    return e.replace(/(<([^>]+)>)/gi, "").replace(/!|@|\$|%|\^|\*|\(|\)|\+|\=|\<|\>|\?|\/|,|\.|\:|\'||\"|\&|\#|\[|\]|~/g, "")
};

function getDataFromES(e, t) {
    return !1
}
const Search = function() {
    var e = $("#input-main"),
        t = $(".lch-search-btn"),
        c = $('input[name="loai"]'),
        i = $(".lch-search-suggestion"),
        s = $("#form-search"),
        a = $("#result"),
        l = $("#close-icon"),
        n = null;
    return String.prototype.formatSearchInput = function(e) {
        return this.slice(0, e) + "..."
    }, {
        init() {
            t.on("click", function() {
                if (0 === e.val().length) return alert("Bạn chưa nhập từ khóa tìm kiếm !"), e.focus(), !1
            }), $(document).on("click", function(e) {
                "result" !== $(e.target).attr("id") && a.hide(), "input-main" === $(e.target).attr("id") && a.show()
            }), $(".c-dropdown__item").on("click", function() {
                var t = $(this).attr("data-dropdown-value"),
                    i = $(".c-dropdown__item.active").attr("data-dropdown-value");
                console.log(t, i), c.val(t), void 0 !== t && e.val().length > 0 && getDataFromES(e.val(), t)
            }), s.on("submit", function(t) {
                var i = e.val(),
                    s = `/tim-kiem?s=${i}&loai=${c.val()}`;
                if (0 !== i.trim().length) {
                    isMobile() && i.length >= 45 && (i = i.formatSearchInput(45)), !isMobile() && i.length >= 80 && (i = i.formatSearchInput(80));
                    var a = {
                            title: i,
                            url: s
                        },
                        l = JSON.parse(window.localStorage.getItem("keywords-history")) || [];
                    l.unshift(a), l.length > 10 && l.splice(10), window.localStorage.setItem("keywords-history", JSON.stringify(l))
                }
            }), e.on("click keyup", function() {
                if (0 === e.val().length) {
                    var t = JSON.parse(window.localStorage.getItem("keywords-history")) || [];
                    if (t.length > 0) {
                        var c = `\n                        <div class="lch-suggest-section lch-suggest-his">\n                            <div class="suggest-title">Lịch sử tìm kiếm\n                                <span id="clear-search-history">Xóa</span>\n                            </div>\n                            \n                            <ul>${t.map(function(e){return'<li><a href="/tim-kiem?s='+removeChar(e.title)+'"&loai=tatca&doituong=tatca">'+removeChar(e.title)+"</a></li>"}).join("")}</ul>\n                        </div>`;
                        $(".lch-search-suggestion-history").html(c).show(), $(".lch-search-suggestion").hide(), bindEventClickLiElement()
                    }
                }
            }), $(document).on("click", "#clear-search-history", function() {
                window.localStorage.removeItem("keywords-history"), $(".lch-suggest-his").empty().html(""), $(".lch-search-suggestion-history").hide(), console.log("Clear search history OK")
            }), e.on("keyup", function(t) {
                if (38 === t.which || 40 === t.which || 37 === t.which || 39 === t.which) return !1;
                clearTimeout(n), t.preventDefault();
                var s = $(this).val(),
                    a = c.val();
                "" === s ? (i.hide(), l.hide()) : (l.show(), l.on("click", function() {
                    $(this).hide(), i.hide(), e.val("").focus()
                })), n = setTimeout(function() {
                    getDataFromES(s, a)
                }, 500)
            }), console.log("App Search is loaded")
        }
    }
}();

function w3_open() {
    document.getElementById("mySidebar").style.display = "block", document.getElementById("show").style.display = "none", document.getElementById("overlay-full").style.display = "block", document.getElementById("fixed").style.display = "none", document.getElementsByTagName("html")[0].classList.add("scroll-no")
}

function w3_close() {
    document.getElementById("mySidebar").style.display = "none", document.getElementById("show").style.display = "block", document.getElementById("overlay-full").style.display = "none", document.getElementById("fixed").style.display = "block", document.getElementsByTagName("html")[0].classList.remove("scroll-no")
}

function myAccFunc1() {
    var e = document.getElementById("demoAcc1"); - 1 == e.className.indexOf("w3-show") ? (e.className += " w3-show", e.previousElementSibling.className += " w3-green") : (e.className = e.className.replace(" w3-show", ""), e.previousElementSibling.className = e.previousElementSibling.className.replace(" w3-green", ""))
}

function gioithieu() {
    var e = document.getElementById("gioithieu-dropdown"); - 1 == e.className.indexOf("w3-show") ? (e.className += " w3-show", e.previousElementSibling.className += " w3-green") : (e.className = e.className.replace(" w3-show", ""), e.previousElementSibling.className = e.previousElementSibling.className.replace(" w3-green", ""))
}

function dropdown() {
    for (const e of document.querySelectorAll(".prd-dropdown-button")) e.addEventListener("click", function() {
        this.parentNode.classList.toggle("open"), this.parentNode.parentNode.parentNode.classList.remove("active")
    });
    window.addEventListener("click", function(e) {
        for (const t of document.querySelectorAll(".drop-js")) t.contains(e.target) || t.classList.remove("open")
    })
}
var typingTimerHeader;
Search.init(), $(document).ready(function() {
        $(".carousel").slick({
            lazyLoad: "ondemand",
            slidesToScroll: 1,
            autoplay: !0,
            arrows: !0
        }), $(".hidden1").click(function() {
            $("#home").removeClass("fill"), $(".overlay").css({
                display: "none"
            }), $(".hidden1").css({
                display: "none"
            })
        }), $(".btn-bp a").click(function() {
            var e = $(this).attr("data-tab"),
                t = $("#" + e);
            if ($("a").removeClass("active"), $(this).addClass("active"), $(".tab-content").removeClass("current"), $("#" + e).addClass("current"), !($(window).innerWidth() <= 767)) return !1;
            $(".btn-bp").addClass("wrapping"), $(".btn-main .xoa").addClass("delete"), $(".btn-main").addClass("them"), $(".btn-bp a ").removeClass("active1"), $(this).addClass("active1"), $(".body-content").fadeIn("them"), $(".body-content").css("display", "inline-table"), $(".ss-view-body h2 span").show(), t.children("a").length > 12 && $(t.children(".xemthem")).css("display", "block"), $(".xemthem").click(function() {
                var e = $(this).attr("data-tab");
                $("#" + e).addClass("full row"), $(this).fadeOut()
            }), $(document).on("click", function(e) {
                $(e.target).closest(".tab-content").length || ($(".tab-content").removeClass("full row"), t.children("a").length > 12 && $(t.children(".xemthem")).fadeIn())
            })
        }), $(".ss-view-body h2 span").click(function() {
            $(".btn-main .xoa").removeClass("delete"), $(".btn-bp").removeClass("wrapping"), $(".btn-main").removeClass("them"), $(".btn-bp .nut-btn ").removeClass("active1 active"), $(".body-content").hide(), $(this).hide()
        });
        var e = $(".selected"),
            t = $(".dropdown-list"),
            c = $(".dropdown-list li");
        e.click(function() {
            t.toggleClass("active"), t.hasClass("active") && c.click(function() {
                c.hasClass("active") ? $(this).siblings().removeClass("active") : $(this).addClass("active"), t.removeClass("active"), e.children("span").html($(this).html())
            })
        });
        var i = $(".selected1"),
            s = $(".dropdown-list1"),
            a = $(".dropdown-list1 li");
        return i.click(function() {
            s.toggleClass("active"), s.hasClass("active") && a.click(function() {
                a.hasClass("active") ? $(this).siblings().removeClass("active") : $(this).addClass("active"), s.removeClass("active"), i.children("span").html($(this).html())
            })
        }), $(".item li ").click(function() {
            $("li").removeClass("active"), $(this).addClass("active")
        }), $(".nav-control li ").click(function() {
            $("li").removeClass("active"), $(this).addClass("active")
        }), $(".pull-right .btn ").click(function() {
            $(".btn").removeClass("active"), $(this).addClass("active")
        }), $(".pagination li a").click(function() {
            $("a").removeClass("active"), $(this).addClass("active")
        }), $(".c-dropdown__list li").click(function() {
            $(".c-dropdown__item").removeClass("active"), $(this).addClass("active");
            var e = $(".c-dropdown__item.active").attr("data-dropdown-value"),
                t = $("#global-search");
            switch (e) {
                case "thuoc":
                    t.attr("placeholder", "Tìm kiếm thuốc...");
                    break;
                case "thucphamchucnang":
                    t.attr("placeholder", "Tìm kiếm thực phẩm chức năng...");
                    break;
                case "thongtinbenhly":
                    t.attr("placeholder", "Tìm kiếm thông tin bệnh lý...");
                    break;
                case "gocsuckhoe":
                    t.attr("placeholder", "Tìm kiếm góc sức khỏe...");
                    break;
                case "duocmypham":
                    t.attr("placeholder", "Tìm kiếm dược mỹ phẩm...");
                    break;
                case "chamsoccanhan":
                    t.attr("placeholder", "Tìm kiếm chăm sóc cá nhân...");
                    break;
                default:
                    t.attr("placeholder", "Tìm thuốc, thực phẩm chức năng, bệnh lý, mỹ phẩm...")
            }
        }), $(".ss-group-benh .tab2 .title").click(function() {
            var e = $(this).attr("data-tab");
            return $("#" + e).children().children(), $(".title").removeClass("active active-h3"), $(this).addClass("active"), $(".tab-sub-item").removeClass("current current-h3"), $("#" + e).toggleClass("current"), $(".ss-group-benh .tab2 .title h3").click && ($(this).addClass("active-h3"), $("h3").css("color", "#414141"), $(".tab-sub-item").removeClass("current-h3"), $("#" + e).addClass("current-h3")), $("html, body").animate({
                scrollTop: $(this).offset().top - 70
            }, "slow"), !1
        }), $(".dropdown button").click(function() {
            $(this).children().toggleClass("rotated")
        }), window.onclick = function(e) {
            if (!e.target.matches(".title")) {
                var t, c = document.getElementsByClassName("tab-sub-item");
                for (t = 0; t < c.length; t++) {
                    var i = c[t];
                    i.classList.contains("current") && (i.classList.remove("current"), $(".title").removeClass("active"))
                }
            }
        }, $("ul.tabs li").click(function() {
            var e = $(this).attr("data-tab");
            $("ul.tabs li").removeClass("active"), $(".tab-content-item").removeClass("current"), $(this).addClass("active"), $("#" + e).addClass("current")
        }), $("#list").click(function(e) {
            e.preventDefault(), $(".prd").addClass("list-group-item")
        }), $("#grid").click(function(e) {
            e.preventDefault(), $(".prd").removeClass("list-group-item"), $(".prd").addClass("grid-group-item")
        }), $(window).innerWidth() <= 767 ? ($("#list").click(function() {
            $(this).addClass("delete"), $(this).removeClass("active"), $("#grid").removeClass("delete"), $("#grid").addClass("active"), $(".prd").addClass("list-group-item"), $(".prd").removeClass("grid-group-item")
        }), $("#grid").click(function() {
            $(this).addClass("delete"), $(this).removeClass("active"), $("#list").removeClass("delete"), $(".prd").removeClass("list-group-item"), $(".prd").addClass("grid-group-item")
        }), $(window).innerWidth() <= 767 && ($("#list1").click(function() {
            $(this).addClass("delete"), $(this).removeClass("active"), $("#grid1").removeClass("delete"), $("#grid1").addClass("active"), $(".prd").addClass("list-group-item"), $(".prd").removeClass("grid-group-item")
        }), $("#grid1").click(function() {
            $(this).addClass("delete"), $(this).removeClass("active"), $("#list1").removeClass("delete"), $(".prd").removeClass("list-group-item"), $(".prd").addClass("grid-group-item")
        }), void $(".wrapper-h").slick({
            infinite: !0,
            autoplay: !0,
            dots: !0,
            speed: 2e3,
            slidesToShow: 2,
            slidesToScroll: 2
        }))) : ($("body").css("overflow-x", "auto"), !1)
    }), $(document).ready(function() {
        $(".list-item .more a").click(function() {
            $(".list-item ul").removeClass("compact"), $(".list-item ul").addClass("remove-border"), $(".list-item ul li:nth-child(4)").css("border-bottom", "1px solid #ddd"), $(this).parent().hide()
        }), $('input[type="radio"]').click(function() {
            "radio-1" == $(this).attr("id") && ($(".address").show(), $(".home").hide())
        }), $('input[type="radio"]').click(function() {
            "radio-2" == $(this).attr("id") && ($(".address").hide(), $(".home").show())
        }), $('input[type="radio"]').click(function() {
            "radio-3" == $(this).attr("id") && $(".wrapper").hide()
        }), $('input[type="radio"]').click(function() {
            "radio-4" == $(this).attr("id") && $(".wrapper").show()
        }), $("#overlay-full").click(function() {
            $("#mySidebar").hide(), $("#show").show(), $(this).hide(), $("html").removeClass("scroll-no")
        })
    }),
    function(e, t, c, i) {
        "use strict";
        var s = e("html");
        s.on("click.ui.dropdown", ".js-dropdown", function(t) {
            t.preventDefault(), e(this).toggleClass("is-open")
        }), s.on("click.ui.dropdown", ".js-dropdown [data-dropdown-value]", function(t) {
            t.preventDefault();
            var c = e(this),
                i = c.parents(".js-dropdown");
            i.find(".js-dropdown__input").val(c.data("dropdown-value")), i.find(".js-dropdown__current").text(c.text())
        }), s.on("click.ui.dropdown", function(t) {
            e(t.target).parents().hasClass("js-dropdown") || e(".js-dropdown").removeClass("is-open")
        })
    }(jQuery, window, document), $(document).ready(function() {
        const e = $(".js-menu").children(),
            t = e.find(".menu__child");
        e.mouseover(function() {
            $(this).find(".menu__child").addClass("js-child"), t.hasClass("js-child") && $(".ov-js").show()
        }).mouseout(function() {
            $(this).find(".menu__child").removeClass("js-child"), $(".ov-js").hide()
        });
        var c = $(".item-btn-js");
        c.on("click", function() {
            $(this).hasClass("active") ? ($(this).next("#demoAcc1").removeClass("w3-show"), $(this).removeClass("active")) : (c.next("#demoAcc1").removeClass("w3-show"), $(this).next("#demoAcc1").addClass("w3-show"), c.removeClass("active"), $(this).addClass("active"))
        })
    }), $(document).ready(function() {
        $(".js-head").on("click", function() {
            const e = $(this);
            e.children(".lc-ic"), e.hasClass("active") ? e.removeClass("active") : ($(".js-head").removeClass("active"), e.addClass("active"))
        }), $(".js-down"), $(".js-checked").children().on("click", function() {
            var e = $(this).closest(".js-down");
            $(this).hasClass("active") ? $(this).removeClass("active") : (e.find(".filter-item").removeClass("active"), $(this).addClass("active"))
        }), $(".filter-sort").click(function() {
            $(".filter-sort").removeClass("active"), $(this).addClass("active"), $(".filter-feature").hasClass("active") && ($(".stardust-drawer__container").addClass("stardust-drawer__container__active").prev(".filter-drawer__background").addClass("filter-drawer__background--active"), $("html").addClass("no-scroll")), $(".icon-cancel,.filter-drawer__background").hasClass("active") && ($(".stardust-drawer__container").removeClass("stardust-drawer__container__active").prev(".filter-drawer__background").removeClass("filter-drawer__background--active"), $("html").removeClass("no-scroll"))
        }), $(".ic-js").on("click", function() {
            $(".ic-js").removeClass("active"), $(this).addClass("active"), $(".ic-js").last().hasClass("active") ? $(".product-grid").addClass("product-grid-list") : $(".product-grid").removeClass("product-grid-list")
        }), $(".prd-dropdown-menu").each(function() {
            $(this).children().click(function() {
                $(".drop-js").find("li").removeClass("active"), $(this).addClass("active");
                const e = $(this).text();
                $(this).parent().closest(".drop-js").find(".prd-dropdown-button span").text(e)
            })
        }), $(window).innerWidth() <= 768 && ($(".ic-js").unbind("click"), $(".ic-js").on("click", function() {
            const e = $(".icon-th-layout"),
                t = $(".icon-th-list");
            e.hasClass("active") ? (e.removeClass("active"), $(this).next().addClass("active"), $(".product-grid").addClass("product-grid-list")) : ($(".product-grid").removeClass("product-grid-list"), t.removeClass("active"), $(this).prev().addClass("active"))
        }))
    }), dropdown(), $(document).ready(function() {
        $(".tabs-list li").on("click", function() {
            $(".tabs-list li").removeClass("current"), $(this).addClass("current"), $(".tabs-cur").removeClass("current");
            const e = $(this).attr("data-tabs");
            $("#" + e).addClass("current"), lazyLoad()
        })
    }), $(document).ready(function() {
        new Swiper("#banner", {
            slidesPerView: 1,
            loop: !1
        })
    }), $(document).ready(function() {
        $(window).width() <= 768 ? ($(".swip-button").remove(), $(".slide-mb").addClass("swiper-container").attr("id", "swip-mb"), $(".flex-space").addClass("swiper-wrapper"), $(".col-cs").addClass("swiper-slide").css("margin-right", "0"), new Swiper("#swip-mb", {
            slidesPerView: 2,
            spaceBetween: 10,
            loop: !1,
            pagination: {
                el: ".sw-pa",
                clickable: !0,
                renderBullet: function(e, t) {
                    return `<span class="custom-pa ${t}"></span>`
                }
            }
        })) : ($(".swip-row").addClass("swiper-container").attr("id", "swip-row"), $(".sw-wr").addClass("swiper-wrapper"), $(".sw-sl").addClass("swiper-slide"), new Swiper("#swip-row", {
            loop: !1,
            navigation: {
                nextEl: ".swip-next",
                prevEl: ".swip-prev"
            },
            breakpoints: {
                992: {
                    slidesPerView: 5,
                    spaceBetween: 20
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 20
                }
            }
        }))
    }), $(document).on("input", ".number", function() {
        var e = $(this),
            t = (e.data(), e.parent());
        t.parent();
        let c = t.find(".button-count"),
            i = c.first(),
            s = c.last();
        this.value = this.value.replace(/[^\d]/g, "");
        let a = parseInt($(this).val());
        a <= 1 ? (this.value = 1, i.addClass("disabled"), s.removeClass("disabled")) : a >= 999 ? (this.value = 999, s.addClass("disabled"), i.removeClass("disabled")) : (i.removeClass("disabled"), s.removeClass("disabled"))
    }), $(document).on("click", ".decrease", function() {
        var e = $(this),
            t = (e.data(), e.parent());
        t.parent();
        let c = t.find(".number"),
            i = parseInt(c.val(), 10),
            s = t.find(".button-count"),
            a = s.first(),
            l = s.last();
        i = isNaN(i) ? 0 : i, i--, c.val(i), i >= 999 ? l.addClass("disable") : l.removeClass("disabled"), e.hasClass("decreaseMain") && i <= 1 && a.addClass("disabled"), i <= 0 && ("inputQtyMain" === c.attr("id") && c.val(1), a.addClass("disabled"))
    }), $(document).on("click", ".increase", function() {
        var e = $(this),
            t = (e.data(), e.parent());
        t.parent();
        let c = t.find(".number"),
            i = parseInt(c.val(), 10),
            s = t.find(".button-count"),
            a = s.first(),
            l = s.last();
        i = isNaN(i) ? 0 : i, i++, c.val(i), i <= 0 ? a.addClass("disabled") : a.removeClass("disabled"), i >= 999 && (c.val(999), l.addClass("disabled"))
    });
var doneTypingIntervalHeader = 500;
$(document).on("keyup", ".inputQtyHeader", function() {
    let e = $(this).val();
    e.match(/[^\d]/g) || (e = parseInt(e), clearTimeout(typingTimerHeader), isNaN(e) || (typingTimerHeader = setTimeout(doneTypingHeader.bind(this), doneTypingIntervalHeader)))
}), $(document).on("click", ".decreaseHeader", function() {
    var e = $(this),
        t = e.data(),
        c = e.parent(),
        i = (c.parent(), setupDefault());
    let s = c.find(".inputQtyHeader"),
        a = parseInt(s.val());
    console.log(a), isNaN(a) && (s.val(1), a = 1), a >= 0 && (t.qty = a, sendSer("/cart_v1/updateCartHeader", t, e, i))
}), $(document).on("click", ".increaseHeader", function() {
    var e = $(this),
        t = e.data(),
        c = e.parent(),
        i = (c.parent(), setupDefault());
    let s = c.find(".inputQtyHeader"),
        a = parseInt(s.val());
    isNaN(a) && (s.val(1), a = 1), a <= 999 && (t.qty = a, sendSer("/cart/updateCartHeader", t, e, i))
}), $(document).on("keyup", ".inputQtyHeaderMB", function() {
    let e = $(this).val();
    e.match(/[^\d]/g) || (e = parseInt(e), clearTimeout(typingTimerHeader), isNaN(e) || (typingTimerHeader = setTimeout(doneTypingHeader.bind(this), doneTypingIntervalHeader)))
}), $(document).on("click", ".decreaseHeaderMB", function() {
    var e = $(this),
        t = e.data(),
        c = e.parent(),
        i = (c.parent(), setupDefault());
    let s = c.find(".inputQtyHeaderMB"),
        a = parseInt(s.val());
    isNaN(a) && (s.val(1), a = 1), a >= 0 && (t.qty = a, sendSer("/cart/updateCartHeader", t, e, i))
}), $(document).on("click", ".increaseHeaderMB", function() {
    var e = $(this),
        t = e.data(),
        c = e.parent(),
        i = (c.parent(), setupDefault());
    let s = c.find(".inputQtyHeaderMB"),
        a = parseInt(s.val());
    isNaN(a) && (s.val(1), a = 1), a <= 999 && (t.qty = a, sendSer("/cart/updateCartHeader", t, e, i))
}), $(document).on("click", ".btnBuyProduct", function(e) {
    var t = $(window).width() < 992,
        c = $(this),
        i = c.data(),
        s = (c.parent().parent(), {});
    e.preventDefault(), s.begin = function(e, t) {}, s.success = function(e, c, i) {
        if (setSuccessAjax(e, c, i), $(".cartEmpty").length > 0) return window.location.href = "/dat-hang-v3";
        t ? ($("#cartPopupMB").addClass("open"), previousScrollY = window.scrollY, $("html").addClass("disable-scroll-safari"), $("#textSuccessHeaderMB").removeClass("fade")) : ($("html, body").animate({
            scrollTop: 0
        }, "slow"), $("#cartPopupDes").addClass("activePopup"), $("#textSuccessHeaderDes").show())
    };
    var a = [c.data("promotions")],
        l = localStorage.getItem("anonymousId"),
        n = localStorage.getItem("customerId");
    i.Anonymous = l, i.customerId = n, i.unit = c.data("unit"), i.promotions = a, sendSer("/cart_v1/updateCartHeader", i, c, s), addToCartTrackingAntsomi([{
        id: i.id,
        name: i.name,
        price: i.price,
        quantity: i.qty,
        promotions: i.promotions
    }])
}), $(document).on("click", ".btnRemoveHeader", function() {
    var e = $(this).data("promotions"),
        t = $(this),
        c = t.data(),
        i = (t.parent().parent(), setupDefault()),
        s = localStorage.getItem("anonymousId"),
        a = localStorage.getItem("customerId");
    c.customerId = a, c.Anonymous = s, c.unit = t.data("dvt"), c.promotion = e, c.qty = 0, c.quantity = t.data("qltDefault"), sendSer("/cart_v1/updateCartHeader", c, t, i)
});
var previousScrollY = 0;

function doneTypingHeader() {
    var e = $(this),
        t = e.data(),
        c = (e.parent().parent(), setupDefault()),
        i = localStorage.getItem("anonymousId"),
        s = localStorage.getItem("customerId"),
        a = $(this).val();
    t.qtyDefault = e.data("qltDefault"), t.qty = parseInt(a), t.Anonymous = i, t.customerId = s, t.unit = e.data("dvt"), sendSer("/cart_v1/updateCartHeader", t, e, c)
}

function setupDefault() {
    let e = {
        begin: function(e, t) {
            e.prop("disabled", !0), $("#btnDoneOrder").addClass("disableATag")
        },
        success: function(e, t, c) {
            if (0 == e.totalQty) $("#cartPopupDes").remove(), $("#cartPopupMB").remove(), $(".menuCartItemCount").remove(), $(".lch-cart-mb .iconCart").removeClass("p-r-24"), $("html").removeClass("disable-scroll-safari"), window.scrollTo(0, previousScrollY);
            else {
                let c = `.cartHeaderDesItem${e.id}`,
                    i = `.cartHeaderMBItem${e.id}`;
                if (1 == e.code) {
                    let t = $(`<div>${e.htmlDes}</div>`).hide().find(c).html(),
                        s = $(`<div>${e.htmlMB}</div>`).hide().find(i).html();
                    $(c).html(t), $(i).html(s)
                } else $(c).remove(), $(i).remove();
                $(".totalFinalPrice").html(vMonney(e.totalFinalPrice) + "đ"), $(".menuCartItemCount").length > 0 ? $(".menuCartItemCount").html(e.totalQty) : $(".iconCart").append(`<span class="fs-ui-15 txt-gray-900 f-w-500 menuCartItemCount">${e.totalQty}</span>`), $(window).width() < 922 && $(".lch-cart-mb .iconCart").addClass("p-r-24"), e.totalQty > 1 ? $(".tamTinh").css("cssText", "") : $(".tamTinh").css("cssText", "display : none !important"), setTimeout(function() {
                    t.prop("disabled", !1), $("#btnDoneOrder").removeClass("disableATag")
                }, 200)
            }
            ga("send", "event", "Header", "Click Header", "Cart - Thay đổi số lượng", {
                nonInteraction: 1
            })
        }
    };
    return e
}

function sendSer(e, t, c = "", i = {}) {
    i.debug && console.log(t), i.method = i.method ? i.method : "POST", i.begin && i.begin(c, t), t instanceof FormData || delete t.front;
    var s, a = {
        url: e,
        data: t,
        processData: !1,
        contentType: !1,
        type: i.method,
        xhr: function() {
            return (s = new window.XMLHttpRequest).upload.addEventListener("progress", function(e) {
                if (e.lengthComputable) {
                    var s = e.loaded / e.total;
                    s = parseInt(100 * s), i.xhr && i.xhr(s, c, t)
                }
            }, !1), s
        },
        success: function(e) {
            i.success && i.success(e, c, t)
        },
        error: function(e, s) {
            i.error && i.error(e, s, c, t)
        },
        complete: function(e) {
            i.complete && i.complete(e, c, t)
        }
    };
    return t instanceof FormData || (delete a.processData, delete a.contentType), $.ajax(a), s
}

function vMonney(e) {
    return e.toLocaleString("vi-VN")
}

function setSuccessAjax(e, t, c) {
    let i = $(`<div> \n                    ${e.html}\n                </div>`).hide(),
        s = i.find("#cartPopupDes"),
        a = i.find("#cartPopupMB");
    $("#cartPopupDes").length > 0 ? $("#cartPopupDes").html(s.html()) : $(".wrapperCartHeaderDes").append(s), $("#cartPopupMB").length > 0 ? $("#cartPopupMB").html(a.html()) : $(".wrapperCartHeaderMB").html(a);
    let l = s.find('input[name="countItemCartHeader"]').val();
    $(".menuCartItemCount").length > 0 ? $(".menuCartItemCount").html(l) : $(".iconCart").append(`<span class="lc__cart-count badge badge-warning badge-circle badge-xxs circle fs-ui-15 txt-gray-900 f-w-500 menuCartItemCount">${l}</span>`), $(window).width() < 922 && $(".lch-cart-mb .iconCart").addClass("p-r-24"), l > 1 ? $(".tamTinh").css("cssText", "") : $(".tamTinh").css("cssText", "display : none !important"), l > 3 ? $(".notitfy-box").addClass("active") : $(".notitfy-box").removeClass("active")
}

function addToCartTrackingAntsomi(e) {
    web_event.track("product", "add_to_cart", {
        items: e
    }), dataLayer.push({
        event: "add-To-Cart",
        ecommerce: {
            add: {
                products: [{
                    id: e[0].sku,
                    price: e[0].price,
                    quantity: e[0].quantity
                }]
            }
        }
    })
}
$(document).on("click touch", ".close-md", function() {
    $("html").removeClass("disable-scroll-safari"), window.scrollTo(0, previousScrollY)
}), $("body").off("click", ".btnDeleteItemBuyLater").on("click", ".btnDeleteItemBuyLater", function(e) {
    var t = $(this),
        c = t.data(),
        i = (t.parent().parent().parent(), {}),
        s = t.closest(".itemBuyLater");
    e.preventDefault(), i.begin = function(e, t) {
        s.remove(), $(".itemBuyLater").length || $(".titleBuyLater").attr("style", "display:none !important")
    }, i.success = function(e, t, c) {}, sendSer("/cart/removeItemBuyLater", c, t, i)
}), $("body").off("click", ".btnDeleteItemRecently").on("click", ".btnDeleteItemRecently", function(e) {
    var t = $(this),
        c = t.data(),
        i = (t.parent().parent().parent(), {}),
        s = t.closest(".itemRecently");
    e.preventDefault(), i.begin = function(e, t) {
        s.remove(), $(".itemRecently").length || $(".titleRecently").attr("style", "display:none !important")
    }, i.success = function(e, t, c) {}, sendSer("/product/removeItemRecently", c, t, i)
}), $(document).on("click", function(e) {
    var t = $("#cartPopupDes");
    t.is(e.target) || 0 !== t.has(e.target).length || $("#cartPopupDes").removeClass("activePopup")
}), $(document).on("click touch", ".notify-boxMB", function(e) {
    $(".notify-boxMB_inner").is(e.target) || 0 !== $(".notify-boxMB_inner").has(e.target).length || ($(".notify-boxMB").removeClass("open"), $("html").removeClass("disable-scroll-safari"), window.scrollTo(0, previousScrollY))
});
const RESULT = $(".lc__suggestion"),
    HISTORY = $(".lc__history");

function search() {
    var e = null;
    $("#input-main").keyup(function(t) {
        t.preventDefault();
        var c = $(this).val();
        clearTimeout(e), c.length >= 2 && c.length <= 250 ? e = setTimeout(function() {
            $.ajax({
                url: "/search-suggest/",
                type: "GET",
                data: {
                    keyword: c
                },
                success: function(e) {
                    showKeywordSuggest(e.keywords, c), showCategorySuggest(e.categories, c), showProductsSuggest(e.products, c), HISTORY.hide(), RESULT.show(), $("#result").show()
                }
            })
        }, 700) : (RESULT.hide(), HISTORY.show(), renderHistory(), $("#result").hide())
    })
}

function showProductsSuggest(e, t) {
    var c = $(".products-suggest");
    $(".see-all").html(`<a href="/tim-kiem?s=${t.replace(/ /g,"-")}&loai=tatca&doituong=tatca" class="link link-icon link-xs">Xem tất cả <i class="ic-angle-right m-l-4"></i></a>`), console.log("product", e), e.length > 0 ? ($(".lc__productSuggest").show(), c.html(""), e.forEach(function(e, i) {
        var s = "";
        e.isShowPrice && (s = e.discount > 0 ? `<strike class="fs-p-14 fs-p-md-13 txt-gray block fs-p-md-13 m-r-4">${e.priceLabel}</strike>\n                                <div class="product-price">\n                                    <span class="fs-p-16 fs-p-md-14 txt-primary-700 f-w-500 fs-p-md-14">${e.saleLabel}</span>\n                                    / ${e.unitDefaultLabel}\n                                </div>` : `<div class="product-price">\n                                    <span class="fs-p-16 fs-p-md-14 txt-primary-700 f-w-500 fs-p-md-14">${e.priceLabel}</span>\n                                    / ${e.unitDefaultLabel}\n                                </div>`);
        var a = "";
        e.rootCategory && (a = `<div class="product__label-cate m-t-4">\n                                <a href="${e.rootCategory.url}" class="badge badge-xs badge-sub-gray cs-badge">${e.rootCategory.name}</a>\n                            </div>`), c.append(`\n                    <div class="lc__productSuggest-item" data-url="${e.slug}">\n                        <div class="product-pic">\n                            <a href="${e.slug}" onclick="ga('send', 'event', 'Form', 'Search Form', 'Click Fill Search Form');"><picture><img src="${e.primaryImage}" alt="${e.name}"></picture></a>\n                        </div>\n                        <div class="product-info">\n                            <a href="${e.slug}" onclick="ga('send', 'event', 'Form', 'Search Form', 'Click Fill Search Form');"><p class="fs-p-14 txt-gray-700">${highlightKeyword(e.name,t)}</p></a>\n                            ${a}\n                            <div class="product-info__price u-flex align-items-center m-t-4">\n                                ${s}\n                            </div>\n                        </div>\n                    </div>\n                `)
    })) : $(".lc__productSuggest").hide()
}

function showCategorySuggest(e, t) {
    var c = $(".category-suggest");
    e.length > 0 ? ($(".lc__cateSuggest").show(), c.html(""), e.forEach(function(e, i) {
        c.append(`<li class="li-category-suggest" data-url="${e.url}"><a href="${e.url}" onclick="ga('send', 'event', 'Form', 'Search Form', 'Click Fill Search Form');"><span class="highlightLink">${highlightCategory(e.name,t)}</span> trong ${e.categoryName}</a></li>`)
    })) : $(".lc__cateSuggest").hide()
}

function showKeywordSuggest(e, t) {
    var c = $("#keywords-suggest");
    c.html(""), e.length > 0 ? ($(".lc__keywords-suggest").show(), e.forEach(function(e, i) {
        c.append(`<li class="li-keyword-suggest u-flex align-items-center" data-keyword="${removeChar(e.name).replace(/ /g,"-")}"><i class="ic-search fs-ui-16 txt-gray m-r-10 none-inline"></i><a href="/tim-kiem?s=${removeChar(e.name).replace(/ /g,"-")}&loai=tatca&doituong=tatca">${highlightKeyword(e.name,t)}</a></li>`)
    })) : $(".lc__keywords-suggest").hide()
}

function saveHistory(e) {
    if (0 !== e.trim().length) {
        var t = {
                title: e
            },
            c = JSON.parse(window.localStorage.getItem("search-history")) || [];
        c.forEach(function(t, i) {
            t.title == e && c.splice(i, 1)
        }), c.unshift(t), c.length > 10 && c.splice(10), window.localStorage.setItem("search-history", JSON.stringify(c)), window.location = "/tim-kiem?s=" + removeChar(e) + "&loai=tatca&doituong=tatca"
    }
}

function renderHistory(e) {
    var t = (e = JSON.parse(window.localStorage.getItem("search-history")) || []).map(function(e) {
        return '<li class="history-keyword-search u-flex align-items-center" data-history="' + removeChar(e.title).replace(/ /g, "-") + '"> <i class="ic-line-time-history fs-ui-16 txt-gray m-r-10 none-inline"></i><a href="/tim-kiem?s=' + removeChar(e.title).replace(/ /g, "-") + '&loai=tatca&doituong=tatca">' + removeChar(e.title) + "</a></li>"
    }).join("");
    HISTORY.show(), e.length > 0 ? ($(".history-search").html(t), $(".lc__historySuggest").show()) : $(".lc__historySuggest").hide()
}

function showHistory() {
    $("#input-main").click(function() {
        var e = $(this).val();
        if ($(".lc__mask_search_suggest").addClass("lc__block"), $(window).width() < 768 && ("home" == $(this).data("page") ? $(".lc__searchgroup-input").addClass("page-fixed") : $(".lch-search").addClass("page-fixed"), $("html").addClass("cart-html"), $("html").addClass("disable-scroll-safari")), e.length >= 2 || "" != e) {
            var t = $(".category-suggest").children().length,
                c = $(".keywords-suggest").children().length,
                i = $(".products-suggest").children().length;
            console.log(t, c, i), (t > 0 || c > 0 || i > 0) && RESULT.show(), HISTORY.hide()
        } else RESULT.hide(), HISTORY.show(), renderHistory()
    })
}

function clearHistory() {
    $(".clear-history").click(function() {
        localStorage.removeItem("search-history"), $(".lc__historySuggest").hide()
    })
}

function trimSpace(e) {
    return e.replace(/(?:(?:^|\n)\s+|\s+(?:$|\n))/g, "").replace(/\s+/g, " ")
}

function highlightKeyword(e, t) {
    t = (t = trimSpace(t)).split(" ").join("|");
    var c = new RegExp("(" + t + ")", "gi");
    return e.replace(c, "<span class='highlight'>$1</span>")
}

function highlightCategory(e, t) {
    t = (t = trimSpace(t)).split(" ").join("|");
    var c = new RegExp("(" + t + ")", "gi");
    return e.replace(c, "<strong>$1</strong>")
}
removeChar = function(e) {
    return e.replace(/(<([^>]+)>)/gi, "").replace(/!|@|\$|%|\^|\*|\(|\)|\+|\=|\<|\>|\?|\/|,|\.|\:|\'||\"|\&|\#|\[|\]|~/g, "")
};
$(function() {
    showHistory(), clearHistory();
    var e = $(".lch-search");
    $(".back-btn").click(function() {
        if ($("#input-main").val(""), e.removeClass("page-fixed"), $("html").removeClass("disable-scroll-safari"), $("html").removeClass("cart-html"), $(".lc__searchgroup-input").removeClass("page-fixed"), $(window).width() < 768) {
            var t = $("#termSearch").text();
            $(".lc__mask_search_suggest").removeClass("lc__block"), $("#close-icon").hide(), RESULT.hide(), HISTORY.hide(), "" != t && (console.log(t), $("#input-main").val(t), $("#close-icon").show())
        }
    }), $(document).on("click", ".li-keyword-suggest", function() {
        var t = $(this).data("keyword");
        e.removeClass("page-fixed"), $(".lc__searchgroup-input").removeClass("page-fixed"), RESULT.hide(), HISTORY.hide(), ga("send", "event", "Form", "Search Form", "Click Fill Search Form"), e.removeClass("page-fixed"), $("#result").hide(), $("#close-icon").hide(), HISTORY.hide(), RESULT.hide(), window.location = "/tim-kiem?s=" + removeChar(t) + "&loai=tatca&doituong=tatca"
    }), $(document).on("click", ".li-category-suggest", function() {
        var t = $(this).data("url");
        e.removeClass("page-fixed"), $(".lc__searchgroup-input").removeClass("page-fixed"), RESULT.hide(), HISTORY.hide(), window.location = t
    }), $(document).on("click", ".lc__productSuggest-item", function(t) {
        e.removeClass("page-fixed"), $("#result").hide(), $("#close-icon").hide(), HISTORY.hide(), RESULT.hide(), window.location = $(this).data("url")
    }), $(document).on("click", ".history-keyword-search", function() {
        var t = $(this).data("history");
        e.removeClass("page-fixed"), $(".lc__searchgroup-input").removeClass("page-fixed"), RESULT.hide(), HISTORY.hide(), ga("send", "event", "Form", "Search Form", "Suggestion Search Form"), window.location = "/tim-kiem?s=" + removeChar(t).replace(/ /g, "-") + "&loai=tatca&doituong=tatca"
    }), $("#form-search").submit(function(e) {
        e.preventDefault();
        var t = $("input[name='s']").val().replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "").replace(/!|@|\$|%|\^|\*|\(|\)|\+|\=|\<|\>|\?|\/|,|\.|\:|\'||\"|\&|\#|\[|\]|~/g, "");
        if (ga("send", "event", "Form", "Fill Form", t), !("" != t && t.length > 0)) return !1;
        saveHistory(t), window.location = "/tim-kiem?s=" + t.replace(/ /g, "-") + "&loai=tatca&doituong=tatca"
    }), $("body").on("click", function(e) {
        var t = $(".box-search-suggest");
        t.is(e.target) || 0 !== t.has(e.target).length || $(window).width() > 992 && ($("section-search").removeClass("is-open"), $(".lc__mask_search_suggest").removeClass("lc__block"), RESULT.hide(), HISTORY.hide())
    }), $(document).on("click touchstart", "#close-icon", function(e) {
        e.preventDefault(), $(this).hide(), $("#input-main").val("").focus(), $(".lc__mask_search_suggest").addClass("lc__block"), renderHistory(), RESULT.hide(), HISTORY.show()
    });
    var t = null;
    $("#input-main").on("keyup paste input", function(e) {
        var c = $(this).val().replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "").replace(/!|@|\$|%|\^|\*|\(|\)|\+|\=|\<|\>|\?|\/|,|\.|\:|\'||\"|\&|\#|\[|\]|~/g, "");
        clearTimeout(t), c.length >= 2 && c.length <= 250 ? t = setTimeout(function() {
            $.ajax({
                url: "/search-suggest/",
                type: "GET",
                data: {
                    keyword: c
                },
                success: function(e) {
                    showKeywordSuggest(e.keywords, c), showCategorySuggest(e.categories, c), showProductsSuggest(e.products, c), HISTORY.hide(), e.keywords.length > 0 || e.categories.length > 0 || e.products.length > 0 ? RESULT.show() : RESULT.hide()
                }
            })
        }, 400) : (RESULT.hide(), HISTORY.show(), renderHistory())
    })
});
var device = "Desktop";

function productImpressions(e) {
    dataLayer.push({
        ecommerce: null
    }), dataLayer.push({
        event: "productImpression",
        platform: device,
        ecommerce: {
            currencyCode: "VND",
            impressions: [{
                name: e.name,
                id: e.id,
                price: e.price,
                brand: e.brand,
                category: e.category,
                list: "Da xem",
                position: 1
            }]
        }
    })
}

function productClick(e) {
    dataLayer.push({
        ecommerce: null
    }), dataLayer.push({
        event: "productClick",
        platform: device,
        ecommerce: {
            click: {
                actionField: {
                    list: e.list
                },
                products: [{
                    name: e.name,
                    id: e.id,
                    price: e.price,
                    brand: e.brand,
                    category: e.category,
                    position: e.position
                }]
            }
        },
        eventCallback: function() {}
    })
}

function productDetailImpressions(e) {
    dataLayer.push({
        ecommerce: null
    }), dataLayer.push({
        event: "productdetailview",
        platform: device,
        ecommerce: {
            detail: {
                actionField: {
                    list: e.list
                },
                products: [{
                    name: e.name,
                    id: e.id,
                    price: e.price,
                    brand: e.brand,
                    category: e.category
                }]
            }
        }
    })
}

function productDetailClick(e) {
    dataLayer.push({
        ecommerce: null
    }), dataLayer.push({
        event: "productdetailviewAfterClick",
        platform: device,
        ecommerce: {
            detail: {
                actionField: {
                    list: e.list
                },
                products: [{
                    name: e.name,
                    id: e.id,
                    price: e.price,
                    brand: e.brand,
                    category: e.category
                }]
            }
        }
    })
}

function trackingProductDetail(e) {
    1 == document.referrer.includes("aloduocsi.com.vn") ? productDetailClick(e) : productDetailImpressions(e)
}

function trackingPromotion(e) {
    dataLayer.push({
        ecommerce: null
    }), dataLayer.push({
        event: "promotionClick",
        ecommerce: {
            promoClick: {
                promotions: [{
                    id: e.id,
                    name: e.name,
                    creative: e.creative,
                    position: e.position
                }]
            }
        },
        eventCallback: function() {
            document.location = e.destinationUrl
        }
    })
}

function trackingRemoveCart(e) {
    dataLayer.push({
        event: "removeFromCart",
        ecommerce: {
            remove: {
                products: [{
                    name: e.name,
                    id: e.sku,
                    price: e.price,
                    brand: e.brand,
                    category: e.category,
                    quantity: e.quantity
                }]
            }
        }
    })
}

function trackingAddCart(e) {
    dataLayer.push({
        event: "addToCart",
        currencyCode: "VND",
        ecommerce: {
            add: {
                products: [{
                    name: e.name,
                    id: e.sku,
                    price: e.price,
                    brand: e.brand,
                    category: e.category,
                    quantity: e.quantity
                }]
            }
        }
    })
}

function trackingClickToCall(e = "Đặt hàng") {
    web_event.track("user", "click_to_call", {
        extra: {
            content_type: "Đặt hàng"
        }
    })
}

function trackingLoadMoreProfile() {
    var e = $(".tab-order-status.active").data("status");
    ga("send", "event", "User Account", "Click Đơn hàng của tôi", e + " / Xem thêm", {
        nonInteraction: 1
    })
}
$(window).width() < 992 && (device = "Mobile"), $(document).ready(function() {
    $(".tracking-menu-button").click(function() {
        ga("send", "event", "Header", "Click Header", "Menu Button", {
            nonInteraction: 1
        })
    }), $(".li-logout-user").click(function() {
        ga("send", "event", "User Account", "Click Tài khoản", "Thoát tài khoản")
    }), $(document).on("click", ".btnMuaLai", function() {
        var e = $(".tab-order-status.active").data("status");
        ga("send", "event", "User Account", "Click Đơn hàng của tôi", e + " / Mua lại")
    }), $(document).on("click", ".xemChiTietDonHang", function() {
        var e = $(".tab-order-status.active").data("status") + " / Xem chi tiết";
        ga("send", "event", "User Account", "Click Đơn hàng của tôi", e, {
            nonInteraction: 1
        })
    })
});
let in1 = document.getElementById("codeBox1"),
    ins = document.querySelectorAll('input[type="number"]'),
    input_phone = document.querySelector('input[name="phoneOtp"]'),
    confirm_btn = document.querySelector(".js-check-phone"),
    error_text = document.querySelector('input[name="phoneOtp"] + .alert span'),
    send_otp = document.querySelector(".js-send-otp"),
    change_phone = document.querySelector(".js-change-back"),
    modal_phone = document.querySelector("#dangnhapsodienthoai"),
    modal_code = document.querySelector("#dangnhapotp");
const event_click = new Event("click"),
    intRegex = /\d+/g;

function detect_phoneChange(e) {
    return "02" == e.slice(0, 2) && input_phone.setAttribute("maxlength", "11"), /((^(\+84|84|0|0084){1})(3|5|7|8|9))+([0-9]{8})$/.test(e)
}

function validate_phone(e) {
    var t = this.value;
    intRegex.test(t) || (this.value = this.value.replace(/\D/g, "")), !detect_phoneChange(t) && this.value.length >= 1 ? (this.classList.add("is-invalid"), error_text.innerHTML = "Số điện thoại không hợp lệ", confirm_btn.classList.add("disable")) : (this.classList.remove("is-invalid"), error_text.innerHTML = "", confirm_btn.classList.remove("disable"), 13 == e.which && ($(".js-check-phone").trigger("click"), onFocusSuccess()))
}

function onFocusSuccess(e) {
    setTimeout(() => {
        $(".otp-item").val("").removeClass("complete is-invalid"), ins[0].focus(), ins[0].classList.add("complete")
    }, 300)
}

function eventClickConfirm() {}

function eventPhoneChange() {
    modal_code.classList.remove("modal--is-visible"), modal_phone.classList.add("modal--is-visible"), setTimeout(() => {
        input_phone.innerText = "", input_phone.focus()
    }, 300)
}

function handle_countdown() {
    $(".js-send-otp").click(function() {
        onFocusSuccess(), $(this).addClass("disable"), $(this).append("<span id='timer' class='txt-primary-700'></span>"),
            function(e) {
                let t = e,
                    c = document.getElementById("timer");
                c.style.display = "inline";
                const i = setInterval(() => {
                    c.innerText = ` (sau ${t} giây)`, --t < 0 && (clearInterval(i), send_otp.classList.remove("disable"), c.remove())
                }, 1e3);
                $(document).on("click", ".js-modal-close", function(e) {
                    clearInterval(i), $("#timer").text(""), $(".js-send-otp").removeClass("disable")
                }), $(document).on("click", ".modal-otp", function(e) {
                    $(this).is(e.target) && 0 === $(this).has(e.target).length && (clearInterval(i), $("#timer").text(""), $(".js-send-otp").removeClass("disable"))
                })
            }(60)
    })
}

function otpModalEvent() {
    var e = 0;

    function t() {
        $("html").css({
            marginTop: 0
        }).removeClass("disable-scroll-safari"), $(".modal-otp.js-modal-otp").removeClass("modal--is-visible"), window.scrollTo(0, e)
    }
    $(document).on("click", ".js-open-otp", function(t) {
        e = window.scrollY, $("#dangnhapsodienthoai").css("display", "flex"), $("#dangnhapotp").css("display", "flex"), $("html").css({
            marginTop: -e
        }).addClass("disable-scroll-safari"), $(".otp-item").val("").removeClass("complete is-invalid"), $("#" + $(this).attr("aria-controls")).addClass("modal--is-visible"), $(".lc__side-menu").removeClass("show")
    }), $(document).on("click", ".modal-otp .js-modal-close", function(e) {
        t()
    })
}
handle_countdown(), splitNumber = function(e) {
    let t = e.data || e.target.value;
    t && (1 !== t.length ? ("insertFromPaste" === e.inputType && $(".otp-item").addClass("complete"), popuNext(e.target, t)) : t = t.slice(0, 1))
}, popuNext = function(e, t) {
    e.value = t[0], t = t.substring(1), e.nextElementSibling && t.length && popuNext(e.nextElementSibling, t)
}, ins.forEach(function(e, t) {
    e.addEventListener("keydown", function(e) {
        8 !== e.keyCode && 37 !== e.keyCode || !this.previousElementSibling || "INPUT" !== this.previousElementSibling.tagName || (this.value ? this.value = "" : (this.previousElementSibling.select(), this.classList.remove("complete"), this.classList.remove("is-invalid")))
    }), e.addEventListener("keyup", function(t) {
        t.keyCode;
        this.value = this.value.slice(0, 1), 13 == t.keyCode && $(".btnLogin").trigger("click"), e.value.length > 1 && $(".otp-item").addClass("complete"), $(".otp-item").removeClass("is-invalid"), $(".alertOTP").hide(), intRegex.test(this.value) || (this.value = this.value.replace(/\D/g, "")), 16 !== t.keyCode && 9 != t.keyCode && 224 != t.keyCode && 18 != t.keyCode && 17 != t.keyCode && 46 != t.keyCode && 69 != t.keyCode && (8 !== t.keyCode && this.nextElementSibling && this.value && (this.nextElementSibling.focus(), this.classList.add("complete"), this.nextElementSibling.classList.add("complete"), this.classList.remove("is-invalid"), this.nextElementSibling.classList.remove("is-invalid")), t.target.value.length > 1 && (splitNumber(t), t.target.value = t.target.value.slice(0, 1)))
    }), e.addEventListener("focus", function(e) {
        this.select(), this !== in1 && ("" == in1.value && in1.focus(), "" == this.previousElementSibling.value && (this.previousElementSibling.focus(), this.previousElementSibling.select()))
    })
}), in1.addEventListener("input", splitNumber), confirm_btn.addEventListener("click", eventClickConfirm), change_phone.addEventListener("click", eventPhoneChange), input_phone.addEventListener("keyup", validate_phone), input_phone.addEventListener("keydown", validate_phone), input_phone.addEventListener("keypress", validate_phone), otpModalEvent();