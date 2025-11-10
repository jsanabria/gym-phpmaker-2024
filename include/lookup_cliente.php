<?php
include "connect.php";

// Crear la conexión
$conn = $link;

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener el término de búsqueda del parámetro 'q'
$searchTerm = $_GET['q'] ?? '';

// Preparar la consulta SQL. 
// Usamos LIKE para buscar en los campos Nombre, Apellido y Cédula.
// Usamos CONCAT_WS para que la búsqueda sea más flexible.
$sql = "SELECT Row_ID, Cedula, Nombre, Apellido FROM Cliente WHERE Activo = 1 AND (Nombre LIKE ? OR Apellido LIKE ? OR Cedula LIKE ?)";
$searchTerm = "%" . $searchTerm . "%";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
	$items = [];
	while ($row = $result->fetch_assoc()) {
	    $items[] = [
	        'id' => $row['Row_ID'],
	        'text' => $row['Cedula'] . ' - ' . $row['Nombre'] . ' ' . $row['Apellido']
	    ];
	}
    $stmt->close();
}

// Formato de la respuesta para Select2
header('Content-Type: application/json');
echo json_encode([
    'items' => $items,
    'total_count' => count($items) // Puedes mejorar esto para contar el total de registros en la tabla si hay paginación
]);
?>