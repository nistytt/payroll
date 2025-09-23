// Toggle menu

$('.navbar-toggler').on('click', function() {
    $('.navbar-collapse').toggleClass('show');
});

//Hamburger menu

$('.navbar-toggler-icon').on('click', function() {
    $(this).toggleClass('change');
    $('body').toggleClass('_overflow-hidden');
});

//Wow js 
new WOW().init();

$(document).ready(function() {
    $("._adSide-btn").on('click', function() {
        $(this).toggleClass('change');
        $('._adSide-nav').toggleClass('_slideLeft');
        $('._ad-main-cont').toggleClass('_adSide-nav-minimize');
        $('._ad-submenu').slideUp(400);
    });
});

//Dashboard Pannel
$(document).ready(function() {
    $("._ad-has-child").click(function(event) {
        $(this).children('._ad-submenu').slideDown(100);
        $(this).siblings().children('._ad-submenu').slideUp(100);
        $('._adSide-nav').removeClass('_slideLeft');
        $('._ad-main-cont').removeClass('_adSide-nav-minimize');
    });

    $("._ad-has-child > a").click(function(event) {
        event.preventDefault();
    });

});


var viewportWidth = $(window).width();
if (viewportWidth < 767) {
    $('._adSide-nav').addClass('_slideLeft');
    $('._ad-main-cont').addClass('_adSide-nav-minimize');
}