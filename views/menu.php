<?php

namespace PHPMaker2024\Gym;

// Navbar menu
$topMenu = new Menu("navbar", true, true);
echo $topMenu->toScript();

// Sidebar menu
$sideMenu = new Menu("menu", true, false);
$sideMenu->addMenuItem(16, "mi_home", $Language->menuPhrase("16", "MenuText"), "Home", -1, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}home.php'), false, false, "", "", false, true);
$sideMenu->addMenuItem(22, "mi_Registro_Diario", $Language->menuPhrase("22", "MenuText"), "RegistroDiarioList", -1, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Registro_Diario'), false, false, "", "", false, true);
$sideMenu->addMenuItem(37, "mci_Contratos", $Language->menuPhrase("37", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(1, "mi_Cliente", $Language->menuPhrase("1", "MenuText"), "ClienteList", 37, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Cliente'), false, false, "", "", false, true);
$sideMenu->addMenuItem(18, "mi_Contrato_Cliente", $Language->menuPhrase("18", "MenuText"), "ContratoClienteList", 37, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Contrato_Cliente'), false, false, "", "", false, true);
$sideMenu->addMenuItem(42, "mi_Abonos", $Language->menuPhrase("42", "MenuText"), "AbonosList", 37, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Abonos'), false, false, "", "", false, true);
$sideMenu->addMenuItem(78, "mi_vista_cuadrecaja", $Language->menuPhrase("78", "MenuText"), "VistaCuadrecajaList", 37, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}vista_cuadrecaja'), false, false, "", "", false, true);
$sideMenu->addMenuItem(14, "mci_Planes", $Language->menuPhrase("14", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(4, "mi_Plan_Entrenamiento", $Language->menuPhrase("4", "MenuText"), "PlanEntrenamientoList", 14, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Plan_Entrenamiento'), false, false, "", "", false, true);
$sideMenu->addMenuItem(5, "mi_Plan_Pago", $Language->menuPhrase("5", "MenuText"), "PlanPagoList", 14, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Plan_Pago'), false, false, "", "", false, true);
$sideMenu->addMenuItem(72, "mci_Inventario", $Language->menuPhrase("72", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(46, "mi_Proveedor", $Language->menuPhrase("46", "MenuText"), "ProveedorList", 72, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Proveedor'), false, false, "", "", false, true);
$sideMenu->addMenuItem(43, "mi_Articulo", $Language->menuPhrase("43", "MenuText"), "ArticuloList", 72, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Articulo'), false, false, "", "", false, true);
$sideMenu->addMenuItem(44, "mi_Entradas", $Language->menuPhrase("44", "MenuText"), "EntradasList", 72, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Entradas'), false, false, "", "", false, true);
$sideMenu->addMenuItem(47, "mi_Salidas", $Language->menuPhrase("47", "MenuText"), "SalidasList", 72, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Salidas'), false, false, "", "", false, true);
$sideMenu->addMenuItem(13, "mci_Sistema", $Language->menuPhrase("13", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(2, "mi_Moneda", $Language->menuPhrase("2", "MenuText"), "MonedaList", 13, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Moneda'), false, false, "", "", false, true);
$sideMenu->addMenuItem(6, "mi_Tasa_Cambio", $Language->menuPhrase("6", "MenuText"), "TasaCambioList", 13, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Tasa_Cambio'), false, false, "", "", false, true);
$sideMenu->addMenuItem(3, "mi_Pais_Origen", $Language->menuPhrase("3", "MenuText"), "PaisOrigenList", 13, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Pais_Origen'), false, false, "", "", false, true);
$sideMenu->addMenuItem(20, "mi_Metodo_Pago", $Language->menuPhrase("20", "MenuText"), "MetodoPagoList", 13, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Metodo_Pago'), false, false, "", "", false, true);
$sideMenu->addMenuItem(41, "mi_Bancos", $Language->menuPhrase("41", "MenuText"), "BancosList", 13, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Bancos'), false, false, "", "", false, true);
$sideMenu->addMenuItem(77, "mi_Objetivo", $Language->menuPhrase("77", "MenuText"), "ObjetivoList", 13, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Objetivo'), false, false, "", "", false, true);
$sideMenu->addMenuItem(11, "mci_Seguridad", $Language->menuPhrase("11", "MenuText"), "", -1, "", true, false, true, "", "", false, true);
$sideMenu->addMenuItem(10, "mi_AuditTrail", $Language->menuPhrase("10", "MenuText"), "AuditTrailList", 11, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}AuditTrail'), false, false, "", "", false, true);
$sideMenu->addMenuItem(9, "mi_UserLevels", $Language->menuPhrase("9", "MenuText"), "UserLevelsList", 11, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}UserLevels'), false, false, "", "", false, true);
$sideMenu->addMenuItem(12, "mi_Funciones", $Language->menuPhrase("12", "MenuText"), "FuncionesList", 11, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Funciones'), false, false, "", "", false, true);
$sideMenu->addMenuItem(7, "mi_Usuario", $Language->menuPhrase("7", "MenuText"), "UsuarioList", 11, "", AllowListMenu('{A183F349-8DB4-4281-9272-E8AD896455ED}Usuario'), false, false, "", "", false, true);
echo $sideMenu->toScript();
