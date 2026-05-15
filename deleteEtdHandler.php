<?php

    require_once('./utils/conn.php');

    if(isset($_GET['id'])){
        $id = $_GET['id'];

        // echo $id;

        $req = $conn->prepare("DELETE FROM etudiants WHERE idEtd=?");
        $params = array($id);
        $req->execute($params);

        header("location:index.php");

    }


?>