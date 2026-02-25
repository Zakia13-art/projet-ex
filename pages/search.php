<?php
require '../services/WialonAPI.php';

$api = new WialonAPI();

$results = [];

if(isset($_GET['q'])){
    $results = $api->searchUnit($_GET['q']);
}
?>

<h2>Search Véhicule</h2>

<form>
    <input type="text" name="q" placeholder="Nom véhicule">
    <button type="submit">Search</button>
</form>

<hr>

<?php foreach($results as $unit): ?>
    <p><?php echo $unit['name']; ?> - <?php echo $unit['status']; ?></p>
<?php endforeach; ?>
