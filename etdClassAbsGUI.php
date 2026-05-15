<?php require_once('./securiteBySession.php'); ?>
<?php require_once('./functions.php'); ?>
<?php $res = getAllStudents($conn); ?>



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
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-danger">
                <div class="panel-heading">Gestion d'Absence - par classe</div>
                <div class="panel-body">
                    <form action="etdClassAbsGUIHandler.php" method="post">
                        <table class="table table-striped">
                            <!-- LIGNE 1 -->
                            <tr>
                                <td>
                                    <label>Niveau</label>
                                    <?php echo buildCombo($conn, "niveaux", "idNiveau", "niveauAlias","Niveau"); ?>
                                </td>

                                <td>
                                    <label>Module</label>
                                    <?php // echo buildCombo($conn, "modules", "idModule", "titre","Module"); ?>
                                    <?php echo buildComboModuleNiveau($conn, "Module"); ?>
                                </td>
                            </tr>

                            <!-- LIGNE 2 -->
                            <tr>
                                <td colspan="2">
                                    <label>Type de séance</label>
                                    <select class="form-control" name="typeSeance" required>
                                        <option value="">--Choisir type de séance--</option>
                                        <option value="Cours">Cours</option>
                                        <option value="TD/TP">TD/TP</option>
                                    </select>
                                </td>
                            </tr>

                            <!-- LIGNE 3 -->
                            <tr>
                                <td>
                                    <label>Date de séance</label>
                                    <input type="date" name="dateSeance" class="form-control" required>
                                </td>

                                <td>
                                    <label>Justification</label>
                                    <select class="form-control" name="justification" required>
                                        <option value="Non">Non</option>
                                        <option value="Oui">Oui</option>
                                    </select>
                                </td>
                            </tr>

                            <!-- LIGNE 4 -->
                            <tr>
                                <td>
                                    <label>Heure de début</label>
                                    <input type="time" name="heureDebut" class="form-control" required>
                                </td>

                                <td>
                                    <label>Heure de fin</label>
                                    <input type="time" name="heureFin" class="form-control" required>
                                </td>
                            </tr>
                            <!-- LIGNE 5 -->
                            <tr style="background-color: #c7254e; color: white;">
                                <th>
                                    <label>Nom & Prénom</label>
                                </th>
                                <th class="text-center">
                                    <label>Absent <span class="badge">A</span> </label>
                                </th>
                            </tr>
                            <?php foreach ($res as $e){ ?>
                                <tr>
                                    <td>
                                        <?= $e['nomEtprenom']; ?>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" name="abs[]" value="<?= $e['nomEtprenom']; ?>">
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>

                        <input type="submit" name="submit" class="btn btn-danger form-control" value="Marquer l'absence">

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>