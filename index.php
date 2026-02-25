<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'services/WialonAPI.php';

$api = new WialonAPI();
$units = $api->getUnits();
$stats = $api->getStatistics();
$notifications = $api->getNotifications();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard GPS</title>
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



        body { font-family: Arial; background: #f4f6f9; margin: 0; }
        header { background: #1f2937; color: white; padding: 20px; text-align: center; }
        .container { padding: 30px; }
        .cards { display: flex; gap: 20px; flex-wrap: wrap; }
        .card { background: white; padding: 20px; border-radius: 10px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1); flex: 1; min-width: 200px; text-align: center; }
        .btn { display: inline-block; padding: 12px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; margin-top: 20px; }
        .btn:hover { background: #1d4ed8; }
        ul { list-style: none; padding: 0; }
        li { background: #fff; margin: 5px 0; padding: 10px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<header>
    <h1>🚗 GPS Tracking Dashboard</h1>
</header>

<div class="container">

    <div class="cards">
        <div class="card">
            <h2><?php echo $stats['total']; ?></h2>
            <p>Total Véhicules</p>
        </div>

        <div class="card">
            <h2><?php echo $stats['online']; ?></h2>
            <p>Online</p>
        </div>

        <div class="card">
            <h2><?php echo $stats['moving']; ?></h2>
            <p>En Mouvement</p>
        </div>

        <div class="card">
            <h2><?php echo $stats['offline']; ?></h2>
            <p>Offline</p>
        </div>
    </div>

    <a href="pages/units.php" class="btn">Voir les véhicules</a>

    <h3>Notifications</h3>
    <ul>
    <?php foreach($notifications as $note): ?>
        <li><?php echo $note; ?></li>
    <?php endforeach; ?>
    </ul>

</div>

</body>
</html>
