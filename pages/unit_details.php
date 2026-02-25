<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../services/WialonAPI.php';

$api = new WialonAPI();
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: dashboard.php");
    exit();
}

$unit = $api->getUnitById($id);
$positions = $api->getPositionsByUnit($id);
$report = $api->createFakeReport($id);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Détails <?= $unit['name'] ?></title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>


:root {
    --bg-color: #f3f4f6;
    --text-color: #333;
    --header-bg: linear-gradient(to right,#1e88e5,#42a5f5);
    --card-bg: #fff;
    --table-bg: #fff;
}

[data-theme="dark"] {
    --bg-color: #121212;
    --text-color: #eee;
    --header-bg: linear-gradient(to right,#1c1c1c,#2c2c2c);
    --card-bg: #1e1e1e;
    --table-bg: #2c2c2c;
}

/* Appliquer les variables */
body {
    background: var(--bg-color);
    color: var(--text-color);
}

header { background: var(--header-bg); color: var(--text-color);}
.card, .chart-container, table { background: var(--card-bg);}
table { background: var(--table-bg);}
th { background-color: #1e88e5; color: #fff; } /* on peut changer pour dark si besoin */


        body { font-family: Arial; background: #f3f4f6; margin:0; padding:0;}
        header { background: #1e88e5; color: white; padding:1rem; text-align:center; font-size:1.8rem; font-weight:bold;}
        .container { max-width:700px; margin:2rem auto; padding:1rem; background:white; border-radius:0.75rem; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        h2 { margin-top:0; }
        table { width:100%; border-collapse: collapse; margin-bottom:1rem;}
        th, td { padding:0.75rem; text-align:left; }
        th { background:#1e88e5; color:white;}
        tr:nth-child(even) { background:#f3f3f3;}
        a { color:#1e88e5; text-decoration:none;}
        a:hover { text-decoration:underline;}
        #map { height:300px; border-radius:0.75rem; margin-bottom:1rem;}
    </style>
</head>
<body>

<header>Détails <?= $unit['name'] ?></header>

<div class="container">

    <h2>Informations générales</h2>
    <table>
        <tr><th>ID</th><td><?= $unit['id'] ?></td></tr>
        <tr><th>Nom</th><td><?= $unit['name'] ?></td></tr>
        <tr><th>Status</th><td><?= $unit['status'] ?></td></tr>
    </table>

    <h2>Positions GPS</h2>
    <table>
        <tr><th>Latitude</th><th>Longitude</th><th>Vitesse (km/h)</th></tr>
        <?php foreach($positions as $pos): ?>
            <tr>
                <td><?= $pos['lat'] ?></td>
                <td><?= $pos['lon'] ?></td>
                <td><?= $pos['speed'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Carte des positions</h2>
    <div id="map"></div>

    <h2>Rapport simulé</h2>
    <table>
        <tr><th>Distance</th><td><?= $report['distance'] ?></td></tr>
        <tr><th>Fuel</th><td><?= $report['fuel'] ?></td></tr>
        <tr><th>Heures moteur</th><td><?= $report['engine_hours'] ?></td></tr>
    </table>

    <a href="dashboard.php">← Retour au Dashboard</a>
</div>

<script>
// Préparer les positions pour Leaflet
const positions = [
    <?php foreach($positions as $pos): ?>
        [<?= $pos['lat'] ?>, <?= $pos['lon'] ?>, <?= $pos['speed'] ?>],
    <?php endforeach; ?>
];

// Initialiser la carte centrée sur le premier point
const map = L.map('map').setView([positions[0][0], positions[0][1]], 13);

// Ajouter les tuiles OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Ajouter les marqueurs et popups
const latlngs = [];
positions.forEach(p => {
    const marker = L.marker([p[0], p[1]]).addTo(map)
        .bindPopup("Vitesse: " + p[2] + " km/h");
    latlngs.push([p[0], p[1]]);
});

// Relier les points avec une ligne
L.polyline(latlngs, {color: 'blue'}).addTo(map);

// Ajuster la vue pour inclure tous les points
map.fitBounds(latlngs);
</script>

</body>
</html>
