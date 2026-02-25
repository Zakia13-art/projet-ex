<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . '/../services/WialonAPI.php';

$api = new WialonAPI();
$stats = $api->getStatistics();
$units = $api->getUnits();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard GPS Live</title>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* Style global pour tous les boutons */
button, .logout, #themeToggle {
    cursor: pointer;
    font-weight: 600;
    border: none;
    border-radius: 0.5rem;
    padding: 0.5rem 1rem;
    transition: all 0.2s ease-in-out;
}

/* Boutons principaux (filtre, mini-map, full-map) */
.filter-btn, .map-btn, .fullmap-btn {
    background: #1e88e5;
    color: #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    font-size: 0.85rem;
}

.filter-btn:hover, .map-btn:hover, .fullmap-btn:hover {
    background: #1565c0; /* couleur plus foncée au hover */
    transform: translateY(-2px);
}

/* Bouton toggle Dark/Light */
#themeToggle {
    background: #42a5f5;
    color: #fff;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15);
}

#themeToggle:hover {
    background: #1e88e5;
    transform: translateY(-2px);
}

/* Bouton logout */
.logout {
    background: #fff;
    color: #1e88e5;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.logout:hover {
    background: #e0f2ff;
    transform: translateY(-1px);
}

/* Optionnel: petits icônes sur les boutons */
.filter-btn::before, .map-btn::before, .fullmap-btn::before {
    content: '🚚'; /* icône générique véhicule */
    margin-right: 0.3rem;
}

/* ------------------ THEME VARIABLES ------------------ */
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

/* ------------------ GLOBAL STYLES ------------------ */
body { background: var(--bg-color); color: var(--text-color); font-family: Arial,sans-serif; margin:0; padding:0;}
header {
    background: var(--header-bg);
    color: var(--text-color);
    padding:1rem;
    text-align:center;
    font-size:1.8rem;
    font-weight:bold;
    position:relative;
}
.logout { 
    position:absolute; top:10px; right:20px; 
    background:#fff; padding:0.3rem 0.6rem; 
    border-radius:0.4rem; font-weight:600; font-size:0.85rem; 
    text-decoration:none; color:#1e88e5; 
    box-shadow:0 2px 5px rgba(0,0,0,0.15);
}
#themeToggle { 
    position:absolute; top:10px; right:100px; 
    padding:0.3rem 0.6rem; border-radius:0.4rem; 
    font-size:0.85rem; cursor:pointer; font-weight:bold;
}

