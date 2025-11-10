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
$ctto = isset($_REQUEST["ctto"]) ? (int)$_REQUEST["ctto"] : 1;
$contrato_id = $ctto;
$username = isset($_REQUEST["username"]) ? $_REQUEST["username"] : 'admin'; // Definir la variable de usuario por defecto


// *** Consulto el Contrato para obtener el id del cliente *** //
$cliente_id = 0;
$sql_cliente = "SELECT Cliente FROM Salidas WHERE Id = ?";
if ($stmt_cliente = $conn->prepare($sql_cliente)) {
    $stmt_cliente->bind_param("i", $contrato_id);
    $stmt_cliente->execute();
    $result_cliente = $stmt_cliente->get_result();
    if ($row_cliente = $result_cliente->fetch_assoc()) {
        $cliente_id = $row_cliente['Cliente'];
    }
    $stmt_cliente->close();
}

// *** Consulto laSalida para obtener los detalles *** //
$sql_ctto = "SELECT 
                CONCAT(IFNULL(b.Nombre, ''), ' ', IFNULL(b.Apellido, '')) AS Cliente, 
                a.Total AS Precio_Actual, (a.Total*a.Tasa_Divisa) AS Precio_Divisa, a.Tasa_Divisa 
            FROM 
                Salidas AS a 
                JOIN Cliente AS b ON b.Row_ID = a.Cliente 
            WHERE 
                a.Id = ?;";
