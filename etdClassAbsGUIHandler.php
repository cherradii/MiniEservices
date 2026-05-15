<?php

require_once('./utils/conn.php');

if (isset($_POST['submit'])) {
    // Récupération des 8 champs
    $niveau = $_POST['Niveau'];
    $module = $_POST['Module'];
    $typeSeance = $_POST['typeSeance'];
    $dateSeance = $_POST['dateSeance'];
    $justification = $_POST['justification'];
    $heureDebut = $_POST['heureDebut'];
    $heureFin = $_POST['heureFin'];

    //    echo $niveau."--".$module."--".$typeSeance."--".$dateSeance."--".$justification."--".$heureDebut."--".$heureFin;

    $etudiant = @$_POST['abs'];

    if(!empty($etudiant)){
        foreach ($etudiant as $e) {
//          echo $e."<br/>";
            $req = $conn->prepare("INSERT INTO absences (nom_pren_Etd, nom_module, dateAbs, heureDeb, heureFin, justification, motif, niveau) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $params = array($e, $module, $dateSeance, $heureDebut, $heureFin, $justification, "", $niveau);
            $req->execute($params);
        }
    }

    header("Location:dashboardAbsEtd.php");

}
