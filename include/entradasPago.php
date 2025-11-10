<?php
include "connect.php";

// Crear la conexión
$conn = $link;

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// ----------------------------------------------------------------------------------
// Lógica para obtener tasas de cambio (Respuesta para la llamada AJAX)
// Este bloque se coloca al principio para evitar cualquier salida de texto no deseada.
// ----------------------------------------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] == 'get_tasas_cambio') {
    $moneda = htmlspecialchars($_GET['moneda']);
    $tasas = [];
    $ultima_tasa = 0;

    if ($moneda != 'Bs') {
        $sql_tasas = "SELECT Tasa, Fecha, Hora FROM Tasa_Cambio WHERE Moneda = ? AND Anulado = 0 ORDER BY Fecha DESC, Hora DESC LIMIT 30";
        if ($stmt_tasas = $conn->prepare($sql_tasas)) {
            $stmt_tasas->bind_param("s", $moneda);
            $stmt_tasas->execute();
            $result_tasas = $stmt_tasas->get_result();
            while ($row = $result_tasas->fetch_assoc()) {
                $tasas[] = $row;
            }
            $stmt_tasas->close();
        }
        // Obtener la última tasa para seleccionarla por defecto
        if (!empty($tasas)) {
            $ultima_tasa = $tasas[0]['Tasa'];
        }
    } else {
        $ultima_tasa = 1.00;
    }

    // Configurar el encabezado para asegurar que la respuesta es JSON
    header('Content-Type: application/json');
    echo json_encode(['tasas' => array_reverse($tasas), 'ultima_tasa' => $ultima_tasa]);
    $conn->close();
    exit(); // Detiene la ejecución del resto del script
}

// ----------------------------------------------------------------------------------
// Lógica principal para la visualización de la página (el resto del script)
// ----------------------------------------------------------------------------------
$entrada = isset($_REQUEST["entrada"]) ? (int)$_REQUEST["entrada"] : 1;
$entrada_id = $entrada;


// *** Consulto laEntrada para obtener los detalles *** //
$sql_entrada = "SELECT 
                b.Nombre AS Proveedor, 
                a.Total AS Precio_Actual, (a.Total*a.Tasa_Divisa) AS Precio_Divisa, a.Tasa_Divisa 
            FROM 
                Entradas AS a 
                JOIN Proveedor AS b ON b.Row_ID = a.Proveedor
            WHERE 
                a.Id = ?;";
$moneda = "$";
$tasa_dia_bcv = 0;
$monto_entrada_usd = 1000.00;
$monto_entrada_bs = 1000.00;
$nombreProveedor = "";
if ($stmt_entrada = $conn->prepare($sql_entrada)) {
    $stmt_entrada->bind_param("i", $entrada_id);
    $stmt_entrada->execute();
    $result_entrada = $stmt_entrada->get_result();
    if ($row_entrada = $result_entrada->fetch_assoc()) {
        $tasa_dia_bcv = $row_entrada['Tasa_Divisa'];
        $monto_entrada_usd = $row_entrada['Precio_Actual'];
        $monto_entrada_bs = $row_entrada['Precio_Divisa'];
        $nombreProveedor = $row_entrada['Proveedor'];
    }
    $stmt_entrada->close();
}

// --- Lógica para obtener las últimas 30 tasas de USD para el nuevo select ---
$usd_rates = [];
$latest_usd_rate = $tasa_dia_bcv;
$sql_usd_rates = "SELECT Tasa, Fecha, Hora FROM Tasa_Cambio WHERE Moneda = '$' AND Anulado = 0 ORDER BY Fecha DESC, Hora DESC LIMIT 30";
if ($result_usd = $conn->query($sql_usd_rates)) {
    while ($row = $result_usd->fetch_assoc()) {
        $usd_rates[] = $row;
    }
    if (!empty($usd_rates)) {
        $latest_usd_rate = $usd_rates[0]['Tasa'];
    }
}
$usd_rates = array_reverse($usd_rates);

if (isset($_GET['tasa_usd']) && is_numeric($_GET['tasa_usd'])) {
    $latest_usd_rate = (float)$_GET['tasa_usd'];
}

