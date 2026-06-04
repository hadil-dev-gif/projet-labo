
<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Paiement - LaboExpress</title>

<style>

body{
    margin:0;
    font-family:Arial;

    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;

    background:linear-gradient(135deg,#0f2744,#1e3a8a,#2563eb);
    color:white;
}

/* CARD */
.box{
    width:380px;
    padding:25px;

    border-radius:18px;

    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);

    border:1px solid rgba(147,197,253,0.25);

    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

/* TITLE */
h2{
    text-align:center;
    margin-bottom:20px;
}

/* INPUT */
input, select{
    width:100%;
    padding:12px;
    margin-top:10px;

    border-radius:12px;
    border:none;

    outline:none;

    background:rgba(15,23,42,0.4);
    color:white;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    margin-top:15px;

    border:none;
    border-radius:12px;

    background:linear-gradient(90deg,#38bdf8,#2563eb);
    color:white;

    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px);
}

/* LABEL */
label{
    margin-top:10px;
    display:block;
    color:#cbd5e1;
    font-size:14px;
}

/* ================= NEW (CARTE VIRTUELLE) ================= */

.card-box{
    display:none;
    margin-top:15px;

    padding:15px;
    border-radius:15px;

    background:linear-gradient(135deg,#38bdf8,#1e3a8a);
    box-shadow:0 0 20px rgba(56,189,248,0.4);

    animation:fade 0.4s ease-in-out;
}

.card-number{
    margin-top:10px;
    letter-spacing:3px;
    font-weight:bold;
}

.msg{
    margin-top:10px;
    text-align:center;
    font-weight:bold;
}

.success{color:#22c55e;}
.error{color:#ef4444;}

@keyframes fade{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body>

<div class="box">

    <h2>💳 Paiement sécurisé</h2>

    <form onsubmit="return validatePayment()">

        <label>Montant</label>
        <input type="number" name="amount" placeholder="Ex: 2000 DA" required>

        <label>Méthode de paiement</label>
        <select name="method" id="method" onchange="toggleCard()">
            <option value="cash">Espèces</option>
            <option value="card">Carte Virtuelle</option>
            <option value="transfer">Virement</option>
        </select>

        <!-- CARD UI -->
        <div id="cardBox" class="card-box">

            <div>💳 Virtual Card</div>
            <div class="card-number">**** **** **** 1234</div>

            <input type="text" id="code" placeholder="Entrez code (1234)">
        </div>

        <label>Référence rendez-vous</label>
        <input type="text" name="appointment_id" placeholder="ID du rendez-vous" required>

        <button type="submit">Confirmer paiement</button>

        <div id="msg" class="msg"></div>

    </form>

</div>

<script>

function toggleCard(){
    let method = document.getElementById("method").value;
    let box = document.getElementById("cardBox");

    if(method === "card"){
        box.style.display = "block";
    } else {
        box.style.display = "none";
    }
}

function validatePayment(){

    let method = document.getElementById("method").value;
    let msg = document.getElementById("msg");

    if(method === "card"){

        let code = document.getElementById("code").value;

        if(code === "1234"){
            msg.innerHTML = "✔ Paiement effectué avec succès";
            msg.className = "msg success";
        }else{
            msg.innerHTML = "❌ Code invalide";
            msg.className = "msg error";
            return false;
        }
    }else{
        msg.innerHTML = "💵 Paiement enregistré";
        msg.className = "msg success";
    }

    return false; // ما نديروش submit حقيقي هنا (simulation UI)
}

</script>

</body>
</html>