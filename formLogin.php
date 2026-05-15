<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esapece d'Authentification</title>
    <link rel="stylesheet" href="./static/css/bootstrap.min.css">
    <script scr="./static/css/bootstrap.min.js"></script>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3" style="margin-top: 5%">
                <?php session_start(); ?>
                <!-- Le cas des données saisies erronnées -->
                <?php if(isset($_SESSION['loginError'])){ ?>
                    <div class="alert alert-danger">
                        <strong>Ooops</strong> <?= $_SESSION['loginError']; ?>
                    </div>
                    <?php 
                        unset($_SESSION['loginError']);
                        } 
                    ?>
                <!-- Le cas d'un compte est désactivée'-->
                <?php if(isset($_SESSION['accountDisable'])){ ?>
                    <div class="alert alert-warning">
                        <strong>Ooops</strong> <?= $_SESSION['accountDisable']; ?>
                    </div>
                    <?php
                    unset($_SESSION['accountDisable']);
                }
                ?>
                <div class="panel panel-primary" >
                    <div class="panel-heading">Esapce d'Authentification</div>
                    <div class="panel-body">
                        <form action="loginHandler.php" method="post">
                            <div class="form-group">
                                <label for="">Login</label>
                                <input type="text" class="form-control" name="login" placeholder="entrer votre login" required>
                            </div>
                            <div class="form-group">
                                <label for="">Password</label>
                                <input type="password" class="form-control" name="mdp" placeholder="********************" required>
                            </div>
                            <div class="form-group">
                                <input type="submit" class="form-control btn btn-primary" name="submit" value="Se connecter">
                            </div>
                        </form>
                    </div>
                    <div class="panel-footer">
                        <p class="text-primary text-center">Copyright © Salma CHERRADI - Etudiante en GI1 (2025/2026) | ENSAH</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>