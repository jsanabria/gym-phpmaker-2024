<?php

namespace PHPMaker2024\Gym;

// Page object
$MostrarImagen = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
$id = $_GET['id'];
$sql = "SELECT Archivo FROM Documentos WHERE id = 3;"; 
if($row = ExecuteRow($sql)) $imageData = $row["Archivo"];

header("Content-type: image/jpeg"); // O image/png, según el formato de tus imágenes
echo $imageData;
?>
<?= GetDebugMessage() ?>
