<?php require_once('./securiteBySession.php'); ?>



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
            <div class="panel panel-success">
                <div class="panel-heading">Ajouter Compte Utilisateur</div>
                <div class="panel-body">
                    <form action="addAccountHandler.php" method="post">
                        <div class="form-group">
                            <label for="">Login</label>
                            <input type="text" name="login" class="form-control" placeholder="entrer login de l'utilisateur">
                        </div>
                        <div class="form-group">
                            <label for="">Password</label>
                            <div class="input-group">
                                <input
                                    type="text"
                                    id="password"
                                    name="pswd"
                                    class="form-control"
                                    value="<?= rand(100000,999999); ?>"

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
                                <option value="etd">Etudiant</option>
                                <option value="prof">Professeur</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="submit" name="submit" class="form-control btn btn-success" value="Ajouter">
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