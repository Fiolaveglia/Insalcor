/*global jQuery */
/* Contents
// ------------------------------------------------>
	1.  LOADING SCREEN
	2.  BACKGROUND INSERT
	3.	NAV MODULE
	4.  MOBILE MENU
	5.  NAVBAR STICKY
	6.  AJAX MAILCHIMP
	7.  AJAX CAMPAIGN MONITOR          
	8.  OWL CAROUSEL
	9.  MAGNIFIC POPUP       
	10. MAGNIFIC POPUP VIDEO
	11. BACK TO TOP
	12. GALLERY FLITER
	13. SCROLL TO
	14. PROGRESS BAR
	15. SLIDER RANGE
	16. AJAX CONTACT FORM
	17. PARALLAX FOOTER
	18. TWITTER FEED
	19. PROGRESS BAR
	20. WOW ANIMATED
	21. MAP POINTERS
	22. MOUSE CURSOR CUSTOMIZATION
	23. NICE SELECT INPUT
    24. TIMETABLE FILTERIIG 
    25. ACCORDION ACTIVATION
    26. LOAD MORE BUTTON
    27. SHOP PRODUCT QUANTITY
*/
(function($) {
    "use strict";
    /* ------------------  LOADING SCREEN ------------------ */

    // Se saca apenas está el contenido. Antes esperaba el evento "load" y la
    // página quedaba tapada hasta que bajaba la última foto.
    $(function() {
        $(".preloader").remove();
    });

    /* ------------------  Background INSERT ------------------ */

    var $bgSection = $(".bg-section");
    var $bgPattern = $(".bg-pattern");
    var $colBg = $(".col-bg");

    $bgSection.each(function() {
        var bgSrc = $(this).children("img").attr("src");
        var bgUrl = 'url(' + bgSrc + ')';
        $(this).parent().css("backgroundImage", bgUrl);
        $(this).parent().addClass("bg-section");
        $(this).remove();
    });

    $bgPattern.each(function() {
        var bgSrc = $(this).children("img").attr("src");
        var bgUrl = 'url(' + bgSrc + ')';
        $(this).parent().css("backgroundImage", bgUrl);
        $(this).parent().addClass("bg-pattern");
        $(this).remove();
    });

    $colBg.each(function() {
        var bgSrc = $(this).children("img").attr("src");
        var bgUrl = 'url(' + bgSrc + ')';
        $(this).parent().css("backgroundImage", bgUrl);
        $(this).parent().addClass("col-bg");
        $(this).remove();
    });

    /* ------------------  NAV MODULE  ------------------ */

    var $moduleIcon = $(".module-icon"),
        $moduleCancel = $(".module-cancel");
    $moduleIcon.on("click", function(e) {
        $(this).parent().siblings().removeClass('module-active'); // Remove the class .active form any sibiling.
        $(this).parent(".module").toggleClass("module-active"); //Add the class .active to parent .module for this element.
        e.stopPropagation();
    });
    $('.module-search .module-icon').click(function() {
        $('.module-fullscreen').toggleClass('module-active');
    });
    // If Click on [ Search-cancel ] Link
    $('.module-fullscreen .module-cancel').on("click", function(e) {
        e.stopPropagation();
        e.preventDefault();
        $(".module-fullscreen").removeClass("module-active");
    });

    $('.module-cart .module-icon').click(function() {
        $(this).siblings('.cart-box').toggleClass('active');
    });

    //Close Modules On Clicking OutSide
    $(document).click(function() {
        if ($('.cart-box').hasClass('active')) {
            $('.module-cart .module-icon').click();
        }
    });

    //Close Modules On Pressing Esc
    $(document).keyup(function(e) {
        // ESCAPE key pressed
        if (e.keyCode == 27) {
            if ($('.cart-box').hasClass('active')) {
                $('.module-cart .module-icon').click();
            }
            if ($('.module-search').hasClass('module-active')) {
                $('.module-search .module-cancel').click();
            }
        }
    });

    $('.cart-box , .module-cart .module-icon , .module-search .form-search , .module-language').click(function(e) {
        e.stopPropagation();
    });

    /* ------------------  MOBILE MENU ------------------ */
    var $dropToggle = $("[data-toggle='dropdown']");
    // El ancho se mide en cada click (no al cargar): si la ventana se achica
    // o se gira la tablet después de cargar, el desplegable seguía en modo
    // desktop y no abría. Mismo corte que el CSS del menú mobile (1198.98px).
    var esMenuMobile = function() {
        return window.matchMedia("(max-width: 1198.98px)").matches;
    };
    $dropToggle.on("click", function(event) {
        if (!esMenuMobile()) {
            return;
        }
        event.preventDefault();
        event.stopPropagation();
        $(this).parent().siblings().removeClass("show");
        $(this).parent().toggleClass("show");
    });
    // La flecha del menú mobile es un ::after del <li>: un click ahí cae en el
    // <li>, no en el link. Lo tratamos igual que un click en el título.
    $(".navbar-nav > li.has-dropdown").on("click", function(event) {
        if (!esMenuMobile() || event.target !== this) {
            return;
        }
        event.preventDefault();
        $(this).children("[data-toggle='dropdown']").trigger("click");
    });

    /* ------------------ NAVBAR STICKY ------------------ */

    $(window).scroll(function() {
        if ($(document).scrollTop() > 100) {
            $('.navbar-sticky').addClass('navbar-fixed');
        } else {
            $('.navbar-sticky').removeClass('navbar-fixed');
        }
    });

    /* ------------------  AJAX MAILCHIMP ------------------ */

    $('.mailchimp').ajaxChimp({
        url: "http://wplly.us5.list-manage.com/subscribe/post?u=91b69df995c1c90e1de2f6497&id=aa0f2ab5fa", //Replace with your own mailchimp Campaigns URL.
        callback: chimpCallback

    });

    function chimpCallback(resp) {
        if (resp.result === 'success') {
            $('.subscribe-alert').html('<div class="alert alert-success">' + resp.msg + '</div>').fadeIn(1000);
            //$('.subscribe-alert').delay(6000).fadeOut();

        } else if (resp.result === 'error') {
            $('.subscribe-alert').html('<div class="alert alert-danger">' + resp.msg + '</div>').fadeIn(1000);
        }
    }

    $('.subscribe-alert').on('click', function() {
        $(this).fadeOut();
    });

    /* ------------------  AJAX CAMPAIGN MONITOR  ------------------ */

    $('#campaignmonitor').submit(function(e) {
        e.preventDefault();
        $.getJSON(
            this.action + "?callback=?",
            $(this).serialize(),
            function(data) {
                if (data.Status === 400) {
                    alert("Error: " + data.Message);
                } else { // 200
                    alert("Success: " + data.Message);
                }
            });
    });

/* ------------------ OWL CAROUSEL ------------------ */

var $carouselDirection = $("html").attr("dir");
var $carouselrtl = $carouselDirection == "rtl";

/* 1) Carruseles normales (todos menos el continuo) */
$(".carousel").not(".carousel-continuo").each(function() {
    var $Carousel = $(this);

    $Carousel.owlCarousel({
        loop: $Carousel.data('loop'),
        autoplay: $Carousel.data("autoplay"),
        margin: $Carousel.data('space') || 0,
        nav: $Carousel.data('nav'),
        dots: $Carousel.data('dots'),
        center: $Carousel.data('center'),
        rtl: $carouselrtl,
        dotsSpeed: $Carousel.data('speed') || 600,
        smartSpeed: $Carousel.data('speed') || 600,
        responsive: {
            0:    { items: 1 },
            768:  { items: $Carousel.data('slide-rs') },
            1000: { items: $Carousel.data('slide') }
        }
    });
});

/* 2) Carrusel continuo de alianzas */
var $continuous = $(".carousel-continuo");

if ($continuous.length) {
    $continuous.owlCarousel({
        loop: true,
        autoplay: true,
        autoplayHoverPause: false,
        margin: 30,
        nav: false,
        dots: false,
        rtl: $carouselrtl,

        
        autoplayTimeout: 2500,   // cada cuánto avanza
        autoplaySpeed:  2400,    // duración de la animación
        smartSpeed:     2400,
        slideTransition: 'linear',

        responsive: {
            0:    { items: 2 },
            768:  { items: 4 },
            1000: { items: 6 }
        }
    });
}


$(".custom-carousel").each(function() {
    var $Carousel = $(this);
    $Carousel.owlCarousel({
        loop: $Carousel.data('loop'),
        autoplay: $Carousel.data("autoplay"),
        margin: $Carousel.data('space'),
        nav: $Carousel.data('nav'),
        dots: $Carousel.data('dots'),
        center: $Carousel.data('center'),
        dotsSpeed: $Carousel.data('speed'),
        dotsContainer: '#carousel-custom-dots',
        responsive: {
            0:    { items: 1 },
            768:  { items: $Carousel.data('slide-rs') },
            1000: { items: $Carousel.data('slide') }
        }
    });
});

$('.custom-carousel').owlCarousel({
    thumbs: true,
    thumbsPrerendered: true
});

$(".slider-carousel").each(function() {
    var $Carousel = $(this);
    $Carousel.owlCarousel({
        loop: $Carousel.data('loop'),
        autoplay: $Carousel.data("autoplay"),
        margin: $Carousel.data('space'),
        nav: $Carousel.data('nav'),
        dots: $Carousel.data('dots'),
        center: $Carousel.data('center'),
        dotsSpeed: $Carousel.data('speed'),
        responsive: {
            0:    { items: 1 },
            768:  { items: $Carousel.data('slide-rs') },
            1000: { items: $Carousel.data('slide') }
        }
    });
});


    // Clicking On Thumbs
    $('.testimonial-thumbs .testimonial-thumb').click(function() {
        $(this).siblings(".testimonial-thumb").removeClass('active');
        $(this).addClass('active');
        $(".custom-carousel").trigger('to.owl.carousel', [$(this).index(), 300]);
    });

    // Draging The Carousel And The Thumbs Still has Active Class 
    $(".custom-carousel").on('changed.owl.carousel', function(event) {
        var items = event.item.count; // Number of items
        var item = event.item.index; // Position of the current item
        var owlDots = document.querySelectorAll('.testimonial-thumbs .testimonial-thumb');
        if (owlDots.length > 0) {
            owlDots[item].click()
        }
    })

    // Clicking The Custom Nav
    $('.testimonials-holder .custom-navs .next').click(function() {
        $(".custom-carousel").trigger('next.owl.carousel');
    });

    $('.testimonials-holder .custom-navs .prev').click(function() {
        $(".custom-carousel").trigger('prev.owl.carousel');
    });

    /* ------------------ MAGNIFIC POPUP ------------------ */

    var $imgPopup = $(".img-popup");
    $imgPopup.magnificPopup({
        type: "image"
    });
    $('.img-gallery-item').magnificPopup({
        type: 'image',
        gallery: {
            enabled: true
        }
    });

    /* ------------------  MAGNIFIC POPUP VIDEO ------------------ */

    $('.popup-video,.popup-gmaps').magnificPopup({
        disableOn: 700,
        mainClass: 'mfp-fade',
        removalDelay: 0,
        preloader: false,
        fixedContentPos: false,
        type: 'iframe',
        iframe: {
            markup: '<div class="mfp-iframe-scaler">' +
                '<div class="mfp-close"></div>' +
                '<iframe class="mfp-iframe" frameborder="0" allowfullscreen></iframe>' +
                '</div>',
            patterns: {
                youtube: {
                    index: 'youtube.com/',
                    id: 'v=',
                    src: '//www.youtube.com/embed/%id%?autoplay=1'
                }
            },
            srcAction: 'iframe_src',
        }
    });

    /* ------------------  BACK TO TOP ------------------ */

    var backTop = $('#back-to-top');

    if (backTop.length) {
        var scrollTrigger = 200, // px
            backToTop = function() {
                var scrollTop = $(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    backTop.addClass('show');
                } else {
                    backTop.removeClass('show');
                }
            };
        backToTop();
        $(window).on('scroll', function() {
            backToTop();
        });
        backTop.on('click', function(e) {
            e.preventDefault();
            $('html,body').animate({
                scrollTop: 0
            }, 700);
        });
    }

    /* ------------------ GALLERY FLITER ------------------ */

    var $galleryFilter = $(".gallery-filter"),
        galleryLength = $galleryFilter.length,
        protfolioFinder = $galleryFilter.find("a"),
        $galleryAll = $("#gallery-all");

    // init Isotope For gallery
    protfolioFinder.on("click", function(e) {
        e.preventDefault();
        $galleryFilter.find("a.active-filter").removeClass("active-filter");
        $(this).addClass("active-filter");
    });
    if (galleryLength > 0) {
        $galleryAll.imagesLoaded().progress(function() {
            $galleryAll.isotope({
                filter: "*",
                animationOptions: {
                    duration: 750,
                    itemSelector: ".gallery-item",
                    easing: "linear",
                    queue: false,
                }
            });
        });
    }

    protfolioFinder.on("click", function(e) {
        e.preventDefault();
        var $selector = $(this).attr("data-filter");
        $galleryAll.imagesLoaded().progress(function() {
            $galleryAll.isotope({
                filter: $selector,
                animationOptions: {
                    duration: 750,
                    itemSelector: ".gallery-item",
                    easing: "linear",
                    queue: false,
                }
            });
            return false;
        });
    });

    /* ------------------  SCROLL TO ------------------ */

    var aScroll = $('a[data-scroll="scrollTo"]');
    aScroll.on('click', function(event) {
        var target = $($(this).attr('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').animate({
                scrollTop: target.offset().top
            }, 1000);
            if ($(this).hasClass("menu-item")) {
                $(this).parent().addClass("active");
                $(this).parent().siblings().removeClass("active");
            }
        }
    });

    /* ------------------ PROGRESS BAR ------------------ */

    $(".progressbar").each(function() {
        $(this).waypoint(function() {
            var progressBar = $(".progress-bar"),
                progressBarTitle = $(".progress-title .value");
            progressBar.each(function() {
                $(this).css("width", $(this).attr("aria-valuenow") + "%");
            });
            progressBarTitle.each(function() {
                $(this).css('opacity', 1);
            });
        }, {
            triggerOnce: true,
            offset: 'bottom-in-view'
        });
    });

    /* ------------------ SLIDER RANGE ------------------ */

    var $sliderRange = $("#slider-range"),
        $sliderAmount = $("#amount");
    $sliderRange.slider({
        range: true,
        min: 0,
        max: 500,
        values: [50, 300],
        slide: function(event, ui) {
            $sliderAmount.val("$" + ui.values[0] + " - $" + ui.values[1]);
        }
    });
    $sliderAmount.val("$" + $sliderRange.slider("values", 0) + " - $" + $sliderRange.slider("values", 1));

    /* ------------------  AJAX CONTACT FORM  ------------------ */
    /* El envío se maneja más abajo ("ENVÍO AJAX DEL FORMULARIO"). */


    /* ------------------  PARALLAX FOOTER ------------------ */

    siteFooter();
    $(window).resize(function() {
        siteFooter();
    });

    function siteFooter() {
        var siteContent = $('#wrapperParallax');

        var siteFooter = $('#footerParallax');
        var siteFooterHeight = siteFooter.height();

        siteContent.css({
            "margin-bottom": siteFooterHeight
        });
    };

    /* ------------------  WOW Animated ------------------ */

    var wow = new WOW({
        boxClass: 'wow', // animated element css class (default is wow)
        animateClass: 'animated', // animation css class (default is animated)
        offset: 50, // distance to the element when triggering the animation (default is 0)
        mobile: false, // trigger animations on mobile devices (default is true)
        live: true // act on asynchronously loaded content (default is true)

    });
    wow.init();

    /* ------------------  MAP POINTERS ------------------ */

    var imagePointer = $('.img-hotspot .img-hotspot-pointer');
    var pointerInfo = $('.img-hotspot .img-hotspot-pointer .info');
    imagePointer.each(function(index) {
        $(this).css('top', $(this).data('spot-y'));
        $(this).css('left', $(this).data('spot-x'));
    })
    pointerInfo.each(function(index) {
        $(this).css('top', $(this).data('info-y'));
        $(this).css('left', $(this).data('info-x'));
    })


    /* ------------------  NICE SELECT INPUT  ------------------ */

    $('select').niceSelect();

    /* ------------------  TIMETABLE FILTERIIG  ------------------ */

    $('.table-sort .nice-select .list li').each(function() {
        $(this).on('click', () => {
            console.log($(this).data('value'));
            $('.time-table').removeClass('active');
            if ($(this).data('value') === '*') {
                $('.time-table').addClass('active');
            } else {
                console.log($("[data-target='" + $(this).data('value') + "']"))
                $('.table-column').find("[data-target='" + $(this).data('value') + "']").addClass('active')
            }
        })
    })

    /* ------------------  ACCORDION ACTIVATION  ------------------ */

    $('.collapse').on('shown.bs.collapse', function() {
        $(this).parent('.card').addClass('active-acc');
    });
    $('.collapse').on('hidden.bs.collapse', function() {
        $(this).parent('.card').removeClass('active-acc');
    });

    /* ------------------  LOAD MORE BUTTON  ------------------ */

    $("#loadMore").on("click", function(e) {
        e.preventDefault();
        $(".content.d-none").slice(0, 3).removeClass('d-none');
        if ($(".content.d-none").length == 0) {
            $("#loadMore").addClass("d-none");
        }
    })

    /* ------------------  SHOP PRODUCT QUANTITY  ------------------ */

    $('.product-quantity span ').on('click', 'a.plus, a.minus', function() {
        // Get current quantity values
        var qty = $(this).parents('.product-quantity').find('.pro-qunt');
        var val = parseFloat(qty.val());
        var max = parseFloat(qty.data('max'));
        var min = parseFloat(qty.data('min'));
        var step = parseFloat(qty.data('step'));

        // Check If Quantity value is undefined or non numeric 
        if (isNaN(val)) {
            var val = 0;
        }

        // Change the value if plus or minus
        if ($(this).is('.plus')) {
            if (max && (max <= val)) {
                qty.val(max);
            } else {
                qty.val(val + step);
            }
        } else {
            if (min && (min >= val)) {
                qty.val(min);
            } else if (val > 1) {
                qty.val(val - step);
            }
        }
    });

    // Cerrar modal de producto (registrado una sola vez)
    document.addEventListener("click", function (e) {
        const btn = e.target.closest(".product-modal-close");
        if (!btn) return;

        const modalEl = document.getElementById("productModal");

        if (window.bootstrap && bootstrap.Modal) {
            const inst = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            inst.hide();
            return;
        }

        if (window.jQuery && jQuery.fn.modal) {
            jQuery(modalEl).modal("hide");
            return;
        }

        modalEl.classList.remove("show");
        modalEl.style.display = "none";
        document.body.classList.remove("modal-open");
    });

    // Consulta por producto (Pharma y Nutrición): abre el formulario de contacto
    // en un modal con el producto ya cargado; lo envía el mismo handler de
    // .contactForm que usa contact.html. Si la página no tiene el modal, el
    // link lleva a contact.html.
    document.addEventListener("click", function (e) {
        const link = e.target.closest(".js-consultar");
        if (!link) return;

        const modalEl = document.getElementById("consultaModal");
        if (!modalEl || typeof bootstrap === "undefined") return;
        e.preventDefault();

        const form = modalEl.querySelector(".contactForm");
        const nombre = link.dataset.nombre || "";
        form.querySelector('[name="contact-producto"]').value = link.dataset.producto || "";
        form.querySelector('[name="contact-area"]').value = link.dataset.area || "";
        form.querySelector(".contact-result").innerHTML = "";

        modalEl.querySelector(".consulta-producto").textContent = nombre;
        modalEl.querySelector(".consulta-modal__producto").classList.toggle("d-none", !nombre);

        // El mensaje se precarga con el producto, salvo que la persona ya
        // haya escrito algo propio.
        const mensaje = form.querySelector('[name="contact-message"]');
        if (!mensaje.value.trim() || mensaje.dataset.autocompletado === "1") {
            mensaje.value = nombre ? (modalEl.dataset.plantilla || "").replace("{producto}", nombre) : "";
            mensaje.dataset.autocompletado = "1";
        }
        if (!mensaje.dataset.escucha) {
            mensaje.dataset.escucha = "1";
            mensaje.addEventListener("input", function () { delete mensaje.dataset.autocompletado; });
        }

        // Botón de WhatsApp (sólo Nutrición): la misma consulta, con el producto.
        const whatsapp = modalEl.querySelector(".consulta-modal__whatsapp");
        if (whatsapp && nombre) {
            whatsapp.href = whatsapp.dataset.base + encodeURIComponent((modalEl.dataset.plantilla || "").replace("{producto}", nombre));
        }

        // Desde el detalle abierto en su modal (Nutrición): se cierra primero,
        // para no dejar dos ventanas superpuestas.
        const detalleEl = link.closest("#productModal");
        const detalle = detalleEl && bootstrap.Modal.getInstance(detalleEl);

        // backdrop 'static': un click afuera por error no cierra el formulario
        // (se cierra con la X o con Esc). Va acá y no como data-bs-backdrop
        // porque el Bootstrap del tema (5.0.0-beta3) ignora los data-bs-* al
        // crear el modal desde JS, y tampoco tiene getOrCreateInstance.
        const abrir = function () {
            (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl, { backdrop: 'static' })).show();
        };
        if (detalle) {
            detalleEl.addEventListener("hidden.bs.modal", abrir, { once: true });
            detalle.hide();
        } else {
            abrir();
        }
    });

    // Scipt para el modal 
    document.addEventListener("click", async function (e) {
        const link = e.target.closest(".js-open-product");
        if (!link) return;

        // Páginas sin el modal (ej. buscar.php): el link navega normalmente
        // al detalle en vez de quedar muerto.
        const modalEl = document.getElementById("productModal");
        const bodyEl = document.getElementById("productModalBody");
        if (!modalEl || !bodyEl) return;

        e.preventDefault();

        const url = link.getAttribute("href") || "product-single.html";

        bodyEl.innerHTML = '<div class="text-center p-5">' + (document.documentElement.lang === "en" ? "Loading…" : "Cargando…") + '</div>';

        // Abrir modal
        const modal = new bootstrap.Modal(modalEl, { backdrop: true, keyboard: true });
        modal.show();

        try {
            const res = await fetch(url, { cache: "no-store" });
            const html = await res.text();

            const doc = new DOMParser().parseFromString(html, "text/html");

            const singleProduct = doc.querySelector("#single-product");
            if (!singleProduct) throw new Error("No se encontró #single-product en " + url);

            bodyEl.innerHTML = "";
            bodyEl.appendChild(singleProduct);

        } catch (err) {
            bodyEl.innerHTML = '<div class="p-5 text-center">' + (document.documentElement.lang === "en" ? "Could not load the details." : "No se pudo cargar el detalle.") + '</div>';
            console.error(err);
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        const modalEl = document.getElementById("productModal");
        if (modalEl && modalEl.parentElement !== document.body) {
            document.body.appendChild(modalEl);
        }
    });

    // Filtro Pharma / VetPharma

        (function(){
            var buttons = document.querySelectorAll('.segment-card');
            var segments = document.querySelectorAll('.segment-content');

            function showSegment(targetSelector){
            segments.forEach(function(s){
                s.classList.remove('is-visible');
            });
            var target = document.querySelector(targetSelector);
            if(target) target.classList.add('is-visible');

            buttons.forEach(function(b){
                var active = (b.getAttribute('data-target') === targetSelector);
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            // opcional: bajar al contenido
            // document.querySelector(targetSelector).scrollIntoView({behavior:'smooth', block:'start'});
            }

            buttons.forEach(function(btn){
            btn.addEventListener('click', function(){
                showSegment(btn.getAttribute('data-target'));
            });
            });

            // Qué área abrir al cargar:
            //  - #segment-… (vuelta de un filtro de esa área);
            //  - #producto-123 (resultado del buscador del header): el área que
            //    contiene ese producto, que además se despliega y se centra;
            //  - ?seg=… (ej. al cambiar de idioma, que pierde el #);
            //  - si no, Pharma.
            if (!segments.length) return;
            var initial = '#segment-pharma';
            var destino = null;
            try { destino = location.hash ? document.querySelector(location.hash) : null; } catch (e) {}
            var seg = new URLSearchParams(location.search).get('seg');
            if (destino && destino.classList.contains('segment-content')) {
                initial = location.hash;
            } else if (destino && destino.closest('.segment-content')) {
                initial = '#' + destino.closest('.segment-content').id;
            } else if (seg && document.getElementById('segment-' + seg)) {
                initial = '#segment-' + seg;
            }
            showSegment(initial);

            if (destino && destino.tagName === 'DETAILS') {
                destino.open = true;
                destino.classList.add('is-highlight');
                // Al cargar, el área estaba oculta: el salto nativo al # no
                // ocurrió, así que se hace a mano una vez visible.
                setTimeout(function(){ destino.scrollIntoView({block: 'center'}); }, 300);
            }

            // Links a #segment-… estando ya en esta página (ej. Pharma /
            // VetPharma del footer): sólo cambia el #, la página no se recarga
            // y el área no cambiaba. Se abre el área y se baja a las tarjetas.
            // Se escucha el click (no sólo hashchange) porque si el # ya era
            // ése —ej. se cambió de área con las tarjetas— no hay hashchange.
            function irASegmento(hash){
                var el = null;
                try { el = hash ? document.querySelector(hash) : null; } catch (e) {}
                if (!el || !el.classList.contains('segment-content')) return false;
                showSegment(hash);
                var switcher = document.getElementById('segment-switch');
                (switcher || el).scrollIntoView({behavior: 'smooth', block: 'start'});
                return true;
            }
            document.addEventListener('click', function(e){
                var a = e.target.closest('a[href*="#segment-"]');
                if (!a) return;
                var url = new URL(a.getAttribute('href'), location.href);
                if (url.pathname !== location.pathname || url.search !== location.search) return;
                if (irASegmento(url.hash)) {
                    e.preventDefault();
                    if (location.hash !== url.hash) history.pushState(null, '', url.hash);
                }
            });
            window.addEventListener('hashchange', function(){ irASegmento(location.hash); });
            window.addEventListener('popstate', function(){ irASegmento(location.hash); });
        })();




    /* ---------------------------------------------------------
            Current Year Copyright area
        --------------------------------------------------------- */
        $(".current-year").text((new Date).getFullYear());


        /* ========================================
   LIMPIEZA Y ENVÍO AJAX DEL FORMULARIO
   ======================================== */
(function($) {
    'use strict';
    
    // Esperar a que el DOM esté listo
    $(document).ready(function() {
        
        var $form = $('.contactForm');
        
        if ($form.length === 0) {
            console.log('Formulario no encontrado');
            return;
        }
        
        console.log('Formulario de contacto detectado');
        
        $form.on('submit', function(e) {
            e.preventDefault(); // Prevenir envío tradicional
            
            console.log('Enviando formulario...');
            
            var $submitButton = $form.find('button');
            var $resultDiv = $form.find('.contact-result');
            var originalButtonText = $submitButton.text();
            
            // Deshabilitar botón
            $submitButton.prop('disabled', true).text(document.documentElement.lang === 'en' ? 'Sending…' : 'Enviando...');
            
            // Enviar formulario con AJAX
            $.ajax({
                type: 'POST',
                url: $form.attr('action'),
                data: $form.serialize(),
                success: function(response) {
                    console.log('Respuesta recibida');
                    
                    // Mostrar respuesta
                    $resultDiv.html(response);
                    
                    // Si es exitoso, limpiar formulario
                    if (response.indexOf('alert-success') !== -1 || response.indexOf('Gracias por contactarnos') !== -1) {
                        console.log('Éxito - limpiando formulario');
                        
                        // Limpiar formulario
                        $form[0].reset();

                        // Formulario dentro de un modal (consulta del catálogo
                        // Pharma): se ve la confirmación un momento y el modal
                        // se cierra solo. Si mientras tanto se reabrió para otro
                        // producto, el mensaje ya no está y no se cierra.
                        var modalEl = $form.closest('.modal')[0];
                        if (modalEl && typeof bootstrap !== 'undefined') {
                            setTimeout(function() {
                                var modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal && $resultDiv.find('.alert-success').length) {
                                    modal.hide();
                                }
                            }, 1500);
                            return;
                        }
                        
                        // Scroll al mensaje de éxito
                        $('html, body').animate({
                            scrollTop: $resultDiv.offset().top - 100
                        }, 500);
                        
                        // Opcional: Ocultar mensaje después de 5 segundos
                        setTimeout(function() {
                            $resultDiv.fadeOut(function() {
                                $(this).html('').show();
                            });
                        }, 5000);
                    }
                },
                error: function(xhr) {
                    console.log('Error al enviar');
                    // Validaciones y fallos de envío vuelven con su propio mensaje.
                    var body = xhr.responseText || '';
                    $resultDiv.html(body.indexOf('alert-danger') !== -1
                        ? body
                        : '<div class="alert alert-danger" role="alert">' + (document.documentElement.lang === 'en' ? 'The message could not be sent. Please try again.' : 'Error al enviar el mensaje. Por favor intenta nuevamente.') + '</div>');
                },
                complete: function() {
                    // Rehabilitar botón
                    $submitButton.prop('disabled', false).text(originalButtonText);
                }
            });
        });
    });
    
})(jQuery);    



}(jQuery));
/* Links de contenido en pestaña nueva (pedido del cliente: botones como
   "Conocenos", "Ver más", tarjetas, productos y novedades). Se decide al hacer
   click, así cubre también lo que se carga después (resultados de búsqueda).
   Quedan en la misma pestaña: menú y footer, filtros, paginación, idioma,
   migas de pan y "Volver", anclas de la misma página, galerías y los botones que abren un modal. */
(function () {
    "use strict";
    var EXCLUIR = [
        ".header", "header", "footer", ".footer",
        ".sidebar", ".noticias-areas", ".pagination", ".breadcrumb",
        ".segment-card", ".shop-options", ".pharma-categoria__titulo",
        ".article-detail-breadcrumb", ".article-detail-back",
        ".module-language", ".img-gallery-item", ".img-popup", ".js-consultar",
        "[data-toggle]", "[data-bs-toggle]", "[data-same-tab]"
    ].join(",");

    document.addEventListener("click", function (e) {
        var link = e.target.closest && e.target.closest("a[href]");
        if (!link || link.target || link.hasAttribute("download")) return;
        if (link.closest(EXCLUIR)) return;

        var href = link.getAttribute("href").trim();
        if (!href || href.charAt(0) === "#" || /^(mailto|tel|javascript):/i.test(href)) return;

        // Ancla dentro de la misma página (ej. pagina.php#seccion).
        var url = new URL(link.href, location.href);
        if (url.hash && url.origin === location.origin && url.pathname === location.pathname && url.search === location.search) return;

        link.target = "_blank";
        link.rel = ((link.rel || "") + " noopener").trim();
    }, true);
})();
