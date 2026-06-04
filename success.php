<!DOCTYPE html>
<html>
<head>
<title>Success</title>
<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial;
    background:linear-gradient(135deg,#dbeeff,#f4f9ff);
}

.card{
    text-align:center;
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 20px 60px rgba(0,0,0,0.15);
}

h1{color:#1d6fff;}

.emoji{
    font-size:60px;
    animation:bounce 1s infinite;
}

@keyframes bounce{
    50%{transform:translateY(-10px);}
}

a{
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
    background:#1d6fff;
    color:white;
    text-decoration:none;
    border-radius:10px;
}
</style>
</head>

<body>

<div class="card">
<div class="emoji">🎉</div>
<h1>Paiement confirmé</h1>
<p>Transaction sécurisée réussie</p>

<a href="profile.php">Retour</a>
</div>

</body>
</html>