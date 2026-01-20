<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;

if (isset($_POST['prenom'])) {
    $styleChoisi = (isset($_POST['styleActive']) && $_POST['styleActive'] == "1");

    $dompdf = new \Dompdf\Dompdf();
    ob_start();

    include 'cv.php';

    $html = ob_get_clean();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');

    $dompdf->set_option('isHtml5ParserEnabled', true);
    $dompdf->set_option('defaultFont', 'dejavu sans');

    $dompdf->render();
    $dompdf->stream("mon_cv.pdf", ["Attachment" => true]);
}
