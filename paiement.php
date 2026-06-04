
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: profile.php");
    exit();
}

$id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Paiement Pro Max</title>

<style>

body{
    font-family:Arial;
    background:#eef4ff;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* CARD */
.container{
    background:white;
    padding:25px;
    border-radius:20px;
    width:380px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    text-align:center;
}

/* INPUTS */
select, input{
    width:100%;
    padding:12px;
    margin-top:10px;
    border-radius:10px;
    border:1px solid #ddd;
}

/* BUTTON */
button{
    width:100%;
    margin-top:15px;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#1d6fff;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#0056d6;
}

/* CARD UI */
.card{
    display:none;
    margin-top:15px;
    background:linear-gradient(135deg,#1d6fff,#4fc3f7);
    color:white;
    padding:20px;
    border-radius:18px;
    position:relative;
}

.card::before{
    content:"";
    width:50px;
    height:35px;
    background:#ffd700;
    border-radius:6px;
    position:absolute;
    top:15px;
    left:15px;
}

.number{
    margin-top:50px;
    letter-spacing:2px;
}

/* LOADING */
#loading{
    display:none;
    margin-top:15px;
    color:#1d6fff;
}

/* SUCCESS */
#success{
    display:none;
    color:green;
    font-weight:bold;
    margin-top:15px;
}

#error{
    display:none;
    color:red;
    font-weight:bold;
    margin-top:15px;
}

</style>
</head>

<body>

<div class="container">

<h2>💳 Paiement Pro Max</h2>

<!-- METHOD -->
<select id="method" onchange="toggleMethod()">
    <option value="">-- Choisir --</option>
    <option value="cash">💵 Cash</option>
    <option value="card">💳 Carte</option>
</select>

<!-- CASH -->
<div id="cashBox" style="display:none;margin-top:10px;">
    💵 Paiement cash sélectionné (à payer sur place)
</div>

<!-- CARD -->
<div id="cardBox" class="card">

    <div>Carte Virtuelle</div>

    <div class="number">**** **** **** 4589</div>

    <input type="text" id="otp" placeholder="Code OTP (1234)">
</div>

<button onclick="pay()">Valider paiement</button>

<div id="loading">⏳ Traitement du paiement...</div>
<div id="success">✅ Paiement réussi</div>
<div id="error">❌ OTP invalide</div>

</div>

<script>

function toggleMethod(){

    let m = document.getElementById("method").value;

    document.getElementById("cashBox").style.display = (m==="cash") ? "block" : "none";
    document.getElementById("cardBox").style.display = (m==="card") ? "block" : "none";

}

/* PAYMENT LOGIC */
function pay(){

    let method = document.getElementById("method").value;

    let loading = document.getElementById("loading");
    let success = document.getElementById("success");
    let error = document.getElementById("error");

    loading.style.display = "none";
    success.style.display = "none";
    error.style.display = "none";

    if(method === ""){
        alert("❌ Choisir méthode");
        return;
    }

    loading.style.display = "block";

    setTimeout(()=>{

        loading.style.display = "none";

        if(method === "cash"){
            success.innerText = "💵 Paiement cash confirmé";
            success.style.display = "block";
            return;
        }

        let otp = document.getElementById("otp").value;

        if(otp === "1234"){
            success.innerText = "💳 Paiement réussi";
            success.style.display = "block";
        }
        else{
            error.style.display = "block";
        }

    },2000);

}

</script>

</body>
</html>