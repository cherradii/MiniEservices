<?php

require_once('./utils/conn.php');

if (isset($_POST['submit'])) {
    // Récupération des 8 champs
    $niveau = $_POST['Niveau'];
    $module = $_POST['Module'];
    $etudiant = $_POST['Etudiant'];
    $typeSeance = $_POST['typeSeance'];
    $dateSeance = $_POST['dateSeance'];
    $justification = $_POST['justification'];
    $heureDebut = $_POST['heureDebut'];
    $heureFin = $_POST['heureFin'];

//    echo $niveau."--".$module."--".$etudiant."--".$typeSeance."--".$dateSeance."--".$justification."--".$heureDebut."--".$heureFin;

    $req = $conn->prepare("INSERT INTO absences (nom_pren_Etd, nom_module, dateAbs, heureDeb, heureFin, justification, motif, niveau) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $params = array($etudiant, $module, $dateSeance, $heureDebut, $heureFin, $justification, "", $niveau);
    $req->execute($params);

    header("Location:dashboardAbsEtd.php");

}