// --- Consultar pagos existentes para la entrada ---
$sql_pagos = "SELECT 
                a.Id, a.Entrada, b.Nombre AS Metodo_Pago, 
                a.Referencia, a.Monto_Moneda, a.Moneda, a.Tasa_Moneda, 
                a.Monto_Bs, a.Tasa_USD, a.Monto_USD, c.Nombre AS Banco
            FROM 
                Entradas_Pagos AS a 
                LEFT OUTER JOIN Metodo_Pago AS b ON b.Codigo = a.Metodo_Pago 
                LEFT OUTER JOIN Bancos AS c ON c.Codigo = a.Banco
            WHERE 
                a.Entrada = ? ORDER BY Id DESC;";
$pagos = [];
if ($stmt_pagos = $conn->prepare($sql_pagos)) {
    $stmt_pagos->bind_param("i", $entrada_id);
    $stmt_pagos->execute();
    $result = $stmt_pagos->get_result();
    while ($row = $result->fetch_assoc()) {
        $pagos[] = $row;
    }
    $stmt_pagos->close();
}

// Calcular el total pagado hasta ahora
$monto_pagado_usd = 0;
foreach ($pagos as $pago) {
    $monto_pagado_usd += $pago['Monto_USD'];
}

// Calcular el saldo restante
$monto_restante_usd = $monto_entrada_usd - $monto_pagado_usd;
$vuelto_usd = 0; // Vuelto no aplica para Entradas
if ($monto_restante_usd < 0) {
    $monto_restante_usd = 0;
}

// --- Lógica para procesar el formulario de registro de pago ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_payment') {
    // Recoger y sanear los datos del formulario
    $entrada = filter_var($_POST['entrada'], FILTER_SANITIZE_NUMBER_INT);
    $metodo_pago = filter_var($_POST['metodo_pago'], FILTER_SANITIZE_NUMBER_INT);
    $referencia = htmlspecialchars($_POST['referencia'] ?? '');
    $monto_moneda = filter_var($_POST['monto_moneda'] ?? null, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $moneda = htmlspecialchars($_POST['moneda'] ?? '$');

    if ($moneda === 'Bs') {
        $tasa_moneda = 1.00;
    } else {
        $tasa_moneda = filter_var($_POST['tasa_moneda'] ?? null, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    $tasa_usd_post = filter_var($_POST['tasa_usd'] ?? null, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $banco = htmlspecialchars($_POST['banco'] ?? '');

    if (empty($monto_moneda) || empty($tasa_usd_post) || empty($metodo_pago) || !is_numeric($tasa_moneda)) {
        $error_message = "Por favor, completa todos los campos obligatorios y asegúrate de que los valores numéricos son correctos.";
    } else {
        $monto_bs = (float)$monto_moneda * (float)$tasa_moneda;
        $monto_usd = (float)$monto_bs / (float)$tasa_usd_post;

        // Preparar la sentencia para insertar el pago del contrato
        $sql_insert = "INSERT INTO Entradas_Pagos (Fecha, Hora, Entrada, Metodo_Pago, Referencia, Monto_Moneda, Moneda, Tasa_Moneda, Monto_Bs, Tasa_USD, Monto_USD, Banco) VALUES (NOW(), NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql_insert)) {
            $stmt->bind_param("iisdsdddds", $entrada, $metodo_pago, $referencia, $monto_moneda, $moneda, $tasa_moneda, $monto_bs, $tasa_usd_post, $monto_usd, $banco);

            if ($stmt->execute()) {
                $success_message = "Pago registrado exitosamente.";
                $redirectUrl = "EntradasPagoRg?entrada=$entrada_id&tasa_usd=" . urlencode($tasa_usd_post);
                header("Location: " . $redirectUrl);
                exit();
            } else {
                $error_message = "Error al registrar el pago: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_message = "Error en la preparación de la consulta: " . $conn->error;
        }
    }
}

// --- Lógica para eliminar un pago ---
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete_id'])) {
    $delete_id = filter_var($_GET['delete_id'], FILTER_SANITIZE_NUMBER_INT);
    $entrada_id = 0;
    $sql = "SELECT Entrada FROM Entradas_Pagos WHERE Id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $entrada_id = $row['Entrada'];
        }
        $stmt->close();
    }

    $sql_delete = "DELETE FROM Entradas_Pagos WHERE Id = ?";
    if ($stmt_delete = $conn->prepare($sql_delete)) {
        $stmt_delete->bind_param("i", $delete_id);
        if ($stmt_delete->execute()) {
            $success_message = "Pago eliminado exitosamente.";
            $sql = "UPDATE Entradas SET Pagado = 0 WHERE Id = ?;";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("i", $entrada_id);
                $stmt->execute();
                $stmt->close();
            }
        } else {
            $error_message = "Error al eliminar el pago: " . $stmt_delete->error;
        }
        $stmt_delete->close();
    }

    $redirectUrl = "EntradasPagoRg?entrada=$entrada_id";
    if (isset($_GET['tasa_usd'])) {
        $redirectUrl .= "&tasa_usd=" . urlencode($_GET['tasa_usd']);
    }
    header("Location: " . $redirectUrl);
    exit();
}

