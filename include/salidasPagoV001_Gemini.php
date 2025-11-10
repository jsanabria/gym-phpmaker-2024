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
        $sql_ultima_tasa = "SELECT Tasa FROM Tasa_Cambio WHERE Moneda = ? AND Anulado = 0 ORDER BY Fecha DESC, Hora DESC LIMIT 1";
        if ($stmt_ultima = $conn->prepare($sql_ultima_tasa)) {
            $stmt_ultima->bind_param("s", $moneda);
            $stmt_ultima->execute();
            $stmt_ultima->bind_result($ultima_tasa);
            $stmt_ultima->fetch();
            $stmt_ultima->close();
        }
    } else {
        $ultima_tasa = 1;
    }
    header('Content-Type: application/json');
    echo json_encode(['tasas' => $tasas, 'ultima_tasa' => $ultima_tasa]);
    exit;
}

// ----------------------------------------------------------------------------------
// Lógica para procesar la eliminación de un pago
// ----------------------------------------------------------------------------------
if (isset($_GET['delete_id'])) {
    $paymentId = intval($_GET['delete_id']);

    $conn->begin_transaction();

    try {
        $sql_get_payment = "SELECT Salida, Monto_USD, Abono_Link_ID FROM Salidas_Pagos WHERE Id = ?";
        if ($stmt = $conn->prepare($sql_get_payment)) {
            $stmt->bind_param("i", $paymentId);
            $stmt->execute();
            $result = $stmt->get_result();
            $payment = $result->fetch_assoc();
            $stmt->close();
        }

        if ($payment) {
            // No permitir la eliminación si el pago está asociado a un abono
            if ($payment['Abono_Link_ID'] > 0) {
                $conn->rollback();
                echo "<script>alert('No se puede eliminar un pago que ha generado un abono. Primero debe revertir el abono manualmente.'); window.location.href='salidasPago.php?id=" . $payment['Salida'] . "';</script>";
                exit;
            }

            $salidaId = $payment['Salida'];
            $monto_usd_eliminado = $payment['Monto_USD'];

            $sql_delete = "DELETE FROM Salidas_Pagos WHERE Id = ?";
            if ($stmt = $conn->prepare($sql_delete)) {
                $stmt->bind_param("i", $paymentId);
                $stmt->execute();
                $stmt->close();
            }

            $sql_update_salida = "UPDATE Salidas SET Monto_USD_Pagado = Monto_USD_Pagado - ? WHERE Id = ?";
            if ($stmt = $conn->prepare($sql_update_salida)) {
                $stmt->bind_param("di", $monto_usd_eliminado, $salidaId);
                $stmt->execute();
                $stmt->close();
            }
        }

        $conn->commit();
        header("Location: salidasPago.php?id=" . $salidaId . "&success=delete");
        exit;
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        echo "Error: " . $exception->getMessage();
    }
}

