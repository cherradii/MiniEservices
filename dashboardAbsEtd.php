<?php require_once('./securiteBySession.php'); ?>


<?php
require_once('./utils/conn.php');

$sqlQuery = "SELECT 	idAbs, nom_pren_Etd, niveau, nom_module, dateAbs, COUNT(*) AS nbr_absences 
            FROM absences
            GROUP BY nom_pren_Etd, nom_module";
$req = $conn->prepare($sqlQuery);
$req->execute();

$res = $req->fetchAll();
// var_dump($res);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants</title>
    <link rel="icon" href="./static/assets/img/eserviceslogo1.png" type="image/x-icon">
    <link rel="stylesheet" href="./static/css/style.css">
</head>
<body>
<?php require_once('./includes/navbar.php'); ?>

<div class="container">
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-info">
                <div class="panel-heading">La liste des absences des étudiants</div>
                <div class="panel-body">
                    <table class="table">
                        <tr>
                            <th>#ID</th> <th>Nom & Prénom Etudiant</th> <th>Niveau</th> <th>Nom Module</th> <th>Nombre d'absence</th> <th>Description</th>
                        </tr>
                        <?php foreach($res as $etd){ ?>
                            <tr>
                                <td> <?php echo $etd['idAbs']; ?> </td>
                                <td> <?php echo $etd['nom_pren_Etd']; ?> </td>
                                <td> <?php echo $etd['niveau']; ?> </td>
                                <td> <?php echo $etd['nom_module']; ?> </td>
                                <td> <?php echo $etd['nbr_absences']; ?> </td>
                                <td>
                                    <a href="detailAbsEtd.php?etd=<?= $etd['nom_pren_Etd']; ?>" class="btn btn-success">Détails</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>