// Verifico si el monto pagado es mayor o igual al monto de la entrada
$sw_boton = 1;
if($monto_pagado_usd >= $monto_entrada_usd) {
    $sql = "UPDATE Entradas SET Pagado = 1 WHERE Id = ?;";
    if ($stmt_pagos = $conn->prepare($sql)) {
        $stmt_pagos->bind_param("i", $entrada_id);
        $stmt_pagos->execute();
        $stmt_pagos->close();
        $sw_boton = 0;
    }
} else {
    $sql = "UPDATE Entradas SET Pagado = 0 WHERE Id = ?;";
    if ($stmt_pagos = $conn->prepare($sql)) {
        $stmt_pagos->bind_param("i", $entrada_id);
        $stmt_pagos->execute();
        $stmt_pagos->close();
    }
}

// Calcular el total pagado en Bs. para mostrarlo en la tabla
$monto_pagado_bs = $monto_pagado_usd * $latest_usd_rate;


// --- Consultar métodos de pago, monedas y bancos para los dropdowns ---
$sql_metodos = "SELECT Codigo, Nombre FROM Metodo_Pago WHERE Anulado = 0";
$metodos_pago = $conn->query($sql_metodos);

$sql_monedas = "SELECT Abrevia, Nombre FROM Moneda WHERE Anulado = 0";
$monedas = $conn->query($sql_monedas);

$sql_bancos = "SELECT Codigo, Nombre FROM Bancos";
$bancos = $conn->query($sql_bancos);

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Pagos de Entrada</title>
    <link href="/bootstrap5.3/assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/bootstrap5.3/assets/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 900px;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #0d6efd;
            color: white;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }
        /* Ajuste de estilo para Select2 dentro de Bootstrap */
        .select2-container--default .select2-selection--single {
            border-color: #dee2e6;
            height: calc(2.25rem + 2px); /* Bootstrap form-control height */
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 2.25rem; /* Bootstrap form-control line-height */
        }
    </style>
