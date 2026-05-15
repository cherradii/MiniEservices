<?php require_once('./securiteBySession.php'); ?>

<?php

require_once('./utils/conn.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $req = $conn->prepare("SELECT * FROM users WHERE idUser=?");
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
                <div class="panel-heading">Modifier Utilisateur <span class="badge badge-warning"><?= $etd['idUser']; ?></span></div>
                <div class="panel-body">
                    <form action="updateUserHandler.php" method="post">
                        <div class="form-group">
                            <label for=""></label>
                            <input type="hidden" name="id" class="form-control" value="<?= $etd['idUser']; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="">Login</label>
                            <input type="text" name="login" class="form-control" value="<?= $etd['login']; ?>">
                        </div>
                        <div class="form-group">
                            <label for="">Password</label>
                            <div class="input-group">
                                <input
                                    type="text"
                                    id="password"
                                    name="pswd"
                                    class="form-control"
                                    value="<?= $etd['password']; ?>"
                                >
                                <span class="input-group-btn">
                                <button
                                    type="button"
                                    class="btn btn-warning"
                                    onclick="generatePassword()"
                                >
                                    Régénérer
                                </button>
                            </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Role</label>

                            <select class="form-control" name="role">

                                <option value="">-- Choisir le rôle --</option>

                                <option value="etd"
                                    <?php if($etd['role'] == "etd") echo "selected"; ?>>
                                    Etudiant
                                </option>

                                <option value="prof"
                                    <?php if($etd['role'] == "prof") echo "selected"; ?>>
                                    Professeur
                                </option>

                            </select>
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

<script>
    function generatePassword()
    {
        let pwd = Math.floor(100000 + Math.random() * 900000);

        document.getElementById("password").value = pwd;
    }
</script>

</body>
</html>