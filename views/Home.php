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


<?php
$sqlMontosPorMoneda = "SELECT DATE(a.Fecha_Registro) Fecha, SUM(Monto*Signo) Monto, Moneda
                        FROM Movimiento_Caja a WHERE DATE(a.Fecha_Registro) >= SF_Primer_Dia_Semana(CURDATE()) And
                          DATE(a.Fecha_Registro) <= CURDATE() and a.Anulado = 0
                        GROUP BY DATE(a.Fecha_Registro), Moneda";
$movimientoPorMoneda = ExecuteRows($sqlMontosPorMoneda);

$sqlMontosBsYUSD = "SELECT DATE(a.Fecha_Registro) Fecha, SUM(Monto_Bs*Signo) Monto_Bs, SUM(Monto_USD*Signo) Monto_USD
                    FROM Movimiento_Caja a WHERE DATE(a.Fecha_Registro) >= SF_Primer_Dia_Semana(CURDATE()) And
                      DATE(a.Fecha_Registro) <= CURDATE() and a.Anulado = 0
                    GROUP BY DATE(a.Fecha_Registro) ";
$totalesSemana = ExecuteRow($sqlMontosBsYUSD);

$fechaInicio = ExecuteScalar("SELECT DATE_FORMAT(SF_Primer_Dia_Semana(CURDATE()), '%d/%m/%Y') AS fecha;");
$fechaFin = ExecuteScalar("SELECT DATE_FORMAT(CURDATE(), '%d/%m/%Y') AS fecha;");
?>

<div class="container mt-5">
    <h2 class="mb-4 text-primary text-center">📊 Indicadores de Caja Semanal (<?php echo $fechaInicio . ' - ' . $fechaFin; ?>)</h2>
    
    <div class="row g-4 align-items-center">
        
        <div class="col-md-4 col-sm-12 order-md-1 order-3">
            <div class="card card-caja h-100 shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Neto Semanal por Moneda 💵</h5>
                </div>
                <div class="card-body d-flex align-items-start flex-column">
                    <ul class="list-group list-group-flush w-100">
                        <?php if (!empty($movimientoPorMoneda)): ?>
                            <?php foreach ($movimientoPorMoneda as $row): ?>
                                <?php 
                                    $monto = $row['Monto'];
                                    $moneda = htmlspecialchars($row['Moneda']);
                                    $clase_monto = $monto >= 0 ? 'text-success' : 'text-danger';
                                    $simbolo = '';
                                    if ($moneda === 'USD') $simbolo = '$';
                                    if ($moneda === 'EUR') $simbolo = '€';
                                    if ($moneda === 'Bs') $simbolo = ''; // Si se formatea dentro del number_format
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center p-2" style="font-size: 1rem;">
                                    <span class="text-muted"><?php echo $moneda; ?>:</span>
                                    <strong class="<?php echo $clase_monto; ?>">
                                        <?php 
                                            // Formateo del monto con el símbolo correspondiente
                                            $monto_formateado = number_format($monto, 2, ',', '.');
                                            echo $simbolo . ($moneda === 'Bs' ? $monto_formateado . ' Bs' : $monto_formateado);
                                        ?>
                                    </strong>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-center text-muted p-2" style="font-size: 0.9rem;">No hay movimientos registrados esta semana por moneda.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-12 text-center order-md-2 order-1">
            <img 
                src="files/Gym_Logo.jpg" 
                alt="Logo de la Compañía" 
                class="img-fluid rounded shadow-lg" 
                style="max-height: 250px; width: auto; max-width: 100%;"
            >
        </div>

        <div class="col-md-4 col-sm-12 order-md-3 order-2">
            <div class="card card-caja h-100 shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Total Ingresos/Egresos (Neto) 💵</h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <?php if (isset($totalesSemana) && (isset($totalesSemana['Monto_Bs']) || isset($totalesSemana['Monto_USD']))): ?>
                        
                        <div class="currency-indicator border-bottom pb-2 mb-2" style="font-size: 1.1rem;">
                            <h6 class="text-muted mb-0">Monto Neto en Bs:</h6>
                            <strong class="text-dark fs-4">
                                <?php echo number_format($totalesSemana['Monto_Bs'] ?? 0, 2, ',', '.') . ' Bs'; ?>
                            </strong>
                        </div>
                        
                        <div class="currency-indicator" style="font-size: 1.1rem;">
                            <h6 class="text-muted mb-0">Monto Neto en USD:</h6>
                            <strong class="text-dark fs-4">
                                <?php echo '$' . number_format($totalesSemana['Monto_USD'] ?? 0, 2, ',', '.'); ?>
                            </strong>
                        </div>
                        
                    <?php else: ?>
                        <p class="card-text text-muted text-center" style="font-size: 0.9rem;">No hay movimientos netos en Bs/USD registrados esta semana.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ////// -->
