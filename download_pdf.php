
<?php
session_start();

/* 🔐 حماية */
if (!isset($_SESSION['user_name'])) {
    die("Accès refusé");
}

$user = $_SESSION['user_name'];

/* 📦 Dompdf (GitHub version) */
require 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

/* 🧪 إنشاء PDF */
$dompdf = new Dompdf();

/* 🧾 HTML تاع التقرير */
$html = "
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<style>
body{
    font-family: Arial;
    color:#1f2937;
}

.header{
    text-align:center;
    border-bottom:2px solid #2563eb;
    padding-bottom:10px;
    margin-bottom:20px;
}

.logo{
    width:120px;
}

.title{
    font-size:22px;
    color:#2563eb;
    font-weight:bold;
}

.box{
    margin-top:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#2563eb;
    color:white;
    padding:10px;
}

td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

.footer{
    margin-top:40px;
    text-align:center;
    font-size:13px;
}
</style>
</head>

<body>

<div class='header'>
    <div class='title'>LABOEXPRESS</div>
    <div>Rapport d'analyses médicales</div>
</div>

<div class='box'>
    <b>Patient :</b> $user <br>
    <b>Date :</b> ".date('d/m/Y')." <br>
    <b>Dossier :</b> LAB-2026-001
</div>

<table>
<tr>
    <th>Analyse</th>
    <th>Résultat</th>
    <th>Statut</th>
</tr>

<tr>
    <td>Glucose</td>
    <td>0.92 g/L</td>
    <td>Normal</td>
</tr>

<tr>
    <td>Cholestérol</td>
    <td>1.65 g/L</td>
    <td>Normal</td>
</tr>

<tr>
    <td>Vitamine D</td>
    <td>32 ng/mL</td>
    <td>Normal</td>
</tr>

</table>

<div class='footer'>
Tous les résultats sont dans les normes médicales.
</div>

</body>
</html>
";

/* 📌 تحميل HTML */
$dompdf->loadHtml($html);

/* 📄 حجم الصفحة */
$dompdf->setPaper('A4', 'portrait');

/* 🔥 توليد PDF */
$dompdf->render();

/* 📥 تحميل */
$dompdf->stream("rapport_laboexpress.pdf", ["Attachment" => true]);
?>