<?php

require_once('./utils/conn.php');

if(isset($_POST['submit'])){
    $login = $_POST['login'];
    $mdp = md5($_POST['pswd']);
    $role = $_POST['role'];

//    echo $login."---".$mdp."---".$role;


    $req = $conn->prepare("INSERT INTO users (login, password, role, status) VALUES (?, ?, ?, ?)");
    $params = array($login, $mdp, $role, 1);
    $req->execute($params);

    header("location:listeDesComptes.php");


}

?>