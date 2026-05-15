<?php

require_once('./utils/conn.php');

if(isset($_GET['idDesactiver'])){
    $id = $_GET['idDesactiver'];

    // echo $id;

    $req = $conn->prepare("UPDATE users SET status=0 WHERE idUser=?");
    $params = array($id);
    $req->execute($params);
}

if(isset($_GET['idActiver'])){
    $id = $_GET['idActiver'];

    // echo $id;

    $req = $conn->prepare("UPDATE users SET status=1 WHERE idUser=?");
    $params = array($id);
    $req->execute($params);
}

header("location:listeDesComptes.php");



?>