<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;

if (isset($_POST['prenom'])) {
    $dompdf = new Dompdf();

    ob_start();
    include 'cv.php';
    $html = ob_get_clean();


    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4', 'portrait');

    $dompdf->set_option('defaultFont', 'dejavu sans');

    $dompdf->render();

    $dompdf->stream("mon_cv.pdf", ["Attachment" => true]);
}