</head>
<body>

    <div class="container my-5">
        <div class="card">
            <div class="card-header text-center text-white bg-success">
                <h4>Registro de Pagos | Proveedor: <?= $nombreProveedor ?></h4>
                <h5 class="mb-0">Entrada Nro. <?php echo htmlspecialchars($entrada_id); ?></h5>
            </div>
            <div class="card-body">
                <div class="alert alert-success text-center" role="alert">
                  <div class="row align-items-start">
                    <div class="col" data-entrada-usd="<?= htmlspecialchars($monto_entrada_usd) ?>">
                      <strong>Monto Entrada:</strong> <?php echo number_format($monto_entrada_usd, 2); ?> USD
                    </div>
                    <div class="col" data-pagado-usd="<?= htmlspecialchars($monto_pagado_usd) ?>">
                      <strong>Pagado:</strong> <?php echo number_format($monto_pagado_usd, 2); ?> USD
                    </div>
                    <div class="col" data-restante-usd="<?= htmlspecialchars($monto_restante_usd > 0 ? $monto_restante_usd : 0) ?>">
                        <strong>Faltante:</strong> <span id="faltante-usd"><?php echo number_format($monto_restante_usd, 2); ?></span> USD / <span id="faltante-bs"><?php echo number_format($monto_restante_usd*$latest_usd_rate, 2); ?></span> Bs.
                    </div>
                  </div>
                </div>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <form action="EntradasPagoRg" method="post">
                    <input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>">
                    <input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>">
                    <input type="hidden" name="entrada" value="<?= $entrada_id ?>">
                    <input type="hidden" name="action" value="add_payment">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="metodo_pago" class="form-label">Método de Pago</label>
                            <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                                <option value="" disabled selected>Seleccione...</option>
                                <?php if ($metodos_pago && $metodos_pago->num_rows > 0): ?>
                                    <?php while($row = $metodos_pago->fetch_assoc()) { ?>
                                        <option value="<?php echo htmlspecialchars($row['Codigo']); ?>"><?php echo htmlspecialchars($row['Nombre']); ?></option>
                                    <?php } ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="referencia" class="form-label">Nro. Referencia (Opcional)</label>
                            <input type="text" class="form-control" id="referencia" name="referencia">
                        </div>
                        <div class="col-md-4">
                            <label for="monto_moneda" class="form-label">Monto a Pagar</label>
                            <input type="number" step="0.01" class="form-control" id="monto_moneda" name="monto_moneda" required>
                        </div>
                        <div class="col-md-4">
                            <label for="moneda" class="form-label">Moneda</label>
                            <select class="form-select" id="moneda" name="moneda" required>
                                <option value="" disabled selected>Seleccione...</option>
                                <?php if ($monedas && $monedas->num_rows > 0): ?>
                                    <?php while($row = $monedas->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($row['Abrevia']); ?>"><?php echo htmlspecialchars($row['Nombre']); ?></option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="tasa_moneda" class="form-label">Tasa de Cambio (Moneda)</label>
                            <select class="form-select" id="tasa_moneda" name="tasa_moneda" required>
                                <option value="" disabled selected>Seleccione...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="tasa_usd" class="form-label">Tasa de Cambio del Día (Bs -> USD)</label>
                            <select class="form-select" id="tasa_usd" name="tasa_usd" required>
                                <?php if (!empty($usd_rates)): ?>
                                    <?php foreach ($usd_rates as $rate): ?>
                                        <?php
                                            $is_selected = (number_format($rate['Tasa'], 2) == number_format($latest_usd_rate, 2));
                                        ?>
                                        <option value="<?php echo htmlspecialchars($rate['Tasa']); ?>" <?= $is_selected ? 'selected' : '' ?>>
                                            <?php echo htmlspecialchars($rate['Tasa'] . " (" . $rate['Fecha'] . " " . $rate['Hora'] . ")"); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="<?= htmlspecialchars($latest_usd_rate) ?>"><?= htmlspecialchars($latest_usd_rate) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="banco" class="form-label">Banco (Opcional)</label>
                            <select class="form-select" id="banco" name="banco">
                                <option value="" disabled selected>Seleccione un banco...</option>
                                <?php if ($bancos && $bancos->num_rows > 0): ?>
                                    <?php while($row = $bancos->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($row['Codigo']); ?>"><?php echo htmlspecialchars($row['Nombre']); ?></option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-4 w-100" <?= ($sw_boton == 0 ? 'disabled' : '') ?>>Registrar Pago</button>
                </form>

                <div class="table-responsive mt-4">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Método</th>
                                <th>Referencia</th>
                                <th>Monto Pagado</th>
                                <th>Monto USD</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pagos)): ?>
                                <?php foreach ($pagos as $pago): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($pago['Id']); ?></td>
                                        <td><?php echo htmlspecialchars($pago['Metodo_Pago']); ?></td>
                                        <td><?php echo htmlspecialchars($pago['Referencia']); ?></td>
                                        <td><?php echo number_format($pago['Monto_Moneda'], 2) . " " . htmlspecialchars($pago['Moneda']); ?></td>
                                        <td>$<?php echo number_format($pago['Monto_USD'], 2); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="<?php echo htmlspecialchars($pago['Id']); ?>">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No hay pagos registrados para esta entrada.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- <a href="EntradasSalidasList?showmaster=Entradas&fk_Tipo_Documento=TDCNRP&fk_Id=<?= $entrada_id ?>" class="btn btn-primary">Ir al Documento</a> -->
                <a href="EntradasPagosList?showmaster=Entradas&fk_Id=<?= $entrada_id ?>" class="btn btn-primary">Ir al Documento</a>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Est&aacute;s seguro de que deseas eliminar este pago?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a href="#" id="deleteConfirmBtn" class="btn btn-danger">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="/bootstrap5.3/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/bootstrap5.3/assets/js/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function(){
            $('#banco').select2({
                placeholder: "Busque un banco...",
                allowClear: true
            });
            $('#tasa_usd').select2({
                placeholder: "Seleccione una tasa...",
                allowClear: true
            });

            $('#moneda').on('change', function() {
                var selectedMoneda = $(this).val();
                var tasaMonedaSelect = $('#tasa_moneda');

                tasaMonedaSelect.empty().append('<option value="" disabled selected>Cargando...</option>');
                tasaMonedaSelect.prop('disabled', true);

                if (selectedMoneda === 'Bs') {
                    tasaMonedaSelect.empty().append('<option value="1.00" selected>1.00</option>');
                    tasaMonedaSelect.prop('disabled', true);
                    updateFaltanteBs($('#tasa_usd').val());
                } else {
                    $.ajax({
                        url: 'include/registroPago.php',
                        type: 'GET',
                        data: {
                            action: 'get_tasas_cambio',
                            moneda: selectedMoneda
                        },
                        dataType: 'json',
                        success: function(response) {
                            tasaMonedaSelect.empty();
                            if (response.tasas && response.tasas.length > 0) {
                                $.each(response.tasas, function(index, item) {
                                    var optionText = `${item.Tasa} (${item.Fecha} ${item.Hora})`;
                                    var optionValue = item.Tasa;
                                    var isSelected = (item.Tasa == response.ultima_tasa);
                                    var option = $('<option>').val(optionValue).text(optionText).prop('selected', isSelected);
                                    tasaMonedaSelect.append(option);
                                });
                                tasaMonedaSelect.prop('disabled', false);
                                if (selectedMoneda === '$') {
                                    $('#tasa_moneda').val($('#tasa_usd').val()).trigger('change');
                                }
                            } else {
                                tasaMonedaSelect.append('<option value="1.00" selected>No se encontraron tasas. 1.00 por defecto</option>');
                                tasaMonedaSelect.prop('disabled', false);
                            }
                        },
                        error: function() {
                            tasaMonedaSelect.empty().append('<option value="1.00" selected>Error al obtener la tasa. 1.00 por defecto</option>');
                            tasaMonedaSelect.prop('disabled', false);
                        }
                    });
                }
            });

            $('#tasa_moneda').on('change', function() {
                var selectedMoneda = $('#moneda').val();
                if (selectedMoneda === '$') {
                    $('#tasa_usd').val($(this).val()).trigger('change');
                }
            });

            $('#tasa_usd').on('change', function() {
                var selectedMoneda = $('#moneda').val();
                if (selectedMoneda === '$') {
                    $('#tasa_moneda').val($(this).val());
                }

                updateFaltanteBs($(this).val());
                var montoEntradaUsd = parseFloat($('.col[data-entrada-usd]').data('entrada-usd'));
                var nuevaTasaUsd = parseFloat($(this).val());
                if (!isNaN(montoEntradaUsd) && !isNaN(nuevaTasaUsd)) {
                }
            });

            function updateFaltanteBs(tasa) {
                var tasaUsd = parseFloat(tasa);
                var montoRestanteUsdText = $('#faltante-usd').text();
                var montoRestanteUsd = parseFloat(montoRestanteUsdText.replace(/,/g, ''));

                if (!isNaN(tasaUsd) && !isNaN(montoRestanteUsd)) {
                    var faltanteBs = montoRestanteUsd * tasaUsd;
                    $('#faltante-bs').text(Math.abs(faltanteBs).toFixed(2));
                }
            }

            $('.delete-btn').on('click', function() {
                var paymentId = $(this).data('id');
                var currentTasa = $('#tasa_usd').val();
                var deleteUrl = `<?php echo "EntradasPagoRg"; ?>?delete_id=${paymentId}&tasa_usd=${currentTasa}`;
                $('#deleteConfirmBtn').attr('href', deleteUrl);
                var confirmModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                confirmModal.show();
            });
        });
    </script>
</body>
</html>