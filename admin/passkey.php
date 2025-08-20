<?php

session_start();
include "./includes/config.php";
include 'includes/header.php';

if (isset($_SESSION['admin_id'])) {
}
$adID = $_SESSION['admin_id'];
$adID;
$query = mysqli_query($conn, "SELECT* FROM admintable WHERE admin_id = $adID");
$data = mysqli_fetch_assoc($query);

$remember = $data['remember'];

?>
<link rel="stylesheet" href="../css/families.css">
<style>
    * {
        font-family: var(--Truculenta) !important;
    }

    .text-info {
        font-size: 20px;
        border-radius: 5px 5px 0px 0px;
    }

    .input {
        border-radius: 0px 0px 5px 5px;
    }

    .input:focus {
        box-shadow: 0 0 0 .5px rgba(0, 133, 155, .5)
    }

    .box,
    .box2 {
        margin-top: 10px;
        width: 6%;
        height: 3vh;
        border: 1px solid #333;
        border-radius: 3px;
        cursor: pointer;
    }

    .box.active {
        background: #312b3c;
    }

    .input-grp {
        position: relative;
        font-size: 20px;
        top: 10px;
    }

    .input-grp .checker {
        position: absolute;
        height: 26px;
        width: 10%;
        font-size: 6px;
        cursor: pointer;
        margin-right: 20px;
    }

    .rem-text {
        margin-left: 25px;
    }

    input[type=submit] {
        font-size: 25px;
    }

    /* ------------------ FOR THE TOOLTIP------------------- */

    .rem-text {
        position: relative;
        display: inline-block;
        border-bottom: 1px dotted black;
        cursor: alias;
    }

    /* This is for tooltip text */

    .rem-text .tooltip-text {
        visibility: hidden;
        width: 120px;
        background: #555;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px 0;
        position: absolute;
        z-index: 1;
        bottom: 125%;
        left: 50%;
        margin-left: -60px;
        /* opacity: 0; */
        transition: opacity 1s;
    }

    .rem-text .tooltip-text::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #555 transparent;
    }

    .rem-text:hover .tooltip-text {
        visibility: visible;
        opacity: 1;
    }
</style>

<div class="bg-light py-5 px-2 container d-flex justify-content-center" style="margin-top: 10%;">
    <form action="./php/passkey.php" method="POST" id="form_sign">
        <div class="text-info bg-success text-light p-2"><?php echo isset($_SESSION['name']) ? $_SESSION['name'] : ""  ?>, signin with your unique admin passkey </div>
        <div class="error-txt bg-danger text-light py-3 px-5 rounded-sm d-none"></div>
        <input type="password" class="input form-control" name="Passkey_input" placeholder="Input your admin passkey" 
        value="<?php echo $remember == 1 ? $data['passkey'] : "" ?>" required>

        <span class="input-grp">
            <input type="checkbox" name="rememberMe" class="checker" <?php echo $remember == 1 ? "checked" : "" ?> />
            <span class="rem-text"> Remember My Pass Key
                <span class="tooltip-text"> ! Remember passkey may cause some security issues !</span>
            </span>
        </span>
        <br>
        <input type="submit" id="submit" class="btn btn-dark text-light mt-3 d-block mt-4 py-2 px-3" name="passkey_btn" value="Send">

    </form>
</div>
<?php
include('includes/scripts.php');
?>

<script>
    $(document).ready(function() {
        $('.input').focus();
    })
</script>
</body>

</html>