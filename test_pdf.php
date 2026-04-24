<?php
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$html = "
<h1>PDF Working ✔</h1>
<p>Vendor folder + Composer setup successful</p>
";

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("test.pdf");
?>