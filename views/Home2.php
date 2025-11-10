<?php

namespace PHPMaker2024\Gym;

// Page object
$Home = &$Page;
?>
<?php
$Page->showMessage();
?>
<h1>GYM</h1>
<h2>Sistema de Control de Gimnasios</h2>
<hr>
<a href="RegistroDiarioRg" type="button" class="btn btn-outline-primary btn-lg">Registro Diario</a>
<hr>

<!-- //////////////////////////////////////////// -->

<?php

// ** Lógica PHP para obtener los datos de los indicadores **

// 1. Clientes con contratos activos
$sqlActivos = "SELECT COUNT(DISTINCT T1.Row_ID)
                 FROM Cliente T1
                 JOIN Contrato_Cliente T2 ON T1.Row_ID = T2.Cliente
                 WHERE T2.Activo = 1";
$activosCount = ExecuteScalar($sqlActivos);

// 2. Clientes con contratos inactivos
$sqlInactivos = "SELECT COUNT(DISTINCT T1.Row_ID)
                 FROM Cliente T1
                 JOIN Contrato_Cliente T2 ON T1.Row_ID = T2.Cliente
                 WHERE T2.Activo = 0";
$inactivosCount = ExecuteScalar($sqlInactivos);

// 3. Clientes con deudas
// Esta consulta agrupa por contrato y verifica si el total pagado (Monto_USD) es menor que el monto del contrato (Monto_Divisa).
// Luego, cuenta los clientes únicos que tienen al menos un contrato con deuda.
$sqlDeudas = "SELECT COUNT(DISTINCT T1.Row_ID)
              FROM Cliente T1
              JOIN Contrato_Cliente T2 ON T1.Row_ID = T2.Cliente
              LEFT JOIN Contrato_Pagos T3 ON T2.Contrato = T3.Contrato
              GROUP BY T2.Contrato, T2.Monto_Divisa
              HAVING SUM(COALESCE(T3.Monto_USD, 0)) < T2.Monto_Divisa";
$deudasRows = ExecuteRows($sqlDeudas);
$deudasCount = count($deudasRows);

// 4. Clientes con deudas
// Esta consulta agrupa por contrato y verifica si el total pagado (Monto_USD) es menor que el monto del contrato (Monto_Divisa).
// Luego, cuenta los clientes únicos que tienen al menos un salida con deuda.
$sqlDeudas2 = "SELECT COUNT(DISTINCT T1.Row_ID)
              FROM Cliente T1
              JOIN Salidas T2 ON T1.Row_ID = T2.Cliente
              LEFT JOIN Salidas_Pagos T3 ON T2.Id = T3.Salida 
              WHERE T2.Tipo_Documento = 'TDCNET' 
              GROUP BY T2.Cliente, T2.Total 
              HAVING SUM(COALESCE(T3.Monto_USD, 0)) < T2.Total";
$deudasRows2 = ExecuteRows($sqlDeudas2);
$deudasCount2 = count($deudasRows2);

