<?php

    session_start();

    require_once('./utils/conn.php');

    if(isset($_POST['submit'])){
        $login = $_POST['login'];
        $mdp = md5($_POST['mdp']);

        // echo $login."--".$mdp;

        $req = $conn->prepare("SELECT * FROM users WHERE login=? and password=?");
        $params = array($login, $mdp);
        $req->execute($params);

        $user = $req->fetch();

        if($user){
            $_SESSION['loginSuccess'] = $user;
            if($user['status'] !=0){
                header("location:index.php");
            }else{
                $_SESSION['accountDisable'] = "Votre compte est désactivée, veuillez contacter l'administrateur !!!";
                header("location:formLogin.php");
            }
        }else{
            $_SESSION['loginError'] = "Votre login et/ou mdp est incorrect !!!";
            header("location:formLogin.php");
        }
    } 