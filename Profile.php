<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: index.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "testtdata");

/* ✔ نفس المتغير تاعك */
$user_name = $_SESSION['user_name'];

/* 🔔 نفس الاستعلام الأول (خليه كما هو) */
$notif = $conn->query("SELECT * FROM notifications 
WHERE user_name='$user_name' AND is_read=0");

$notif_count = $notif->num_rows;

/* 🔔 الاستعلام الثاني (نصلحو غير المتغير) */
$notif = $conn->query("
    SELECT COUNT(*) as total 
    FROM notifications 
    WHERE user_name='$user_name' AND is_read=0
");

$data = $notif->fetch_assoc();
$count = $data['total'];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>LaboExpress - Plateforme Médicale Intelligente</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

/* ================= GLOBAL ================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    min-height:100vh;
    overflow-x:hidden;
    color:white;

    background:
    radial-gradient(circle at top left,#1E40AF 0%,transparent 40%),
    radial-gradient(circle at bottom right,#38BDF8 0%,transparent 35%),
    linear-gradient(135deg,#0F2744,#133B6C,#1E3A8A);
}

/* soft floating light */
body::before{
    content:"";
    position:fixed;
    width:100%;
    height:100%;
    background: radial-gradient(circle, rgba(56,189,248,0.15), transparent 60%);
    animation: move 10s ease-in-out infinite alternate;
    z-index:-1;
}

@keyframes move{
    0%{transform:translateY(0);}
    100%{transform:translateY(-20px);}
}



   
.sidebar{
    width:260px;
    position:fixed;
    top:0;
    left:0;
height: 100vh;
overflow-y:auto;

    padding:20px;

    background:rgba(255,255,255,0.05); transition:0.3s; }
    backdrop-filter:blur(20px);

    border-right:1px solid rgba(255,255,255,0.08);



.logo{
    font-size:22px;
    font-weight:700;
    color:#38bdf8;
    margin-bottom:25px;
    text-align:center;
}

/* 🔗 Links */
.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;

    padding:12px 14px;
    margin:8px 0;

    border-radius:12px;
    text-decoration:none;
    color:white;

    background:rgba(255,255,255,0.05);
    transition:0.3s;

    font-size:15px;
}

/* ✨ hover effect */
.sidebar a:hover{
    transform:translateX(6px);
    background:#1d4ed8;
}

/* 🔥 active link */
.sidebar a.active{
    background:#38bdf8;
    color:#0f172a;
    font-weight:bold;
}

/* ================= MAIN ================= */
.main{
    margin-left:280px;
    padding:30px;
}

/* ================= HERO ================= */
.hero{
    margin-bottom:25px;
}

.hero h1{
    font-size:38px;
    font-weight:700;
}

.hero p{
    color:#dbeafe;
    max-width:700px;
    margin-top:10px;
    line-height:1.7;
}

/* ================= CARDS ================= */
.card{
    margin-top:20px;
    padding:22px;
    border-radius:22px;

    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(22px);

    border:1px solid rgba(255,255,255,0.15);

    box-shadow:0 10px 25px rgba(0,0,0,0.15);

    animation: float 6s ease-in-out infinite;
}

.card:hover{
    transform:translateY(-5px);
}

/* ================= STATS ================= */
.stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.stat{
    padding:18px;
    border-radius:16px;
    background:rgba(255,255,255,0.06);
    text-align:center;
    transition:0.3s;
}

.stat:hover{
    transform:scale(1.05);
    background:rgba(56,189,248,0.15);
}

.stat h2{
    font-size:36px;
    color:#93c5fd;
}

/* ================= INPUT ================= */
input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    margin-top:10px;
    outline:none;
    background:rgba(255,255,255,0.1);
    color:white;
}

/* ================= BUTTON ================= */
button{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:12px;

    background:linear-gradient(90deg,#60a5fa,#1d4ed8);
    color:white;

    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.03);
}

/* ================= BOOKING ================= */
.booking{
    background:rgba(255,255,255,0.06);
    padding:14px;
    border-radius:14px;
    margin-top:12px;
}

/* ================= ANIMATION ================= */
@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-6px);}
    100%{transform:translateY(0);}
}

/* reveal */
.reveal{
    opacity:0;
    transform:translateY(30px);
    transition:1s;
}

