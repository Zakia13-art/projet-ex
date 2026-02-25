<?php

class WialonAPI {

    private $units;

    public function __construct() {

        // Fake database
        $this->units = [
            1 => ["id" => 1, "name" => "Camion 1", "status" => "Online"],
            2 => ["id" => 2, "name" => "Voiture 2", "status" => "Offline"],
            3 => ["id" => 3, "name" => "Camion 3", "status" => "Moving"],
            4 => ["id" => 4, "name" => "Mini Bus 4", "status" => "Online"],
            5 => ["id" => 5, "name" => "Truck 5", "status" => "Moving"]
        ];
    }

    public function getUnits() {
        return array_values($this->units);
    }

    public function getUnitById($id) {
        return $this->units[$id] ?? null;
    }

    public function getPositionsByUnit($id) {
        return [
            ["lat" => 33.57, "lon" => -7.62, "speed" => 60],
            ["lat" => 33.60, "lon" => -7.65, "speed" => 80],
            ["lat" => 33.62, "lon" => -7.70, "speed" => 45]
        ];
    }

    public function createFakeReport($id) {
        return [
            "unit_id" => $id,
            "distance" => rand(50, 500) . " km",
            "fuel" => rand(10, 70) . " L",
            "engine_hours" => rand(1, 15) . " h"
        ];
    }

    public function getStatistics() {
        $stats = ["total"=>count($this->units), "online"=>0, "offline"=>0, "moving"=>0];
        foreach ($this->units as $unit) {
            if ($unit['status'] == "Online") $stats["online"]++;
            if ($unit['status'] == "Offline") $stats["offline"]++;
            if ($unit['status'] == "Moving") $stats["moving"]++;
        }
        return $stats;
    }

    public function searchUnit($keyword) {
        $result = [];
        foreach ($this->units as $unit) {
            if (stripos($unit['name'], $keyword) !== false) $result[] = $unit;
        }
        return $result;
    }

    public function getNotifications() {
        return [
            "Camion 1 dépasse 90 km/h",
            "Voiture 2 batterie faible",
            "Camion 3 entrée zone interdite",
            "Mini Bus 4 arrêt prolongé",
            "Truck 5 maintenance requise"
        ];
    }

}
