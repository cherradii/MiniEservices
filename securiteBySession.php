<?php
    session_start();
    if(!isset($_SESSION['loginSuccess'])){
        header("location:formLogin.php");
    }

?>