// ** Lógica para obtener los detalles de los clientes para los modales **
$activosDetail = ExecuteRows("SELECT DISTINCT T1.Cedula, T1.Nombre, T1.Apellido
                                 FROM Cliente T1
                                 JOIN Contrato_Cliente T2 ON T1.Row_ID = T2.Cliente
                                 WHERE T2.Activo = 1");
$inactivosDetail = ExecuteRows("SELECT DISTINCT T1.Cedula, T1.Nombre, T1.Apellido
                                 FROM Cliente T1
                                 JOIN Contrato_Cliente T2 ON T1.Row_ID = T2.Cliente
                                 WHERE T2.Activo = 0");
$deudasDetail = ExecuteRows("SELECT T1.Cedula, T1.Nombre, T1.Apellido,
                               COALESCE(T2.Monto_Divisa, 0) - COALESCE(SUM(T3.Monto_USD), 0) AS Deuda
                               FROM Cliente T1
                               JOIN Contrato_Cliente T2 ON T1.Row_ID = T2.Cliente
                               LEFT JOIN Contrato_Pagos T3 ON T2.Contrato = T3.Contrato
                               GROUP BY T2.Contrato, T1.Cedula, T1.Nombre, T1.Apellido, T2.Monto_Divisa
                               HAVING SUM(COALESCE(T3.Monto_USD, 0)) < T2.Monto_Divisa");
$deudasDetail2 = ExecuteRows("SELECT T1.Cedula, T1.Nombre, T1.Apellido,
                               COALESCE(T2.Total, 0) - COALESCE(SUM(T3.Monto_USD), 0) AS Deuda
                               FROM Cliente T1
                               JOIN Salidas T2 ON T1.Row_ID = T2.Cliente
                               LEFT JOIN Salidas_Pagos T3 ON T2.Id = T3.Salida 
                               WHERE T2.Tipo_Documento = 'TDCNET' 
                               GROUP BY T2.Cliente, T1.Cedula, T1.Nombre, T1.Apellido, T2.Total
                               HAVING SUM(COALESCE(T3.Monto_USD, 0)) < T2.Total");

?>

    <style>
        .container {
            margin-top: 50px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .btn-kpi {
            width: 100%;
            height: 100%;
            font-size: 2.5rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            border-radius: 12px;
        }
        .card-header {
            font-size: 1.25rem;
            font-weight: 500;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            border-radius: 12px 12px 0 0;
            padding: 1rem;
        }
        .list-group-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>

<div class="container">
    <h2 class="mb-4">Indicadores de Clientes</h2>
    <div class="row row-cols-1 row-cols-md-4 g-4"> 
        
        <div class="col">
            <div class="card text-center h-100">
                <div class="card-header">Clientes Activos</div>
                <div class="card-body">
                    <button type="button" class="btn btn-primary btn-kpi" data-bs-toggle="modal" data-bs-target="#modalActivos">
                        <?php echo $activosCount; ?>
                    </button>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card text-center h-100">
                <div class="card-header">Clientes con Contratos Inactivos</div>
                <div class="card-body">
                    <button type="button" class="btn btn-warning btn-kpi" data-bs-toggle="modal" data-bs-target="#modalInactivos">
                        <?php echo $inactivosCount; ?>
                    </button>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card text-center h-100">
                <div class="card-header">Contratos con Deuda</div>
                <div class="card-body">
                    <button type="button" class="btn btn-danger btn-kpi" data-bs-toggle="modal" data-bs-target="#modalDeudas">
                        <?php echo $deudasCount; ?>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="col">
            <div class="card text-center h-100">
                <div class="card-header">Clientes con Deuda</div>
                <div class="card-body">
                    <button type="button" class="btn btn-danger btn-kpi" data-bs-toggle="modal" data-bs-target="#modalDeudas2">
                        <?php echo $deudasCount2; ?>
                    </button>
                </div>
            </div>
        </div>
        
    </div>
</div>

<!-- Modal 1: Detalles Clientes Activos -->
<div class="modal fade" id="modalActivos" tabindex="-1" aria-labelledby="modalActivosLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalActivosLabel">Detalle de Clientes Activos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="list-group">
            <?php if (!empty($activosDetail)): ?>
                <?php foreach ($activosDetail as $row): ?>
                    <li class="list-group-item">
                        <span><?php echo htmlspecialchars($row['Nombre'] . ' ' . $row['Apellido']); ?></span>
                        <span class="text-muted"><?php echo htmlspecialchars($row['Cedula']); ?></span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No hay clientes activos en este momento.</p>
            <?php endif; ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 2: Detalles Clientes con Contratos Inactivos -->
<div class="modal fade" id="modalInactivos" tabindex="-1" aria-labelledby="modalInactivosLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalInactivosLabel">Detalle de Clientes con Contratos Inactivos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="list-group">
            <?php if (!empty($inactivosDetail)): ?>
                <?php foreach ($inactivosDetail as $row): ?>
                    <li class="list-group-item">
                        <span><?php echo htmlspecialchars($row['Nombre'] . ' ' . $row['Apellido']); ?></span>
                        <span class="text-muted"><?php echo htmlspecialchars($row['Cedula']); ?></span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No hay clientes con contratos inactivos en este momento.</p>
            <?php endif; ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 3: Detalles Contratos con Deuda -->
<div class="modal fade" id="modalDeudas" tabindex="-1" aria-labelledby="modalDeudasLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDeudasLabel">Detalle de Clientes con Deuda</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="list-group">
            <?php if (!empty($deudasDetail)): ?>
                <?php foreach ($deudasDetail as $row): ?>
                    <li class="list-group-item">
                        <span><?php echo htmlspecialchars($row['Nombre'] . ' ' . $row['Apellido']); ?></span>
                        <span class="text-muted">Cédula: <?php echo htmlspecialchars($row['Cedula']); ?></span>
                        <span class="text-danger">Deuda: $<?php echo number_format($row['Deuda'], 2); ?></span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No hay clientes con deuda en este momento.</p>
            <?php endif; ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal 4: Detalles Clientes con Deuda -->
<div class="modal fade" id="modalDeudas2" tabindex="-1" aria-labelledby="modalDeudasLabel2" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDeudasLabel2">Detalle de Clientes con Deuda (TDCNET)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="list-group">
            <?php if (!empty($deudasDetail2)): ?> 
                <?php foreach ($deudasDetail2 as $row): ?>
                    <li class="list-group-item">
                        <span><?php echo htmlspecialchars($row['Nombre'] . ' ' . $row['Apellido']); ?></span>
                        <span class="text-muted">Cédula: <?php echo htmlspecialchars($row['Cedula']); ?></span>
                        <span class="text-danger">Deuda: $<?php echo number_format($row['Deuda'], 2); ?></span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No hay clientes con deuda (TDCNET) en este momento.</p>
            <?php endif; ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<?php
Execute("CALL SP_Desactiva_Contrato()");
?>
<?= GetDebugMessage() ?>
