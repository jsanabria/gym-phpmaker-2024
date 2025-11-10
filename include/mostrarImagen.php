<?php 
include "connect.php";

// Crear la conexión
$conn = $link;

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}


$id = $_GET['id'];
$sql = "SELECT Archivo FROM Documentos WHERE id = ?;"; 
$sw = 0;
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $Archivo = $row['Archivo'];
        $sw = 1;
    } 
    $stmt->close();
}

if($sw == 0) {
    $sql = "SELECT Archivo FROM Documentos WHERE id = 1;"; 
    $sw = 0;
    if ($stmt = $conn->prepare($sql)) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $Archivo = $row['Archivo'];
        } 
        $stmt->close();
    }
}

$conn->close();

header("Content-type: image/jpeg");
echo $Archivo;

exit();
?>