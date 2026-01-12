<?php
// 2. Vérification physique du fichier autoload
$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die("ERREUR : Le fichier vendor/autoload.php est introuvable à : " . $autoloadPath);
}

require_once $autoloadPath;


use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$dompdf->loadHtml('<h1>Test Reussi</h1>');
$dompdf->render();
$dompdf->stream("test.pdf", ["Attachment" => false]);
