<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <body>
        <table id="cv-preview" cellspacing="0" cellpadding="0" border="0" style="width: 210mm; height: 297mm; background: white; font-family: sans-serif; border-collapse: collapse;">
            <tr>
                <td valign="top" style="width: 30%; background-color: #f0f0f0; padding: 40px 20px;">

                    <table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h2 style="font-size: 18px; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Contact</h2>
                            </td>
                        </tr>
                        <tr>
                            <td id="telPreview" style="padding: 5px 0;"><?php echo htmlspecialchars($_POST['tel']); ?></td>
                        </tr>
                        <tr>
                            <td id="emailPreview" style="padding: 5px 0;"><?php echo htmlspecialchars($_POST['email']); ?></td>
                        </tr>
                        <tr>
                            <td id="adressePreview" style="padding: 5px 0;"><?php echo htmlspecialchars($_POST['adresse']); ?></td>
                        </tr>
                    </table>

                    <table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h2 style="font-size: 18px; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Compétences</h2>
                            </td>
                        </tr>
                        <tr>
                            <td>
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
                            </td>
                        </tr>
                    </table>

                    <table width="100%" cellspacing="0" cellpadding="0" border="0">
                        <tr>
                            <td>
                                <h2 style="font-size: 18px; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Centres d'intérêt</h2>
                            </td>
                        </tr>
                        <tr>
                            <td>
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
                            </td>
                        </tr>
                    </table>
                </td>

                <td valign="top" style="width: 70%; padding: 40px;">

                    <table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h1><span><?php echo htmlspecialchars($_POST['prenom']); ?></span> <span><?php echo htmlspecialchars($_POST['nom']); ?></span></h1>
                            </td>
                        </tr>
                    </table>

                    <table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h2 style="color: #333;">Profil</h2>
                            </td>
                        </tr>
                        <tr>
                            <td id="presentationPreview" style="line-height: 1.5;"><?php echo htmlspecialchars($_POST['presentation']); ?></td>
                        </tr>
                    </table>

                    <table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h2 style="color: #333;">Formations</h2>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <ul>
                                    <?php
                                    if (!empty($_POST['formationData'])) {
                                        $formations = json_decode($_POST['formationData'], true);
                                        if (is_array($formations)) {
                                            foreach ($formations as $f) {
                                                echo "<li><strong>" . htmlspecialchars($f['diplome']) . "</strong> au " .
                                                    htmlspecialchars($f['etablissement']) . " (" . htmlspecialchars($f['annee']) . ")</li>";
                                            }
                                        }
                                    }
                                    ?>
                                </ul>
                            </td>
                        </tr>
                    </table>

                    <table width="100%" cellspacing="0" cellpadding="0" border="0">
                        <tr>
                            <td>
                                <h2 style="color: #333;">Expériences professionnelles</h2>
                            </td>
                        </tr>
                        <tr>
                            <td>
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
                            </td>
                        </tr>
                    </table>

                </td>
            </tr>
        </table>
        <script src="script.js"></script>
    </body>

</html>