<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>
    <h1>CV de <?php echo htmlspecialchars($_POST['prenom']); ?></h1>
    <h1>CV de <?php echo htmlspecialchars($_POST['nom']); ?></h1>
    <h1>CV de <?php echo htmlspecialchars($_POST['age']); ?></h1>
    <div>
        <div>
            <h2>Contact</h2>
            <ul>
                <li id="affichageTel"></li>
                <li id="affichageEmail"></li>
                <li id="affichageAdresse"></li>
            </ul>
        </div>
        <div>
            <h2>Profil</h2>
            <p id="affichagePresentation"></p>
        </div>
        <div>
            <h2>Compétences</h2>
            <ul>
                <li>item</li>
                <li>item</li>
                <li>item</li>
            </ul>
        </div>
        <div>
            <h2>centres d'interet</h2>
            <ul>
                <li>item</li>
                <li>item</li>
                <li>item</li>
            </ul>
        </div>
    </div>
    <div>
        <h1><span><?php echo htmlspecialchars($_POST['prenom']); ?></span><span><?php echo htmlspecialchars($_POST['nom']); ?></span></h1>
        <div>
            <h2>Formation</h2>
            <div>
                <p>diplome</p>
                <ul>
                    <li>etablissement</li>
                    <li>annee d'obtention</li>
                    <li>mention</li>
                </ul>
            </div>
        </div>
        <div>
            <h2>Experiences professionnelles</h2>
            <div>
                <p>intitulé du poste</p>
                <ul>
                    <li>entreprise</li>
                    <li>période</li>
                    <li>berf descriptif du poste</li>
                </ul>
            </div>
        </div>
    </div>
    <script src="script.js"></script>

    <p>Ceci est un document généré officiellement.</p>
</body>

</html>