// ----------------------------------------------------------------------------------
// Lógica para procesar el formulario de pago
// ----------------------------------------------------------------------------------
if (isset($_POST['submit'])) {
    $salidaId = intval($_POST['salida_id']);
    $metodo_pago = intval($_POST['metodo_pago']);
    $referencia = htmlspecialchars($_POST['referencia']);
    $monto_moneda = floatval(str_replace(',', '', $_POST['monto_moneda']));
    $moneda = htmlspecialchars($_POST['moneda']);
    $tasa_moneda = floatval(str_replace(',', '', $_POST['tasa_moneda']));
    $tasa_usd = floatval(str_replace(',', '', $_POST['tasa_usd']));
    $banco = htmlspecialchars($_POST['banco']);

    $conn->begin_transaction();

    try {
        $monto_bs = $monto_moneda * $tasa_moneda;
        $monto_usd_pagado = $monto_bs / $tasa_usd;

        $sql_salida_info = "SELECT Total, Tasa_Divisa, Monto_USD_Pagado, Cliente FROM Salidas WHERE Id = ?";
        $salida_info = null;
        if ($stmt = $conn->prepare($sql_salida_info)) {
            $stmt->bind_param("i", $salidaId);
            $stmt->execute();
            $result = $stmt->get_result();
            $salida_info = $result->fetch_assoc();
            $stmt->close();
        }

        $total_usd = $salida_info['Total'] * $salida_info['Tasa_Divisa'];
        $monto_pagado_actual = $salida_info['Monto_USD_Pagado'];
        $faltante_usd = $total_usd - $monto_pagado_actual;

        $abono_link_id = NULL;
        $monto_a_pagar_en_salida = $monto_usd_pagado;
        $mensaje = "";

        // Si hay un sobrepago, crear un abono en la tabla 'Abonos'
        if ($monto_usd_pagado > $faltante_usd) {
            $monto_abono = $monto_usd_pagado - $faltante_usd;
            $monto_a_pagar_en_salida = $faltante_usd;

            // Datos para el abono
            $abono_moneda = 'USD';
            $abono_tasa_moneda = $tasa_usd; // La tasa de USD en relación a Bs
            $abono_monto_moneda = $monto_abono;
            $abono_monto_bs = $monto_abono * $tasa_usd;
            $abono_saldo = $monto_abono; // No podemos calcular el saldo total del cliente aquí
            $abono_nota = "Abono generado por sobrepago en Salida #" . $salidaId;
            $abono_referencia = "Abono-Salida-{$salidaId}";
            $abono_username = "Sistema";
            $abono_metodo_pago = "Excedente de Pago de Salida";

            $sql_insert_abono = "INSERT INTO Abonos (Cliente, Fecha, Metodo_Pago, Referencia, Reverso, Monto_Moneda, Moneda, Tasa_Moneda, Monto_bs, Tasa_usd, Monto_usd, Saldo, Nota, Username) VALUES (?, NOW(), ?, ?, 'N', ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            if ($stmt = $conn->prepare($sql_insert_abono)) {
                $stmt->bind_param("isssdsddsds", 
                    $salida_info['Cliente'], 
                    $abono_metodo_pago,
                    $abono_referencia,
                    $abono_monto_moneda, 
                    $abono_moneda, 
                    $abono_tasa_moneda, 
                    $abono_monto_bs, 
                    $tasa_usd, 
                    $monto_abono, 
                    $abono_saldo,
                    $abono_nota,
                    $abono_username
                );
                $stmt->execute();
                $abono_link_id = $stmt->insert_id;
                $stmt->close();
            }
            $mensaje = "El pago ha sido registrado. Se generó un abono de $" . number_format($monto_abono, 2) . " al cliente.";
        } else {
            $mensaje = "El pago ha sido registrado correctamente.";
        }

        // Insertar el pago en Salidas_Pagos
        $sql_insert_pago = "INSERT INTO Salidas_Pagos (Salida, Metodo_Pago, Referencia, Monto_Moneda, Moneda, Tasa_Moneda, Monto_Bs, Tasa_USD, Monto_USD, Banco, Abono_Link_ID) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql_insert_pago)) {
            $stmt->bind_param("iisdsdddsi", $salidaId, $metodo_pago, $referencia, $monto_moneda, $moneda, $tasa_moneda, $monto_bs, $tasa_usd, $monto_usd_pagado, $banco, $abono_link_id);
            $stmt->execute();
            $stmt->close();
        }

        // Actualizar el Monto_USD_Pagado en la tabla Salidas
        $sql_update_salida = "UPDATE Salidas SET Monto_USD_Pagado = Monto_USD_Pagado + ? WHERE Id = ?";
        if ($stmt = $conn->prepare($sql_update_salida)) {
            $stmt->bind_param("di", $monto_a_pagar_en_salida, $salidaId);
            $stmt->execute();
            $stmt->close();
        }
        
        $conn->commit();
        header("Location: salidasPago.php?id=" . $salidaId . "&success=add&msg=" . urlencode($mensaje));
        exit;
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        echo "Error: " . $exception->getMessage();
    }
}

// ----------------------------------------------------------------------------------
// Lógica principal de la página
// ----------------------------------------------------------------------------------
if (isset($_GET['id'])) {
    $salidaId = intval($_GET['id']);
    $tasa_usd_actual = 0;

    $sql_tasa_usd = "SELECT Tasa FROM Tasa_Cambio WHERE Moneda = 'USD' AND Anulado = 0 ORDER BY Fecha DESC, Hora DESC LIMIT 1";
    $result_tasa_usd = $conn->query($sql_tasa_usd);
    if ($result_tasa_usd->num_rows > 0) {
        $row = $result_tasa_usd->fetch_assoc();
        $tasa_usd_actual = $row['Tasa'];
    }

    $sql_salida = "SELECT *, (Monto_Total * Tasa_Divisa) AS Total_USD FROM Salidas WHERE Id = ?";
    $salida = null;
    if ($stmt = $conn->prepare($sql_salida)) {
        $stmt->bind_param("i", $salidaId);
        $stmt->execute();
        $result = $stmt->get_result();
        $salida = $result->fetch_assoc();
        $stmt->close();
    }

    $sql_pagos = "SELECT sp.*, mp.Metodo_Pago as Nombre_Metodo FROM Salidas_Pagos sp JOIN Metodo_Pago mp ON sp.Metodo_Pago = mp.Id WHERE sp.Salida = ? ORDER BY sp.Id DESC";
    $pagos = [];
    $monto_pagado_usd = 0;
    if ($stmt = $conn->prepare($sql_pagos)) {
        $stmt->bind_param("i", $salidaId);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $pagos[] = $row;
            $monto_pagado_usd += $row['Monto_USD'];
        }
        $stmt->close();
    }

    $total_usd = $salida['Total_USD'];
    $faltante_usd = $total_usd - $monto_pagado_usd;
    $faltante_bs = $faltante_usd * $tasa_usd_actual;

} else {
    echo "No se ha especificado un ID de salida.";
    exit;
}

