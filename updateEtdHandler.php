<?php

    require_once('./utils/conn.php');

    if(isset($_POST['submit'])){
        $id = $_POST['id'];
        $fullName = $_POST['np'];
        $phtName = $_FILES['pht']['name'];
        $phtPath = $_FILES['pht']['tmp_name'];

        // echo $id."--".$fullName."--".$phtName."--".$phtPath;

        if($phtName != ""){
            move_uploaded_file($phtPath, "./uploads/$phtName");
            $req = $conn->prepare("UPDATE etudiants SET nomEtprenom=?, pht=? WHERE idEtd=?");
            $params = array($fullName, $phtName, $id);
            $req->execute($params);
        }else{
            $req = $conn->prepare("UPDATE etudiants SET nomEtprenom=? WHERE idEtd=?");
            $params = array($fullName, $id);
            $req->execute($params);
        }

        header("location:index.php");
        
    }