.reveal.active{
    opacity:1;
    transform:translateY(0);
}
.toggle-buttons{
    display:flex;
    gap:10px;
    margin:15px 0;
}

.toggle-buttons button{
    flex:1;
    padding:12px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    background:rgba(255,255,255,0.08);
    color:white;
    transition:0.3s;
}

.toggle-buttons button.active{
    background:linear-gradient(90deg,#60a5fa,#1d4ed8);
    box-shadow:0 0 15px rgba(56,189,248,0.3);
}

.analysis-box{
    display:none;
    margin-top:15px;
    padding:20px;
    border-radius:18px;
    background:rgba(255,255,255,0.06);
}

.analysis-box.show{
    display:block;
    animation:fade 0.4s ease;
}

@keyframes fade{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}
.double-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-top:25px;
}

/* CARD BASE (enhanced but compatible) */
.double-grid .card{
    background:rgba(255,255,255,0.07);
    backdrop-filter:blur(22px);
    border:1px solid rgba(255,255,255,0.12);
    border-radius:22px;
    padding:22px;

    box-shadow:0 10px 25px rgba(0,0,0,0.15);

    transition:0.4s ease;
}

/* hover effect premium */
.double-grid .card:hover{
    transform:translateY(-6px);
    box-shadow:0 0 25px rgba(56,189,248,0.25);
}

/* TITLES */
.double-grid .card h2{
    font-size:20px;
    margin-bottom:15px;
    color:#dbeafe;
}

/* BUTTON */
.double-grid button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;

    background:linear-gradient(90deg,#60a5fa,#1d4ed8);
    color:white;

    cursor:pointer;
    transition:0.3s;
}

.double-grid button:hover{
    transform:scale(1.03);
    box-shadow:0 0 18px rgba(56,189,248,0.3);
}



.modal{
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}

.modal-box{
    background:white;
    padding:20px;
    border-radius:12px;
    width:300px;
    text-align:center;
}

.modal-box input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

.cancel{
    background:red;
    color:white;
}
.payment-item{
    background:rgba(255,255,255,0.05);
    padding:15px;
    border-radius:12px;
    margin-top:10px;
}

.paid span{
    color:#22c55e;
    font-weight:bold;
}

.pending span{
    color:#f59e0b;
    font-weight:bold;
}
.modal{
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}

.modal-box{
    background:white;
    padding:20px;
    border-radius:12px;
    width:280px;
    text-align:center;
}

.modal-box button{
    width:100%;
    margin-top:10px;
    padding:10px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
}

.cancel{
    background:red !important;
}

.section{
    display:none;
    margin-top:20px;
}
.box{
    display:none;
    margin-top:15px;
    padding:20px;
    border-radius:12px;
    background:rgba(255,255,255,0.08);
    color:white;

    animation: fade 0.3s ease;
}

@keyframes fade{
    from{opacity:0; transform:translateY(-10px);}
    to{opacity:1; transform:translateY(0);}
}
.title{
    cursor:pointer;
    padding:15px;
    background:rgba(255,255,255,0.1);
    border-radius:10px;
    margin-top:10px;
}

.chat-box{
    height:350px;
    overflow-y:auto;
    background:#0f2744;
    padding:10px;
    border-radius:12px;
    margin-bottom:10px;
    color:white;
    display:flex;
    flex-direction:column;
}

.msg{
    padding:10px;
    margin:5px;
    border-radius:10px;
    max-width:75%;
    word-wrap:break-word;
}

.user{
    background:#38bdf8;
    color:#0f172a;
    align-self:flex-end;
}

.ai{
    background:#1e3a8a;
    align-self:flex-start;
}

.input-area{
    display:flex;
    gap:10px;
}

.input-area input{
    flex:1;
    padding:10px;
    border-radius:10px;
    border:none;
}

.input-area button{
    padding:10px 15px;
    border:none;
    border-radius:10px;
    background:#38bdf8;
    cursor:pointer;
}
 .bell{
    position: fixed;
    top: 15px;
    right: 20px;
    font-size: 26px;
    cursor: pointer;
    z-index: 9999;

    display: flex;
    align-items: center;
    gap: 5px;
}

@keyframes ring {
    0% { transform: rotate(0deg); }
    20% { transform: rotate(15deg); }
    40% { transform: rotate(-15deg); }
    60% { transform: rotate(10deg); }
    80% { transform: rotate(-10deg); }
    100% { transform: rotate(0deg); }
}