$sql_metodos = "SELECT * FROM Metodo_Pago ORDER BY Metodo_Pago ASC";
$metodos_pago = $conn->query($sql_metodos)->fetch_all(MYSQLI_ASSOC);
$sql_bancos = "SELECT * FROM Bancos ORDER BY Nombre ASC";
$bancos = $conn->query($sql_bancos)->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Pagos de Salida</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 900px;
            margin-top: 50px;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        .card-header {
            background-color: #007bff;
            color: white;
            border-radius: 1rem 1rem 0 0;
            padding: 1rem 1.5rem;
        }
        .form-label {
            font-weight: bold;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .total-info {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .bg-danger-light {
            background-color: #f8d7da;
        }
        .bg-success-light {
            background-color: #d4edda;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Registro de Pagos de Salida</h4>
                <a href="javascript:history.back()" class="btn btn-light"><i class="fas fa-arrow-left me-2"></i>Volver</a>
            </div>
            <div class="card-body">
                <?php if (isset($_GET['success']) && $_GET['success'] == 'add' && isset($_GET['msg'])) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($_GET['msg']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Salida #<?php echo htmlspecialchars($salida['Id']); ?></h5>
                        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($salida['Cliente']); ?></p>
                        <p><strong>Fecha:</strong> <?php echo htmlspecialchars($salida['Fecha']); ?></p>
                        <p><strong>Documento:</strong> <?php echo htmlspecialchars($salida['Nro_Documento']); ?></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <p class="total-info text-primary">Total: <?php echo number_format($salida['Total'], 2) . " " . htmlspecialchars($salida['Moneda']); ?></p>
                        <p class="total-info text-success">Total USD: $<?php echo number_format($salida['Total_USD'], 2); ?></p>
                        <hr>
                        <p class="total-info" id="faltante-usd-display">
                            Faltante USD: <span id="faltante-usd"><?php echo number_format($faltante_usd, 2); ?></span>
                        </p>
                        <p class="total-info text-danger" id="faltante-bs-display">
                            Faltante Bs: <span id="faltante-bs"><?php echo number_format($faltante_bs, 2); ?></span>
                        </p>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Añadir Nuevo Pago</h5>
                    </div>
                    <div class="card-body">
                        <form id="paymentForm" method="POST" action="salidasPago.php?id=<?php echo htmlspecialchars($salidaId); ?>">
                            <input type="hidden" name="salida_id" value="<?php echo htmlspecialchars($salidaId); ?>">
                            <input type="hidden" id="tasa_usd" name="tasa_usd" value="<?php echo number_format($tasa_usd_actual, 2); ?>">
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="moneda" class="form-label">Moneda</label>
                                    <select class="form-select" id="moneda" name="moneda" required>
                                        <option value="Bs" selected>Bs</option>
                                        <option value="USD">USD</option>
                                        <option value="EUR">EUR</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="metodo_pago" class="form-label">Método de Pago</label>
                                    <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                                        <option value="">Seleccione...</option>
                                        <?php foreach ($metodos_pago as $metodo) : ?>
                                            <option value="<?php echo $metodo['Id']; ?>"><?php echo htmlspecialchars($metodo['Metodo_Pago']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="monto_moneda" class="form-label">Monto</label>
                                    <input type="text" class="form-control" id="monto_moneda" name="monto_moneda" placeholder="0.00" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="tasa_moneda" class="form-label">Tasa</label>
                                    <select class="form-select" id="tasa_moneda" name="tasa_moneda" required disabled>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="referencia" class="form-label">Referencia</label>
                                    <input type="text" class="form-control" id="referencia" name="referencia" placeholder="Referencia del pago">
                                </div>
                                <div class="col-md-6">
                                    <label for="banco" class="form-label">Banco</label>
                                    <select class="form-select" id="banco" name="banco">
                                        <option value="">Seleccione...</option>
                                        <?php foreach ($bancos as $banco) : ?>
                                            <option value="<?php echo $banco['Codigo']; ?>"><?php echo htmlspecialchars($banco['Nombre']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" name="submit" class="btn btn-success">Guardar Pago</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Historial de Pagos</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($pagos) > 0) : ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Método</th>
                                            <th>Monto Moneda</th>
                                            <th>Monto Bs</th>
                                            <th>Monto USD</th>
                                            <th>Referencia</th>
                                            <th>Abono</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pagos as $pago) : ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y', strtotime($pago['Fecha'])); ?></td>
                                                <td><?php echo htmlspecialchars($pago['Nombre_Metodo']); ?></td>
                                                <td><?php echo number_format($pago['Monto_Moneda'], 2) . " " . htmlspecialchars($pago['Moneda']); ?></td>
                                                <td>Bs. <?php echo number_format($pago['Monto_Bs'], 2); ?></td>
                                                <td>$<?php echo number_format($pago['Monto_USD'], 2); ?></td>
                                                <td><?php echo htmlspecialchars($pago['Referencia']); ?></td>
                                                <td>
                                                    <?php if ($pago['Abono_Link_ID'] > 0) : ?>
                                                        <i class="fas fa-check-circle text-success me-1"></i> Sí (#<?php echo $pago['Abono_Link_ID']; ?>)
                                                    <?php else : ?>
                                                        <i class="fas fa-times-circle text-danger me-1"></i> No
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-danger btn-sm delete-btn" data-id="<?php echo $pago['Id']; ?>">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else : ?>
                            <div class="alert alert-info text-center">No hay pagos registrados para esta salida.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación de eliminación -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Estás seguro de que deseas eliminar este pago?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a id="deleteConfirmBtn" href="#" class="btn btn-danger">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            function updateFaltanteBs(tasa) {
                var tasaUsd = parseFloat(tasa);
                var montoRestanteUsdText = $('#faltante-usd').text();
                var montoRestanteUsd = parseFloat(montoRestanteUsdText.replace(/,/g, ''));
                
                if (!isNaN(tasaUsd) && !isNaN(montoRestanteUsd)) {
                    var faltanteBs;
                    if (montoRestanteUsdText.includes('-')) {
                         faltanteBs = Math.abs(montoRestanteUsd) * tasaUsd;
                    } else {
                        faltanteBs = montoRestanteUsd * tasaUsd;
                    }

                    $('#faltante-bs').text(Math.abs(faltanteBs).toFixed(2));
                }
            }
            
            // Cargar las tasas al cambiar la moneda
            $('#moneda').on('change', function() {
                var moneda = $(this).val();
                var $tasaSelect = $('#tasa_moneda');
                
                if (moneda === 'Bs') {
                    $tasaSelect.html('<option value="1" selected>1.00</option>').prop('disabled', true);
                } else {
                    $tasaSelect.prop('disabled', false);
                    $.ajax({
                        url: 'salidasPago.php?action=get_tasas_cambio&moneda=' + moneda,
                        method: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            $tasaSelect.empty();
                            if (response.tasas.length > 0) {
                                $.each(response.tasas, function(i, item) {
                                    var optionText = `${item.Tasa} (${item.Fecha} ${item.Hora})`;
                                    $tasaSelect.append($('<option>', {
                                        value: item.Tasa,
                                        text: optionText,
                                        selected: parseFloat(item.Tasa) === parseFloat(response.ultima_tasa)
                                    }));
                                });
                            } else {
                                $tasaSelect.append('<option value="">No hay tasas disponibles</option>');
                            }
                        },
                        error: function() {
                            alert("Error al cargar las tasas de cambio.");
                        }
                    });
                }
            }).trigger('change');

            // Actualizar faltante Bs cuando cambia la tasa de USD o la moneda de pago
            $('#tasa_usd').on('change', function() {
                updateFaltanteBs($(this).val());
            });

            $('.delete-btn').on('click', function() {
                var paymentId = $(this).data('id');
                var currentTasa = $('#tasa_usd').val();
                var salidaId = "<?php echo htmlspecialchars($salidaId); ?>";
                var deleteUrl = `salidasPago.php?delete_id=${paymentId}&tasa_usd=${currentTasa}&id=${salidaId}`;
                $('#deleteConfirmBtn').attr('href', deleteUrl);
                var confirmModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                confirmModal.show();
            });
        });
    </script>
</body>
</html>
