var form = document.getElementById('registerForm');
 var regBtn = form.querySelector('.registerBtn');
 errorText = form.querySelector('.error-txt');

form.onsubmit = (e)=>{
    e.preventDefault();
}

regBtn.onclick = ()=>{
    // let's start AJAX
    let xhr = new XMLHttpRequest(); //Creating XML Object
    xhr.open("POST", 'php/code.php', true);
    xhr.onload = ()=>{
        if(xhr.readyState === XMLHttpRequest.DONE){
            if(xhr.status === 200){
                let data = xhr.response;
                if(data == "success"){
                    // location.href = "users.php";
                    errorText.textContent = "succesful";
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
    $('#reg').click(function(){
        $.ajax({
            type: 'POST',
            url: 'code.php',
            data:{
                $('#registerForm').val().
        },
        beforeSend:function(){
            $('#loader').show();
            $('#reg').hide();
        },
        success:function(data){
            $('#reg').html(data);
            $('#loader').hide();
            $('#reg').show();
        },
    });
    });
});