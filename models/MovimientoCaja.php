<?php

namespace PHPMaker2024\Gym;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Container\ContainerInterface;
use Slim\Routing\RouteCollectorProxy;
use Slim\App;
use Closure;

/**
 * Table class for Movimiento_Caja
 */
class MovimientoCaja extends DbTable
{
    protected $SqlFrom = "";
    protected $SqlSelect = null;
    protected $SqlSelectList = null;
    protected $SqlWhere = "";
    protected $SqlGroupBy = "";
    protected $SqlHaving = "";
    protected $SqlOrderBy = "";
    public $DbErrorMessage = "";
    public $UseSessionForListSql = true;

    // Column CSS classes
    public $LeftColumnClass = "col-sm-2 col-form-label ew-label";
    public $RightColumnClass = "col-sm-10";
    public $OffsetColumnClass = "col-sm-10 offset-sm-2";
    public $TableLeftColumnClass = "w-col-2";

    // Audit trail
    public $AuditTrailOnAdd = true;
    public $AuditTrailOnEdit = true;
    public $AuditTrailOnDelete = true;
    public $AuditTrailOnView = false;
    public $AuditTrailOnViewData = false;
    public $AuditTrailOnSearch = false;

    // Ajax / Modal
    public $UseAjaxActions = false;
    public $ModalSearch = false;
    public $ModalView = false;
    public $ModalAdd = false;
    public $ModalEdit = false;
    public $ModalUpdate = false;
    public $InlineDelete = false;
    public $ModalGridAdd = false;
    public $ModalGridEdit = false;
    public $ModalMultiEdit = false;

    // Fields
    public $Numero_Movimiento;
    public $Numero_Cobro_Pago;
    public $Tipo_Cuenta;
    public $Fecha;
    public $Hora;
    public $Moneda;
    public $Signo;
    public $Metodo_Pago;
    public $Monto;
    public $Monto_Bs;
    public $Referencia;
    public $Banco;
    public $Nota;
    public $Fecha_Registro;
    public $Usuario;
    public $Anulado;
    public $ID_Pago_Contrato;
    public $Tipo_Movimiento;
    public $Tasa_Moneda;
    public $Monto_USD;
    public $Tasa_USD;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $CurrentLanguage, $CurrentLocale;

        // Language object
        $Language = Container("app.language");
        $this->TableVar = "Movimiento_Caja";
        $this->TableName = 'Movimiento_Caja';
        $this->TableType = "TABLE";
        $this->ImportUseTransaction = $this->supportsTransaction() && Config("IMPORT_USE_TRANSACTION");
        $this->UseTransaction = $this->supportsTransaction() && Config("USE_TRANSACTION");

        // Update Table
        $this->UpdateTable = "Movimiento_Caja";
        $this->Dbid = 'DB';
        $this->ExportAll = true;
        $this->ExportPageBreakCount = 0; // Page break per every n record (PDF only)

        // PDF
        $this->ExportPageOrientation = "portrait"; // Page orientation (PDF only)
        $this->ExportPageSize = "a4"; // Page size (PDF only)

        // PhpSpreadsheet
        $this->ExportExcelPageOrientation = null; // Page orientation (PhpSpreadsheet only)
        $this->ExportExcelPageSize = null; // Page size (PhpSpreadsheet only)

        // PHPWord
        $this->ExportWordPageOrientation = ""; // Page orientation (PHPWord only)
        $this->ExportWordPageSize = ""; // Page orientation (PHPWord only)
        $this->ExportWordColumnWidth = null; // Cell width (PHPWord only)
        $this->DetailAdd = false; // Allow detail add
        $this->DetailEdit = false; // Allow detail edit
        $this->DetailView = false; // Allow detail view
        $this->ShowMultipleDetails = false; // Show multiple details
        $this->GridAddRowCount = 5;
        $this->AllowAddDeleteRow = true; // Allow add/delete row
        $this->UseAjaxActions = $this->UseAjaxActions || Config("USE_AJAX_ACTIONS");
        $this->UserIDAllowSecurity = Config("DEFAULT_USER_ID_ALLOW_SECURITY"); // Default User ID allowed permissions
        $this->BasicSearch = new BasicSearch($this);

        // Numero_Movimiento
        $this->Numero_Movimiento = new DbField(
            $this, // Table
            'x_Numero_Movimiento', // Variable name
            'Numero_Movimiento', // Name
            '`Numero_Movimiento`', // Expression
            '`Numero_Movimiento`', // Basic search expression
            20, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Numero_Movimiento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'NO' // Edit Tag
        );
        $this->Numero_Movimiento->InputTextType = "text";
        $this->Numero_Movimiento->Raw = true;
        $this->Numero_Movimiento->IsAutoIncrement = true; // Autoincrement field
        $this->Numero_Movimiento->IsPrimaryKey = true; // Primary key field
        $this->Numero_Movimiento->Nullable = false; // NOT NULL field
        $this->Numero_Movimiento->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Numero_Movimiento->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Numero_Movimiento'] = &$this->Numero_Movimiento;