<?php 
// ** NUEVOS INDICADORES DE MOVIMIENTO DE CAJA (HOY) **

// 1) Por Moneda
$sqlMoneda = "SELECT Moneda, SUM(Monto*Signo) AS Monto 
              FROM Movimiento_Caja a
              WHERE DATE(a.Fecha_Registro) = CURDATE() AND a.Anulado = 0
              GROUP BY Moneda";
$movimientoPorMoneda = ExecuteRows($sqlMoneda);

// 2) Representa en Bs y USD
$sqlTotalesDia = "SELECT SUM(Monto_Bs*Signo) AS Monto_Bs, SUM(Monto_USD*Signo) AS Monto_USD
                  FROM Movimiento_Caja a
                  WHERE DATE(a.Fecha_Registro) = CURDATE() AND a.Anulado = 0
                  GROUP BY DATE(a.Fecha_Registro)";
$totalesDia = ExecuteRow($sqlTotalesDia);
?>
<div class="container mt-5">
    <h2 class="mb-4 text-primary">Indicadores de Caja Diaria (Hoy) 💰</h2>
    <div class="row g-4 justify-content-center"> 

        <div class="col-md-3 col-sm-6">
            <div class="card card-caja h-100 shadow">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h6 class="card-title text-primary">Total Ingresos/Egresos</h6>
                        <?php if ($totalesDia): ?>
                        <div class="currency-indicator" style="font-size: 0.9rem;">
                            <span>Monto en Bs:</span>
                            <strong class="text-dark"><?php echo number_format($totalesDia['Monto_Bs'], 2, ',', '.') . ' Bs'; ?></strong>
                        </div>
                        <div class="currency-indicator" style="font-size: 0.9rem;">
                            <span>Monto en USD:</span>
                            <strong class="text-dark"><?php echo '$' . number_format($totalesDia['Monto_USD'], 2, ',', '.'); ?></strong>
                        </div>
                        <?php else: ?>
                            <p class="card-text text-muted" style="font-size: 0.8rem;">No hay movimientos en Bs/USD.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card card-caja h-100 shadow">
                <div class="card-body d-flex align-items-start flex-column">
                    <div class="d-flex align-items-center mb-2">
                        <div class="icon-box" style="margin-right: 10px;"><i class="bi bi-wallet2"></i></div>
                        <h6 class="card-title text-primary">Neto por Moneda</h6>
                    </div>
                    <ul class="list-group list-group-flush w-100">
                        <?php if (!empty($movimientoPorMoneda)): ?>
                            <?php foreach ($movimientoPorMoneda as $row): ?>
                                <?php 
                                    $monto = $row['Monto'];
                                    $moneda = htmlspecialchars($row['Moneda']);
                                    $clase_monto = $monto >= 0 ? 'text-success' : 'text-danger';
                                    $simbolo = '';
                                    if ($moneda === 'USD') $simbolo = '$';
                                    if ($moneda === 'EUR') $simbolo = '€';
                                ?>
                                <li class="list-group-item currency-indicator p-1" style="font-size: 0.9rem;">
                                    <span class="text-muted"><?php echo $moneda; ?>:</span>
                                    <strong class="<?php echo $clase_monto; ?>">
                                        <?php echo $simbolo . number_format($monto, 2, ',', '.'); ?>
                                    </strong>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-center text-muted p-1" style="font-size: 0.8rem;">No hay movimientos registrados hoy por moneda.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
        
    </div>
</div>
<!-- ////// -->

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

// 2. Clientes con contratos vencidos y por vencer
$sqlInactivos = "SELECT COUNT(Nombre) FROM vista_alerta_vencimiento WHERE 1;";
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
$inactivosDetail = ExecuteRows("SELECT 
                                    a.Row_ID, DATE_FORMAT(a.Fecha_Vencimiento, '%d/%m/%Y') AS Fecha_Vencimiento, 
                                    a.Vence_en, a.Nombre, a.Tipo  
                                FROM vista_alerta_vencimiento AS a WHERE 1;");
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
                <div class="card-header">Clientes con Contratos Vencidos y por Vencer</div>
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
        <h5 class="modal-title" id="modalInactivosLabel">Detalle de Clientes con Contratos Vencidos y por Vencer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="list-group">
            <?php if (!empty($inactivosDetail)): ?>
                <?php foreach ($inactivosDetail as $row): ?>
                    <li class="list-group-item">
                        <span><?php echo '<a href="ContratoClienteList?xCliente=' . $row['Row_ID'] . '" target="_blank">' . htmlspecialchars($row['Nombre']) . " - " . ($row['Tipo']==1?"Por Vencer":"Vencido") . '</a>'; ?></span>
                        <span class="text-muted"><?php echo htmlspecialchars($row['Fecha_Vencimiento']) . " Vence en: " . htmlspecialchars($row['Vence_en']) . " d&iacute;as"; ?></span>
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
