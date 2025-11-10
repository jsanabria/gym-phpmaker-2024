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
 * Table class for Salidas
 */
class Salidas extends DbTable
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
    public $Id;
    public $Tipo_Documento;
    public $_Username;
    public $Fecha;
    public $Cliente;
    public $Nro_Documento;
    public $Monto_Total;
    public $Alicuota_IVA;
    public $IVA;
    public $Total;
    public $Moneda;
    public $Tasa_Divisa;
    public $Tasa_USD;
    public $Nota;
    public $Pagado;
    public $Estatus;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $CurrentLanguage, $CurrentLocale;

        // Language object
        $Language = Container("app.language");
        $this->TableVar = "Salidas";
        $this->TableName = 'Salidas';
        $this->TableType = "TABLE";
        $this->ImportUseTransaction = $this->supportsTransaction() && Config("IMPORT_USE_TRANSACTION");
        $this->UseTransaction = $this->supportsTransaction() && Config("USE_TRANSACTION");

        // Update Table
        $this->UpdateTable = "Salidas";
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

        // Id
        $this->Id = new DbField(
            $this, // Table
            'x_Id', // Variable name
            'Id', // Name
            '`Id`', // Expression
            '`Id`', // Basic search expression
            19, // Type
            10, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Id`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'NO' // Edit Tag
        );
        $this->Id->InputTextType = "text";
        $this->Id->Raw = true;
        $this->Id->IsAutoIncrement = true; // Autoincrement field
        $this->Id->IsPrimaryKey = true; // Primary key field
        $this->Id->IsForeignKey = true; // Foreign key field
        $this->Id->Nullable = false; // NOT NULL field
        $this->Id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Id->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Id'] = &$this->Id;

        // Tipo_Documento
        $this->Tipo_Documento = new DbField(
            $this, // Table
            'x_Tipo_Documento', // Variable name
            'Tipo_Documento', // Name
            '`Tipo_Documento`', // Expression
            '`Tipo_Documento`', // Basic search expression
            200, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Tipo_Documento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Tipo_Documento->InputTextType = "text";
        $this->Tipo_Documento->IsForeignKey = true; // Foreign key field
        $this->Tipo_Documento->Required = true; // Required field
        $this->Tipo_Documento->setSelectMultiple(false); // Select one
        $this->Tipo_Documento->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Tipo_Documento->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Tipo_Documento->Lookup = new Lookup($this->Tipo_Documento, 'Salidas', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Tipo_Documento->OptionCount = 2;
        $this->Tipo_Documento->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tipo_Documento'] = &$this->Tipo_Documento;

        // Username
        $this->_Username = new DbField(
            $this, // Table
            'x__Username', // Variable name
            'Username', // Name
            '`Username`', // Expression
            '`Username`', // Basic search expression
            200, // Type
            30, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Username`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->_Username->InputTextType = "text";
        $this->_Username->Lookup = new Lookup($this->_Username, 'Usuario', false, 'username', ["nombre","","",""], '', '', [], [], [], [], [], [], false, '', '', "`nombre`");
        $this->_Username->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Username'] = &$this->_Username;

        // Fecha
        $this->Fecha = new DbField(
            $this, // Table
            'x_Fecha', // Variable name
            'Fecha', // Name
            '`Fecha`', // Expression
            CastDateFieldForLike("`Fecha`", 7, "DB"), // Basic search expression
            135, // Type
            19, // Size
            7, // Date/Time format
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
        $this->Fecha->DefaultErrorMessage = str_replace("%s", DateFormat(7), $Language->phrase("IncorrectDate"));
        $this->Fecha->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Fecha'] = &$this->Fecha;

        // Cliente
        $this->Cliente = new DbField(
            $this, // Table
            'x_Cliente', // Variable name
            'Cliente', // Name
            '`Cliente`', // Expression
            '`Cliente`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Cliente`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Cliente->InputTextType = "text";
        $this->Cliente->Raw = true;
        $this->Cliente->Required = true; // Required field
        $this->Cliente->setSelectMultiple(false); // Select one
        $this->Cliente->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Cliente->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Cliente->Lookup = new Lookup($this->Cliente, 'Cliente', false, 'Row_ID', ["Nombre","Apellido","Cedula",""], '', '', [], [], [], [], [], [], false, '`Nombre`', '', "CONCAT(COALESCE(`Nombre`, ''),'" . ValueSeparator(1, $this->Cliente) . "',COALESCE(`Apellido`,''),'" . ValueSeparator(2, $this->Cliente) . "',COALESCE(`Cedula`,''))");
        $this->Cliente->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Cliente->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Cliente'] = &$this->Cliente;

        // Nro_Documento
        $this->Nro_Documento = new DbField(
            $this, // Table
            'x_Nro_Documento', // Variable name
            'Nro_Documento', // Name
            '`Nro_Documento`', // Expression
            '`Nro_Documento`', // Basic search expression
            200, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Nro_Documento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Nro_Documento->InputTextType = "text";
        $this->Nro_Documento->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Nro_Documento'] = &$this->Nro_Documento;

        // Monto_Total
        $this->Monto_Total = new DbField(
            $this, // Table
            'x_Monto_Total', // Variable name
            'Monto_Total', // Name
            '`Monto_Total`', // Expression
            '`Monto_Total`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Monto_Total`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Monto_Total->InputTextType = "text";
        $this->Monto_Total->Raw = true;
        $this->Monto_Total->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Monto_Total->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Monto_Total'] = &$this->Monto_Total;

        // Alicuota_IVA
        $this->Alicuota_IVA = new DbField(
            $this, // Table
            'x_Alicuota_IVA', // Variable name
            'Alicuota_IVA', // Name
            '`Alicuota_IVA`', // Expression
            '`Alicuota_IVA`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Alicuota_IVA`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Alicuota_IVA->InputTextType = "text";
        $this->Alicuota_IVA->Raw = true;
        $this->Alicuota_IVA->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Alicuota_IVA->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Alicuota_IVA'] = &$this->Alicuota_IVA;

        // IVA
        $this->IVA = new DbField(
            $this, // Table
            'x_IVA', // Variable name
            'IVA', // Name
            '`IVA`', // Expression
            '`IVA`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`IVA`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->IVA->InputTextType = "text";
        $this->IVA->Raw = true;
        $this->IVA->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->IVA->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['IVA'] = &$this->IVA;

        // Total
        $this->Total = new DbField(
            $this, // Table
            'x_Total', // Variable name
            'Total', // Name
            '`Total`', // Expression
            '`Total`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Total`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Total->InputTextType = "text";
        $this->Total->Raw = true;
        $this->Total->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Total->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Total'] = &$this->Total;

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
            'SELECT' // Edit Tag
        );
        $this->Moneda->InputTextType = "text";
        $this->Moneda->Required = true; // Required field
        $this->Moneda->setSelectMultiple(false); // Select one
        $this->Moneda->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Moneda->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Moneda->Lookup = new Lookup($this->Moneda, 'Moneda', false, 'Abrevia', ["Nombre","Abrevia","",""], '', '', [], ["x_Tasa_Divisa"], [], [], [], [], false, '`Nombre`', '', "CONCAT(COALESCE(`Nombre`, ''),'" . ValueSeparator(1, $this->Moneda) . "',COALESCE(`Abrevia`,''))");
        $this->Moneda->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Moneda'] = &$this->Moneda;

        // Tasa_Divisa
        $this->Tasa_Divisa = new DbField(
            $this, // Table
            'x_Tasa_Divisa', // Variable name
            'Tasa_Divisa', // Name
            '`Tasa_Divisa`', // Expression
            '`Tasa_Divisa`', // Basic search expression
            5, // Type
            22, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Tasa_Divisa`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Tasa_Divisa->addMethod("getDefault", fn() => 0);
        $this->Tasa_Divisa->InputTextType = "text";
        $this->Tasa_Divisa->Raw = true;
        $this->Tasa_Divisa->setSelectMultiple(false); // Select one
        $this->Tasa_Divisa->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Tasa_Divisa->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Tasa_Divisa->Lookup = new Lookup($this->Tasa_Divisa, 'Tasa_Cambio', false, 'Tasa', ["Tasa","Fecha","Hora",""], '', '', ["x_Moneda"], [], ["Moneda"], ["x_Moneda"], [], [], false, '`Fecha` DESC', '', "CONCAT(COALESCE(`Tasa`, ''),'" . ValueSeparator(1, $this->Tasa_Divisa) . "',COALESCE(" . CastDateFieldForLike("`Fecha`", 7, "DB") . ",''),'" . ValueSeparator(2, $this->Tasa_Divisa) . "',COALESCE(" . CastDateFieldForLike("`Hora`", 4, "DB") . ",''))");
        $this->Tasa_Divisa->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Tasa_Divisa->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tasa_Divisa'] = &$this->Tasa_Divisa;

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
            'SELECT' // Edit Tag
        );
        $this->Tasa_USD->addMethod("getSelectFilter", fn() => "`Moneda` = '$'");
        $this->Tasa_USD->addMethod("getDefault", fn() => 0);
        $this->Tasa_USD->InputTextType = "text";
        $this->Tasa_USD->Raw = true;
        $this->Tasa_USD->Required = true; // Required field
        $this->Tasa_USD->setSelectMultiple(false); // Select one
        $this->Tasa_USD->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Tasa_USD->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Tasa_USD->Lookup = new Lookup($this->Tasa_USD, 'Tasa_Cambio', false, 'Tasa', ["Tasa","Fecha","Hora",""], '', '', [], [], [], [], [], [], false, '`Fecha` DESC', '', "CONCAT(COALESCE(`Tasa`, ''),'" . ValueSeparator(1, $this->Tasa_USD) . "',COALESCE(" . CastDateFieldForLike("`Fecha`", 7, "DB") . ",''),'" . ValueSeparator(2, $this->Tasa_USD) . "',COALESCE(" . CastDateFieldForLike("`Hora`", 4, "DB") . ",''))");
        $this->Tasa_USD->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Tasa_USD->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tasa_USD'] = &$this->Tasa_USD;

        // Nota
        $this->Nota = new DbField(
            $this, // Table
            'x_Nota', // Variable name
            'Nota', // Name
            '`Nota`', // Expression
            '`Nota`', // Basic search expression
            200, // Type
            150, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Nota`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXTAREA' // Edit Tag
        );
        $this->Nota->InputTextType = "text";
        $this->Nota->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Nota'] = &$this->Nota;

        // Pagado
        $this->Pagado = new DbField(
            $this, // Table
            'x_Pagado', // Variable name
            'Pagado', // Name
            '`Pagado`', // Expression
            '`Pagado`', // Basic search expression
            16, // Type
            1, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Pagado`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'CHECKBOX' // Edit Tag
        );
        $this->Pagado->InputTextType = "text";
        $this->Pagado->Raw = true;
        $this->Pagado->setDataType(DataType::BOOLEAN);
        $this->Pagado->Lookup = new Lookup($this->Pagado, 'Salidas', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Pagado->OptionCount = 2;
        $this->Pagado->DefaultErrorMessage = $Language->phrase("IncorrectField");
        $this->Pagado->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Pagado'] = &$this->Pagado;

        // Estatus
        $this->Estatus = new DbField(
            $this, // Table
            'x_Estatus', // Variable name
            'Estatus', // Name
            '`Estatus`', // Expression
            '`Estatus`', // Basic search expression
            200, // Type
            10, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Estatus`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Estatus->InputTextType = "text";
        $this->Estatus->Required = true; // Required field
        $this->Estatus->Lookup = new Lookup($this->Estatus, 'Salidas', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Estatus->OptionCount = 3;
        $this->Estatus->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Estatus'] = &$this->Estatus;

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

    // Current detail table name
    public function getCurrentDetailTable()
    {
        return Session(PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_DETAIL_TABLE")) ?? "";
    }

    public function setCurrentDetailTable($v)
    {
        $_SESSION[PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_DETAIL_TABLE")] = $v;
    }

    // Get detail url
    public function getDetailUrl()
    {
        // Detail url
        $detailUrl = "";
        if ($this->getCurrentDetailTable() == "Entradas_Salidas") {
            $detailUrl = Container("Entradas_Salidas")->getListUrl() . "?" . Config("TABLE_SHOW_MASTER") . "=" . $this->TableVar;
            $detailUrl .= "&" . GetForeignKeyUrl("fk_Tipo_Documento", $this->Tipo_Documento->CurrentValue);
            $detailUrl .= "&" . GetForeignKeyUrl("fk_Id", $this->Id->CurrentValue);
        }
        if ($this->getCurrentDetailTable() == "Salidas_Pagos") {
            $detailUrl = Container("Salidas_Pagos")->getListUrl() . "?" . Config("TABLE_SHOW_MASTER") . "=" . $this->TableVar;
            $detailUrl .= "&" . GetForeignKeyUrl("fk_Id", $this->Id->CurrentValue);
        }
        if ($detailUrl == "") {
            $detailUrl = "SalidasList";
        }
        return $detailUrl;
    }

    // Render X Axis for chart
    public function renderChartXAxis($chartVar, $chartRow)
    {
        return $chartRow;
    }

    // Get FROM clause
    public function getSqlFrom()
    {
        return ($this->SqlFrom != "") ? $this->SqlFrom : "Salidas";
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
            $this->Id->setDbValue($conn->lastInsertId());
            $rs['Id'] = $this->Id->DbValue;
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
            if (!isset($rs['Id']) && !EmptyValue($this->Id->CurrentValue)) {
                $rs['Id'] = $this->Id->CurrentValue;
            }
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
            if (array_key_exists('Id', $rs)) {
                AddFilter($where, QuotedName('Id', $this->Dbid) . '=' . QuotedValue($rs['Id'], $this->Id->DataType, $this->Dbid));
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

        // Cascade delete detail table 'Entradas_Salidas'
        $dtlrows = Container("Entradas_Salidas")->loadRs("`Tipo_Documento` = " . QuotedValue($rs['Tipo_Documento'], DataType::STRING, "DB") . " AND " . "`Id_Documento` = " . QuotedValue($rs['Id'], DataType::NUMBER, "DB"))->fetchAllAssociative();
        // Call Row Deleting event
        foreach ($dtlrows as $dtlrow) {
            $success = Container("Entradas_Salidas")->rowDeleting($dtlrow);
            if (!$success) {
                break;
            }
        }
        if ($success) {
            foreach ($dtlrows as $dtlrow) {
                $success = Container("Entradas_Salidas")->delete($dtlrow); // Delete
                if (!$success) {
                    break;
                }
            }
        }
        // Call Row Deleted event
        if ($success) {
            foreach ($dtlrows as $dtlrow) {
                Container("Entradas_Salidas")->rowDeleted($dtlrow);
            }
        }

        // Cascade delete detail table 'Salidas_Pagos'
        $dtlrows = Container("Salidas_Pagos")->loadRs("`Salida` = " . QuotedValue($rs['Id'], DataType::NUMBER, "DB"))->fetchAllAssociative();
        // Call Row Deleting event
        foreach ($dtlrows as $dtlrow) {
            $success = Container("Salidas_Pagos")->rowDeleting($dtlrow);
            if (!$success) {
                break;
            }
        }
        if ($success) {
            foreach ($dtlrows as $dtlrow) {
                $success = Container("Salidas_Pagos")->delete($dtlrow); // Delete
                if (!$success) {
                    break;
                }
            }
        }
        // Call Row Deleted event
        if ($success) {
            foreach ($dtlrows as $dtlrow) {
                Container("Salidas_Pagos")->rowDeleted($dtlrow);
            }
        }
        if ($success) {
            try {
                $success = $this->deleteSql($rs, $where, $curfilter)->executeStatement();
                $this->DbErrorMessage = "";
            } catch (\Exception $e) {
                $success = false;
                $this->DbErrorMessage = $e->getMessage();
            }
        }
        return $success;
    }

    // Load DbValue from result set or array
    protected function loadDbValues($row)
    {
        if (!is_array($row)) {
            return;
        }
        $this->Id->DbValue = $row['Id'];
        $this->Tipo_Documento->DbValue = $row['Tipo_Documento'];
        $this->_Username->DbValue = $row['Username'];
        $this->Fecha->DbValue = $row['Fecha'];
        $this->Cliente->DbValue = $row['Cliente'];
        $this->Nro_Documento->DbValue = $row['Nro_Documento'];
        $this->Monto_Total->DbValue = $row['Monto_Total'];
        $this->Alicuota_IVA->DbValue = $row['Alicuota_IVA'];
        $this->IVA->DbValue = $row['IVA'];
        $this->Total->DbValue = $row['Total'];
        $this->Moneda->DbValue = $row['Moneda'];
        $this->Tasa_Divisa->DbValue = $row['Tasa_Divisa'];
        $this->Tasa_USD->DbValue = $row['Tasa_USD'];
        $this->Nota->DbValue = $row['Nota'];
        $this->Pagado->DbValue = $row['Pagado'];
        $this->Estatus->DbValue = $row['Estatus'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`Id` = @Id@";
    }

    // Get Key
    public function getKey($current = false, $keySeparator = null)
    {
        $keys = [];
        $val = $current ? $this->Id->CurrentValue : $this->Id->OldValue;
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
                $this->Id->CurrentValue = $keys[0];
            } else {
                $this->Id->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null, $current = false)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('Id', $row) ? $row['Id'] : null;
        } else {
            $val = !EmptyValue($this->Id->OldValue) && !$current ? $this->Id->OldValue : $this->Id->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@Id@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("SalidasList");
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
            "SalidasView" => $Language->phrase("View"),
            "SalidasEdit" => $Language->phrase("Edit"),
            "SalidasAdd" => $Language->phrase("Add"),
            default => ""
        };
    }

    // Default route URL
    public function getDefaultRouteUrl()
    {
        return "SalidasList";
    }

    // API page name
    public function getApiPageName($action)
    {
        return match (strtolower($action)) {
            Config("API_VIEW_ACTION") => "SalidasView",
            Config("API_ADD_ACTION") => "SalidasAdd",
            Config("API_EDIT_ACTION") => "SalidasEdit",
            Config("API_DELETE_ACTION") => "SalidasDelete",
            Config("API_LIST_ACTION") => "SalidasList",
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
        return "SalidasList";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("SalidasView", $parm);
        } else {
            $url = $this->keyUrl("SalidasView", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "SalidasAdd?" . $parm;
        } else {
            $url = "SalidasAdd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("SalidasEdit", $parm);
        } else {
            $url = $this->keyUrl("SalidasEdit", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl("SalidasList", "action=edit");
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("SalidasAdd", $parm);
        } else {
            $url = $this->keyUrl("SalidasAdd", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl("SalidasList", "action=copy");
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl($parm = "")
    {
        if ($this->UseAjaxActions && ConvertToBool(Param("infinitescroll")) && CurrentPageID() == "list") {
            return $this->keyUrl(GetApiUrl(Config("API_DELETE_ACTION") . "/" . $this->TableVar));
        } else {
            return $this->keyUrl("SalidasDelete", $parm);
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
        $json .= "\"Id\":" . VarToJson($this->Id->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->Id->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->Id->CurrentValue);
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
            if (($keyValue = Param("Id") ?? Route("Id")) !== null) {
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
                $this->Id->CurrentValue = $key;
            } else {
                $this->Id->OldValue = $key;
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
        $this->Id->setDbValue($row['Id']);
        $this->Tipo_Documento->setDbValue($row['Tipo_Documento']);
        $this->_Username->setDbValue($row['Username']);
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Cliente->setDbValue($row['Cliente']);
        $this->Nro_Documento->setDbValue($row['Nro_Documento']);
        $this->Monto_Total->setDbValue($row['Monto_Total']);
        $this->Alicuota_IVA->setDbValue($row['Alicuota_IVA']);
        $this->IVA->setDbValue($row['IVA']);
        $this->Total->setDbValue($row['Total']);
        $this->Moneda->setDbValue($row['Moneda']);
        $this->Tasa_Divisa->setDbValue($row['Tasa_Divisa']);
        $this->Tasa_USD->setDbValue($row['Tasa_USD']);
        $this->Nota->setDbValue($row['Nota']);
        $this->Pagado->setDbValue($row['Pagado']);
        $this->Estatus->setDbValue($row['Estatus']);
    }

    // Render list content
    public function renderListContent($filter)
    {
        global $Response;
        $listPage = "SalidasList";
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

        // Id

        // Tipo_Documento

        // Username

        // Fecha

        // Cliente

        // Nro_Documento

        // Monto_Total

        // Alicuota_IVA

        // IVA

        // Total

        // Moneda

        // Tasa_Divisa

        // Tasa_USD

        // Nota

        // Pagado

        // Estatus

        // Id
        $this->Id->ViewValue = $this->Id->CurrentValue;

        // Tipo_Documento
        if (strval($this->Tipo_Documento->CurrentValue) != "") {
            $this->Tipo_Documento->ViewValue = $this->Tipo_Documento->optionCaption($this->Tipo_Documento->CurrentValue);
        } else {
            $this->Tipo_Documento->ViewValue = null;
        }

        // Username
        $this->_Username->ViewValue = $this->_Username->CurrentValue;
        $curVal = strval($this->_Username->CurrentValue);
        if ($curVal != "") {
            $this->_Username->ViewValue = $this->_Username->lookupCacheOption($curVal);
            if ($this->_Username->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->_Username->Lookup->getTable()->Fields["username"]->searchExpression(), "=", $curVal, $this->_Username->Lookup->getTable()->Fields["username"]->searchDataType(), "");
                $sqlWrk = $this->_Username->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->_Username->Lookup->renderViewRow($rswrk[0]);
                    $this->_Username->ViewValue = $this->_Username->displayValue($arwrk);
                } else {
                    $this->_Username->ViewValue = $this->_Username->CurrentValue;
                }
            }
        } else {
            $this->_Username->ViewValue = null;
        }

        // Fecha
        $this->Fecha->ViewValue = $this->Fecha->CurrentValue;
        $this->Fecha->ViewValue = FormatDateTime($this->Fecha->ViewValue, $this->Fecha->formatPattern());

        // Cliente
        $curVal = strval($this->Cliente->CurrentValue);
        if ($curVal != "") {
            $this->Cliente->ViewValue = $this->Cliente->lookupCacheOption($curVal);
            if ($this->Cliente->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Cliente->Lookup->getTable()->Fields["Row_ID"]->searchExpression(), "=", $curVal, $this->Cliente->Lookup->getTable()->Fields["Row_ID"]->searchDataType(), "");
                $sqlWrk = $this->Cliente->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Cliente->Lookup->renderViewRow($rswrk[0]);
                    $this->Cliente->ViewValue = $this->Cliente->displayValue($arwrk);
                } else {
                    $this->Cliente->ViewValue = FormatNumber($this->Cliente->CurrentValue, $this->Cliente->formatPattern());
                }
            }
        } else {
            $this->Cliente->ViewValue = null;
        }

        // Nro_Documento
        $this->Nro_Documento->ViewValue = $this->Nro_Documento->CurrentValue;

        // Monto_Total
        $this->Monto_Total->ViewValue = $this->Monto_Total->CurrentValue;
        $this->Monto_Total->ViewValue = FormatNumber($this->Monto_Total->ViewValue, $this->Monto_Total->formatPattern());

        // Alicuota_IVA
        $this->Alicuota_IVA->ViewValue = $this->Alicuota_IVA->CurrentValue;
        $this->Alicuota_IVA->ViewValue = FormatNumber($this->Alicuota_IVA->ViewValue, $this->Alicuota_IVA->formatPattern());

        // IVA
        $this->IVA->ViewValue = $this->IVA->CurrentValue;
        $this->IVA->ViewValue = FormatNumber($this->IVA->ViewValue, $this->IVA->formatPattern());

        // Total
        $this->Total->ViewValue = $this->Total->CurrentValue;
        $this->Total->ViewValue = FormatNumber($this->Total->ViewValue, $this->Total->formatPattern());

        // Moneda
        $curVal = strval($this->Moneda->CurrentValue);
        if ($curVal != "") {
            $this->Moneda->ViewValue = $this->Moneda->lookupCacheOption($curVal);
            if ($this->Moneda->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Moneda->Lookup->getTable()->Fields["Abrevia"]->searchExpression(), "=", $curVal, $this->Moneda->Lookup->getTable()->Fields["Abrevia"]->searchDataType(), "");
                $sqlWrk = $this->Moneda->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Moneda->Lookup->renderViewRow($rswrk[0]);
                    $this->Moneda->ViewValue = $this->Moneda->displayValue($arwrk);
                } else {
                    $this->Moneda->ViewValue = $this->Moneda->CurrentValue;
                }
            }
        } else {
            $this->Moneda->ViewValue = null;
        }

        // Tasa_Divisa
        $curVal = strval($this->Tasa_Divisa->CurrentValue);
        if ($curVal != "") {
            $this->Tasa_Divisa->ViewValue = $this->Tasa_Divisa->lookupCacheOption($curVal);
            if ($this->Tasa_Divisa->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Tasa_Divisa->Lookup->getTable()->Fields["Tasa"]->searchExpression(), "=", $curVal, $this->Tasa_Divisa->Lookup->getTable()->Fields["Tasa"]->searchDataType(), "");
                $sqlWrk = $this->Tasa_Divisa->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Tasa_Divisa->Lookup->renderViewRow($rswrk[0]);
                    $this->Tasa_Divisa->ViewValue = $this->Tasa_Divisa->displayValue($arwrk);
                } else {
                    $this->Tasa_Divisa->ViewValue = FormatNumber($this->Tasa_Divisa->CurrentValue, $this->Tasa_Divisa->formatPattern());
                }
            }
        } else {
            $this->Tasa_Divisa->ViewValue = null;
        }

        // Tasa_USD
        $curVal = strval($this->Tasa_USD->CurrentValue);
        if ($curVal != "") {
            $this->Tasa_USD->ViewValue = $this->Tasa_USD->lookupCacheOption($curVal);
            if ($this->Tasa_USD->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Tasa_USD->Lookup->getTable()->Fields["Tasa"]->searchExpression(), "=", $curVal, $this->Tasa_USD->Lookup->getTable()->Fields["Tasa"]->searchDataType(), "");
                $lookupFilter = $this->Tasa_USD->getSelectFilter($this); // PHP
                $sqlWrk = $this->Tasa_USD->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Tasa_USD->Lookup->renderViewRow($rswrk[0]);
                    $this->Tasa_USD->ViewValue = $this->Tasa_USD->displayValue($arwrk);
                } else {
                    $this->Tasa_USD->ViewValue = FormatNumber($this->Tasa_USD->CurrentValue, $this->Tasa_USD->formatPattern());
                }
            }
        } else {
            $this->Tasa_USD->ViewValue = null;
        }

        // Nota
        $this->Nota->ViewValue = $this->Nota->CurrentValue;

        // Pagado
        if (ConvertToBool($this->Pagado->CurrentValue)) {
            $this->Pagado->ViewValue = $this->Pagado->tagCaption(1) != "" ? $this->Pagado->tagCaption(1) : "SI";
        } else {
            $this->Pagado->ViewValue = $this->Pagado->tagCaption(2) != "" ? $this->Pagado->tagCaption(2) : "NO";
        }

        // Estatus
        $this->Estatus->ViewValue = $this->Estatus->CurrentValue;

        // Id
        $this->Id->HrefValue = "";
        $this->Id->TooltipValue = "";

        // Tipo_Documento
        $this->Tipo_Documento->HrefValue = "";
        $this->Tipo_Documento->TooltipValue = "";

        // Username
        $this->_Username->HrefValue = "";
        $this->_Username->TooltipValue = "";

        // Fecha
        $this->Fecha->HrefValue = "";
        $this->Fecha->TooltipValue = "";

        // Cliente
        $this->Cliente->HrefValue = "";
        $this->Cliente->TooltipValue = "";

        // Nro_Documento
        $this->Nro_Documento->HrefValue = "";
        $this->Nro_Documento->TooltipValue = "";

        // Monto_Total
        $this->Monto_Total->HrefValue = "";
        $this->Monto_Total->TooltipValue = "";

        // Alicuota_IVA
        $this->Alicuota_IVA->HrefValue = "";
        $this->Alicuota_IVA->TooltipValue = "";

        // IVA
        $this->IVA->HrefValue = "";
        $this->IVA->TooltipValue = "";

        // Total
        $this->Total->HrefValue = "";
        $this->Total->TooltipValue = "";

        // Moneda
        $this->Moneda->HrefValue = "";
        $this->Moneda->TooltipValue = "";

        // Tasa_Divisa
        $this->Tasa_Divisa->HrefValue = "";
        $this->Tasa_Divisa->TooltipValue = "";

        // Tasa_USD
        $this->Tasa_USD->HrefValue = "";
        $this->Tasa_USD->TooltipValue = "";

        // Nota
        $this->Nota->HrefValue = "";
        $this->Nota->TooltipValue = "";

        // Pagado
        $this->Pagado->HrefValue = "";
        $this->Pagado->TooltipValue = "";

        // Estatus
        $this->Estatus->HrefValue = "";
        $this->Estatus->TooltipValue = "";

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

        // Id
        $this->Id->setupEditAttributes();
        $this->Id->EditValue = $this->Id->CurrentValue;

        // Tipo_Documento
        $this->Tipo_Documento->setupEditAttributes();
        if (strval($this->Tipo_Documento->CurrentValue) != "") {
            $this->Tipo_Documento->EditValue = $this->Tipo_Documento->optionCaption($this->Tipo_Documento->CurrentValue);
        } else {
            $this->Tipo_Documento->EditValue = null;
        }

        // Username
        $this->_Username->setupEditAttributes();
        if (!$this->_Username->Raw) {
            $this->_Username->CurrentValue = HtmlDecode($this->_Username->CurrentValue);
        }
        $this->_Username->EditValue = $this->_Username->CurrentValue;
        $this->_Username->PlaceHolder = RemoveHtml($this->_Username->caption());

        // Fecha
        $this->Fecha->setupEditAttributes();
        $this->Fecha->EditValue = FormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Fecha->PlaceHolder = RemoveHtml($this->Fecha->caption());

        // Cliente
        $this->Cliente->setupEditAttributes();
        $this->Cliente->PlaceHolder = RemoveHtml($this->Cliente->caption());

        // Nro_Documento
        $this->Nro_Documento->setupEditAttributes();
        if (!$this->Nro_Documento->Raw) {
            $this->Nro_Documento->CurrentValue = HtmlDecode($this->Nro_Documento->CurrentValue);
        }
        $this->Nro_Documento->EditValue = $this->Nro_Documento->CurrentValue;
        $this->Nro_Documento->PlaceHolder = RemoveHtml($this->Nro_Documento->caption());

        // Monto_Total
        $this->Monto_Total->setupEditAttributes();
        $this->Monto_Total->EditValue = $this->Monto_Total->CurrentValue;
        $this->Monto_Total->PlaceHolder = RemoveHtml($this->Monto_Total->caption());
        if (strval($this->Monto_Total->EditValue) != "" && is_numeric($this->Monto_Total->EditValue)) {
            $this->Monto_Total->EditValue = FormatNumber($this->Monto_Total->EditValue, null);
        }

        // Alicuota_IVA
        $this->Alicuota_IVA->setupEditAttributes();
        $this->Alicuota_IVA->EditValue = $this->Alicuota_IVA->CurrentValue;
        $this->Alicuota_IVA->PlaceHolder = RemoveHtml($this->Alicuota_IVA->caption());
        if (strval($this->Alicuota_IVA->EditValue) != "" && is_numeric($this->Alicuota_IVA->EditValue)) {
            $this->Alicuota_IVA->EditValue = FormatNumber($this->Alicuota_IVA->EditValue, null);
        }

        // IVA
        $this->IVA->setupEditAttributes();
        $this->IVA->EditValue = $this->IVA->CurrentValue;
        $this->IVA->PlaceHolder = RemoveHtml($this->IVA->caption());
        if (strval($this->IVA->EditValue) != "" && is_numeric($this->IVA->EditValue)) {
            $this->IVA->EditValue = FormatNumber($this->IVA->EditValue, null);
        }

        // Total
        $this->Total->setupEditAttributes();
        $this->Total->EditValue = $this->Total->CurrentValue;
        $this->Total->PlaceHolder = RemoveHtml($this->Total->caption());
        if (strval($this->Total->EditValue) != "" && is_numeric($this->Total->EditValue)) {
            $this->Total->EditValue = FormatNumber($this->Total->EditValue, null);
        }

        // Moneda
        $this->Moneda->setupEditAttributes();
        $this->Moneda->PlaceHolder = RemoveHtml($this->Moneda->caption());

        // Tasa_Divisa
        $this->Tasa_Divisa->setupEditAttributes();
        $this->Tasa_Divisa->PlaceHolder = RemoveHtml($this->Tasa_Divisa->caption());

        // Tasa_USD
        $this->Tasa_USD->setupEditAttributes();
        $this->Tasa_USD->PlaceHolder = RemoveHtml($this->Tasa_USD->caption());

        // Nota
        $this->Nota->setupEditAttributes();
        $this->Nota->EditValue = $this->Nota->CurrentValue;
        $this->Nota->PlaceHolder = RemoveHtml($this->Nota->caption());

        // Pagado
        $this->Pagado->EditValue = $this->Pagado->options(false);
        $this->Pagado->PlaceHolder = RemoveHtml($this->Pagado->caption());

        // Estatus
        $this->Estatus->setupEditAttributes();
        if (!$this->Estatus->Raw) {
            $this->Estatus->CurrentValue = HtmlDecode($this->Estatus->CurrentValue);
        }
        $this->Estatus->EditValue = $this->Estatus->CurrentValue;
        $this->Estatus->PlaceHolder = RemoveHtml($this->Estatus->caption());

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
                    $doc->exportCaption($this->Id);
                    $doc->exportCaption($this->Tipo_Documento);
                    $doc->exportCaption($this->_Username);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Cliente);
                    $doc->exportCaption($this->Nro_Documento);
                    $doc->exportCaption($this->Monto_Total);
                    $doc->exportCaption($this->Alicuota_IVA);
                    $doc->exportCaption($this->IVA);
                    $doc->exportCaption($this->Total);
                    $doc->exportCaption($this->Moneda);
                    $doc->exportCaption($this->Tasa_Divisa);
                    $doc->exportCaption($this->Tasa_USD);
                    $doc->exportCaption($this->Nota);
                    $doc->exportCaption($this->Pagado);
                } else {
                    $doc->exportCaption($this->Id);
                    $doc->exportCaption($this->Tipo_Documento);
                    $doc->exportCaption($this->_Username);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Cliente);
                    $doc->exportCaption($this->Nro_Documento);
                    $doc->exportCaption($this->Monto_Total);
                    $doc->exportCaption($this->Alicuota_IVA);
                    $doc->exportCaption($this->IVA);
                    $doc->exportCaption($this->Total);
                    $doc->exportCaption($this->Moneda);
                    $doc->exportCaption($this->Tasa_Divisa);
                    $doc->exportCaption($this->Tasa_USD);
                    $doc->exportCaption($this->Nota);
                    $doc->exportCaption($this->Pagado);
                    $doc->exportCaption($this->Estatus);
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
                        $doc->exportField($this->Id);
                        $doc->exportField($this->Tipo_Documento);
                        $doc->exportField($this->_Username);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Cliente);
                        $doc->exportField($this->Nro_Documento);
                        $doc->exportField($this->Monto_Total);
                        $doc->exportField($this->Alicuota_IVA);
                        $doc->exportField($this->IVA);
                        $doc->exportField($this->Total);
                        $doc->exportField($this->Moneda);
                        $doc->exportField($this->Tasa_Divisa);
                        $doc->exportField($this->Tasa_USD);
                        $doc->exportField($this->Nota);
                        $doc->exportField($this->Pagado);
                    } else {
                        $doc->exportField($this->Id);
                        $doc->exportField($this->Tipo_Documento);
                        $doc->exportField($this->_Username);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Cliente);
                        $doc->exportField($this->Nro_Documento);
                        $doc->exportField($this->Monto_Total);
                        $doc->exportField($this->Alicuota_IVA);
                        $doc->exportField($this->IVA);
                        $doc->exportField($this->Total);
                        $doc->exportField($this->Moneda);
                        $doc->exportField($this->Tasa_Divisa);
                        $doc->exportField($this->Tasa_USD);
                        $doc->exportField($this->Nota);
                        $doc->exportField($this->Pagado);
                        $doc->exportField($this->Estatus);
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

        /*** Se obtiene la tasa de día en USD ***/
        $sql = "SELECT Tasa, Fecha, Hora 
                FROM Tasa_Cambio 
                WHERE Moneda = '$' AND Anulado = 0 ORDER BY Fecha DESC, Hora DESC LIMIT 1;";
        $row = ExecuteRow($sql); 
        $moneda = $row["Tasa"];
        $rsnew["Tasa_USD"] = $moneda;

        /*** Se obtiene la moneda de curso legal o funcional ***/
        // $sql = "SELECT Abrevia FROM Moneda WHERE Funcional = 1;"; 
        $sql = "SELECT Abrevia FROM Moneda WHERE Abrevia = '$';"; 
        $row = ExecuteRow($sql); 
        $moneda = $row["Abrevia"];
        $rsnew["Moneda"] = $moneda;

        /*** Se guardar la tasa en la moneda funcional ***/
        $sql = "SELECT Tasa, Fecha, Hora FROM Tasa_Cambio 
                WHERE Moneda = '$moneda' AND Anulado = 0 ORDER BY Fecha DESC, Hora DESC LIMIT 1;"; 
        $row = ExecuteRow($sql); 
        $tasa = floatval($row["Tasa"]);
        $rsnew["Tasa_Divisa"] = $tasa;

        /*** Se obtiene el consecutivo del documento ***/
        $sql = "SELECT IFNULL(MAX(CAST(IFNULL(Nro_Documento, 0) AS UNSIGNED)), 0) AS consecutivo 
                FROM Entradas WHERE Tipo_Documento = '" . $rsnew["Tipo_Documento"] . "';";
        $row = ExecuteRow($sql); 
        $consecutivo = intval($row["consecutivo"]) + 1;
        $nro_documento = str_pad($consecutivo, 7, "0", STR_PAD_LEFT);
        $rsnew["Nro_Documento"] = "$nro_documento";
        $rsnew["Username"] = CurrentUserName();
        $rsnew["Fecha"] = date("Y-m-d");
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
