<?php
/**
 * PHPMaker 2024 User Level Settings
 */
namespace PHPMaker2024\Gym;

/**
 * User levels
 *
 * @var array<int, string>
 * [0] int User level ID
 * [1] string User level name
 */
$USER_LEVELS = [["-2","Anonymous"],
    ["0","Default"]];

/**
 * User level permissions
 *
 * @var array<string, int, int>
 * [0] string Project ID + Table name
 * [1] int User level ID
 * [2] int Permissions
 */
$USER_LEVEL_PRIVS = [["{A183F349-8DB4-4281-9272-E8AD896455ED}Abonos","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Abonos","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Articulo","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Articulo","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}AuditTrail","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}AuditTrail","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Bancos","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Bancos","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Cliente","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Cliente","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Contrato_Cliente","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Contrato_Cliente","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}contrato_pago_rg.php","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}contrato_pago_rg.php","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Contrato_Pagos","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Contrato_Pagos","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Cuentas_Por_Cobrar","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Cuentas_Por_Cobrar","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Documentos","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Documentos","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Entradas","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Entradas","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Entradas_Salidas","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Entradas_Salidas","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Funciones","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Funciones","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Funciones_Grupo","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Funciones_Grupo","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}home.php","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}home.php","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Metodo_Pago","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Metodo_Pago","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Moneda","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Moneda","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Movimiento_Caja","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Movimiento_Caja","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Pais_Origen","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Pais_Origen","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Plan_Entrenamiento","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Plan_Entrenamiento","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Plan_Pago","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Plan_Pago","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Proveedor","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Proveedor","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Registro_Diario","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Registro_Diario","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}registro_diario_rg.php","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}registro_diario_rg.php","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Salidas","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Salidas","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Salidas_Pagos","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Salidas_Pagos","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Tasa_Cambio","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Tasa_Cambio","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}UserLevelPermissions","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}UserLevelPermissions","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}UserLevels","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}UserLevels","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Usuario","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Usuario","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Cuentas_Por_Pagar","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Cuentas_Por_Pagar","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}salidas_pago_rg.php","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}salidas_pago_rg.php","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Entradas_Pagos","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Entradas_Pagos","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}entradas_pago_rg.php","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}entradas_pago_rg.php","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Objetivo","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Objetivo","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}vista_cuadrecaja","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}vista_cuadrecaja","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}cuadre_de_caja.php","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}cuadre_de_caja.php","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Parametros","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}Parametros","0","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}vista_alerta_vencimiento","-2","0"],
    ["{A183F349-8DB4-4281-9272-E8AD896455ED}vista_alerta_vencimiento","0","0"]];

/**
 * Tables
 *
 * @var array<string, string, string, bool, string>
 * [0] string Table name
 * [1] string Table variable name
 * [2] string Table caption
 * [3] bool Allowed for update (for userpriv.php)
 * [4] string Project ID
 * [5] string URL (for OthersController::index)
 */
$USER_LEVEL_TABLES = [["Abonos","Abonos","Abonos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","AbonosList"],
    ["Articulo","Articulo","Articulo",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","ArticuloList"],
    ["AuditTrail","AuditTrail","Trazas",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","AuditTrailList"],
    ["Bancos","Bancos","Bancos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","BancosList"],
    ["Cliente","Cliente","Cliente",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","ClienteList"],
    ["Contrato_Cliente","Contrato_Cliente","Contrato Cliente",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","ContratoClienteList"],
    ["contrato_pago_rg.php","contrato_pago_rg","Contrato Pagos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","ContratoPagoRg"],
    ["Contrato_Pagos","Contrato_Pagos","Contrato Pagos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","ContratoPagosList"],
    ["Cuentas_Por_Cobrar","Cuentas_Por_Cobrar","Cuentas Por Cobrar",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","CuentasPorCobrarList"],
    ["Documentos","Documentos","Documentos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","DocumentosList"],
    ["Entradas","Entradas","Entradas",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","EntradasList"],
    ["Entradas_Salidas","Entradas_Salidas","Entradas Salidas",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","EntradasSalidasList"],
    ["Funciones","Funciones","Funciones",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","FuncionesList"],
    ["Funciones_Grupo","Funciones_Grupo","Funciones Grupo",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","FuncionesGrupoList"],
    ["home.php","home","Home",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","Home"],
    ["Metodo_Pago","Metodo_Pago","Metodo Pago",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","MetodoPagoList"],
    ["Moneda","Moneda","Moneda",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","MonedaList"],
    ["Movimiento_Caja","Movimiento_Caja","Movimiento Caja",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","MovimientoCajaList"],
    ["Pais_Origen","Pais_Origen","Pais Origen",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","PaisOrigenList"],
    ["Plan_Entrenamiento","Plan_Entrenamiento","Plan Entrenamiento",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","PlanEntrenamientoList"],
    ["Plan_Pago","Plan_Pago","Plan Pago",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","PlanPagoList"],
    ["Proveedor","Proveedor","Proveedor",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","ProveedorList"],
    ["Registro_Diario","Registro_Diario","Registro Diario",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","RegistroDiarioList"],
    ["registro_diario_rg.php","registro_diario_rg","Registro Diario",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","RegistroDiarioRg"],
    ["Salidas","Salidas","Salidas",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","SalidasList"],
    ["Salidas_Pagos","Salidas_Pagos","Salidas Pagos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","SalidasPagosList"],
    ["Tasa_Cambio","Tasa_Cambio","Tasa Cambio",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","TasaCambioList"],
    ["UserLevelPermissions","UserLevelPermissions","Permisos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","UserLevelPermissionsList"],
    ["UserLevels","UserLevels","Grupo",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","UserLevelsList"],
    ["Usuario","Usuario","Usuario",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","UsuarioList"],
    ["Cuentas_Por_Pagar","Cuentas_Por_Pagar","Cuentas Por Pagar",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","CuentasPorPagarList"],
    ["salidas_pago_rg.php","salidas_pago_rg","Salidas Pagos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","SalidasPagoRg"],
    ["Entradas_Pagos","Entradas_Pagos","Entradas Pagos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","EntradasPagosList"],
    ["entradas_pago_rg.php","entradas_pago_rg","Entradas Pagos",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","EntradasPagoRg"],
    ["Objetivo","Objetivo","Objetivo Ciente",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","ObjetivoList"],
    ["vista_cuadrecaja","vista_cuadrecaja","Cuadre de Caja",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","VistaCuadrecajaList"],
    ["cuadre_de_caja.php","cuadre_de_caja","Cuadre de Caja",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","CuadreDeCaja"],
    ["Parametros","Parametros","Parametros",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","ParametrosList"],
    ["vista_alerta_vencimiento","vista_alerta_vencimiento","vista alerta vencimiento",true,"{A183F349-8DB4-4281-9272-E8AD896455ED}","VistaAlertaVencimientoList"]];
