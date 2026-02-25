<?php
require '../services/WialonAPI.php';
$api = new WialonAPI();

$units = $api->getUnits();
?>

<h2>Rapports</h2>

<?php foreach($units as $unit): ?>
    <?php $report = $api->createFakeReport($unit['id']); ?>
    <p>
        <?php echo $unit['name']; ?> :
        Distance <?php echo $report['distance']; ?> |
        Fuel <?php echo $report['fuel']; ?>
    </p>
<?php endforeach; ?>
