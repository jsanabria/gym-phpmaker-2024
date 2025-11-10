<?php 
include "connect.php";

// Crear la conexión
$conn = $link;

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$moneda = htmlspecialchars($_REQUEST['moneda']);
$tasa = 1.00;
if ($moneda != 'Bs') {
    // Consulta actualizada para usar Fecha y Hora para obtener la última tasa
    $sql_tasa = "SELECT Tasa FROM Tasa_Cambio WHERE Moneda = ? AND Anulado = 0 ORDER BY Fecha DESC, Hora DESC LIMIT 1";
    if ($stmt_tasa = $conn->prepare($sql_tasa)) {
        $stmt_tasa->bind_param("s", $moneda);
        $stmt_tasa->execute();
        $result_tasa = $stmt_tasa->get_result();
        if ($row_tasa = $result_tasa->fetch_assoc()) {
            $tasa = $row_tasa['Tasa'];
        }
        $stmt_tasa->close();
    }
}
echo json_encode(['tasa' => $tasa]);
$conn->close();
exit();
?>