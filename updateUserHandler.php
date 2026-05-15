<?php

require_once('./utils/conn.php');

if(isset($_POST['submit'])){
    $id = $_POST['id'];
    $login = $_POST['login'];
    $mdp = $_POST['pswd'];
    if(strlen($mdp) < 30){
        $mdp = md5($_POST['pswd']);
    }
    $role = $_POST['role'];

//    echo $id."--".$login."--".$mdp."--".$role."--";

    $req = $conn->prepare("UPDATE users SET login=?, password=?, role=? WHERE idUser=?");
    $params = array($login, $mdp, $role, $id);
    $req->execute($params);

    header("location:listeDesComptes.php");

}