/* Cards & Charts */
.container { max-width:1000px; margin:2rem auto; padding:1rem; display:flex; flex-direction:column; gap:2rem;}
.stats { display:flex; gap:1rem; justify-content:space-between;}
.card { flex:1; background:var(--card-bg); padding:1rem; border-radius:0.75rem; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center;}
.card h3 { margin:0; font-size:1.2rem; color:var(--text-color); }
.card p { font-size:2rem; font-weight:bold; margin:0.5rem 0 0 0; color:#1e88e5; }
.chart-container { background:var(--card-bg); padding:1rem; border-radius:0.75rem; box-shadow:0 5px 15px rgba(0,0,0,0.1); display:flex; flex-direction:column; align-items:center; }
canvas { max-width:100%; }

/* Tableau */
table { width:100%; border-collapse: collapse; background:var(--table-bg); border-radius:0.75rem; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
th, td { padding:0.75rem; text-align:left; vertical-align:top;}
th { background-color:#1e88e5; color:white;}
tr:nth-child(even){ background:#f3f3f3; }

/* Boutons */
.filter-btn, .map-btn, .fullmap-btn { padding:0.5rem 1rem; border:none; border-radius:0.5rem; cursor:pointer; font-weight:bold; }
.filter-btn { background:#42a5f5; color:white; }
.filter-btn:hover { opacity:0.85; }
.map-btn, .fullmap-btn { background:#1e88e5; color:white; font-size:0.8rem;}
.map-btn:hover, .fullmap-btn:hover { opacity:0.85; }

.mini-map { height:200px; margin-top:0.5rem; border-radius:0.5rem; display:none; }

/* Modal plein écran */
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:999; }
.modal-content { width:90%; height:80%; background:var(--card-bg); border-radius:0.75rem; position:relative; padding:1rem; }
.close-modal { position:absolute; top:10px; right:20px; font-size:1.5rem; font-weight:bold; cursor:pointer;}
.fullmap-back { position:absolute; top:10px; left:20px; color:#1e88e5; font-weight:bold; text-decoration:none; font-size:1rem; }
.fullmap-back:hover { text-decoration:underline; }
.full-map { width:100%; height:100%; border-radius:0.75rem; }

</style>
</head>
<body>

<header>
Dashboard GPS Live
<button id="themeToggle">🌙 Dark / ☀️ Light</button>
<a class="logout" href="../logout.php">Logout</a>
</header>

<div class="container">

    <!-- Statistiques -->
    <div class="stats">
        <div class="card"><h3>Total</h3><p><?= $stats['total'] ?></p></div>
        <div class="card"><h3>Online</h3><p><?= $stats['online'] ?></p></div>
        <div class="card"><h3>Offline</h3><p><?= $stats['offline'] ?></p></div>
        <div class="card"><h3>Moving</h3><p><?= $stats['moving'] ?></p></div>
    </div>

    <!-- Chart -->
    <div class="chart-container">
        <h3>Statistiques graphiques</h3>
        <canvas id="statsChart" height="120"></canvas>
    </div>

    <!-- Filtre -->
    <div style="margin-bottom:1rem; display:flex; gap:1rem;">
        <button class="filter-btn" data-status="All">Tous</button>
        <button class="filter-btn" data-status="Online">Online</button>
        <button class="filter-btn" data-status="Offline">Offline</button>
        <button class="filter-btn" data-status="Moving">Moving</button>
    </div>

    <!-- Tableau -->
    <table>
        <thead>
            <tr><th>ID</th><th>Nom</th><th>Status</th><th>Détails</th><th>Carte</th></tr>
        </thead>
        <tbody>
        <?php foreach($units as $unit): ?>
            <tr>
                <td><?= $unit['id'] ?></td>
                <td><?= $unit['name'] ?></td>
                <td>
                    <?php $color = $unit['status']=="Online"?"green":($unit['status']=="Offline"?"red":"orange"); ?>
                    <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:<?= $color ?>;margin-right:5px;"></span>
                    <?= $unit['status'] ?>
                </td>
                <td><a href="unit_details.php?id=<?= $unit['id'] ?>">Voir détails</a></td>
                <td>
                    <button class="map-btn" data-unit='<?= json_encode($api->getPositionsByUnit($unit["id"])) ?>'>Voir mini-carte</button>
                    <button class="fullmap-btn" data-unit='<?= json_encode($api->getPositionsByUnit($unit["id"])) ?>'>📍 Carte complète</button>
                    <div class="mini-map"></div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</div>

<!-- Modal plein écran -->
<div class="modal" id="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <a href="dashboard.php" class="fullmap-back">🏠 Dashboard</a>
        <div id="fullMap" class="full-map"></div>
    </div>
</div>

<script>
// Chart.js
const ctx = document.getElementById('statsChart').getContext('2d');
const statsChart = new Chart(ctx, {
    type:'doughnut',
    data:{
        labels:['Online','Offline','Moving'],
        datasets:[{
            data:[<?= $stats['online'] ?>,<?= $stats['offline'] ?>,<?= $stats['moving'] ?>],
            backgroundColor:['#4CAF50','#F44336','#FF9800'],
            borderColor:['#fff','#fff','#fff'],
            borderWidth:2
        }]
    },
    options:{ responsive:true, plugins:{ legend:{ position:'bottom', labels:{ font:{ size:14 } } } } }
});

// Filtre dynamique
const filterButtons=document.querySelectorAll('.filter-btn');
const tableRows=document.querySelectorAll('tbody tr');
filterButtons.forEach(btn=>{
    btn.addEventListener('click',()=>{
        const status=btn.getAttribute('data-status');
        tableRows.forEach(row=>{
            const rowStatus=row.children[2].textContent.trim();
            row.style.display=(status==='All'||rowStatus===status)?'none':'none';
            if(status==='All'||rowStatus===status) row.style.display='';
        });
    });
});

// Mini-cartes et carte complète
let miniMaps={};
const modal=document.getElementById('modal');
const fullMapDiv=document.getElementById('fullMap');
let fullMap=null;

document.querySelectorAll('.map-btn').forEach(btn=>{
    btn.addEventListener('click',()=>{
        const mapDiv=btn.nextElementSibling.nextElementSibling?btn.nextElementSibling.nextElementSibling:null||btn.nextElementSibling;
        const positions=JSON.parse(btn.getAttribute('data-unit'));
        if(mapDiv.style.display==='none'||mapDiv.style.display===''){
            mapDiv.style.display='block';
        }else{ mapDiv.style.display='none'; return; }
        if(miniMaps[mapDiv]){ miniMaps[mapDiv].remove(); delete miniMaps[mapDiv]; }
        const map=L.map(mapDiv).setView([positions[0].lat??positions[0][0], positions[0].lon??positions[0][1]],13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{ attribution:'&copy; OpenStreetMap contributors' }).addTo(map);
        const latlngs=[];
        positions.forEach(p=>{
            L.marker([p.lat,p.lon]).addTo(map).bindPopup("Vitesse: "+p.speed+" km/h");
            latlngs.push([p.lat,p.lon]);
        });
        L.polyline(latlngs,{color:'blue'}).addTo(map);
        map.fitBounds(latlngs);
        miniMaps[mapDiv]=map;
    });
});

document.querySelectorAll('.fullmap-btn').forEach(btn=>{
    btn.addEventListener('click',()=>{
        modal.style.display='flex';
        const positions=JSON.parse(btn.getAttribute('data-unit'));
        if(fullMap) fullMap.remove();
        fullMap=L.map(fullMapDiv).setView([positions[0].lat??positions[0][0], positions[0].lon??positions[0][1]],13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{ attribution:'&copy; OpenStreetMap contributors' }).addTo(fullMap);
        const latlngs=[];
        positions.forEach(p=>{
            L.marker([p.lat,p.lon]).addTo(fullMap).bindPopup("Vitesse: "+p.speed+" km/h");
            latlngs.push([p.lat,p.lon]);
        });
        L.polyline(latlngs,{color:'blue'}).addTo(fullMap);
        fullMap.fitBounds(latlngs);
    });
});

document.querySelector('.close-modal').addEventListener('click',()=>{ modal.style.display='none'; });

// --- Simuler le mouvement des véhicules ---
function moveVehicles(positions) {
    return positions.map(p => {
        const latMove = (Math.random() - 0.5) * 0.002;
        const lonMove = (Math.random() - 0.5) * 0.002;
        const speed = Math.floor(Math.random() * 100);
        return { lat:(p.lat??p[0])+latMove, lon:(p.lon??p[1])+lonMove, speed };
    });
}

// --- Actualisation automatique toutes les 15s ---
setInterval(()=>{
    // Mini-cartes
    document.querySelectorAll('.map-btn').forEach(btn=>{
        const mapDiv=btn.nextElementSibling.nextElementSibling?btn.nextElementSibling.nextElementSibling:null||btn.nextElementSibling;
        if(mapDiv.style.display==='block'){
            let positions = JSON.parse(btn.getAttribute('data-unit'));
            positions = moveVehicles(positions);
            btn.setAttribute('data-unit', JSON.stringify(positions));

            if(miniMaps[mapDiv]){
                miniMaps[mapDiv].eachLayer(layer => miniMaps[mapDiv].removeLayer(layer));
                const map = miniMaps[mapDiv];
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{ attribution:'&copy; OpenStreetMap contributors' }).addTo(map);
                const latlngs=[];
                positions.forEach(p=>{
                    L.marker([p.lat,p.lon]).addTo(map).bindPopup("Vitesse: "+p.speed+" km/h");
                    latlngs.push([p.lat,p.lon]);
                });
                L.polyline(latlngs,{color:'blue'}).addTo(map);
                map.fitBounds(latlngs);
            }
        }
    });

    // Carte complète
    if(fullMapDiv && fullMapDiv.parentElement.style.display==='flex' && fullMap){
        let positions = JSON.parse(document.querySelector('.fullmap-btn').getAttribute('data-unit'));
        positions = moveVehicles(positions);
        document.querySelector('.fullmap-btn').setAttribute('data-unit', JSON.stringify(positions));

        fullMap.eachLayer(layer => fullMap.removeLayer(layer));
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{ attribution:'&copy; OpenStreetMap contributors' }).addTo(fullMap);
        const latlngs=[];
        positions.forEach(p=>{
            L.marker([p.lat,p.lon]).addTo(fullMap).bindPopup("Vitesse: "+p.speed+" km/h");
            latlngs.push([p.lat,p.lon]);
        });
        L.polyline(latlngs,{color:'blue'}).addTo(fullMap);
        fullMap.fitBounds(latlngs);
    }
},15000);

// --- Dark / Light Mode Toggle ---
const themeBtn = document.getElementById('themeToggle');
themeBtn.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    if(currentTheme === 'dark'){
        document.documentElement.removeAttribute('data-theme');
        localStorage.setItem('theme','light');
    } else {
        document.documentElement.setAttribute('data-theme','dark');
        localStorage.setItem('theme','dark');
    }
});
const savedTheme = localStorage.getItem('theme');
if(savedTheme === 'dark'){
    document.documentElement.setAttribute('data-theme','dark');
}
</script>

</body>
</html>