.bell{
    animation: ring 20s infinite;
    transform-origin: top center;
}

.badge{
    position:absolute;
    top:-5px;
    right:-10px;
    background:red;
    color:white;
    border-radius:50%;
    padding:3px 7px;
    font-size:12px;
}

.site-footer{
      background:#0f2744;
    color:white;
    padding:30px 20px;
    margin-top:50px;
    text-align:center;
}

.footer-content h3{
    margin-bottom:10px;
}

.footer-links{
    margin:15px 0;
}

.footer-links a{
    display:inline-block;
    margin:0 10px;
    color:#38bdf8;
    text-decoration:none;
    font-weight:bold;
}

.footer-links a:hover{
    color:white;
    text-decoration:underline;
}

.copyright{
    margin-top:15px;
    font-size:13px;
    opacity:0.8;
}

</style>
</head>

<body>


<!-- SIDEBAR -->
<div class="sidebar">

    <h2 class="logo">LaboExpress</h2>

    <a class="active">🏠 Dashboard</a>
    <a href="booking.php">📅 Rendez-vous</a>
    <a href="results.php">🧪 Résultats</a>
    <a href="payment.php">💳 Paiements</a>

    <a href="logout.php">🚪 Déconnexion</a>

</div>



<!-- MAIN -->
<div class="main">

    <!-- HERO -->
    <div class="hero reveal">

        <h1>bienvenue <?php echo $user_name; ?> </h1>

        <p>
            Bienvenue dans votre espace médical intelligent.
            Suivez vos analyses, rendez-vous et résultats en toute sécurité.
        </p>

    </div>

    <!-- STATS -->
    <div class="stats reveal">

        <div class="stat">
            <h2>3</h2>
            <p>Rendez-vous</p>
        </div>

        <div class="stat">
            <h2>12</h2>
            <p>Résultats</p>
        </div>

        <div class="stat">
            <h2>2</h2>
            <p>En attente</p>
        </div>

    </div>
    <h2>🧪 Mes analyses</h2>

<div class="toggle-buttons">
    <button onclick="showTab('normal')" id="btn-normal" class="active">
        Analyses normales
    </button>

    <button onclick="showTab('special')" id="btn-special">
        Analyses spéciales
    </button>
</div>

<!-- NORMAL -->
<div id="normal" class="analysis-box show">

    <h3>Analyses normales</h3>

    <ul>
        <li>✔️ CBC</li>
        <li>✔️ Glucose</li>
        <li>✔️ Cholestérol</li>
        <li>✔️ Urée</li>
    </ul>

</div>

<!-- SPECIAL -->
<div id="special" class="analysis-box">

    <h3>Analyses spéciales</h3>

    <ul>
        <li>🔬 Vitamine D</li>
        <li>🔬 CRP</li>
        <li>🔬 PCR</li>
        <li>🔬 Hormones</li>
    </ul>

</div>
 <div class="double-grid">

        <div class="card">
            <h2>📅 Prendre Rendez-vous</h2>

            <button onclick="location.href='booking.php'">
                Réserver maintenant
            </button>
        </div>

        <div class="card">

            <h2>⚡ Actions rapides</h2>

            <button onclick="openDelivery()">
    🚚 Demander livraison
</button>

<div id="modal" class="modal">
    <div class="modal-box">

        <h3>Adresse de livraison</h3>

        <input type="text" id="address" placeholder="Entrez votre adresse">

        <button onclick="confirmDelivery()">Valider</button>
        <button onclick="closeDelivery()" class="cancel">Annuler</button>

    </div>
</div>

            


<button class="quick-item" onclick="toggleBox('infoBox')">
    👤 Mes informations
</button>

<div id="infoBox" class="box" style="display:none;">

    <p><b>Nom :</b> Hadil</p>
    <p><b>Email :</b> hadil@gmail.com</p>
    <p><b>Téléphone :</b> 0550 00 00 00</p>
    <p><b>Adresse :</b> M'Sila, Algérie</p>

    <button>✏ Modifier</button>

</div>


<button class="quick-item" onclick="toggleBox('payBox')">
    💳 Historique de paiement
</button>

<div id="payBox" class="box" style="display:none;">

    <div class="payment-item">
        <p>📅 01/06/2026</p>
        <p>💰 1500 DA</p>
        <p>🧾 Espèces</p>
        <span>⏳ En attente</span>
    </div>

