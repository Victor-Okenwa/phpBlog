/** active nav menu */

        // toggle menubar

        // add active class in selected list item
        let list = document.querySelectorAll('.nav-link');
        for (let i = 0; i < list.length; i++) {
            list[i].onclick = function () {
                let j = 0;
                while (j < list.length) {
                    list[j++].className = 'nav-link';
                }
                list[i].className = 'nav-link active';
            }
        }

        let dropNav = document.querySelectorAll('.drop-nav');
        for (let e = 0; e < dropNav.length; e++) {
            dropNav[e].onclick = function () {
                let j = 0;
                while (j < dropNav.length) {
                    dropNav[j++].className = 'drop-nav';
                }
                dropNav[e].className = 'drop-nav active';
            }
        }


/** active nav menu */


var searchBtn = document.querySelector('.search form button');
var searchIcon = document.querySelector('.search button i');
var searchBar = document.querySelector('.search input');

searchBtn.onclick = ()=>{
    searchBar.classList.toggle("active");
    searchBar.value = "";
    searchBar.focus();
    // searchBtn.classList.toggle('active');
    searchIcon.classList.toggle("active");
}


//  for profile display

const addProfile = document.querySelector('#addProfile button');
const profileCancel = document.getElementById('profileCancel');
const profileSection = document.querySelector('.profile_section');

addProfile.onclick = ()=>{
    profileSection.classList.add('active');
    console.log('Clicked');
}
profileCancel.onclick = ()=>{
    profileSection.classList.remove('active');
    console.log('Clicked');
}

/** Sticky navigation */

/** Sticky navigation */

$(document).ready(function() {
let navbar = $('.navbar');

$(window).scroll(function(){

    let oTop = $('#sticky-activator').offset().top - window.innerHeight;
    if ($(window).scrollTop()>oTop) {
        navbar.addClass("sticky");
    }else{
        navbar.removeClass("sticky");
    }
});

// Owl carousel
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

