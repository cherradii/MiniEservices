<?php require_once('./securiteBySession.php'); ?>


<?php
    require_once('./utils/conn.php');

    $req = $conn->prepare('SELECT * FROM etudiants');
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
<body style="font-family: 'Berlin Sans FB Demi'">
    <?php require_once('./includes/navbar.php'); ?>

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-info">
                    <div class="panel-heading">Consultation des étudiants</div>
                    <div class="panel-body">
                        <table class="table">
                            <tr>
                                <th>#ID</th> <th>Nom Complet</th> <th>Photo</th> 
                                <?php
                                    if(session_status()==PHP_SESSION_NONE)
                                        session_start();
                                    if(isset($_SESSION['loginSuccess'])){
                                        if($_SESSION['loginSuccess']['role']=="prof"){?>
                                <th colspan="2">Action</th>
                                <?php
                                        }
                                    }
                                ?>
                            </tr>
                            <?php foreach($res as $etd){ ?>
                                <tr>
                                    <td> <?php echo $etd['idEtd']; ?> </td>
                                    <td> <?php echo $etd['nomEtprenom']; ?> </td>
                                    <td>
                                        <img src="./uploads/<?= $etd['pht']; ?> " alt=""width="100" height="100">
                                    </td>
                                    <?php
                                    if(session_status()==PHP_SESSION_NONE)
                                        session_start();
                                    if(isset($_SESSION['loginSuccess'])){
                                        if($_SESSION['loginSuccess']['role']=="prof"){?>
                                        <td>
                                            <a onclick="return confirm('Etes vouloir sûr de supprimer ...')" href="deleteEtdHandler.php?id=<?= $etd['idEtd']; ?>" class="btn btn-danger">Suppresion</a>
                                        </td>
                                        <td>
                                            <a href="updateEtdForm.php?id=<?= $etd['idEtd']; ?>" class="btn btn-warning">Modification</a>
                                        </td>
                                    <?php
                                            }
                                        }
                                    ?>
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