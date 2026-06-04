<?php
session_start();

/* 🔐 حماية الصفحة */
if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "testtdata");

/* 👤 المستخدم */
$user = $_SESSION['user'];

/* 🔔 notifications */
$notif = $conn->query("SELECT * FROM notifications 
WHERE user_name='$user' AND is_read=0");

$notif_count = $notif->num_rows;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>LaboExpress Dashboard</title>

<style>

/* ===== نفس التصميم بدون تغيير ===== */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial;
    background:#f4f8ff;
    display:flex;
}

.sidebar{
    width:240px;
    height:100vh;
    background:white;
    padding:20px;
    position:fixed;
    box-shadow:0 0 20px rgba(0,0,0,0.05);
}

.logo{
    color:#1d6fff;
    margin-bottom:40px;
    font-size:30px;
}


.sidebar a{
    display:block;
    padding:15px;
    margin-bottom:10px;
    border-radius:14px;
    text-decoration:none;
    color:#333;
    transition:0.3s;
    font-size:17px;
}

.sidebar a:hover,
.sidebar .active{
    background:#e9f1ff;
    color:#1d6fff;
}

.main{
    margin-left:260px;
    width:100%;
    padding:30px;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.topbar h1{
    color:#1d2b53;
}

.topbar p{
    color:gray;
    margin-top:5px;
}

.notif-icon{
    position:relative;
    font-size:28px;
    cursor:pointer;
}

.notif-badge{
    position:absolute;
    top:-8px;
    right:-10px;
    background:red;
    color:white;
    width:20px;
    height:20px;
    border-radius:50%;
    font-size:12px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.notif-box{
    display:none;
    position:absolute;
    right:30px;
    top:80px;
    width:250px;
    background:white;
    border-radius:15px;
    padding:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
    z-index:999;
}

.notif-item{
    padding:10px 0;
    border-bottom:1px solid #eee;
}

.stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-top:30px;
}

.stat-card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.stat-card h2{
    font-size:40px;
    color:#1d6fff;
}

.stat-card p{
    color:gray;
    margin-top:5px;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-top:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.analysis-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-top:20px;
}

.analysis-box{
    background:#f8fbff;
    padding:20px;
    border-radius:15px;
}

.special{
    border:2px solid #1d6fff;
}

.analysis-box h3{
    margin-bottom:15px;
    color:#1d2b53;
}

.analysis-box ul{
    list-style:none;
}

.analysis-box li{
    padding:10px 0;
    border-bottom:1px solid #eee;
}

.double-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#1d6fff;
    color:white;
    font-size:16px;
    cursor:pointer;
    margin-top:15px;
}

button:hover{
    background:#0056d6;
}

.quick-item{
    background:#f8fbff;
    padding:15px;
    border-radius:12px;
    margin-top:12px;
}

.booking{
    background:white;
    margin-top:20px;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.badge{
    background:#1d6fff;
    color:white;
    padding:5px 10px;
    border-radius:10px;
    font-size:12px;
}

#toast{
    display:none;
    position:fixed;
    top:20px;
    right:20px;
    background:#1d6fff;
    color:white;
    padding:15px;
    border-radius:10px;
    z-index:9999;
}

@media(max-width:900px){
    .stats,
    .analysis-grid,
    .double-grid{
        grid-template-columns:1fr;
    }

    .sidebar{
        display:none;
    }

    .main{
        margin-left:0;
    }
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
    <a href="paiement.php">💳 Paiements</a>
    <a href="chatbot_response.php">🤖 Assistant IA</a>
    <a href="logout.php">🚪 Déconnexion</a>

</div>

<!-- MAIN -->
<div class="main">

    <div class="topbar">

        <div>
            <h1>Bonjour <?php echo $user; ?> 👋</h1>
            <p>Bienvenue sur votre espace patient</p>
        </div>

        <div class="notif-icon" onclick="toggleNotif()">
            🔔

            <?php if($notif_count > 0){ ?>
            <span class="notif-badge">
                <?php echo $notif_count; ?>
            </span>
            <?php } ?>
        </div>

    </div>

    <!-- NOTIF -->
    <div id="notifBox" class="notif-box">

        <h3>Notifications</h3>

        <?php
        if($notif_count == 0){
            echo "<p>Aucune notification</p>";
        }

        $notif2 = $conn->query("SELECT * FROM notifications 
        WHERE user_name='$user' AND is_read=0");

        while($n = $notif2->fetch_assoc()){
            echo "<div class='notif-item'>";
            echo $n['message'];
            echo "</div>";
        }
        ?>

    </div>

    <!-- STATS -->
    <div class="stats">

        <div class="stat-card">
            <h2>3</h2>
            <p>Rendez-vous</p>
        </div>

        <div class="stat-card">
            <h2>12</h2>
            <p>Résultats</p>
        </div>

        <div class="stat-card">
            <h2>2</h2>
            <p>En attente</p>
        </div>

    </div>

    <!-- ANALYSES -->
    <div class="card">

        <h2>🧪 Mes analyses</h2>

        <div class="analysis-grid">

            <div class="analysis-box">

                <h3>Analyses normales</h3>
                <ul>
                    <li>✔️ CBC</li>
                    <li>✔️ Glucose</li>
                    <li>✔️ Cholesterol</li>
                    <li>✔️ Urée</li>
                </ul>

            </div>

            <div class="analysis-box special">

                <h3>Analyses spéciales</h3>
                <ul>
                    <li>🔬 Vitamine D</li>
                    <li>🔬 CRP</li>
                    <li>🔬 PCR</li>
                    <li>🔬 Hormones</li>
                </ul>

            </div>

        </div>

    </div>

    <!-- DOUBLE GRID -->
    <div class="double-grid">

        <div class="card">
            <h2>📅 Prendre Rendez-vous</h2>

            <button onclick="location.href='booking.php'">
                Réserver maintenant
            </button>
        </div>

        <div class="card">

            <h2>⚡ Actions rapides</h2>

            <div class="quick-item">📥 Télécharger résultat</div>
            <div class="quick-item">💳 Historique paiements</div>
            <div class="quick-item">👤 Mes informations</div>

        </div>

    </div>

    <!-- BOOKINGS -->
    <h2 style="margin-top:30px;">📋 Mes réservations</h2>

    <?php

    $sql = "SELECT * FROM appointments WHERE full_name='$user'";
    $result = $conn->query($sql);

    while($row = $result->fetch_assoc()) {

        echo "<div class='booking'>";

        echo "<span class='badge'>Booking</span><br><br>";

        echo "🧪 ".$row['service']."<br><br>";
        echo "📍 ".$row['location']."<br><br>";
        echo "📅 ".$row['date']."<br><br>";

        $status = $row['payment_status'];

        if($status == "paid"){
            echo "💳 <span style='color:green;'>Paid</span><br>";
        }
        elseif($status == "pending"){
            echo "💳 <span style='color:orange;'>Pending</span><br>";
        }
        else{
            echo "💳 <span style='color:red;'>Not paid</span><br>";
        }

        echo "</div>";
    }

    ?>

</div>

</body>
</html>