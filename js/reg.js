const form = document.getElementById('form_sign'),
regBtn = document.getElementById('register'),
errorText = form.querySelector('.error-txt'),
successText = form.querySelector('.success-txt');

form.onsubmit = (e)=>{
    e.preventDefault();
}

regBtn.onclick = ()=>{
    let xhr = new XMLHttpRequest(); //Creating XML Object
    xhr.open("POST", 'reg.php', true);
    xhr.onload = ()=>{
        if(xhr.readyState === XMLHttpRequest.DONE){
            if(xhr.status === 200){
                let data = xhr.response;
                if(data == "success"){
                    location.href = "index.php";
                }else{
                    errorText.textContent = data;
                    errorText.style.display = "block";
                }
            }
        }
    }
    // we have to send the form data through ajax to php
    let formData = new FormData(form);
    xhr.send(formData); //sending the form to php
}


$(document).ready(function(){
    $('#register').click(function(){
        $.ajax({
            type: 'POST',
            url: 'reg.php',
            data:{
                form: $('#form_sign').val()
        },
        beforeSend:function(){
            $('#loader').show();
        },
        success:function(data){
            $('#register').html(data);
            $('#loader').hide();
            $('#register').show();
        },
    });
    });
});