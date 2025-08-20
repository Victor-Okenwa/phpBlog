var searchBtn = document.querySelector('.search form button');
var searchIcon = document.querySelector('.search button i');
var searchBar = document.querySelector('.search input');

searchBtn.onclick = ()=>{
    searchBar.classList.toggle("active");
    searchBar.value = "";
    searchBar.focus();
    searchIcon.classList.toggle("active");
}

/** Sticky navigation */


let navbar = $('.navbar');

$(window).scroll(function(){
    console.log(window.innerHeight);
    console.log($(".section-2").offset().top);

    let oTop = $('.section-2').offset().top - window.innerHeight;
    if ($(window).scrollTop()>oTop) {
        navbar.addClass("sticky");
    }else{
        navbar.removeClass("sticky");
    }
});

const please = document.querySelector('.please');
const pleaseBtn = document.querySelector('.btn');

please.onclick = ()=>{
    please.style.display = "none";
}

$(document).ready(function(){
    let navbar = $('.navbar');

$(window).scroll(function(){

    let oTop = $('#sticky-activator').offset().top - window.innerHeight;
    if ($(window).scrollTop()>oTop) {
        navbar.addClass("sticky");
    }else{
        navbar.removeClass("sticky");
    }
});

    $('#Upload').click(function(){
        $.ajax({
            type: 'POST',
            url: 'php/profile.php',
            data:{
                form: $('#form').val()
        },
        beforeSend:function(){
            $('#loader').show();
        },
        success:function(data){
            $('#Upload').html(data);
            $('#loader').hide();
            $('#Upload').show();
        },
    });
    });

    const responsive = {
    0:{
        items: 1        
    },
    320:{
        items: 1
    },
    560:{
        items: 2
    },
    960:{
        items: 3
    }
}

$('.owl-carousel').owlCarousel({
    loop: true,
    autoplay: true,
    autoplayTimeout: 7000,
    dots: false,
    nav: true,
    navText: [$('.owl-navigation .owl-nav-prev'), $('.owl-navigation .owl-nav-next')],
    responsive: responsive
});

    $(' footer .move-up span').click(function(){
    $('html,body').animate({
        scrollTop: 0,
    }, 1000)
    })
});
