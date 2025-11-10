<?php

namespace PHPMaker2024\Gym;

// Page object
$GetCostoPrecio = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
$id = intval($_REQUEST["id"]);

$sql = "SELECT Costo, Precio, Alicuota FROM Articulo WHERE Id = $id;";
if($row = ExecuteRow($sql)) {
    $costo = $row["Costo"];
    $precio = $row["Precio"];
    $alicuota = $row["Alicuota"];
    
    // Devuelve el precio en formato JSON
    echo json_encode([
        'costo' => $costo,
        'precio' => $precio,
        'alicuota' => $alicuota
    ]);
} 
else {
    // Devuelve el precio en formato JSON
    echo json_encode([
        'costo' => 0,
        'precio' => 0,
        'alicuota' => 0
    ]);
}
?>
<?= GetDebugMessage() ?>
