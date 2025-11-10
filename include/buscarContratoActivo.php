<?php  
include "connect.php";
$Cliente = isset($_REQUEST['Cliente']) ? (int)$_REQUEST['Cliente'] : 0;

$query = "SELECT 
				CONCAT(a.Nombre, ' ', a.Apellido) AS Cliente, 
				b.Nombre AS PlanEntrenamiento 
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
    $result = ["Cliente" => "", "PlanEntrenamiento" => ""]; // O puedes retornar un mensaje indicando que no se encontró
}
$stmt->close();
// var_dump($result);

$query = "SELECT 
				a.Contrato, DATE_FORMAT(a.Fecha_Vencimiento, '%d/%m/%Y') AS Fecha_Vencimiento, 
				b.Nombre AS PlanContrato, 
				b.Tasa_Divisa, b.Precio_Divisa, b.Precio_Actual 
			FROM 
				Contrato_Cliente AS a 
				LEFT JOIN Plan_Pago AS b ON b.Codigo = a.Plan_Pago 
			WHERE 
				a.Cliente = ? AND a.Activo = 1;";
$stmt = $link->prepare($query);
$stmt->bind_param("i", $Cliente); // "i" indica que el parámetro es un entero
$stmt->execute();
$result2 = $stmt->get_result();
if ($result2->num_rows > 0) {
    $result2 = $result2->fetch_assoc(); // Retorna la fila como un arreglo asociativo
    $xClass = "alert alert-success";
    $xResult = "<p class='text-success'># Contrato: (" . $result2["Contrato"] . ") Vence: " . $result2["Fecha_Vencimiento"] . " Plan: " . $result2["PlanContrato"] . "</p>";
    $xResult2 = "";
    $activo = 1;
} else {
    $result2 = ["Contrato" => 0, "Fecha_Vencimiento" => "", "PlanContrato" => "", "Tasa_Divisa" => 0.00, "Precio_Divisa" => 0.00, "Precio_Actual" => 0.00]; // O puedes retornar un mensaje indicando que no se encontró
    $xClass = "alert alert-danger";
    $xResult = "<p class='text-danger'>No tiene contrato activo</p>";
    // $xResult2 = "<a href='ContratoClienteAdd?Cliente=$Cliente' class='btn btn-primary'>Crear un Contrato</a>";
    $xResult2 = "<a href='ContratoClienteAdd' class='btn btn-primary'>Crear un Contrato</a>";
    $activo = 0;
}
$stmt->close();
// var_dump($result2);

$link->close();
unset($link);
// echo json_encode($result);
?>

<div class="card">
  <h5 class="card-header">Cliente: <?= $result["Cliente"] ?></h5>
  <div class="card-body">
    <h5 class="card-title">Plan de Entrenamiento: <?= $result["PlanEntrenamiento"] ?></h5>
    <p class="card-text"><?= $xResult ?></p>
	<?= $xResult2 ?>
	<!-- <input type="text" id="activo" value="<?= $activo ?>"> -->
  </div>
</div>
