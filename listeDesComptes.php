<?php require_once('./securiteBySession.php'); ?>


<?php
require_once('./utils/conn.php');

    $req = $conn->prepare("SELECT * FROM users WHERE role !='admin' ");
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
                <div class="panel-heading">Consultation des comptes utilisateurs</div>
                <div class="panel-body">
                    <table class="table">
                        <tr>
                            <th>#ID</th> <th>Login</th> <th>Role</th> <th>Status</th>
                            <?php
                            if(session_status()==PHP_SESSION_NONE)
                                session_start();
                            if(isset($_SESSION['loginSuccess'])){
                                if($_SESSION['loginSuccess']['role']=="admin"){?>
                                    <th colspan="3">Action</th>
                                    <?php
                                }
                            }
                            ?>
                        </tr>
                        <?php foreach($res as $etd){ ?>
                            <tr>
                                <td> <?php echo $etd['idUser']; ?> </td>
                                <td> <?php echo $etd['login']; ?> </td>
                                <td> <?php echo $etd['role']; ?> </td>
                                <td> <?php
                                        if($etd['status'] == 1) echo "<span class='label label-success'>Activé</span>";
                                        else echo "<span class='label label-danger'>Désactive</span>";
                                        ?>
                                </td>
                                <?php
                                if(session_status()==PHP_SESSION_NONE)
                                    session_start();
                                if(isset($_SESSION['loginSuccess'])){
                                    if($_SESSION['loginSuccess']['role']=="admin"){?>
                                        <td>
                                            <a onclick="return confirm('Etes vouloir sûr de supprimer ...')" href="deleteAccountdHandler.php?id=<?= $etd['idUser']; ?>" class="btn btn-danger">Supprimer</a>
                                        </td>
                                        <td>
                                            <a href="updateUserForm.php?id=<?= $etd['idUser']; ?>" class="btn btn-default">Modifier</a>
                                        </td>
                                        <?php if($etd['status'] == 1){?>
                                        <td>
                                            <a href="disableEnableUserHandler.php?idDesactiver=<?= $etd['idUser']; ?>" class="btn btn-warning">Désactiver</a>
                                        </td>
                                            <?php }else{ ?>
                                            <td>
                                                <a href="disableEnableUserHandler.php?idActiver=<?= $etd['idUser']; ?>" class="btn btn-info">Activer</a>
                                            </td>
                                                <?php } ?>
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