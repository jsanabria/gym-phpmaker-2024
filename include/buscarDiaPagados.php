<?php  
include "connect.php";
$codigo = isset($_REQUEST['codigo']) ? (int)$_REQUEST['codigo'] : 0;

$query = "SELECT Periocidad FROM Plan_Pago WHERE Codigo = ?";
$stmt = $link->prepare($query);
$stmt->bind_param("i", $codigo); // "i" indica que el parámetro es un entero
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $result = $result->fetch_assoc(); // Retorna la fila como un arreglo asociativo
} else {
    $result = ["Periocidad" => 0]; // O puedes retornar un mensaje indicando que no se encontró
}
// var_dump($result);
$link->close();
unset($link);
echo json_encode($result);
?>