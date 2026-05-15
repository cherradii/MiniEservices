<?php require_once('./functions.php'); ?>

    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Document</title>
    </head>
    <body>
        <?php require_once('./includes/navbar.php'); ?>

        <div class="container">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel panel-default" style="margin-top: 10%;">
                        <div class="panel-heading">
                            Détail d'absence de l'étudiant(e) :
                            <b><span class="label label-primary"> <?= @$_GET['etd'];?> </span></b>
                        </div>
                        <div class="panel-body">
                            <?php
                            if(isset($_GET['etd']))
                            {
                                $etudiant = $_GET['etd'];

                                getDetailAbsenceByStudent($conn, $etudiant);
                            }
                            ?>
                        </div>
                        <div class="panel-footer">
                            <center>
                                <button class="btn btn-default" onclick="history.back()">
                                    ⬅ Retour
                                </button>
                            </center>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    </body>
    </html>