$moneda = "$";
$tasa_dia_bcv = 0;
$monto_contrato_usd = 1000.00;
$monto_contrato_bs = 1000.00;
$nombreCliente = "";
if ($stmt_ctto = $conn->prepare($sql_ctto)) {
    $stmt_ctto->bind_param("i", $contrato_id);
    $stmt_ctto->execute();
    $result_ctto = $stmt_ctto->get_result();
    if ($row_ctto = $result_ctto->fetch_assoc()) {
        $tasa_dia_bcv = $row_ctto['Tasa_Divisa'];
        $monto_contrato_usd = $row_ctto['Precio_Actual'];
        $monto_contrato_bs = $row_ctto['Precio_Divisa'];
        $nombreCliente = $row_ctto['Cliente'];
    }
    $stmt_ctto->close();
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

// --- Consultar pagos existentes para el contrato ---
$sql_pagos = "SELECT 
                a.Id, a.Salida AS Contrato, b.Nombre AS Metodo_Pago, 
                a.Referencia, a.Monto_Moneda, a.Moneda, a.Tasa_Moneda, 
                a.Monto_Bs, a.Tasa_USD, a.Monto_USD, c.Nombre AS Banco
            FROM 
                Salidas_Pagos AS a 
                LEFT OUTER JOIN Metodo_Pago AS b ON b.Codigo = a.Metodo_Pago 
                LEFT OUTER JOIN Bancos AS c ON c.Codigo = a.Banco
            WHERE 
                a.Salida = ? ORDER BY Id DESC;";
$pagos = [];
if ($stmt_pagos = $conn->prepare($sql_pagos)) {
    $stmt_pagos->bind_param("i", $contrato_id);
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

// Calcular el saldo restante o el vuelto
$monto_restante_usd = $monto_contrato_usd - $monto_pagado_usd;
$vuelto_usd = 0;
if ($monto_restante_usd < 0) {
    $vuelto_usd = abs($monto_restante_usd);
    $monto_restante_usd = 0;
}

// --- Lógica para procesar el formulario de registro de abono ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_abono') {
    // Recoger los datos necesarios para el abono
    $vuelto_usd_post = filter_var($_POST['vuelto_usd'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $tasa_usd_post = filter_var($_POST['tasa_usd'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $referencia = htmlspecialchars($_POST['referencia'] ?? '');
    
    // Buscar el método de pago para abono (código 1 en el campo `abono`)
    $metodo_pago_abono = '';
    $sql_metodo_abono = "SELECT Codigo FROM Metodo_Pago WHERE Abono = 1 LIMIT 1";
    if ($result = $conn->query($sql_metodo_abono)) {
        if ($row = $result->fetch_assoc()) {
            $metodo_pago_abono = $row['Codigo'];
        }
    }

    if ($vuelto_usd_post > 0 && !empty($metodo_pago_abono)) {
        // Calcular el monto en Bs.
        $monto_bs_abono = (float)$vuelto_usd_post * (float)$tasa_usd_post;

        // Calcular el saldo actual del cliente para abonos
        $saldo_actual_abono = 0;
        $sql_saldo = "SELECT SUM(Monto_usd) AS SaldoTotal FROM Abonos WHERE Cliente = ?";
        if ($stmt_saldo = $conn->prepare($sql_saldo)) {
            $stmt_saldo->bind_param("i", $cliente_id);
            $stmt_saldo->execute();
            $result_saldo = $stmt_saldo->get_result();
            if ($row_saldo = $result_saldo->fetch_assoc()) {
                $saldo_actual_abono = $row_saldo['SaldoTotal'];
            }
            $stmt_saldo->close();
        }
        $nuevo_saldo = $saldo_actual_abono + (float)$vuelto_usd_post;

        // Preparar la sentencia para insertar el abono
        // Se cambian los valores a USD para los campos Monto_Moneda y Moneda, y la Tasa_Moneda es la Tasa_usd
        $sql_insert_abono = "INSERT INTO Abonos (Cliente, Fecha, Metodo_Pago, Referencia, Monto_Moneda, Moneda, Tasa_Moneda, Monto_bs, Tasa_usd, Monto_usd, Saldo, Username, Nota) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        if ($stmt_abono = $conn->prepare($sql_insert_abono)) {
            $fecha_actual = date('Y-m-d');
            $moneda_abono = '$';
            $tasa_moneda_abono = $tasa_usd_post;
            $monto_moneda_abono = $vuelto_usd_post;
            $nota = "Abono por diferencia en pago de documento $referencia";

            $stmt_abono->bind_param("issdsdddddsds", $cliente_id, $fecha_actual, $metodo_pago_abono, $referencia, $monto_moneda_abono, $moneda_abono, $tasa_moneda_abono, $monto_bs_abono, $tasa_usd_post, $vuelto_usd_post, $nuevo_saldo, $username, $nota);
            
            if ($stmt_abono->execute()) {
                /** --- Obtengo el Id del registro de abono agregado --- **/
                $idAbono = 0;
                $sql = "SELECT LAST_INSERT_ID();";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $stmt->bind_result($idAbono);
                $stmt->fetch();
                $stmt->close();
                /*********/

                /** --- Asigno $idAbono a los registro de pago del contrato actual --- **/
                $idCtto = intval($referencia);
                $sql = "UPDATE Salidas_Pagos SET Abono_Link_ID = ? WHERE Salida = ?;";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ii", $idAbono, $idCtto);
                $stmt->execute();
                $stmt->close();
                /*********/
                $success_message = "Abono registrado exitosamente.";
                // Redirigir para limpiar el estado del formulario
                $redirectUrl = "SalidasPagoRg?ctto=$contrato_id&tasa_usd=" . urlencode($tasa_usd_post);
                header("Location: " . $redirectUrl);
                exit();
            } else {
                $error_message = "Error al registrar el abono: " . $stmt_abono->error;
            }
            $stmt_abono->close();
        } else {
            $error_message = "Error en la preparación de la consulta de abono: " . $conn->error;
        }
    } else {
        $error_message = "No hay vuelto para registrar como abono o el método de abono no está configurado.";
    }
}

// --- Lógica para procesar el formulario de registro de pago ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_payment') {
    // Recoger y sanear los datos del formulario
    $contrato = filter_var($_POST['contrato'], FILTER_SANITIZE_NUMBER_INT);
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

    // Recoger los datos del cliente para el abono
    $cliente_id = filter_var($_POST['cliente_id'], FILTER_SANITIZE_NUMBER_INT);

    // Obtener el código del método de pago 'Abono'
    $metodo_pago_abono = '';
    $sql_metodo_abono = "SELECT Codigo FROM Metodo_Pago WHERE Abono = 1 LIMIT 1";
    if ($result = $conn->query($sql_metodo_abono)) {
        if ($row = $result->fetch_assoc()) {
            $metodo_pago_abono = $row['Codigo'];
        }
    }

    // Validar que no se pueda registrar un segundo pago de abono para el mismo contrato
    if ($metodo_pago == $metodo_pago_abono) {
        $abono_existente = 0;
        $sql_abono_existente = "SELECT COUNT(*) FROM Salidas_Pagos WHERE Salida = ? AND Metodo_Pago = ?";
        if ($stmt_abono_existente = $conn->prepare($sql_abono_existente)) {
            $stmt_abono_existente->bind_param("ii", $contrato, $metodo_pago_abono);
            $stmt_abono_existente->execute();
            $stmt_abono_existente->bind_result($abono_existente);
            $stmt_abono_existente->fetch();
            $stmt_abono_existente->close();
        }
        
        if ($abono_existente > 0) {
            $error_message = "No se puede registrar otro pago de tipo Abono para este contrato. Ya existe uno registrado.";
            goto end_of_script;
        }
    }
    
    if (empty($monto_moneda) || empty($tasa_usd_post) || empty($metodo_pago) || !is_numeric($tasa_moneda)) {
        $error_message = "Por favor, completa todos los campos obligatorios y asegúrate de que los valores numéricos son correctos.";
    } else {
        $monto_bs = (float)$monto_moneda * (float)$tasa_moneda;
        $monto_usd = (float)$monto_bs / (float)$tasa_usd_post;

        $idAbono = 0; // Variable para almacenar el ID del abono si se crea uno

        // Verificar si el método de pago es 'Abono' para registrar un abono negativo
        if ($metodo_pago == $metodo_pago_abono && $monto_usd > 0) {
            // Calcular el saldo actual del cliente para abonos
            $saldo_actual_abono = 0;
            $sql_saldo = "SELECT Saldo FROM Abonos WHERE Cliente = ? ORDER BY Id DESC LIMIT 1";
            if ($stmt_saldo = $conn->prepare($sql_saldo)) {
                $stmt_saldo->bind_param("i", $cliente_id);
                $stmt_saldo->execute();
                $result_saldo = $stmt_saldo->get_result();
                if ($row_saldo = $result_saldo->fetch_assoc()) {
                    $saldo_actual_abono = $row_saldo['Saldo'];
                }
                $stmt_saldo->close();
            }
            
            // El monto del abono es negativo porque es un débito
            $monto_abono = -1 * abs($monto_usd);
            $nuevo_saldo = $saldo_actual_abono + $monto_abono;

            $sql_insert_abono = "INSERT INTO Abonos (Cliente, Fecha, Metodo_Pago, Referencia, Monto_Moneda, Moneda, Tasa_Moneda, Monto_bs, Tasa_usd, Monto_usd, Saldo, Username, Nota) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            if ($stmt_abono = $conn->prepare($sql_insert_abono)) {
                $fecha_actual = date('Y-m-d');
                $moneda_abono = '$';
                $tasa_moneda_abono = $tasa_usd_post;
                $monto_moneda_abono = $monto_moneda;
                $nota = "Debito por pago de contrato";

                $stmt_abono->bind_param("issdsdddddsds", $cliente_id, $fecha_actual, $metodo_pago, $referencia, $monto_moneda_abono, $moneda_abono, $tasa_moneda_abono, $monto_bs, $tasa_usd_post, $monto_abono, $nuevo_saldo, $username, $nota);
                
                if (!$stmt_abono->execute()) {
                    // Manejar error si el abono no se registra
                    $error_message = "Error al registrar el debito de abono: " . $stmt_abono->error;
                } else {
                    $idAbono = $conn->insert_id;
                }
                $stmt_abono->close();
            } else {
                $error_message = "Error en la preparacion de la consulta de abono: " . $conn->error;
            }
        }

        // Preparar la sentencia para insertar el pago del contrato
        $sql_insert = "INSERT INTO Salidas_Pagos (Salida, Metodo_Pago, Referencia, Monto_Moneda, Moneda, Tasa_Moneda, Monto_Bs, Tasa_USD, Monto_USD, Banco, Abono_Link_ID) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql_insert)) {
            $stmt->bind_param("iisdsddddsi", $contrato, $metodo_pago, $referencia, $monto_moneda, $moneda, $tasa_moneda, $monto_bs, $tasa_usd_post, $monto_usd, $banco, $idAbono);
            
            if ($stmt->execute()) {
                $success_message = "Pago registrado exitosamente.";
                $redirectUrl = "SalidasPagoRg?ctto=$contrato_id&tasa_usd=" . urlencode($tasa_usd_post);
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
end_of_script:

// --- Lógica para eliminar un pago ---
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete_id'])) {
    $delete_id = filter_var($_GET['delete_id'], FILTER_SANITIZE_NUMBER_INT);


    $contrato_id = 0;
    $Abono_Link_ID = 0;
    $sql = "SELECT Contrato, Abono_Link_ID FROM Contrato_Pagos WHERE Id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $contrato_id = $row['Contrato'];
            $Abono_Link_ID = (int)$row['Abono_Link_ID'];
        }
        $stmt->close();
    }

    // Evaluo si hay abonos relacionados
    if($Abono_Link_ID > 0) { 
        // *** Consulto el Contrato para obtener el id del cliente *** //
        $cliente_id = 0;
        $sql_cliente = "SELECT Cliente FROM Salida WHERE Id = ?";
        if ($stmt_cliente = $conn->prepare($sql_cliente)) {
            $stmt_cliente->bind_param("i", $contrato_id);
            $stmt_cliente->execute();
            $result_cliente = $stmt_cliente->get_result();
            if ($row_cliente = $result_cliente->fetch_assoc()) {
                $cliente_id = $row_cliente['Cliente'];
            }
            $stmt_cliente->close();
        }

        // Registro el reverso que aplica 
        $sql = "INSERT INTO Abonos
                    (Id, Cliente, Fecha, Metodo_Pago, 
                    Referencia, Reverso, Monto_Moneda, 
                    Moneda, Tasa_Moneda, Monto_bs, Tasa_usd, 
                    Monto_usd, Saldo, Nota, Username) 
                SELECT 
                    NULL AS Id, Cliente, Fecha, Metodo_Pago, 
                    Referencia, 'S' AS Reverso, Monto_Moneda, 
                    Moneda, Tasa_Moneda, Monto_bs, Tasa_usd, 
                    (-1)*Monto_usd, Saldo, Nota, '$username' AS Username 
                FROM 
                    Abonos 
                WHERE Id = ?;";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $Abono_Link_ID);
        $stmt->execute();
        $stmt->close();

        // Obtengo el último id agregado 
        $idAbono = 0;
        $sql = "SELECT LAST_INSERT_ID();";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $stmt->bind_result($idAbono);
        $stmt->fetch();
        $stmt->close();

        // Calcular el saldo actual del cliente para abonos
        $saldo_actual_abono = 0;
        $sql_saldo = "SELECT SUM(Monto_usd) AS SaldoTotal FROM Abonos WHERE Cliente = ?";
        if ($stmt_saldo = $conn->prepare($sql_saldo)) {
            $stmt_saldo->bind_param("i", $cliente_id);
            $stmt_saldo->execute();
            $result_saldo = $stmt_saldo->get_result();
            if ($row_saldo = $result_saldo->fetch_assoc()) {
                $saldo_actual_abono = $row_saldo['SaldoTotal'];
            }
            $stmt_saldo->close();
        }

        // Actualizo el Saldo del cliente en el registro $idAbono
        $sql = "UPDATE Abonos SET Saldo = ? WHERE Id = ?;";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("di", $saldo_actual_abono, $idAbono);
        $stmt->execute();
        $stmt->close();


        // Elimino los pagos 
        $sql = "DELETE FROM Contrato_Pagos WHERE Contrato = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("i", $contrato_id);
            if ($stmt->execute()) {
                $success_message = "Abono Revertido y Pago(s) eliminado(s) exitosamente.";
                $sql = "UPDATE Salidas SET Pagado = 0 WHERE Id = ?;";
                if ($stmt2 = $conn->prepare($sql)) {
                    $stmt2->bind_param("i", $contrato_id);
                    $stmt2->execute();
                    $stmt2->close();
                }
            } else {
                $error_message = "Error al eliminar el pago: " . $stmt->error;
            }
            $stmt->close();
        }        
    } 
    else {
        $sql_delete = "DELETE FROM Contrato_Pagos WHERE Id = ?";
        if ($stmt_delete = $conn->prepare($sql_delete)) {
            $stmt_delete->bind_param("i", $delete_id);
            if ($stmt_delete->execute()) {
                $success_message = "Pago eliminado exitosamente.";
                $sql = "UPDATE Salidas SET Pagado = 0 WHERE Id = ?;";
                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("i", $contrato_id);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $error_message = "Error al eliminar el pago: " . $stmt_delete->error;
            }
            $stmt_delete->close();
        }        
    }
    $redirectUrl = "SalidasPagoRg?ctto=$contrato_id";
    if (isset($_GET['tasa_usd'])) {
        $redirectUrl .= "&tasa_usd=" . urlencode($_GET['tasa_usd']);
    }
    header("Location: " . $redirectUrl);
    exit();
}

// Verifico si el monto pagado es mayor o igual al monto del contrato
$sw_boton = 1;
if($monto_pagado_usd >= $monto_contrato_usd) {
    $sql = "UPDATE Salidas SET Pagado = 1 WHERE Id = ?;";
    if ($stmt_pagos = $conn->prepare($sql)) {
        $stmt_pagos->bind_param("i", $contrato_id);
        $stmt_pagos->execute();
        $stmt_pagos->close();
        $sw_boton = 0;
    }
} else {
    $sql = "UPDATE Salidas SET Pagado = 0 WHERE Id = ?;";
    if ($stmt_pagos = $conn->prepare($sql)) {
        $stmt_pagos->bind_param("i", $contrato_id);
        $stmt_pagos->execute();
        $stmt_pagos->close();
    }
}

// Calcular el total pagado en Bs. para mostrarlo en la tabla
$monto_pagado_bs = $monto_pagado_usd * $latest_usd_rate;


// --- Consultar métodos de pago, monedas y bancos para los dropdowns ---
$sql_metodos = "SELECT Codigo, Nombre, abono FROM Metodo_Pago WHERE Anulado = 0";
$metodos_pago = $conn->query($sql_metodos);

$sql_monedas = "SELECT Abrevia, Nombre FROM Moneda WHERE Anulado = 0";
$monedas = $conn->query($sql_monedas);

$sql_bancos = "SELECT Codigo, Nombre FROM Bancos";
$bancos = $conn->query($sql_bancos);

/** -- Consulto si ya se registró un Abono -- **/
$Abono_Link_ID = 0;
$sql = "SELECT Abono_Link_ID FROM Contrato_Pagos WHERE Contrato = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $contrato_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $Abono_Link_ID = $row['Abono_Link_ID'];
    }
    $stmt->close();
}
$sw_boton2 = 1;
if($Abono_Link_ID > 0) $sw_boton2 = 0;

