
<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: index.html");
    exit();
}

$conn = new mysqli("localhost","root","","testtdata");

$user = $_SESSION['user_name'];

$res = $conn->query("
SELECT * FROM results
WHERE user_name='$user'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Rapport d'Analyses - LaboExpress</title>

<style>

body{
    background:#e5e7eb;
    font-family:Arial,sans-serif;
    padding:40px;
}

.report{
    width:900px;
    margin:auto;
    background:white;
    padding:40px;
    border-radius:8px;
    box-shadow:0 0 25px rgba(0,0,0,0.15);
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:3px solid #2563eb;
    padding-bottom:15px;
}

.logo{
    width:120px;
}

.lab-name{
    font-size:28px;
    color:#2563eb;
    font-weight:bold;
}

.subtitle{
    color:#555;
}

.patient-box{
    margin-top:25px;
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:15px;
}

.info{
    margin-top:20px;
    line-height:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:30px;
}

th{
    background:#2563eb;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

.normal{
    color:green;
    font-weight:bold;
}



.footer{
    margin-top:50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.signature{
    text-align:center;
}

.stamp{
    width:130px;
    height:130px;
    border:4px solid red;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:red;
    font-weight:bold;
    transform:rotate(-15deg);
}

.print-btn{
    text-align:center;
    margin-top:30px;
}

button{
    padding:12px 20px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    cursor:pointer;
}

@media print{

    .print-btn{
        display:none;
    }

    body{
        background:white;
        padding:0;
    }

    .report{
        box-shadow:none;
    }
}

</style>
</head>

<body>

<div class="report">

<div class="header">

    <img src=" labo express (2).png" class="logo">

    <div>
        <div class="lab-name">LABOEXPRESS</div>
        <div class="subtitle">
            Laboratoire d'Analyses Médicales
        </div>
        <div>+213 XX XX XX XX</div>
    </div>

</div>

<div class="patient-box">

    <div>
        <b>Patient :</b> <?php echo $user; ?>
    </div>

    <div>
        <b>Date :</b> <?php echo date("d/m/Y"); ?>
    </div>

    <div>
        <b>Rapport :</b>
        LAB-<?php echo date("Y"); ?>-2548
    </div>

</div>

<div class="info">

<b>Âge :</b> 20 ans<br>
<b>Sexe :</b> Féminin<br>
<b>N° Dossier :</b> LAB-2026-2548<br>
<b>Médecin Prescripteur :</b> Dr. Mohamed Amrani

</div>

<table>

<tr>
    <th>Analyse</th>
    <th>Résultat</th>
    <th>Statut</th>
</tr>

<?php

if($res->num_rows == 0){

echo "

<tr>
<td>NFS (Numération formule sanguine)</td>
<td>Normal</td>
<td class='normal'>Normal</td>
</tr>

<tr>
<td>Glucose</td>
<td>0.92 g/L</td>
<td class='normal'>Normal</td>
</tr>

<tr>
<td>Cholestérol Total</td>
<td>1.65 g/L</td>

<td class='normal'>Normal</td>
</tr>

<tr>
<td>Triglycérides</td>
<td>1.10 g/L</td>

<td class='normal'>Normal</td>
</tr>

<tr>
<td>Urée</td>
<td>0.28 g/L</td>

<td class='normal'>Normal</td>
</tr>

<tr>
<td>Créatinine</td>
<td>8.7 mg/L</td>

<td class='normal'>Normal</td>
</tr>

<tr>
<td>Vitamine D</td>
<td>32 ng/mL</td>

<td class='normal'>Normal</td>
</tr>

<tr>
<td>CRP</td>
<td>4 mg/L</td>

<td class='normal'>Normal</td>
</tr>

";

}else{

while($row = $res->fetch_assoc()){

echo "
<tr>
<td>".$row['test_name']."</td>
<td>".$row['result']."</td>
<td>".$row['result_date']."</td>
<td class='normal'>Normal</td>
</tr>
";

}

}

?>

</table>



<div class="footer">

    <div class="signature">

        <b>Signature du biologiste</b>
        <br><br><br>

        ___________________

    </div>

    <div class="stamp">
        LABOEXPRESS
    </div>

</div>

<div class="print-btn">

<a href="download_pdf.php">
    <button>
        📥 Télécharger PDF
    </button>
</a>
</div>

</div>

</body>
</html>
```
