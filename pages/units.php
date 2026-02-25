<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../services/WialonAPI.php';

$api = new WialonAPI();
$units = $api->getUnits();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Véhicules - Dashboard</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Poppins', sans-serif;
    background:#f4f6f9;
    margin:0;
}

.header{
    background:#1e293b;
    color:white;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h1{
    margin:0;
    font-size:22px;
}

.logout{
    background:#ef4444;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
}

.logout:hover{
    background:#dc2626;
}

.container{
    padding:30px;
}

.grid{
    display:grid;
    grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    margin:0 0 10px;
}

.status{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    display:inline-block;
}

.online{
    background:#dcfce7;
    color:#16a34a;
}

.offline{
    background:#fee2e2;
    color:#dc2626;
}

.details{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    font-size:14px;
    color:#2563eb;
}
.details:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="header">
    <h1>🚗 Liste des Véhicules</h1>
    <a class="logout" href="../logout.php">Déconnexion</a>
</div>

<div class="container">

<div class="grid">
<?php foreach($units as $unit): ?>
    <div class="card">
        <h3><?php echo htmlspecialchars($unit['name']); ?></h3>

        <?php 
        $statusClass = ($unit['status'] == 'online') ? 'online' : 'offline';
        ?>

        <span class="status <?php echo $statusClass; ?>">
            <?php echo ucfirst($unit['status']); ?>
        </span>

        <br>

        <a class="details" href="unit_details.php?id=<?php echo $unit['id']; ?>">
            Voir détails →
        </a>
    </div>
<?php endforeach; ?>
</div>

</div>

</body>
</html>