<?php

    require_once('./utils/conn.php');

    if(isset($_POST['submit'])){
        $nomComplet = $_POST['np'];
        $phtName = $_FILES['pht']['name'];
        $phtPath = $_FILES['pht']['tmp_name'];

        // echo $nomComplet."---".$phtName."---".$phtPath;

        move_uploaded_file($phtPath, "./uploads/$phtName");

        $req = $conn->prepare("INSERT INTO etudiants (nomEtprenom, pht) VALUES (?, ?)");
        $params = array($nomComplet, $phtName);
        $req->execute($params);

        header("location:index.php");


    }

?>