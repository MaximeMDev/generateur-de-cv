<?php
require 'vendor/autoload.php'; // Chemin vers l'autoloader de Composer
use Dompdf\Dompdf;

if (isset($_POST['prenom'])) {
    $dompdf = new Dompdf();

    // On utilise "ob_start" pour exécuter cv.php et récupérer son code HTML
    ob_start();
    include 'cv.php';
    $html = ob_get_clean();

    $dompdf->loadHtml($html);

    // (Optionnel) Configurer la taille du papier
    $dompdf->setPaper('A4', 'portrait');

    // Rendu du HTML en PDF
    $dompdf->render();

    // Envoi du fichier au navigateur pour téléchargement
    $dompdf->stream("mon_cv.pdf", ["Attachment" => true]);
}