/*** Obtengo el Saldo en Abonos de Cliente ***/
$saldo_actual_abonos_cliente = 0;
$sql_saldo = "SELECT Saldo FROM Abonos WHERE Cliente = ? ORDER BY Id DESC LIMIT 1";
if ($stmt_saldo = $conn->prepare($sql_saldo)) {
    $stmt_saldo->bind_param("i", $cliente_id);
    $stmt_saldo->execute();
    $result_saldo = $stmt_saldo->get_result();
    if ($row_saldo = $result_saldo->fetch_assoc()) {
        $saldo_actual_abonos_cliente = $row_saldo['Saldo'];
    }
    $stmt_saldo->close();
} 


// --- Obtener el codigo del método de pago 'Abono'
$abono_codigo = null;
$sql_abono_code = "SELECT Codigo FROM Metodo_Pago WHERE Abono = 1 LIMIT 1";
if ($result_abono_code = $conn->query($sql_abono_code)) {
    if ($row_abono_code = $result_abono_code->fetch_assoc()) {
        $abono_codigo = $row_abono_code['Codigo'];
    }
}

////////////////// Cuando el método de pago es abonos y buscol el saldo del cliente Junior Sanabria //////////////////
// ----------------------------------------------------------------------------------
// Lógica para obtener el saldo del cliente (Respuesta para la llamada AJAX)
// ----------------------------------------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] == 'get_saldo_cliente') {
    $cliente_id = isset($_GET['cliente_id']) ? (int)$_GET['cliente_id'] : 0;
    $saldo_actual = 0;

    if ($cliente_id > 0) {
        $sql_saldo = "SELECT Saldo FROM Abonos WHERE Cliente = ? ORDER BY Id DESC LIMIT 1";
        if ($stmt_saldo = $conn->prepare($sql_saldo)) {
            $stmt_saldo->bind_param("i", $cliente_id);
            $stmt_saldo->execute();
            $result_saldo = $stmt_saldo->get_result();
            if ($row_saldo = $result_saldo->fetch_assoc()) {
                $saldo_actual = $row_saldo['Saldo'];
            }
            $stmt_saldo->close();
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['saldo' => $saldo_actual]);
    $conn->close();
    exit();
}
//////////////////////////////////////////////////////////////////////////////////////////////////////

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Pagos de Contrato</title>
    <!-- Bootstrap CSS -->
    <link href="/bootstrap5.3/assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para los íconos -->
    <link rel="stylesheet" href="/bootstrap5.3/assets/css/all.min.css">
    <!-- Select2 CSS para la búsqueda -->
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
                <h4>Registro de Pagos | Cliente: <?= $nombreCliente ?></h4>
                <h5 class="mb-0">Salida Nro. <?php echo htmlspecialchars($contrato_id); ?></h5>
            </div>
            <div class="card-body">
                <div class="alert alert-success text-center" role="alert">
                  <div class="row align-items-start">
                    <div class="col" data-contrato-usd="<?= htmlspecialchars($monto_contrato_usd) ?>">
                      <strong>Monto Ctto:</strong> <?php echo number_format($monto_contrato_usd, 2); ?> USD
                    </div>
                    <div class="col" data-pagado-usd="<?= htmlspecialchars($monto_pagado_usd) ?>">
                      <strong>Pagado:</strong> <?php echo number_format($monto_pagado_usd, 2); ?> USD
                    </div>
                    <div class="col" data-restante-usd="<?= htmlspecialchars($monto_restante_usd > 0 ? $monto_restante_usd : $vuelto_usd) ?>">
                        <?php if ($monto_restante_usd > 0): ?>
                            <strong>Faltante:</strong> <span id="faltante-usd"><?php echo number_format($monto_restante_usd, 2); ?></span> USD / <span id="faltante-bs"><?php echo number_format($monto_restante_usd*$latest_usd_rate, 2); ?></span> Bs.
                        <?php else: ?>
                            <strong>A Devolver:</strong> <span id="faltante-usd"><?php echo number_format($vuelto_usd, 2); ?></span> USD / <span id="faltante-bs"><?php echo number_format($vuelto_usd*$latest_usd_rate, 2); ?></span> Bs.
                        <?php endif; ?>
                    </div>
                  </div>
                  <?php if ($vuelto_usd > 0): ?>
                    <hr>
                    <!-- Formulario y botón para registrar el abono -->
                    <form action="SalidasPagoRg" method="post" class="mt-3">
                        <input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>">
                        <input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>">
                        <input type="hidden" name="action" value="add_abono">
                        <input type="hidden" name="ctto" value="<?= htmlspecialchars($contrato_id) ?>">
                        <input type="hidden" name="vuelto_usd" value="<?= htmlspecialchars($vuelto_usd) ?>">
                        <input type="hidden" name="tasa_usd" value="<?= htmlspecialchars($latest_usd_rate) ?>">
                        <input type="hidden" name="referencia" value="<?= htmlspecialchars($contrato_id) ?>">
                        <button type="submit" class="btn btn-warning w-100"  <?= ($sw_boton2 == 0 ? 'disabled' : '') ?>>
                            <?php if($sw_boton2 == 0) { ?>
                            Abono Registrado por <?= number_format($vuelto_usd, 2) ?> USD
                            <?php } else { ?>
                            Registrar <i class="fas fa-hand-holding-usd"></i> Abono por <?= number_format($vuelto_usd, 2) ?> USD
                            <?php } ?>
                        </button>
                    </form>
                  <?php endif; ?>
                </div>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <form action="SalidasPagoRg" method="post">
                    <input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>">
                    <input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>">
                    <input type="hidden" name="ctto" value="<?= $contrato_id ?>">
                    <input type="hidden" name="contrato" value="<?php echo htmlspecialchars($contrato_id); ?>">
                    <input type="hidden" name="action" value="add_payment">
                    <input type="hidden" name="cliente_id" value="<?= htmlspecialchars($cliente_id) ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="metodo_pago" class="form-label">Método de Pago</label>
                            <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                                <option value="" disabled selected>Seleccione...</option>
                                <?php if ($metodos_pago && $metodos_pago->num_rows > 0): ?>
                                    <?php 
                                    $indicoSaldo = "";
                                    while($row = $metodos_pago->fetch_assoc()) { 
                                        if($row['abono'] == 1) {
                                            if($saldo_actual_abonos_cliente > 0) {
                                                $indicoSaldo = "DISP: USD $saldo_actual_abonos_cliente";
                                            }                                     
                                        }
                                    ?>
                                        <option value="<?php echo htmlspecialchars($row['Codigo']); ?>"><?php echo htmlspecialchars($row['Nombre']) . " $indicoSaldo"; ?></option>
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
                                    <td colspan="6" class="text-center">No hay pagos registrados para este contrato.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- <a href="EntradasSalidasList?showmaster=Salidas&fk_Tipo_Documento=TDCNET&fk_Id=<?= $contrato_id ?>" class="btn btn-primary">Ir al Documento</a> -->
                <a href="SalidasPagosList?showmaster=Salidas&fk_Id=<?= $contrato_id ?>" class="btn btn-primary">Ir al Documento</a>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación de Eliminación -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Est&aacute;s seguro de que deseas eliminar este pago? Esta acción no se puede deshacer; si hay abonos asociados los revertir&aacute; y eliminar&aacute; los dem&aacute;s pagos asociados al ctto.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a href="#" id="deleteConfirmBtn" class="btn btn-danger">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS y jQuery -->
    <script src="/bootstrap5.3/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/bootstrap5.3/assets/js/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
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
                var montoContratoUsd = parseFloat($('.col[data-contrato-usd]').data('contrato-usd'));
                var nuevaTasaUsd = parseFloat($(this).val());
                if (!isNaN(montoContratoUsd) && !isNaN(nuevaTasaUsd)) {
                }
            });

            //////////////////// Para cuando se utilice el método de pago Abonos (Junior Sanabria) /////////////////////
            const abonoCodigo = '<?php echo $abono_codigo; ?>';
            const clienteId = '<?php echo $cliente_id; ?>';
            let clienteSaldo = '<?php echo $saldo_actual_abonos_cliente; ?>';

            // Fetch initial balance on page load for validation
            fetchClientBalance();

            $('#metodo_pago').on('change', function() {
                var selectedMetodo = $(this).val();
                var montoMonedaInput = $('#monto_moneda');

                if (selectedMetodo == abonoCodigo) {
                    // Set currency to Dólares
                    $('#moneda').val('$').trigger('change');
                    $('#moneda').prop('disabled', true); // Optionally disable the dropdown

                    // Fetch balance when 'Abono' is selected
                    fetchClientBalance();
                } else {
                    $('#moneda').prop('disabled', false); // Enable currency for other methods
                }
            });

            $('#monto_moneda').on('input', function() {
                var selectedMetodo = $('#metodo_pago').val();
                if (selectedMetodo == abonoCodigo) {
                    var inputMonto = parseFloat($(this).val());
                    if (inputMonto > clienteSaldo) {
                        // alert("El monto no puede ser mayor al saldo del cliente en abonos (" + clienteSaldo.toFixed(2) + " USD).");
                        alert("El monto no puede ser mayor al saldo del cliente en abonos (USD " + clienteSaldo + ").");
                        $(this).val(0);
                    }
                }
            });

            // Function to fetch the client's balance
            function fetchClientBalance() {
                $.ajax({
                    url: 'registroPago.php', // Use the same file if the new endpoint is in it
                    type: 'GET',
                    data: {
                        action: 'get_saldo_cliente',
                        cliente_id: clienteId
                    },
                    dataType: 'json',
                    success: function(response) {
                        clienteSaldo = response.saldo;
                        console.log("Saldo del cliente:", clienteSaldo);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching client balance:", error);
                    }
                });
            }

            //////////////////////////////////////////////////////////////////////////////////////////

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

            $('.delete-btn').on('click', function() {
                var paymentId = $(this).data('id');
                var currentTasa = $('#tasa_usd').val();
                var deleteUrl = `<?php echo "SalidasPagoRg"; ?>?delete_id=${paymentId}&tasa_usd=${currentTasa}`;
                $('#deleteConfirmBtn').attr('href', deleteUrl);
                var confirmModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                confirmModal.show();
            });
        });
    </script>
</body>
</html>
