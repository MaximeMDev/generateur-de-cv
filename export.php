<?php
function cropImageToSquare($base64Data, $thumbSize = 300)
{
    if (empty($base64Data)) return "";
    $data = explode(',', $base64Data);
    if (count($data) < 2) return $base64Data;
    $imgString = base64_decode($data[1]);
    $img = imagecreatefromstring($imgString);
    if (!$img) return $base64Data;

    $width = imagesx($img);
    $height = imagesy($img);
    $size = min($width, $height);
    $x = ($width - $size) / 2;
    $y = ($height - $size) / 2;

    $thumb = imagecreatetruecolor($thumbSize, $thumbSize);
    imagealphablending($thumb, false);
    imagesavealpha($thumb, true);
    imagecopyresampled($thumb, $img, 0, 0, $x, $y, $thumbSize, $thumbSize, $size, $size);

    ob_start();
    imagepng($thumb);
    $finalData = ob_get_clean();
    return 'data:image/png;base64,' . base64_encode($finalData);
}

$photoBase64 = "";
if (!empty($_POST['photoBase64'])) {
    $photoBase64 = cropImageToSquare($_POST['photoBase64']);
}

require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if (isset($_POST['prenom'])) {
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'dejavu sans');

    $dompdf = new Dompdf($options);


    ob_start();
    include 'cv.php';
    $html = ob_get_clean();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    if (ob_get_length()) ob_end_clean();

    $dompdf->stream("mon_cv.pdf", ["Attachment" => true]);
    exit;
}
