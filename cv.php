<?php
// cv.php
$theme = $_POST['styleActive'] ?? '0';

if ($theme === '1') {
    // ROSE
    $couleurSidebar = "#ffb6b1";
    $couleurFond    = "#fad8d6";
    $couleurTexte   = "#3f313f";
    $couleurTitres  = "#3f313f";
} elseif ($theme === '2') {
    // NOIR/OR
    $couleurSidebar = "#1a1a1a";
    $couleurFond    = "#2c3e50";
    $couleurTexte   = "#ffffff";
    $couleurTitres  = "#f1c40f";
} else {
    // BLEU/BLANC
    $couleurSidebar = "#f0f0f0";
    $couleurFond    = "#ffffff";
    $couleurTexte   = "#333333";
    $couleurTitres  = "#004ba8";
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'dejavu sans', sans-serif;
            background-color: <?php echo $couleurFond; ?>;
            color: <?php echo $couleurTexte; ?>;
            height: 100% !important;
        }

        #cv-preview {
            height: 100%;
        }

        h1,
        h2 {
            color: <?php echo $couleurTitres; ?>;
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 5px;
        }
    </style>
</head>

<body style="margin: 0; padding: 0;">
    <div style="position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: <?php echo $couleurFond; ?>;
            z-index: -1000;">
        <table id="cv-preview" style="width: 210mm; height: 297mm; background-color: <?php echo $couleurFond; ?>; border-collapse: collapse; color: <?php echo $couleurTexte; ?>;">
            <tr>
                <td style="width: 30%; background-color: <?php echo $couleurSidebar; ?>; padding: 40px 20px; vertical-align: top;position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            z-index: -500;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <?php if ($photoBase64): ?>
                            <img src="<?php echo $photoBase64; ?>" style="width: 140px; height: 140px; border-radius: 50%;">
                        <?php endif; ?>
                    </div>

                    <table style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h2 style="font-size: 18px; border-bottom: 1px solid <?php echo $couleurTexte; ?>; padding-bottom: 5px; color: <?php echo $couleurTitres; ?>;">Contact</h2>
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

                    <table style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h2 style="font-size: 18px; border-bottom: 1px solid <?php echo $couleurTexte; ?>; padding-bottom: 5px; color: <?php echo $couleurTitres; ?>">Compétences</h2>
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

                    <table>
                        <tr>
                            <td>
                                <h2 style="font-size: 18px; border-bottom: 1px solid <?php echo $couleurTexte; ?>; padding-bottom: 5px; color: <?php echo $couleurTitres; ?>">Centres d'intérêt</h2>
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

                <td style="width: 70%; padding: 40px;vertical-align:top;">

                    <table style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h1><span><?php echo htmlspecialchars($_POST['prenom']); ?></span> <span><?php echo htmlspecialchars($_POST['nom']); ?></span></h1>
                            </td>
                        </tr>
                    </table>

                    <table style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h2>Profil</h2>
                            </td>
                        </tr>
                        <tr>
                            <td id="presentationPreview" style="line-height: 1.5;"><?php echo htmlspecialchars($_POST['presentation']); ?></td>
                        </tr>
                    </table>

                    <table style="margin-bottom: 30px;">
                        <tr>
                            <td>
                                <h2>Formations</h2>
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

                    <table>
                        <tr>
                            <td>
                                <h2>Expériences professionnelles</h2>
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
    </div>
    <script src="script.js"></script>
</body>

</html>