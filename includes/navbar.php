<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="icon" href="./assets/img/eserviceslogo1.ico" type="image/x-icon">
    <link rel="stylesheet" href="./static/css/bootstrap.min.css">
    <script src="./static/js/jquery.min.js"></script>
    <script src="./static/js/bootstrap.min.js"></script>
</head>
<body>
    <div class="navbar navbar-inverse navbar-fixed-top">
        <ul class="nav navbar-nav">
            <li>
                <a href="./index.php">Accueil</a>
            </li>
            <?php
                if(session_status()==PHP_SESSION_NONE)
                    session_start();
                if(isset($_SESSION['loginSuccess'])){
                    if($_SESSION['loginSuccess']['role']=="prof"){?>
                    <li>
                        <a href="./addEtdForm.php">Ajouter</a>
                    </li>
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">Gestion d'absence
                        <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="./etdAbsGUI.php">Ajouter par étudiant</a></li>
                            <li><a href="./etdClassAbsGUI.php">Ajouter par classe</a></li>
                            <li class="divider"></li>
                            <li><a href="./dashboardAbsEtd.php">Consultation</a></li>
                        </ul>
                    </li>
            <?php
                    }
                    if($_SESSION['loginSuccess']['role']=="admin"){?>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                Gestion des comptes <span class="caret"></span>
                            </a>

                            <ul class="dropdown-menu">
                                <li><a href="./addAccount.php">Ajouter un compte</a></li>

                                <li role="separator" class="divider"></li>

                                <li><a href="./listeDesComptes.php">Consultation</a></li>
                            </ul>
                        </li>
                    <?php } ?>
            <?php
                }
            ?>

                <li>
                    <a href="./logout.php">Déconnecter [ <?php echo @$_SESSION['loginSuccess']['role']; ?> ]</a>
                </li>
        </ul>
    </div>
</body>
</html>