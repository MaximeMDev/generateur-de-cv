<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Document</title>
    </head>

    <body>
        <table>
            <tbody>
                <tr>
                    <td>
                        <div>
                            <div>
                                <h2>Contact</h2>
                                <ul>
                                    <li><?php echo htmlspecialchars($_POST['tel']); ?></li>
                                    <li><?php echo htmlspecialchars($_POST['email']); ?></li>
                                    <li><?php echo htmlspecialchars($_POST['adresse']); ?></li>
                                </ul>
                            </div>
                            <div>
                                <h2>Compétences</h2>
                                <ul class="competenceList">
                                    <?php
                                    if (!empty($_POST['competenceData'])) {
                                        $competences_array = json_decode($_POST['competenceData'], true);

                                        if (is_array($competences_array)) {
                                            foreach ($competences_array as $c) {
                                                echo "<li>" . htmlspecialchars($c['nom']) . "</li>";
                                            }
                                        }
                                    } else {
                                        echo "<li>Aucune compétence renseignée</li>";
                                    }
                                    ?>
                                </ul>
                            </div>
                            <div>
                                <h2>Centres d'intérêt</h2>
                                <ul>
                                    <?php
                                    if (!empty($_POST['loisirData'])) {
                                        $loisirs_array = json_decode($_POST['loisirData'], true);
                                        if (is_array($loisirs_array)) {
                                            foreach ($loisirs_array as $l) {
                                                echo "<li>" . htmlspecialchars($l['nom']) . "</li>";
                                            }
                                        }
                                    } else {
                                        echo "<li>Aucun centre d'intérêt renseigné</li>";
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>
                            <h1><span><?php echo htmlspecialchars($_POST['prenom']); ?></span> <span><?php echo htmlspecialchars($_POST['nom']); ?></span></h1>
                            <div>
                                <h2>Profil</h2>
                                <p><?php echo htmlspecialchars($_POST['presentation']); ?></p>
                            </div>

                            <div>
                                <h2>Formation</h2>
                                <div>
                                    <ul>
                                        <?php
                                        if (!empty($_POST['formationData'])) {
                                            $formations = json_decode($_POST['formationData'], true);
                                            if (is_array($formations)) {
                                                foreach ($formations as $f) {
                                                    echo "<li><strong>" . htmlspecialchars($f['diplome']) . "</strong> à " .
                                                        htmlspecialchars($f['etablissement']) . " (" . htmlspecialchars($f['annee']) . ")</li>";
                                                }
                                            }
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h2>Experiences professionnelles</h2>
                                <div>
                                    <ul>
                                        <?php
                                        if (!empty($_POST['experienceData'])) {
                                            $exps = json_decode($_POST['experienceData'], true);
                                            if (is_array($exps)) {
                                                foreach ($exps as $e) {
                                                    echo "<li><strong>" . htmlspecialchars($e['poste']) . "</strong> chez " .
                                                        htmlspecialchars($e['entreprise']) . " (" . htmlspecialchars($e['periode']) . ")</li>";
                                                }
                                            }
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>

    </html>
    <script src="script.js"></script>

    <p>Ceci est un document généré officiellement.</p>
</body>

</html>