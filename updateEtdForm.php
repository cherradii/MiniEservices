<?php require_once('./securiteBySession.php'); ?>

<?php

    require_once('./utils/conn.php');

    if(isset($_GET['id'])){
        $id = $_GET['id'];
        
        $req = $conn->prepare("SELECT * FROM etudiants WHERE idEtd=?");
        $params = array($id);
        $req->execute($params);

        $etd = $req->fetch();
        // print_r($etd);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="./static/css/style.css">
</head>
<body>
    <?php require_once('./includes/navbar.php'); ?>

    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-warning">
                    <div class="panel-heading">Modifier Etudiant <span class="badge badge-warning"><?= $etd['idEtd']; ?></span></div>
                    <div class="panel-body">
                        <form action="updateEtdHandler.php" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for=""></label>
                                <input type="hidden" name="id" class="form-control" value="<?= $etd['idEtd']; ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Nom & Prénom</label>
                                <input type="text" name="np" class="form-control" value="<?= $etd['nomEtprenom']; ?>">
                            </div>
                            <div class="form-group">
                                <label for="">Photo</label>
                                <input type="file" name="pht" class="form-control">
                                <img src="./uploads/<?= $etd['pht']; ?>" alt="" width="100" height="100">
                            </div>
                            <div class="form-group">
                                <input type="submit" name="submit" class="form-control btn btn-success" value="Modifier">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>