        // Numero_Cobro_Pago
        $this->Numero_Cobro_Pago = new DbField(
            $this, // Table
            'x_Numero_Cobro_Pago', // Variable name
            'Numero_Cobro_Pago', // Name
            '`Numero_Cobro_Pago`', // Expression
            '`Numero_Cobro_Pago`', // Basic search expression
            20, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Numero_Cobro_Pago`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Numero_Cobro_Pago->addMethod("getDefault", fn() => 0);
        $this->Numero_Cobro_Pago->InputTextType = "text";
        $this->Numero_Cobro_Pago->Raw = true;
        $this->Numero_Cobro_Pago->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Numero_Cobro_Pago->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Numero_Cobro_Pago'] = &$this->Numero_Cobro_Pago;

        // Tipo_Cuenta
        $this->Tipo_Cuenta = new DbField(
            $this, // Table
            'x_Tipo_Cuenta', // Variable name
            'Tipo_Cuenta', // Name
            '`Tipo_Cuenta`', // Expression
            '`Tipo_Cuenta`', // Basic search expression
            17, // Type
            3, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Tipo_Cuenta`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Tipo_Cuenta->addMethod("getDefault", fn() => 0);
        $this->Tipo_Cuenta->InputTextType = "text";
        $this->Tipo_Cuenta->Raw = true;
        $this->Tipo_Cuenta->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Tipo_Cuenta->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tipo_Cuenta'] = &$this->Tipo_Cuenta;

        // Fecha
        $this->Fecha = new DbField(
            $this, // Table
            'x_Fecha', // Variable name
            'Fecha', // Name
            '`Fecha`', // Expression
            CastDateFieldForLike("`Fecha`", 0, "DB"), // Basic search expression
            133, // Type
            10, // Size
            0, // Date/Time format
            false, // Is upload field
            '`Fecha`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Fecha->InputTextType = "text";
        $this->Fecha->Raw = true;
        $this->Fecha->Nullable = false; // NOT NULL field
        $this->Fecha->Required = true; // Required field
        $this->Fecha->DefaultErrorMessage = str_replace("%s", $GLOBALS["DATE_FORMAT"], $Language->phrase("IncorrectDate"));
        $this->Fecha->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Fecha'] = &$this->Fecha;

        // Hora
        $this->Hora = new DbField(
            $this, // Table
            'x_Hora', // Variable name
            'Hora', // Name
            '`Hora`', // Expression
            CastDateFieldForLike("`Hora`", 4, "DB"), // Basic search expression
            134, // Type
            10, // Size
            4, // Date/Time format
            false, // Is upload field
            '`Hora`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Hora->InputTextType = "text";
        $this->Hora->Raw = true;
        $this->Hora->Nullable = false; // NOT NULL field
        $this->Hora->Required = true; // Required field
        $this->Hora->DefaultErrorMessage = str_replace("%s", DateFormat(4), $Language->phrase("IncorrectTime"));
        $this->Hora->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Hora'] = &$this->Hora;

        // Moneda
        $this->Moneda = new DbField(
            $this, // Table
            'x_Moneda', // Variable name
            'Moneda', // Name
            '`Moneda`', // Expression
            '`Moneda`', // Basic search expression
            200, // Type
            3, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Moneda`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Moneda->InputTextType = "text";
        $this->Moneda->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Moneda->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Moneda'] = &$this->Moneda;

        // Signo
        $this->Signo = new DbField(
            $this, // Table
            'x_Signo', // Variable name
            'Signo', // Name
            '`Signo`', // Expression
            '`Signo`', // Basic search expression
            2, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Signo`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Signo->addMethod("getDefault", fn() => 1);
        $this->Signo->InputTextType = "text";
        $this->Signo->Raw = true;
        $this->Signo->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Signo->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Signo'] = &$this->Signo;

        // Metodo_Pago
        $this->Metodo_Pago = new DbField(
            $this, // Table
            'x_Metodo_Pago', // Variable name
            'Metodo_Pago', // Name
            '`Metodo_Pago`', // Expression
            '`Metodo_Pago`', // Basic search expression
            2, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Metodo_Pago`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Metodo_Pago->addMethod("getDefault", fn() => 0);
        $this->Metodo_Pago->InputTextType = "text";
        $this->Metodo_Pago->Raw = true;
        $this->Metodo_Pago->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Metodo_Pago->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Metodo_Pago'] = &$this->Metodo_Pago;

        // Monto
        $this->Monto = new DbField(
            $this, // Table
            'x_Monto', // Variable name
            'Monto', // Name
            '`Monto`', // Expression
            '`Monto`', // Basic search expression
            5, // Type
            22, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Monto`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Monto->addMethod("getDefault", fn() => 0);
        $this->Monto->InputTextType = "text";
        $this->Monto->Raw = true;
        $this->Monto->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Monto->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Monto'] = &$this->Monto;

        // Monto_Bs
        $this->Monto_Bs = new DbField(
            $this, // Table
            'x_Monto_Bs', // Variable name
            'Monto_Bs', // Name
            '`Monto_Bs`', // Expression
            '`Monto_Bs`', // Basic search expression
            5, // Type
            22, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Monto_Bs`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Monto_Bs->addMethod("getDefault", fn() => 0);
        $this->Monto_Bs->InputTextType = "text";
        $this->Monto_Bs->Raw = true;
        $this->Monto_Bs->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Monto_Bs->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Monto_Bs'] = &$this->Monto_Bs;

        // Referencia
        $this->Referencia = new DbField(
            $this, // Table
            'x_Referencia', // Variable name
            'Referencia', // Name
            '`Referencia`', // Expression
            '`Referencia`', // Basic search expression
            200, // Type
            30, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Referencia`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Referencia->InputTextType = "text";
        $this->Referencia->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Referencia'] = &$this->Referencia;

        // Banco
        $this->Banco = new DbField(
            $this, // Table
            'x_Banco', // Variable name
            'Banco', // Name
            '`Banco`', // Expression
            '`Banco`', // Basic search expression
            200, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Banco`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Banco->InputTextType = "text";
        $this->Banco->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Banco->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Banco'] = &$this->Banco;

        // Nota
        $this->Nota = new DbField(
            $this, // Table
            'x_Nota', // Variable name
            'Nota', // Name
            '`Nota`', // Expression
            '`Nota`', // Basic search expression
            200, // Type
            100, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Nota`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Nota->InputTextType = "text";
        $this->Nota->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Nota'] = &$this->Nota;

        // Fecha_Registro
        $this->Fecha_Registro = new DbField(
            $this, // Table
            'x_Fecha_Registro', // Variable name
            'Fecha_Registro', // Name
            '`Fecha_Registro`', // Expression
            CastDateFieldForLike("`Fecha_Registro`", 0, "DB"), // Basic search expression
            135, // Type
            19, // Size
            0, // Date/Time format
            false, // Is upload field
            '`Fecha_Registro`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Fecha_Registro->InputTextType = "text";
        $this->Fecha_Registro->Raw = true;
        $this->Fecha_Registro->DefaultErrorMessage = str_replace("%s", $GLOBALS["DATE_FORMAT"], $Language->phrase("IncorrectDate"));
        $this->Fecha_Registro->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Fecha_Registro'] = &$this->Fecha_Registro;

        // Usuario
        $this->Usuario = new DbField(
            $this, // Table
            'x_Usuario', // Variable name
            'Usuario', // Name
            '`Usuario`', // Expression
            '`Usuario`', // Basic search expression
            2, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Usuario`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Usuario->InputTextType = "text";
        $this->Usuario->Raw = true;
        $this->Usuario->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Usuario->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Usuario'] = &$this->Usuario;

        // Anulado
        $this->Anulado = new DbField(
            $this, // Table
            'x_Anulado', // Variable name
            'Anulado', // Name
            '`Anulado`', // Expression
            '`Anulado`', // Basic search expression
            16, // Type
            1, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Anulado`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Anulado->addMethod("getDefault", fn() => 0);
        $this->Anulado->InputTextType = "text";
        $this->Anulado->Raw = true;
        $this->Anulado->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Anulado->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Anulado'] = &$this->Anulado;

        // ID_Pago_Contrato
        $this->ID_Pago_Contrato = new DbField(
            $this, // Table
            'x_ID_Pago_Contrato', // Variable name
            'ID_Pago_Contrato', // Name
            '`ID_Pago_Contrato`', // Expression
            '`ID_Pago_Contrato`', // Basic search expression
            20, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`ID_Pago_Contrato`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->ID_Pago_Contrato->addMethod("getDefault", fn() => 0);
        $this->ID_Pago_Contrato->InputTextType = "text";
        $this->ID_Pago_Contrato->Raw = true;
        $this->ID_Pago_Contrato->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->ID_Pago_Contrato->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['ID_Pago_Contrato'] = &$this->ID_Pago_Contrato;

        // Tipo_Movimiento
        $this->Tipo_Movimiento = new DbField(
            $this, // Table
            'x_Tipo_Movimiento', // Variable name
            'Tipo_Movimiento', // Name
            '`Tipo_Movimiento`', // Expression
            '`Tipo_Movimiento`', // Basic search expression
            2, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Tipo_Movimiento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Tipo_Movimiento->addMethod("getDefault", fn() => 0);
        $this->Tipo_Movimiento->InputTextType = "text";
        $this->Tipo_Movimiento->Raw = true;
        $this->Tipo_Movimiento->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Tipo_Movimiento->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tipo_Movimiento'] = &$this->Tipo_Movimiento;

        // Tasa_Moneda
        $this->Tasa_Moneda = new DbField(
            $this, // Table
            'x_Tasa_Moneda', // Variable name
            'Tasa_Moneda', // Name
            '`Tasa_Moneda`', // Expression
            '`Tasa_Moneda`', // Basic search expression
            5, // Type
            22, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Tasa_Moneda`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Tasa_Moneda->addMethod("getDefault", fn() => 0);
        $this->Tasa_Moneda->InputTextType = "text";
        $this->Tasa_Moneda->Raw = true;
        $this->Tasa_Moneda->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Tasa_Moneda->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tasa_Moneda'] = &$this->Tasa_Moneda;

        // Monto_USD
        $this->Monto_USD = new DbField(
            $this, // Table
            'x_Monto_USD', // Variable name
            'Monto_USD', // Name
            '`Monto_USD`', // Expression
            '`Monto_USD`', // Basic search expression
            5, // Type
            22, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Monto_USD`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Monto_USD->addMethod("getDefault", fn() => 0);
        $this->Monto_USD->InputTextType = "text";
        $this->Monto_USD->Raw = true;
        $this->Monto_USD->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Monto_USD->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Monto_USD'] = &$this->Monto_USD;

        // Tasa_USD
        $this->Tasa_USD = new DbField(
            $this, // Table
            'x_Tasa_USD', // Variable name
            'Tasa_USD', // Name
            '`Tasa_USD`', // Expression
            '`Tasa_USD`', // Basic search expression
            5, // Type
            22, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Tasa_USD`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Tasa_USD->addMethod("getDefault", fn() => 0);
        $this->Tasa_USD->InputTextType = "text";
        $this->Tasa_USD->Raw = true;
        $this->Tasa_USD->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Tasa_USD->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tasa_USD'] = &$this->Tasa_USD;

        // Add Doctrine Cache
        $this->Cache = new \Symfony\Component\Cache\Adapter\ArrayAdapter();
        $this->CacheProfile = new \Doctrine\DBAL\Cache\QueryCacheProfile(0, $this->TableVar);

        // Call Table Load event
        $this->tableLoad();
    }

    // Field Visibility
    public function getFieldVisibility($fldParm)
    {
        global $Security;
        return $this->$fldParm->Visible; // Returns original value
    }

    // Set left column class (must be predefined col-*-* classes of Bootstrap grid system)
    public function setLeftColumnClass($class)
    {
        if (preg_match('/^col\-(\w+)\-(\d+)$/', $class, $match)) {
            $this->LeftColumnClass = $class . " col-form-label ew-label";
            $this->RightColumnClass = "col-" . $match[1] . "-" . strval(12 - (int)$match[2]);
            $this->OffsetColumnClass = $this->RightColumnClass . " " . str_replace("col-", "offset-", $class);
            $this->TableLeftColumnClass = preg_replace('/^col-\w+-(\d+)$/', "w-col-$1", $class); // Change to w-col-*
        }
    }

    // Single column sort
    public function updateSort(&$fld)
    {
        if ($this->CurrentOrder == $fld->Name) {
            $sortField = $fld->Expression;
            $lastSort = $fld->getSort();
            if (in_array($this->CurrentOrderType, ["ASC", "DESC", "NO"])) {
                $curSort = $this->CurrentOrderType;
            } else {
                $curSort = $lastSort;
            }
            $orderBy = in_array($curSort, ["ASC", "DESC"]) ? $sortField . " " . $curSort : "";
            $this->setSessionOrderBy($orderBy); // Save to Session
        }
    }

    // Update field sort
    public function updateFieldSort()
    {
        $orderBy = $this->getSessionOrderBy(); // Get ORDER BY from Session
        $flds = GetSortFields($orderBy);
        foreach ($this->Fields as $field) {
            $fldSort = "";
            foreach ($flds as $fld) {
                if ($fld[0] == $field->Expression || $fld[0] == $field->VirtualExpression) {
                    $fldSort = $fld[1];
                }
            }
            $field->setSort($fldSort);
        }
    }

    // Render X Axis for chart
    public function renderChartXAxis($chartVar, $chartRow)
    {
        return $chartRow;
    }

    // Get FROM clause
    public function getSqlFrom()
    {
        return ($this->SqlFrom != "") ? $this->SqlFrom : "Movimiento_Caja";
    }

    // Get FROM clause (for backward compatibility)
    public function sqlFrom()
    {
        return $this->getSqlFrom();
    }

    // Set FROM clause
    public function setSqlFrom($v)
    {
        $this->SqlFrom = $v;
    }

    // Get SELECT clause
    public function getSqlSelect() // Select
    {
        return $this->SqlSelect ?? $this->getQueryBuilder()->select($this->sqlSelectFields());
    }

    // Get list of fields
    private function sqlSelectFields()
    {
        $useFieldNames = false;
        $fieldNames = [];
        $platform = $this->getConnection()->getDatabasePlatform();
        foreach ($this->Fields as $field) {
            $expr = $field->Expression;
            $customExpr = $field->CustomDataType?->convertToPHPValueSQL($expr, $platform) ?? $expr;
            if ($customExpr != $expr) {
                $fieldNames[] = $customExpr . " AS " . QuotedName($field->Name, $this->Dbid);
                $useFieldNames = true;
            } else {
                $fieldNames[] = $expr;
            }
        }
        return $useFieldNames ? implode(", ", $fieldNames) : "*";
    }

    // Get SELECT clause (for backward compatibility)
    public function sqlSelect()
    {
        return $this->getSqlSelect();
    }

    // Set SELECT clause
    public function setSqlSelect($v)
    {
        $this->SqlSelect = $v;
    }

    // Get WHERE clause
    public function getSqlWhere()
    {
        $where = ($this->SqlWhere != "") ? $this->SqlWhere : "";
        $this->DefaultFilter = "";
        AddFilter($where, $this->DefaultFilter);
        return $where;
    }

    // Get WHERE clause (for backward compatibility)
    public function sqlWhere()
    {
        return $this->getSqlWhere();
    }

    // Set WHERE clause
    public function setSqlWhere($v)
    {
        $this->SqlWhere = $v;
    }

    // Get GROUP BY clause
    public function getSqlGroupBy()
    {
        return $this->SqlGroupBy != "" ? $this->SqlGroupBy : "";
    }

    // Get GROUP BY clause (for backward compatibility)
    public function sqlGroupBy()
    {
        return $this->getSqlGroupBy();
    }

    // set GROUP BY clause
    public function setSqlGroupBy($v)
    {
        $this->SqlGroupBy = $v;
    }

    // Get HAVING clause
    public function getSqlHaving() // Having
    {
        return ($this->SqlHaving != "") ? $this->SqlHaving : "";
    }

    // Get HAVING clause (for backward compatibility)
    public function sqlHaving()
    {
        return $this->getSqlHaving();
    }

    // Set HAVING clause
    public function setSqlHaving($v)
    {
        $this->SqlHaving = $v;
    }

    // Get ORDER BY clause
    public function getSqlOrderBy()
    {
        return ($this->SqlOrderBy != "") ? $this->SqlOrderBy : "";
    }

    // Get ORDER BY clause (for backward compatibility)
    public function sqlOrderBy()
    {
        return $this->getSqlOrderBy();
    }

    // set ORDER BY clause
    public function setSqlOrderBy($v)
    {
        $this->SqlOrderBy = $v;
    }

    // Apply User ID filters
    public function applyUserIDFilters($filter, $id = "")
    {
        return $filter;
    }

    // Check if User ID security allows view all
    public function userIDAllow($id = "")
    {
        $allow = $this->UserIDAllowSecurity;
        switch ($id) {
            case "add":
            case "copy":
            case "gridadd":
            case "register":
            case "addopt":
                return ($allow & Allow::ADD->value) == Allow::ADD->value;
            case "edit":
            case "gridedit":
            case "update":
            case "changepassword":
            case "resetpassword":
                return ($allow & Allow::EDIT->value) == Allow::EDIT->value;
            case "delete":
                return ($allow & Allow::DELETE->value) == Allow::DELETE->value;
            case "view":
                return ($allow & Allow::VIEW->value) == Allow::VIEW->value;
            case "search":
                return ($allow & Allow::SEARCH->value) == Allow::SEARCH->value;
            case "lookup":
                return ($allow & Allow::LOOKUP->value) == Allow::LOOKUP->value;
            default:
                return ($allow & Allow::LIST->value) == Allow::LIST->value;
        }
    }

    /**
     * Get record count
     *
     * @param string|QueryBuilder $sql SQL or QueryBuilder
     * @param mixed $c Connection
     * @return int
     */
    public function getRecordCount($sql, $c = null)
    {
        $cnt = -1;
        $sqlwrk = $sql instanceof QueryBuilder // Query builder
            ? (clone $sql)->resetQueryPart("orderBy")->getSQL()
            : $sql;
        $pattern = '/^SELECT\s([\s\S]+?)\sFROM\s/i';
        // Skip Custom View / SubQuery / SELECT DISTINCT / ORDER BY
        if (
            in_array($this->TableType, ["TABLE", "VIEW", "LINKTABLE"]) &&
            preg_match($pattern, $sqlwrk) &&
            !preg_match('/\(\s*(SELECT[^)]+)\)/i', $sqlwrk) &&
            !preg_match('/^\s*SELECT\s+DISTINCT\s+/i', $sqlwrk) &&
            !preg_match('/\s+ORDER\s+BY\s+/i', $sqlwrk)
        ) {
            $sqlcnt = "SELECT COUNT(*) FROM " . preg_replace($pattern, "", $sqlwrk);
        } else {
            $sqlcnt = "SELECT COUNT(*) FROM (" . $sqlwrk . ") COUNT_TABLE";
        }
        $conn = $c ?? $this->getConnection();
        $cnt = $conn->fetchOne($sqlcnt);
        if ($cnt !== false) {
            return (int)$cnt;
        }
        // Unable to get count by SELECT COUNT(*), execute the SQL to get record count directly
        $result = $conn->executeQuery($sqlwrk);
        $cnt = $result->rowCount();
        if ($cnt == 0) { // Unable to get record count, count directly
            while ($result->fetch()) {
                $cnt++;
            }
        }
        return $cnt;
    }

    // Get SQL
    public function getSql($where, $orderBy = "")
    {
        return $this->getSqlAsQueryBuilder($where, $orderBy)->getSQL();
    }

    // Get QueryBuilder
    public function getSqlAsQueryBuilder($where, $orderBy = "")
    {
        return $this->buildSelectSql(
            $this->getSqlSelect(),
            $this->getSqlFrom(),
            $this->getSqlWhere(),
            $this->getSqlGroupBy(),
            $this->getSqlHaving(),
            $this->getSqlOrderBy(),
            $where,
            $orderBy
        );
    }

    // Table SQL
    public function getCurrentSql()
    {
        $filter = $this->CurrentFilter;
        $filter = $this->applyUserIDFilters($filter);
        $sort = $this->getSessionOrderBy();
        return $this->getSql($filter, $sort);
    }

    /**
     * Table SQL with List page filter
     *
     * @return QueryBuilder
     */
    public function getListSql()
    {
        $filter = $this->UseSessionForListSql ? $this->getSessionWhere() : "";
        AddFilter($filter, $this->CurrentFilter);
        $filter = $this->applyUserIDFilters($filter);
        $this->recordsetSelecting($filter);
        $select = $this->getSqlSelect();
        $from = $this->getSqlFrom();
        $sort = $this->UseSessionForListSql ? $this->getSessionOrderBy() : "";
        $this->Sort = $sort;
        return $this->buildSelectSql(
            $select,
            $from,
            $this->getSqlWhere(),
            $this->getSqlGroupBy(),
            $this->getSqlHaving(),
            $this->getSqlOrderBy(),
            $filter,
            $sort
        );
    }

    // Get ORDER BY clause
    public function getOrderBy()
    {
        $orderBy = $this->getSqlOrderBy();
        $sort = $this->getSessionOrderBy();
        if ($orderBy != "" && $sort != "") {
            $orderBy .= ", " . $sort;
        } elseif ($sort != "") {
            $orderBy = $sort;
        }
        return $orderBy;
    }

    // Get record count based on filter (for detail record count in master table pages)
    public function loadRecordCount($filter)
    {
        $origFilter = $this->CurrentFilter;
        $this->CurrentFilter = $filter;
        $this->recordsetSelecting($this->CurrentFilter);
        $isCustomView = $this->TableType == "CUSTOMVIEW";
        $select = $isCustomView ? $this->getSqlSelect() : $this->getQueryBuilder()->select("*");
        $groupBy = $isCustomView ? $this->getSqlGroupBy() : "";
        $having = $isCustomView ? $this->getSqlHaving() : "";
        $sql = $this->buildSelectSql($select, $this->getSqlFrom(), $this->getSqlWhere(), $groupBy, $having, "", $this->CurrentFilter, "");
        $cnt = $this->getRecordCount($sql);
        $this->CurrentFilter = $origFilter;
        return $cnt;
    }

    // Get record count (for current List page)
    public function listRecordCount()
    {
        $filter = $this->getSessionWhere();
        AddFilter($filter, $this->CurrentFilter);
        $filter = $this->applyUserIDFilters($filter);
        $this->recordsetSelecting($filter);
        $isCustomView = $this->TableType == "CUSTOMVIEW";
        $select = $isCustomView ? $this->getSqlSelect() : $this->getQueryBuilder()->select("*");
        $groupBy = $isCustomView ? $this->getSqlGroupBy() : "";
        $having = $isCustomView ? $this->getSqlHaving() : "";
        $sql = $this->buildSelectSql($select, $this->getSqlFrom(), $this->getSqlWhere(), $groupBy, $having, "", $filter, "");
        $cnt = $this->getRecordCount($sql);
        return $cnt;
    }

    /**
     * INSERT statement
     *
     * @param mixed $rs
     * @return QueryBuilder
     */
    public function insertSql(&$rs)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->insert($this->UpdateTable);
        $platform = $this->getConnection()->getDatabasePlatform();
        foreach ($rs as $name => $value) {
            if (!isset($this->Fields[$name]) || $this->Fields[$name]->IsCustom) {
                continue;
            }
            $field = $this->Fields[$name];
            $parm = $queryBuilder->createPositionalParameter($value, $field->getParameterType());
            $parm = $field->CustomDataType?->convertToDatabaseValueSQL($parm, $platform) ?? $parm; // Convert database SQL
            $queryBuilder->setValue($field->Expression, $parm);
        }
        return $queryBuilder;
    }

    // Insert
    public function insert(&$rs)
    {
        $conn = $this->getConnection();
        try {
            $queryBuilder = $this->insertSql($rs);
            $result = $queryBuilder->executeStatement();
            $this->DbErrorMessage = "";
        } catch (\Exception $e) {
            $result = false;
            $this->DbErrorMessage = $e->getMessage();
        }
        if ($result) {
            $this->Numero_Movimiento->setDbValue($conn->lastInsertId());
            $rs['Numero_Movimiento'] = $this->Numero_Movimiento->DbValue;
            if ($this->AuditTrailOnAdd) {
                $this->writeAuditTrailOnAdd($rs);
            }
        }
        return $result;
    }

    /**
     * UPDATE statement
     *
     * @param array $rs Data to be updated
     * @param string|array $where WHERE clause
     * @param string $curfilter Filter
     * @return QueryBuilder
     */
    public function updateSql(&$rs, $where = "", $curfilter = true)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->update($this->UpdateTable);
        $platform = $this->getConnection()->getDatabasePlatform();
        foreach ($rs as $name => $value) {
            if (!isset($this->Fields[$name]) || $this->Fields[$name]->IsCustom || $this->Fields[$name]->IsAutoIncrement) {
                continue;
            }
            $field = $this->Fields[$name];
            $parm = $queryBuilder->createPositionalParameter($value, $field->getParameterType());
            $parm = $field->CustomDataType?->convertToDatabaseValueSQL($parm, $platform) ?? $parm; // Convert database SQL
            $queryBuilder->set($field->Expression, $parm);
        }
        $filter = $curfilter ? $this->CurrentFilter : "";
        if (is_array($where)) {
            $where = $this->arrayToFilter($where);
        }
        AddFilter($filter, $where);
        if ($filter != "") {
            $queryBuilder->where($filter);
        }
        return $queryBuilder;
    }

    // Update
    public function update(&$rs, $where = "", $rsold = null, $curfilter = true)
    {
        // If no field is updated, execute may return 0. Treat as success
        try {
            $success = $this->updateSql($rs, $where, $curfilter)->executeStatement();
            $success = $success > 0 ? $success : true;
            $this->DbErrorMessage = "";
        } catch (\Exception $e) {
            $success = false;
            $this->DbErrorMessage = $e->getMessage();
        }

        // Return auto increment field
        if ($success) {
            if (!isset($rs['Numero_Movimiento']) && !EmptyValue($this->Numero_Movimiento->CurrentValue)) {
                $rs['Numero_Movimiento'] = $this->Numero_Movimiento->CurrentValue;
            }
        }
        if ($success && $this->AuditTrailOnEdit && $rsold) {
            $rsaudit = $rs;
            $fldname = 'Numero_Movimiento';
            if (!array_key_exists($fldname, $rsaudit)) {
                $rsaudit[$fldname] = $rsold[$fldname];
            }
            $this->writeAuditTrailOnEdit($rsold, $rsaudit);
        }
        return $success;
    }

    /**
     * DELETE statement
     *
     * @param array $rs Key values
     * @param string|array $where WHERE clause
     * @param string $curfilter Filter
     * @return QueryBuilder
     */
    public function deleteSql(&$rs, $where = "", $curfilter = true)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->delete($this->UpdateTable);
        if (is_array($where)) {
            $where = $this->arrayToFilter($where);
        }
        if ($rs) {
            if (array_key_exists('Numero_Movimiento', $rs)) {
                AddFilter($where, QuotedName('Numero_Movimiento', $this->Dbid) . '=' . QuotedValue($rs['Numero_Movimiento'], $this->Numero_Movimiento->DataType, $this->Dbid));
            }
        }
        $filter = $curfilter ? $this->CurrentFilter : "";
        AddFilter($filter, $where);
        return $queryBuilder->where($filter != "" ? $filter : "0=1");
    }

    // Delete
    public function delete(&$rs, $where = "", $curfilter = false)
    {
        $success = true;
        if ($success) {
            try {
                $success = $this->deleteSql($rs, $where, $curfilter)->executeStatement();
                $this->DbErrorMessage = "";
            } catch (\Exception $e) {
                $success = false;
                $this->DbErrorMessage = $e->getMessage();
            }
        }
        if ($success && $this->AuditTrailOnDelete) {
            $this->writeAuditTrailOnDelete($rs);
        }
        return $success;
    }

    // Load DbValue from result set or array
    protected function loadDbValues($row)
    {
        if (!is_array($row)) {
            return;
        }
        $this->Numero_Movimiento->DbValue = $row['Numero_Movimiento'];
        $this->Numero_Cobro_Pago->DbValue = $row['Numero_Cobro_Pago'];
        $this->Tipo_Cuenta->DbValue = $row['Tipo_Cuenta'];
        $this->Fecha->DbValue = $row['Fecha'];
        $this->Hora->DbValue = $row['Hora'];
        $this->Moneda->DbValue = $row['Moneda'];
        $this->Signo->DbValue = $row['Signo'];
        $this->Metodo_Pago->DbValue = $row['Metodo_Pago'];
        $this->Monto->DbValue = $row['Monto'];
        $this->Monto_Bs->DbValue = $row['Monto_Bs'];
        $this->Referencia->DbValue = $row['Referencia'];
        $this->Banco->DbValue = $row['Banco'];
        $this->Nota->DbValue = $row['Nota'];
        $this->Fecha_Registro->DbValue = $row['Fecha_Registro'];
        $this->Usuario->DbValue = $row['Usuario'];
        $this->Anulado->DbValue = $row['Anulado'];
        $this->ID_Pago_Contrato->DbValue = $row['ID_Pago_Contrato'];
        $this->Tipo_Movimiento->DbValue = $row['Tipo_Movimiento'];
        $this->Tasa_Moneda->DbValue = $row['Tasa_Moneda'];
        $this->Monto_USD->DbValue = $row['Monto_USD'];
        $this->Tasa_USD->DbValue = $row['Tasa_USD'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`Numero_Movimiento` = @Numero_Movimiento@";
    }

    // Get Key
    public function getKey($current = false, $keySeparator = null)
    {
        $keys = [];
        $val = $current ? $this->Numero_Movimiento->CurrentValue : $this->Numero_Movimiento->OldValue;
        if (EmptyValue($val)) {
            return "";
        } else {
            $keys[] = $val;
        }
        $keySeparator ??= Config("COMPOSITE_KEY_SEPARATOR");
        return implode($keySeparator, $keys);
    }

    // Set Key
    public function setKey($key, $current = false, $keySeparator = null)
    {
        $keySeparator ??= Config("COMPOSITE_KEY_SEPARATOR");
        $this->OldKey = strval($key);
        $keys = explode($keySeparator, $this->OldKey);
        if (count($keys) == 1) {
            if ($current) {
                $this->Numero_Movimiento->CurrentValue = $keys[0];
            } else {
                $this->Numero_Movimiento->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null, $current = false)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('Numero_Movimiento', $row) ? $row['Numero_Movimiento'] : null;
        } else {
            $val = !EmptyValue($this->Numero_Movimiento->OldValue) && !$current ? $this->Numero_Movimiento->OldValue : $this->Numero_Movimiento->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@Numero_Movimiento@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
        }
        return $keyFilter;
    }

    // Return page URL
    public function getReturnUrl()
    {
        $referUrl = ReferUrl();
        $referPageName = ReferPageName();
        $name = PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_RETURN_URL");
        // Get referer URL automatically
        if ($referUrl != "" && $referPageName != CurrentPageName() && $referPageName != "login") { // Referer not same page or login page
            $_SESSION[$name] = $referUrl; // Save to Session
        }
        return $_SESSION[$name] ?? GetUrl("MovimientoCajaList");
    }

    // Set return page URL
    public function setReturnUrl($v)
    {
        $_SESSION[PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_RETURN_URL")] = $v;
    }

    // Get modal caption
    public function getModalCaption($pageName)
    {
        global $Language;
        return match ($pageName) {
            "MovimientoCajaView" => $Language->phrase("View"),
            "MovimientoCajaEdit" => $Language->phrase("Edit"),
            "MovimientoCajaAdd" => $Language->phrase("Add"),
            default => ""
        };
    }

    // Default route URL
    public function getDefaultRouteUrl()
    {
        return "MovimientoCajaList";
    }

    // API page name
    public function getApiPageName($action)
    {
        return match (strtolower($action)) {
            Config("API_VIEW_ACTION") => "MovimientoCajaView",
            Config("API_ADD_ACTION") => "MovimientoCajaAdd",
            Config("API_EDIT_ACTION") => "MovimientoCajaEdit",
            Config("API_DELETE_ACTION") => "MovimientoCajaDelete",
            Config("API_LIST_ACTION") => "MovimientoCajaList",
            default => ""
        };
    }

    // Current URL
    public function getCurrentUrl($parm = "")
    {
        $url = CurrentPageUrl(false);
        if ($parm != "") {
            $url = $this->keyUrl($url, $parm);
        } else {
            $url = $this->keyUrl($url, Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // List URL
    public function getListUrl()
    {
        return "MovimientoCajaList";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("MovimientoCajaView", $parm);
        } else {
            $url = $this->keyUrl("MovimientoCajaView", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "MovimientoCajaAdd?" . $parm;
        } else {
            $url = "MovimientoCajaAdd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("MovimientoCajaEdit", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl("MovimientoCajaList", "action=edit");
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        $url = $this->keyUrl("MovimientoCajaAdd", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl("MovimientoCajaList", "action=copy");
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl($parm = "")
    {
        if ($this->UseAjaxActions && ConvertToBool(Param("infinitescroll")) && CurrentPageID() == "list") {
            return $this->keyUrl(GetApiUrl(Config("API_DELETE_ACTION") . "/" . $this->TableVar));
        } else {
            return $this->keyUrl("MovimientoCajaDelete", $parm);
        }
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"Numero_Movimiento\":" . VarToJson($this->Numero_Movimiento->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->Numero_Movimiento->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->Numero_Movimiento->CurrentValue);
        } else {
            return "javascript:ew.alert(ew.language.phrase('InvalidRecord'));";
        }
        if ($parm != "") {
            $url .= "?" . $parm;
        }
        return $url;
    }

    // Render sort
    public function renderFieldHeader($fld)
    {
        global $Security, $Language;
        $sortUrl = "";
        $attrs = "";
        if ($this->PageID != "grid" && $fld->Sortable) {
            $sortUrl = $this->sortUrl($fld);
            $attrs = ' role="button" data-ew-action="sort" data-ajax="' . ($this->UseAjaxActions ? "true" : "false") . '" data-sort-url="' . $sortUrl . '" data-sort-type="1"';
            if ($this->ContextClass) { // Add context
                $attrs .= ' data-context="' . HtmlEncode($this->ContextClass) . '"';
            }
        }
        $html = '<div class="ew-table-header-caption"' . $attrs . '>' . $fld->caption() . '</div>';
        if ($sortUrl) {
            $html .= '<div class="ew-table-header-sort">' . $fld->getSortIcon() . '</div>';
        }
        if ($this->PageID != "grid" && !$this->isExport() && $fld->UseFilter && $Security->canSearch()) {
            $html .= '<div class="ew-filter-dropdown-btn" data-ew-action="filter" data-table="' . $fld->TableVar . '" data-field="' . $fld->FieldVar .
                '"><div class="ew-table-header-filter" role="button" aria-haspopup="true">' . $Language->phrase("Filter") .
                (is_array($fld->EditValue) ? str_replace("%c", count($fld->EditValue), $Language->phrase("FilterCount")) : '') .
                '</div></div>';
        }
        $html = '<div class="ew-table-header-btn">' . $html . '</div>';
        if ($this->UseCustomTemplate) {
            $scriptId = str_replace("{id}", $fld->TableVar . "_" . $fld->Param, "tpc_{id}");
            $html = '<template id="' . $scriptId . '">' . $html . '</template>';
        }
        return $html;
    }

    // Sort URL
    public function sortUrl($fld)
    {
        global $DashboardReport;
        if (
            $this->CurrentAction || $this->isExport() ||
            in_array($fld->Type, [128, 204, 205])
        ) { // Unsortable data type
                return "";
        } elseif ($fld->Sortable) {
            $urlParm = "order=" . urlencode($fld->Name) . "&amp;ordertype=" . $fld->getNextSort();
            if ($DashboardReport) {
                $urlParm .= "&amp;" . Config("PAGE_DASHBOARD") . "=" . $DashboardReport;
            }
            return $this->addMasterUrl($this->CurrentPageName . "?" . $urlParm);
        } else {
            return "";
        }
    }

    // Get record keys from Post/Get/Session
    public function getRecordKeys()
    {
        $arKeys = [];
        $arKey = [];
        if (Param("key_m") !== null) {
            $arKeys = Param("key_m");
            $cnt = count($arKeys);
        } else {
            $isApi = IsApi();
            $keyValues = $isApi
                ? (Route(0) == "export"
                    ? array_map(fn ($i) => Route($i + 3), range(0, 0))  // Export API
                    : array_map(fn ($i) => Route($i + 2), range(0, 0))) // Other API
                : []; // Non-API
            if (($keyValue = Param("Numero_Movimiento") ?? Route("Numero_Movimiento")) !== null) {
                $arKeys[] = $keyValue;
            } elseif ($isApi && (($keyValue = Key(0) ?? $keyValues[0] ?? null) !== null)) {
                $arKeys[] = $keyValue;
            } else {
                $arKeys = null; // Do not setup
            }
        }
        // Check keys
        $ar = [];
        if (is_array($arKeys)) {
            foreach ($arKeys as $key) {
                if (!is_numeric($key)) {
                    continue;
                }
                $ar[] = $key;
            }
        }
        return $ar;
    }

    // Get filter from records
    public function getFilterFromRecords($rows)
    {
        return implode(" OR ", array_map(fn($row) => "(" . $this->getRecordFilter($row) . ")", $rows));
    }

    // Get filter from record keys
    public function getFilterFromRecordKeys($setCurrent = true)
    {
        $arKeys = $this->getRecordKeys();
        $keyFilter = "";
        foreach ($arKeys as $key) {
            if ($keyFilter != "") {
                $keyFilter .= " OR ";
            }
            if ($setCurrent) {
                $this->Numero_Movimiento->CurrentValue = $key;
            } else {
                $this->Numero_Movimiento->OldValue = $key;
            }
            $keyFilter .= "(" . $this->getRecordFilter() . ")";
        }
        return $keyFilter;
    }

    // Load result set based on filter/sort
    public function loadRs($filter, $sort = "")
    {
        $sql = $this->getSql($filter, $sort); // Set up filter (WHERE Clause) / sort (ORDER BY Clause)
        $conn = $this->getConnection();
        return $conn->executeQuery($sql);
    }

    // Load row values from record
    public function loadListRowValues(&$rs)
    {
        if (is_array($rs)) {
            $row = $rs;
        } elseif ($rs && property_exists($rs, "fields")) { // Recordset
            $row = $rs->fields;
        } else {
            return;
        }
        $this->Numero_Movimiento->setDbValue($row['Numero_Movimiento']);
        $this->Numero_Cobro_Pago->setDbValue($row['Numero_Cobro_Pago']);
        $this->Tipo_Cuenta->setDbValue($row['Tipo_Cuenta']);
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Hora->setDbValue($row['Hora']);
        $this->Moneda->setDbValue($row['Moneda']);
        $this->Signo->setDbValue($row['Signo']);
        $this->Metodo_Pago->setDbValue($row['Metodo_Pago']);
        $this->Monto->setDbValue($row['Monto']);
        $this->Monto_Bs->setDbValue($row['Monto_Bs']);
        $this->Referencia->setDbValue($row['Referencia']);
        $this->Banco->setDbValue($row['Banco']);
        $this->Nota->setDbValue($row['Nota']);
        $this->Fecha_Registro->setDbValue($row['Fecha_Registro']);
        $this->Usuario->setDbValue($row['Usuario']);
        $this->Anulado->setDbValue($row['Anulado']);
        $this->ID_Pago_Contrato->setDbValue($row['ID_Pago_Contrato']);
        $this->Tipo_Movimiento->setDbValue($row['Tipo_Movimiento']);
        $this->Tasa_Moneda->setDbValue($row['Tasa_Moneda']);
        $this->Monto_USD->setDbValue($row['Monto_USD']);
        $this->Tasa_USD->setDbValue($row['Tasa_USD']);
    }

    // Render list content
    public function renderListContent($filter)
    {
        global $Response;
        $listPage = "MovimientoCajaList";
        $listClass = PROJECT_NAMESPACE . $listPage;
        $page = new $listClass();
        $page->loadRecordsetFromFilter($filter);
        $view = Container("app.view");
        $template = $listPage . ".php"; // View
        $GLOBALS["Title"] ??= $page->Title; // Title
        try {
            $Response = $view->render($Response, $template, $GLOBALS);
        } finally {
            $page->terminate(); // Terminate page and clean up
        }
    }

    // Render list row values
    public function renderListRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Common render codes

        // Numero_Movimiento

        // Numero_Cobro_Pago

        // Tipo_Cuenta

        // Fecha

        // Hora

        // Moneda

        // Signo

        // Metodo_Pago

        // Monto

        // Monto_Bs

        // Referencia

        // Banco

        // Nota

        // Fecha_Registro

        // Usuario

        // Anulado

        // ID_Pago_Contrato

        // Tipo_Movimiento

        // Tasa_Moneda

        // Monto_USD

        // Tasa_USD

        // Numero_Movimiento
        $this->Numero_Movimiento->ViewValue = $this->Numero_Movimiento->CurrentValue;

        // Numero_Cobro_Pago
        $this->Numero_Cobro_Pago->ViewValue = $this->Numero_Cobro_Pago->CurrentValue;
        $this->Numero_Cobro_Pago->ViewValue = FormatNumber($this->Numero_Cobro_Pago->ViewValue, $this->Numero_Cobro_Pago->formatPattern());

        // Tipo_Cuenta
        $this->Tipo_Cuenta->ViewValue = $this->Tipo_Cuenta->CurrentValue;
        $this->Tipo_Cuenta->ViewValue = FormatNumber($this->Tipo_Cuenta->ViewValue, $this->Tipo_Cuenta->formatPattern());

        // Fecha
        $this->Fecha->ViewValue = $this->Fecha->CurrentValue;
        $this->Fecha->ViewValue = FormatDateTime($this->Fecha->ViewValue, $this->Fecha->formatPattern());

        // Hora
        $this->Hora->ViewValue = $this->Hora->CurrentValue;
        $this->Hora->ViewValue = FormatDateTime($this->Hora->ViewValue, $this->Hora->formatPattern());

        // Moneda
        $this->Moneda->ViewValue = $this->Moneda->CurrentValue;

        // Signo
        $this->Signo->ViewValue = $this->Signo->CurrentValue;
        $this->Signo->ViewValue = FormatNumber($this->Signo->ViewValue, $this->Signo->formatPattern());

        // Metodo_Pago
        $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->CurrentValue;
        $this->Metodo_Pago->ViewValue = FormatNumber($this->Metodo_Pago->ViewValue, $this->Metodo_Pago->formatPattern());

        // Monto
        $this->Monto->ViewValue = $this->Monto->CurrentValue;
        $this->Monto->ViewValue = FormatNumber($this->Monto->ViewValue, $this->Monto->formatPattern());

        // Monto_Bs
        $this->Monto_Bs->ViewValue = $this->Monto_Bs->CurrentValue;
        $this->Monto_Bs->ViewValue = FormatNumber($this->Monto_Bs->ViewValue, $this->Monto_Bs->formatPattern());

        // Referencia
        $this->Referencia->ViewValue = $this->Referencia->CurrentValue;

        // Banco
        $this->Banco->ViewValue = $this->Banco->CurrentValue;

        // Nota
        $this->Nota->ViewValue = $this->Nota->CurrentValue;

        // Fecha_Registro
        $this->Fecha_Registro->ViewValue = $this->Fecha_Registro->CurrentValue;
        $this->Fecha_Registro->ViewValue = FormatDateTime($this->Fecha_Registro->ViewValue, $this->Fecha_Registro->formatPattern());

        // Usuario
        $this->Usuario->ViewValue = $this->Usuario->CurrentValue;
        $this->Usuario->ViewValue = FormatNumber($this->Usuario->ViewValue, $this->Usuario->formatPattern());

        // Anulado
        $this->Anulado->ViewValue = $this->Anulado->CurrentValue;
        $this->Anulado->ViewValue = FormatNumber($this->Anulado->ViewValue, $this->Anulado->formatPattern());

        // ID_Pago_Contrato
        $this->ID_Pago_Contrato->ViewValue = $this->ID_Pago_Contrato->CurrentValue;
        $this->ID_Pago_Contrato->ViewValue = FormatNumber($this->ID_Pago_Contrato->ViewValue, $this->ID_Pago_Contrato->formatPattern());

        // Tipo_Movimiento
        $this->Tipo_Movimiento->ViewValue = $this->Tipo_Movimiento->CurrentValue;
        $this->Tipo_Movimiento->ViewValue = FormatNumber($this->Tipo_Movimiento->ViewValue, $this->Tipo_Movimiento->formatPattern());

        // Tasa_Moneda
        $this->Tasa_Moneda->ViewValue = $this->Tasa_Moneda->CurrentValue;
        $this->Tasa_Moneda->ViewValue = FormatNumber($this->Tasa_Moneda->ViewValue, $this->Tasa_Moneda->formatPattern());

        // Monto_USD
        $this->Monto_USD->ViewValue = $this->Monto_USD->CurrentValue;
        $this->Monto_USD->ViewValue = FormatNumber($this->Monto_USD->ViewValue, $this->Monto_USD->formatPattern());

        // Tasa_USD
        $this->Tasa_USD->ViewValue = $this->Tasa_USD->CurrentValue;
        $this->Tasa_USD->ViewValue = FormatNumber($this->Tasa_USD->ViewValue, $this->Tasa_USD->formatPattern());

        // Numero_Movimiento
        $this->Numero_Movimiento->HrefValue = "";
        $this->Numero_Movimiento->TooltipValue = "";

        // Numero_Cobro_Pago
        $this->Numero_Cobro_Pago->HrefValue = "";
        $this->Numero_Cobro_Pago->TooltipValue = "";

        // Tipo_Cuenta
        $this->Tipo_Cuenta->HrefValue = "";
        $this->Tipo_Cuenta->TooltipValue = "";

        // Fecha
        $this->Fecha->HrefValue = "";
        $this->Fecha->TooltipValue = "";

        // Hora
        $this->Hora->HrefValue = "";
        $this->Hora->TooltipValue = "";

        // Moneda
        $this->Moneda->HrefValue = "";
        $this->Moneda->TooltipValue = "";

        // Signo
        $this->Signo->HrefValue = "";
        $this->Signo->TooltipValue = "";

        // Metodo_Pago
        $this->Metodo_Pago->HrefValue = "";
        $this->Metodo_Pago->TooltipValue = "";

        // Monto
        $this->Monto->HrefValue = "";
        $this->Monto->TooltipValue = "";

        // Monto_Bs
        $this->Monto_Bs->HrefValue = "";
        $this->Monto_Bs->TooltipValue = "";

        // Referencia
        $this->Referencia->HrefValue = "";
        $this->Referencia->TooltipValue = "";

        // Banco
        $this->Banco->HrefValue = "";
        $this->Banco->TooltipValue = "";

        // Nota
        $this->Nota->HrefValue = "";
        $this->Nota->TooltipValue = "";

        // Fecha_Registro
        $this->Fecha_Registro->HrefValue = "";
        $this->Fecha_Registro->TooltipValue = "";

        // Usuario
        $this->Usuario->HrefValue = "";
        $this->Usuario->TooltipValue = "";

        // Anulado
        $this->Anulado->HrefValue = "";
        $this->Anulado->TooltipValue = "";

        // ID_Pago_Contrato
        $this->ID_Pago_Contrato->HrefValue = "";
        $this->ID_Pago_Contrato->TooltipValue = "";

        // Tipo_Movimiento
        $this->Tipo_Movimiento->HrefValue = "";
        $this->Tipo_Movimiento->TooltipValue = "";

        // Tasa_Moneda
        $this->Tasa_Moneda->HrefValue = "";
        $this->Tasa_Moneda->TooltipValue = "";

        // Monto_USD
        $this->Monto_USD->HrefValue = "";
        $this->Monto_USD->TooltipValue = "";

        // Tasa_USD
        $this->Tasa_USD->HrefValue = "";
        $this->Tasa_USD->TooltipValue = "";

        // Call Row Rendered event
        $this->rowRendered();

        // Save data for Custom Template
        $this->Rows[] = $this->customTemplateFieldValues();
    }

    // Render edit row values
    public function renderEditRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Numero_Movimiento
        $this->Numero_Movimiento->setupEditAttributes();
        $this->Numero_Movimiento->EditValue = $this->Numero_Movimiento->CurrentValue;

        // Numero_Cobro_Pago
        $this->Numero_Cobro_Pago->setupEditAttributes();
        $this->Numero_Cobro_Pago->EditValue = $this->Numero_Cobro_Pago->CurrentValue;
        $this->Numero_Cobro_Pago->PlaceHolder = RemoveHtml($this->Numero_Cobro_Pago->caption());
        if (strval($this->Numero_Cobro_Pago->EditValue) != "" && is_numeric($this->Numero_Cobro_Pago->EditValue)) {
            $this->Numero_Cobro_Pago->EditValue = FormatNumber($this->Numero_Cobro_Pago->EditValue, null);
        }

        // Tipo_Cuenta
        $this->Tipo_Cuenta->setupEditAttributes();
        $this->Tipo_Cuenta->EditValue = $this->Tipo_Cuenta->CurrentValue;
        $this->Tipo_Cuenta->PlaceHolder = RemoveHtml($this->Tipo_Cuenta->caption());
        if (strval($this->Tipo_Cuenta->EditValue) != "" && is_numeric($this->Tipo_Cuenta->EditValue)) {
            $this->Tipo_Cuenta->EditValue = FormatNumber($this->Tipo_Cuenta->EditValue, null);
        }

        // Fecha
        $this->Fecha->setupEditAttributes();
        $this->Fecha->EditValue = FormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Fecha->PlaceHolder = RemoveHtml($this->Fecha->caption());

        // Hora
        $this->Hora->setupEditAttributes();
        $this->Hora->EditValue = FormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern());
        $this->Hora->PlaceHolder = RemoveHtml($this->Hora->caption());

        // Moneda
        $this->Moneda->setupEditAttributes();
        if (!$this->Moneda->Raw) {
            $this->Moneda->CurrentValue = HtmlDecode($this->Moneda->CurrentValue);
        }
        $this->Moneda->EditValue = $this->Moneda->CurrentValue;
        $this->Moneda->PlaceHolder = RemoveHtml($this->Moneda->caption());

        // Signo
        $this->Signo->setupEditAttributes();
        $this->Signo->EditValue = $this->Signo->CurrentValue;
        $this->Signo->PlaceHolder = RemoveHtml($this->Signo->caption());
        if (strval($this->Signo->EditValue) != "" && is_numeric($this->Signo->EditValue)) {
            $this->Signo->EditValue = FormatNumber($this->Signo->EditValue, null);
        }

        // Metodo_Pago
        $this->Metodo_Pago->setupEditAttributes();
        $this->Metodo_Pago->EditValue = $this->Metodo_Pago->CurrentValue;
        $this->Metodo_Pago->PlaceHolder = RemoveHtml($this->Metodo_Pago->caption());
        if (strval($this->Metodo_Pago->EditValue) != "" && is_numeric($this->Metodo_Pago->EditValue)) {
            $this->Metodo_Pago->EditValue = FormatNumber($this->Metodo_Pago->EditValue, null);
        }

        // Monto
        $this->Monto->setupEditAttributes();
        $this->Monto->EditValue = $this->Monto->CurrentValue;
        $this->Monto->PlaceHolder = RemoveHtml($this->Monto->caption());
        if (strval($this->Monto->EditValue) != "" && is_numeric($this->Monto->EditValue)) {
            $this->Monto->EditValue = FormatNumber($this->Monto->EditValue, null);
        }

        // Monto_Bs
        $this->Monto_Bs->setupEditAttributes();
        $this->Monto_Bs->EditValue = $this->Monto_Bs->CurrentValue;
        $this->Monto_Bs->PlaceHolder = RemoveHtml($this->Monto_Bs->caption());
        if (strval($this->Monto_Bs->EditValue) != "" && is_numeric($this->Monto_Bs->EditValue)) {
            $this->Monto_Bs->EditValue = FormatNumber($this->Monto_Bs->EditValue, null);
        }

        // Referencia
        $this->Referencia->setupEditAttributes();
        if (!$this->Referencia->Raw) {
            $this->Referencia->CurrentValue = HtmlDecode($this->Referencia->CurrentValue);
        }
        $this->Referencia->EditValue = $this->Referencia->CurrentValue;
        $this->Referencia->PlaceHolder = RemoveHtml($this->Referencia->caption());

        // Banco
        $this->Banco->setupEditAttributes();
        if (!$this->Banco->Raw) {
            $this->Banco->CurrentValue = HtmlDecode($this->Banco->CurrentValue);
        }
        $this->Banco->EditValue = $this->Banco->CurrentValue;
        $this->Banco->PlaceHolder = RemoveHtml($this->Banco->caption());

        // Nota
        $this->Nota->setupEditAttributes();
        if (!$this->Nota->Raw) {
            $this->Nota->CurrentValue = HtmlDecode($this->Nota->CurrentValue);
        }
        $this->Nota->EditValue = $this->Nota->CurrentValue;
        $this->Nota->PlaceHolder = RemoveHtml($this->Nota->caption());

        // Fecha_Registro
        $this->Fecha_Registro->setupEditAttributes();
        $this->Fecha_Registro->EditValue = FormatDateTime($this->Fecha_Registro->CurrentValue, $this->Fecha_Registro->formatPattern());
        $this->Fecha_Registro->PlaceHolder = RemoveHtml($this->Fecha_Registro->caption());

        // Usuario
        $this->Usuario->setupEditAttributes();
        $this->Usuario->EditValue = $this->Usuario->CurrentValue;
        $this->Usuario->PlaceHolder = RemoveHtml($this->Usuario->caption());
        if (strval($this->Usuario->EditValue) != "" && is_numeric($this->Usuario->EditValue)) {
            $this->Usuario->EditValue = FormatNumber($this->Usuario->EditValue, null);
        }

        // Anulado
        $this->Anulado->setupEditAttributes();
        $this->Anulado->EditValue = $this->Anulado->CurrentValue;
        $this->Anulado->PlaceHolder = RemoveHtml($this->Anulado->caption());
        if (strval($this->Anulado->EditValue) != "" && is_numeric($this->Anulado->EditValue)) {
            $this->Anulado->EditValue = FormatNumber($this->Anulado->EditValue, null);
        }

        // ID_Pago_Contrato
        $this->ID_Pago_Contrato->setupEditAttributes();
        $this->ID_Pago_Contrato->EditValue = $this->ID_Pago_Contrato->CurrentValue;
        $this->ID_Pago_Contrato->PlaceHolder = RemoveHtml($this->ID_Pago_Contrato->caption());
        if (strval($this->ID_Pago_Contrato->EditValue) != "" && is_numeric($this->ID_Pago_Contrato->EditValue)) {
            $this->ID_Pago_Contrato->EditValue = FormatNumber($this->ID_Pago_Contrato->EditValue, null);
        }

        // Tipo_Movimiento
        $this->Tipo_Movimiento->setupEditAttributes();
        $this->Tipo_Movimiento->EditValue = $this->Tipo_Movimiento->CurrentValue;
        $this->Tipo_Movimiento->PlaceHolder = RemoveHtml($this->Tipo_Movimiento->caption());
        if (strval($this->Tipo_Movimiento->EditValue) != "" && is_numeric($this->Tipo_Movimiento->EditValue)) {
            $this->Tipo_Movimiento->EditValue = FormatNumber($this->Tipo_Movimiento->EditValue, null);
        }

        // Tasa_Moneda
        $this->Tasa_Moneda->setupEditAttributes();
        $this->Tasa_Moneda->EditValue = $this->Tasa_Moneda->CurrentValue;
        $this->Tasa_Moneda->PlaceHolder = RemoveHtml($this->Tasa_Moneda->caption());
        if (strval($this->Tasa_Moneda->EditValue) != "" && is_numeric($this->Tasa_Moneda->EditValue)) {
            $this->Tasa_Moneda->EditValue = FormatNumber($this->Tasa_Moneda->EditValue, null);
        }

        // Monto_USD
        $this->Monto_USD->setupEditAttributes();
        $this->Monto_USD->EditValue = $this->Monto_USD->CurrentValue;
        $this->Monto_USD->PlaceHolder = RemoveHtml($this->Monto_USD->caption());
        if (strval($this->Monto_USD->EditValue) != "" && is_numeric($this->Monto_USD->EditValue)) {
            $this->Monto_USD->EditValue = FormatNumber($this->Monto_USD->EditValue, null);
        }

        // Tasa_USD
        $this->Tasa_USD->setupEditAttributes();
        $this->Tasa_USD->EditValue = $this->Tasa_USD->CurrentValue;
        $this->Tasa_USD->PlaceHolder = RemoveHtml($this->Tasa_USD->caption());
        if (strval($this->Tasa_USD->EditValue) != "" && is_numeric($this->Tasa_USD->EditValue)) {
            $this->Tasa_USD->EditValue = FormatNumber($this->Tasa_USD->EditValue, null);
        }

        // Call Row Rendered event
        $this->rowRendered();
    }

    // Aggregate list row values
    public function aggregateListRowValues()
    {
    }

    // Aggregate list row (for rendering)
    public function aggregateListRow()
    {
        // Call Row Rendered event
        $this->rowRendered();
    }

    // Export data in HTML/CSV/Word/Excel/Email/PDF format
    public function exportDocument($doc, $result, $startRec = 1, $stopRec = 1, $exportPageType = "")
    {
        if (!$result || !$doc) {
            return;
        }
        if (!$doc->ExportCustom) {
            // Write header
            $doc->exportTableHeader();
            if ($doc->Horizontal) { // Horizontal format, write header
                $doc->beginExportRow();
                if ($exportPageType == "view") {
                    $doc->exportCaption($this->Numero_Movimiento);
                    $doc->exportCaption($this->Numero_Cobro_Pago);
                    $doc->exportCaption($this->Tipo_Cuenta);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Hora);
                    $doc->exportCaption($this->Moneda);
                    $doc->exportCaption($this->Signo);
                    $doc->exportCaption($this->Metodo_Pago);
                    $doc->exportCaption($this->Monto);
                    $doc->exportCaption($this->Monto_Bs);
                    $doc->exportCaption($this->Referencia);
                    $doc->exportCaption($this->Banco);
                    $doc->exportCaption($this->Nota);
                    $doc->exportCaption($this->Fecha_Registro);
                    $doc->exportCaption($this->Usuario);
                    $doc->exportCaption($this->Anulado);
                    $doc->exportCaption($this->ID_Pago_Contrato);
                    $doc->exportCaption($this->Tipo_Movimiento);
                    $doc->exportCaption($this->Tasa_Moneda);
                    $doc->exportCaption($this->Monto_USD);
                    $doc->exportCaption($this->Tasa_USD);
                } else {
                    $doc->exportCaption($this->Numero_Movimiento);
                    $doc->exportCaption($this->Numero_Cobro_Pago);
                    $doc->exportCaption($this->Tipo_Cuenta);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Hora);
                    $doc->exportCaption($this->Moneda);
                    $doc->exportCaption($this->Signo);
                    $doc->exportCaption($this->Metodo_Pago);
                    $doc->exportCaption($this->Monto);
                    $doc->exportCaption($this->Monto_Bs);
                    $doc->exportCaption($this->Referencia);
                    $doc->exportCaption($this->Banco);
                    $doc->exportCaption($this->Nota);
                    $doc->exportCaption($this->Fecha_Registro);
                    $doc->exportCaption($this->Usuario);
                    $doc->exportCaption($this->Anulado);
                    $doc->exportCaption($this->ID_Pago_Contrato);
                    $doc->exportCaption($this->Tipo_Movimiento);
                    $doc->exportCaption($this->Tasa_Moneda);
                    $doc->exportCaption($this->Monto_USD);
                    $doc->exportCaption($this->Tasa_USD);
                }
                $doc->endExportRow();
            }
        }
        $recCnt = $startRec - 1;
        $stopRec = $stopRec > 0 ? $stopRec : PHP_INT_MAX;
        while (($row = $result->fetch()) && $recCnt < $stopRec) {
            $recCnt++;
            if ($recCnt >= $startRec) {
                $rowCnt = $recCnt - $startRec + 1;

                // Page break
                if ($this->ExportPageBreakCount > 0) {
                    if ($rowCnt > 1 && ($rowCnt - 1) % $this->ExportPageBreakCount == 0) {
                        $doc->exportPageBreak();
                    }
                }
                $this->loadListRowValues($row);

                // Render row
                $this->RowType = RowType::VIEW; // Render view
                $this->resetAttributes();
                $this->renderListRow();
                if (!$doc->ExportCustom) {
                    $doc->beginExportRow($rowCnt); // Allow CSS styles if enabled
                    if ($exportPageType == "view") {
                        $doc->exportField($this->Numero_Movimiento);
                        $doc->exportField($this->Numero_Cobro_Pago);
                        $doc->exportField($this->Tipo_Cuenta);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Hora);
                        $doc->exportField($this->Moneda);
                        $doc->exportField($this->Signo);
                        $doc->exportField($this->Metodo_Pago);
                        $doc->exportField($this->Monto);
                        $doc->exportField($this->Monto_Bs);
                        $doc->exportField($this->Referencia);
                        $doc->exportField($this->Banco);
                        $doc->exportField($this->Nota);
                        $doc->exportField($this->Fecha_Registro);
                        $doc->exportField($this->Usuario);
                        $doc->exportField($this->Anulado);
                        $doc->exportField($this->ID_Pago_Contrato);
                        $doc->exportField($this->Tipo_Movimiento);
                        $doc->exportField($this->Tasa_Moneda);
                        $doc->exportField($this->Monto_USD);
                        $doc->exportField($this->Tasa_USD);
                    } else {
                        $doc->exportField($this->Numero_Movimiento);
                        $doc->exportField($this->Numero_Cobro_Pago);
                        $doc->exportField($this->Tipo_Cuenta);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Hora);
                        $doc->exportField($this->Moneda);
                        $doc->exportField($this->Signo);
                        $doc->exportField($this->Metodo_Pago);
                        $doc->exportField($this->Monto);
                        $doc->exportField($this->Monto_Bs);
                        $doc->exportField($this->Referencia);
                        $doc->exportField($this->Banco);
                        $doc->exportField($this->Nota);
                        $doc->exportField($this->Fecha_Registro);
                        $doc->exportField($this->Usuario);
                        $doc->exportField($this->Anulado);
                        $doc->exportField($this->ID_Pago_Contrato);
                        $doc->exportField($this->Tipo_Movimiento);
                        $doc->exportField($this->Tasa_Moneda);
                        $doc->exportField($this->Monto_USD);
                        $doc->exportField($this->Tasa_USD);
                    }
                    $doc->endExportRow($rowCnt);
                }
            }

            // Call Row Export server event
            if ($doc->ExportCustom) {
                $this->rowExport($doc, $row);
            }
        }
        if (!$doc->ExportCustom) {
            $doc->exportTableFooter();
        }
    }

    // Get file data
    public function getFileData($fldparm, $key, $resize, $width = 0, $height = 0, $plugins = [])
    {
        global $DownloadFileName;

        // No binary fields
        return false;
    }

    // Write audit trail start/end for grid update
    public function writeAuditTrailDummy($typ)
    {
        WriteAuditLog(CurrentUserIdentifier(), $typ, 'Movimiento_Caja');
    }

    // Write audit trail (add page)
    public function writeAuditTrailOnAdd(&$rs)
    {
        global $Language;
        if (!$this->AuditTrailOnAdd) {
            return;
        }

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['Numero_Movimiento'];

        // Write audit trail
        $usr = CurrentUserIdentifier();
        foreach (array_keys($rs) as $fldname) {
            if (array_key_exists($fldname, $this->Fields) && $this->Fields[$fldname]->DataType != DataType::BLOB) { // Ignore BLOB fields
                if ($this->Fields[$fldname]->HtmlTag == "PASSWORD") { // Password Field
                    $newvalue = $Language->phrase("PasswordMask");
                } elseif ($this->Fields[$fldname]->DataType == DataType::MEMO) { // Memo Field
                    $newvalue = Config("AUDIT_TRAIL_TO_DATABASE") ? $rs[$fldname] : "[MEMO]";
                } elseif ($this->Fields[$fldname]->DataType == DataType::XML) { // XML Field
                    $newvalue = "[XML]";
                } else {
                    $newvalue = $rs[$fldname];
                }
                WriteAuditLog($usr, "A", 'Movimiento_Caja', $fldname, $key, "", $newvalue);
            }
        }
    }

    // Write audit trail (edit page)
    public function writeAuditTrailOnEdit(&$rsold, &$rsnew)
    {
        global $Language;
        if (!$this->AuditTrailOnEdit) {
            return;
        }

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rsold['Numero_Movimiento'];

        // Write audit trail
        $usr = CurrentUserIdentifier();
        foreach (array_keys($rsnew) as $fldname) {
            if (array_key_exists($fldname, $this->Fields) && array_key_exists($fldname, $rsold) && $this->Fields[$fldname]->DataType != DataType::BLOB) { // Ignore BLOB fields
                if ($this->Fields[$fldname]->DataType == DataType::DATE) { // DateTime field
                    $modified = (FormatDateTime($rsold[$fldname], 0) != FormatDateTime($rsnew[$fldname], 0));
                } else {
                    $modified = !CompareValue($rsold[$fldname], $rsnew[$fldname]);
                }
                if ($modified) {
                    if ($this->Fields[$fldname]->HtmlTag == "PASSWORD") { // Password Field
                        $oldvalue = $Language->phrase("PasswordMask");
                        $newvalue = $Language->phrase("PasswordMask");
                    } elseif ($this->Fields[$fldname]->DataType == DataType::MEMO) { // Memo field
                        $oldvalue = Config("AUDIT_TRAIL_TO_DATABASE") ? $rsold[$fldname] : "[MEMO]";
                        $newvalue = Config("AUDIT_TRAIL_TO_DATABASE") ? $rsnew[$fldname] : "[MEMO]";
                    } elseif ($this->Fields[$fldname]->DataType == DataType::XML) { // XML field
                        $oldvalue = "[XML]";
                        $newvalue = "[XML]";
                    } else {
                        $oldvalue = $rsold[$fldname];
                        $newvalue = $rsnew[$fldname];
                    }
                    WriteAuditLog($usr, "U", 'Movimiento_Caja', $fldname, $key, $oldvalue, $newvalue);
                }
            }
        }
    }

    // Write audit trail (delete page)
    public function writeAuditTrailOnDelete(&$rs)
    {
        global $Language;
        if (!$this->AuditTrailOnDelete) {
            return;
        }

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['Numero_Movimiento'];

        // Write audit trail
        $usr = CurrentUserIdentifier();
        foreach (array_keys($rs) as $fldname) {
            if (array_key_exists($fldname, $this->Fields) && $this->Fields[$fldname]->DataType != DataType::BLOB) { // Ignore BLOB fields
                if ($this->Fields[$fldname]->HtmlTag == "PASSWORD") { // Password Field
                    $oldvalue = $Language->phrase("PasswordMask");
                } elseif ($this->Fields[$fldname]->DataType == DataType::MEMO) { // Memo field
                    $oldvalue = Config("AUDIT_TRAIL_TO_DATABASE") ? $rs[$fldname] : "[MEMO]";
                } elseif ($this->Fields[$fldname]->DataType == DataType::XML) { // XML field
                    $oldvalue = "[XML]";
                } else {
                    $oldvalue = $rs[$fldname];
                }
                WriteAuditLog($usr, "D", 'Movimiento_Caja', $fldname, $key, $oldvalue);
            }
        }
    }

    // Table level events

    // Table Load event
    public function tableLoad()
    {
        // Enter your code here
    }

    // Recordset Selecting event
    public function recordsetSelecting(&$filter)
    {
        // Enter your code here
    }

    // Recordset Selected event
    public function recordsetSelected($rs)
    {
        //Log("Recordset Selected");
    }

    // Recordset Search Validated event
    public function recordsetSearchValidated()
    {
        // Example:
        //$this->MyField1->AdvancedSearch->SearchValue = "your search criteria"; // Search value
    }

    // Recordset Searching event
    public function recordsetSearching(&$filter)
    {
        // Enter your code here
    }

    // Row_Selecting event
    public function rowSelecting(&$filter)
    {
        // Enter your code here
    }

    // Row Selected event
    public function rowSelected(&$rs)
    {
        //Log("Row Selected");
    }

    // Row Inserting event
    public function rowInserting($rsold, &$rsnew)
    {
        // Enter your code here
        // To cancel, set return value to false
        $rsnew["Fecha_Registro"] = date("Y-m-d");
        $rsnew["Usuario"] = date("Y-m-d");
        return true;
    }

    // Row Inserted event
    public function rowInserted($rsold, $rsnew)
    {
        //Log("Row Inserted");
    }

    // Row Updating event
    public function rowUpdating($rsold, &$rsnew)
    {
        // Enter your code here
        // To cancel, set return value to false
        return true;
    }

    // Row Updated event
    public function rowUpdated($rsold, $rsnew)
    {
        //Log("Row Updated");
    }

    // Row Update Conflict event
    public function rowUpdateConflict($rsold, &$rsnew)
    {
        // Enter your code here
        // To ignore conflict, set return value to false
        return true;
    }

    // Grid Inserting event
    public function gridInserting()
    {
        // Enter your code here
        // To reject grid insert, set return value to false
        return true;
    }

    // Grid Inserted event
    public function gridInserted($rsnew)
    {
        //Log("Grid Inserted");
    }

    // Grid Updating event
    public function gridUpdating($rsold)
    {
        // Enter your code here
        // To reject grid update, set return value to false
        return true;
    }

    // Grid Updated event
    public function gridUpdated($rsold, $rsnew)
    {
        //Log("Grid Updated");
    }

    // Row Deleting event
    public function rowDeleting(&$rs)
    {
        // Enter your code here
        // To cancel, set return value to False
        return true;
    }

    // Row Deleted event
    public function rowDeleted($rs)
    {
        //Log("Row Deleted");
    }

    // Email Sending event
    public function emailSending($email, $args)
    {
        //var_dump($email, $args); exit();
        return true;
    }

    // Lookup Selecting event
    public function lookupSelecting($fld, &$filter)
    {
        //var_dump($fld->Name, $fld->Lookup, $filter); // Uncomment to view the filter
        // Enter your code here
    }

    // Row Rendering event
    public function rowRendering()
    {
        // Enter your code here
    }

    // Row Rendered event
    public function rowRendered()
    {
        // To view properties of field class, use:
        //var_dump($this-><FieldName>);
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
