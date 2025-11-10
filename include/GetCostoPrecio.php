<?php
// Incluye el archivo de conexión a la base de datos
include "connect.php";

$id = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;

if ($id > 0) {
    // 1. Prepara la primera sentencia SQL
    $sql = "SELECT Costo, Precio, Alicuota, De_Inventario FROM Articulo WHERE Id = ?";
    $stmt = $link->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($costo, $precio, $alicuota, $inventario);
    $stmt->fetch();
    $stmt->close();

    // 2. Prepara la segunda sentencia SQL
    $sql2 = "SELECT 
                IFNULL(SUM(a.Cantidad_Movimiento), 0) AS entradas 
            FROM 
                Entradas_Salidas AS a 
                JOIN Entradas AS b ON b.Tipo_Documento = a.Tipo_Documento AND b.Id = a.Id_Documento 
            WHERE a.Articulo = ? AND a.Tipo_Documento IN ('TDCNRP', 'TDCAEN') AND b.Estatus <> 'ANULADO';";
    $stmt2 = $link->prepare($sql2);
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->bind_result($entradas);
    $stmt2->fetch();
    $stmt2->close();
    
    // 3. Prepara la tercera sentencia SQL
    $sql3 = "SELECT 
                IFNULL(SUM(a.Cantidad_Movimiento), 0) AS salidas 
            FROM 
                Entradas_Salidas AS a 
                JOIN Salidas AS b ON b.Tipo_Documento = a.Tipo_Documento AND b.Id = a.Id_Documento 
            WHERE a.Articulo = ? AND a.Tipo_Documento IN ('TDCNET', 'TDCASA') AND b.Estatus <> 'ANULADO';";
    $stmt3 = $link->prepare($sql3);
    $stmt3->bind_param("i", $id);
    $stmt3->execute();
    $stmt3->bind_result($salidas);
    $stmt3->fetch();
    $stmt3->close();

    // 4. Calcula la existencia total
    $existencia = $entradas + $salidas;

    // 5. Devuelve los valores en formato JSON
    echo json_encode([
        'costo' => $costo,
        'precio' => $precio,
        'alicuota' => $alicuota,
        'inventario' => $inventario,
        'existencia' => $existencia
    ]);
} 
else {
    // Si no se proporciona un ID válido, devuelve valores por defecto
    echo json_encode([
        'costo' => 0,
        'precio' => 0,
        'alicuota' => 0,
        'inventario' => 0,
        'existencia' => 0
    ]);
}

// Cierra la conexión
$link->close();
?>