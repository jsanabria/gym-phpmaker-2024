<?php
include "connect.php";
$Cliente = isset($_REQUEST['Cliente']) ? (int)$_REQUEST['Cliente'] : 0;

$query = "SELECT
                CONCAT(a.Nombre, ' ', a.Apellido) AS Cliente, 
                b.Codigo AS CodPlanEntrenamiento, 
                b.Nombre AS PlanEntrenamiento, a.Objetivo 
            FROM
                Cliente AS a
                LEFT OUTER JOIN Plan_Entrenamiento AS b ON b.Codigo = a.Plan_Inicial 
            WHERE
                a.Row_ID = ?;";
$stmt = $link->prepare($query);
$stmt->bind_param("i", $Cliente); // "i" indica que el parámetro es un entero
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $result = $result->fetch_assoc(); // Retorna la fila como un arreglo asociativo
} else {
    // Si no se encuentra el cliente, se retornan valores vacíos.
    $result = [
        "Cliente" => "",
        "CodPlanEntrenamiento" => "",
        "PlanEntrenamiento" => "",
        "Objetivo" => ""
    ];
}

$link->close();
unset($link);

// ----------------------------------------------------
// Línea para generar el resultado en formato JSON
// ----------------------------------------------------
header('Content-Type: application/json'); // Es buena práctica establecer el encabezado
echo json_encode($result);
?>