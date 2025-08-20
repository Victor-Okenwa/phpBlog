const bloglList = document.querySelector(".section-2  .row .posts");

bloglList.onsubmit = (e)=>{
    e.preventDefault();
}

    // let's start AJAX
    let xhr = new XMLHttpRequest(); //Creating XML Object
    xhr.open("GET", "php/blog_call.php", true);
    xhr.onload = ()=>{
        if(xhr.readyState === XMLHttpRequest.DONE){
            if(xhr.status === 200){
                let data = xhr.response;
                if(data !== 'No data found' ){ //if searchbar is active
                    bloglList.innerHTML = data;
                }
            }
        }
    }
    // we have to send the form data through ajax to php
    xhr.send(); //sending the form to php