</div>





    </div>

</div>

<a href="notification.php" class="bell">
    🔔
    <span class="badge"><?php echo $count; ?></span>
</a>


        </div>

    </div>

    

    <div class="card reveal">

    <h2>🤖 Assistant IA</h2>

    <div id="chatBox" class="chat-box"></div>

    <input type="text" id="question" placeholder="Pose ta question...">

    <button onclick="askAI()">Envoyer</button>

</div>

</div>




    <!-- BOOKINGS -->
    <div class="card reveal">

        <h2>📅 Mes Rendez-vous</h2>

        <?php
        $r = $conn->query("SELECT * FROM appointments WHERE full_name='$user_name' ORDER BY id DESC");

        while($row=$r->fetch_assoc()){
            echo "<div class='booking'>";
            echo "🧪 {$row['service']}<br>";
            echo "📍 {$row['location']}<br>";
            echo "📅 {$row['date']}";
    // 🔴 Annuler (texte فقط)
echo "<a href='delete_booking.php?id=".$row['id']."' class='cancel-link'>
Annuler
</a>";
            echo "</div>";
        }
        ?>

    </div>

</div>

<script>

/* scroll animation */
function reveal(){
    document.querySelectorAll('.reveal').forEach(el=>{
        let top = el.getBoundingClientRect().top;
        if(top < window.innerHeight - 80){
            el.classList.add('active');
        }
    });
}

window.addEventListener('scroll',reveal);
reveal();

</script>
<script>
function showTab(tab){

    // hide all
    document.getElementById("normal").classList.remove("show");
    document.getElementById("special").classList.remove("show");

    // show selected
    document.getElementById(tab).classList.add("show");

    // buttons active state
    document.getElementById("btn-normal").classList.remove("active");
    document.getElementById("btn-special").classList.remove("active");

    document.getElementById("btn-" + tab).classList.add("active");
}
</script>
<script>
function openDelivery(){
    document.getElementById("modal").style.display = "flex";
}

function closeDelivery(){
    document.getElementById("modal").style.display = "none";
}

function confirmDelivery(){
    let addr = document.getElementById("address").value;

    if(addr.trim() === ""){
        alert("Veuillez entrer une adresse");
    } else {
        closeDelivery();
        alert("✔ Adresse enregistrée avec succès (prototype)");
    }
}
</script>


<script>
function askAI(){

    let input = document.getElementById("question");
    let text = input.value;

    if(text.trim() === "") return;

    let chatBox = document.getElementById("chatBox");

    // 👤 user message
    chatBox.innerHTML += `<div class="msg user">🧑 ${text}</div>`;

    input.value = "";

    // ⏳ typing indicator
    let typing = document.createElement("div");
    typing.className = "msg ai";
    typing.id = "typing";
    typing.innerHTML = "🤖 typing...";
    chatBox.appendChild(typing);

    chatBox.scrollTop = chatBox.scrollHeight;

    // request API
    fetch("chatbot_response.php?question=" + encodeURIComponent(text))
    .then(res => res.text())
    .then(data => {

        // remove typing
        document.getElementById("typing").remove();

        // 🤖 AI response
        chatBox.innerHTML += `<div class="msg ai">🤖 ${data}</div>`;

        // auto scroll bottom
        chatBox.scrollTop = chatBox.scrollHeight;

    })
    .catch(err => {
        document.getElementById("typing").innerHTML = "❌ Error";
    });

}
</script>
<script>
function toggleBox(id){

    let box = document.getElementById(id);

    if(box.style.display === "block"){
        box.style.display = "none";
    } else {
        box.style.display = "block";
    }

}
</script>

<footer class="site-footer">

    <div class="footer-content">

        <h3>🏥 LaboExpress</h3>

        <p>Laboratoire d’analyses médicales - Service rapide et sécurisé</p>

        <div class="footer-links">

            <a href="mailto:labotest@gmail.com">📧 Email</a>

            <a href="https://wa.me/213+0656131306" target="_blank">📱 WhatsApp</a>

            <a href="https://facebook.com/laboexpress" target="_blank">📘 Facebook</a>

        </div>

        <p class="copyright">
            © 2026 LaboExpress - Tous droits réservés
        </p>

    </div>

</footer>
        

</body>
</html>