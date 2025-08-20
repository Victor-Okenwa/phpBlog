const form = document.getElementById('form_sign'),
loginBtn = document.getElementById('login'),
errorText = form.querySelector('.error-txt');
// successText = form.querySelector('.success-txt');

form.onsubmit = (e)=>{
    e.preventDefault();
}

loginBtn.onclick = ()=>{
    let xhr = new XMLHttpRequest(); //Creating XML Object
    xhr.open('POST', 'login_action.php', true);
    xhr.onload = ()=>{
        if(xhr.readyState === XMLHttpRequest.DONE){
            if(xhr.status === 200){
                let data = xhr.response;
                if(data == "success"){
                    location.href = "index.php";
                }else if(data == "Admin data"){
                    location.href = "admin/passkey.php";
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


// $(document).ready(function(){
//     $('#login').click(function(){
//         $.ajax({
//             type: 'POST',
//             url: 'login_action.php',
//             data:{
//                 form: $('#form_sign').val()
//         },
//         beforeSend:function(){
//             $('#loader').show();
//         },
//         success:function(data){
//             $('#login').html(data);
//             $('#loader').hide();
//             $('#login').show();
//         },
//     });
//     });
// });