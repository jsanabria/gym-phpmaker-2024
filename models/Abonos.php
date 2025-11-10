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
 * Table class for Abonos
 */
class Abonos extends DbTable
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
    public $Id;
    public $Cliente;
    public $Fecha;
    public $Metodo_Pago;
    public $Referencia;
    public $Reverso;
    public $Monto_Moneda;
    public $Moneda;
    public $Tasa_Moneda;
    public $Monto_bs;
    public $Tasa_usd;
    public $Monto_usd;
    public $Saldo;
    public $Nota;
    public $_Username;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $CurrentLanguage, $CurrentLocale;

        // Language object
        $Language = Container("app.language");
        $this->TableVar = "Abonos";
        $this->TableName = 'Abonos';
        $this->TableType = "TABLE";
        $this->ImportUseTransaction = $this->supportsTransaction() && Config("IMPORT_USE_TRANSACTION");
        $this->UseTransaction = $this->supportsTransaction() && Config("USE_TRANSACTION");

        // Update Table
        $this->UpdateTable = "Abonos";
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
            21, // Type
            20, // Size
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
        $this->Id->Nullable = false; // NOT NULL field
        $this->Id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Id->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Id'] = &$this->Id;

        // Cliente
        $this->Cliente = new DbField(
            $this, // Table
            'x_Cliente', // Variable name
            'Cliente', // Name
            '`Cliente`', // Expression
            '`Cliente`', // Basic search expression
            19, // Type
            10, // Size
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

        // Fecha
        $this->Fecha = new DbField(
            $this, // Table
            'x_Fecha', // Variable name
            'Fecha', // Name
            '`Fecha`', // Expression
            CastDateFieldForLike("`Fecha`", 7, "DB"), // Basic search expression
            133, // Type
            10, // Size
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

        // Metodo_Pago
        $this->Metodo_Pago = new DbField(
            $this, // Table
            'x_Metodo_Pago', // Variable name
            'Metodo_Pago', // Name
            '`Metodo_Pago`', // Expression
            '`Metodo_Pago`', // Basic search expression
            200, // Type
            10, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Metodo_Pago`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Metodo_Pago->addMethod("getSelectFilter", fn() => CurrentPageID() == "add" ? "`abono` = 0" : "");
        $this->Metodo_Pago->InputTextType = "text";
        $this->Metodo_Pago->Required = true; // Required field
        $this->Metodo_Pago->setSelectMultiple(false); // Select one
        $this->Metodo_Pago->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Metodo_Pago->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Metodo_Pago->Lookup = new Lookup($this->Metodo_Pago, 'Metodo_Pago', false, 'Codigo', ["Nombre","","",""], '', '', [], [], [], [], [], [], false, '`Nombre`', '', "`Nombre`");
        $this->Metodo_Pago->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Metodo_Pago'] = &$this->Metodo_Pago;

        // Referencia
        $this->Referencia = new DbField(
            $this, // Table
            'x_Referencia', // Variable name
            'Referencia', // Name
            '`Referencia`', // Expression
            '`Referencia`', // Basic search expression
            200, // Type
            20, // Size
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

        // Reverso
        $this->Reverso = new DbField(
            $this, // Table
            'x_Reverso', // Variable name
            'Reverso', // Name
            '`Reverso`', // Expression
            '`Reverso`', // Basic search expression
            200, // Type
            1, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Reverso`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Reverso->addMethod("getDefault", fn() => "N");
        $this->Reverso->InputTextType = "text";
        $this->Reverso->Raw = true;
        $this->Reverso->Required = true; // Required field
        $this->Reverso->setSelectMultiple(false); // Select one
        $this->Reverso->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Reverso->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Reverso->Lookup = new Lookup($this->Reverso, 'Abonos', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Reverso->OptionCount = 2;
        $this->Reverso->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Reverso'] = &$this->Reverso;

        // Monto_Moneda
        $this->Monto_Moneda = new DbField(
            $this, // Table
            'x_Monto_Moneda', // Variable name
            'Monto_Moneda', // Name
            '`Monto_Moneda`', // Expression
            '`Monto_Moneda`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Monto_Moneda`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Monto_Moneda->InputTextType = "text";
        $this->Monto_Moneda->Raw = true;
        $this->Monto_Moneda->Required = true; // Required field
        $this->Monto_Moneda->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Monto_Moneda->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Monto_Moneda'] = &$this->Monto_Moneda;

        // Moneda
        $this->Moneda = new DbField(
            $this, // Table
            'x_Moneda', // Variable name
            'Moneda', // Name
            '`Moneda`', // Expression
            '`Moneda`', // Basic search expression
            200, // Type
            6, // Size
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
        $this->Moneda->Lookup = new Lookup($this->Moneda, 'Moneda', false, 'Abrevia', ["Nombre","Abrevia","",""], '', '', [], [], [], [], [], [], false, '`Abrevia`', '', "CONCAT(COALESCE(`Nombre`, ''),'" . ValueSeparator(1, $this->Moneda) . "',COALESCE(`Abrevia`,''))");
        $this->Moneda->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Moneda'] = &$this->Moneda;

        // Tasa_Moneda
        $this->Tasa_Moneda = new DbField(
            $this, // Table
            'x_Tasa_Moneda', // Variable name
            'Tasa_Moneda', // Name
            '`Tasa_Moneda`', // Expression
            '`Tasa_Moneda`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Tasa_Moneda`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Tasa_Moneda->InputTextType = "text";
        $this->Tasa_Moneda->Raw = true;
        $this->Tasa_Moneda->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Tasa_Moneda->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tasa_Moneda'] = &$this->Tasa_Moneda;

        // Monto_bs
        $this->Monto_bs = new DbField(
            $this, // Table
            'x_Monto_bs', // Variable name
            'Monto_bs', // Name
            '`Monto_bs`', // Expression
            '`Monto_bs`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Monto_bs`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Monto_bs->InputTextType = "text";
        $this->Monto_bs->Raw = true;
        $this->Monto_bs->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Monto_bs->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Monto_bs'] = &$this->Monto_bs;

        // Tasa_usd
        $this->Tasa_usd = new DbField(
            $this, // Table
            'x_Tasa_usd', // Variable name
            'Tasa_usd', // Name
            '`Tasa_usd`', // Expression
            '`Tasa_usd`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Tasa_usd`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Tasa_usd->InputTextType = "text";
        $this->Tasa_usd->Raw = true;
        $this->Tasa_usd->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Tasa_usd->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tasa_usd'] = &$this->Tasa_usd;

        // Monto_usd
        $this->Monto_usd = new DbField(
            $this, // Table
            'x_Monto_usd', // Variable name
            'Monto_usd', // Name
            '`Monto_usd`', // Expression
            '`Monto_usd`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Monto_usd`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Monto_usd->InputTextType = "text";
        $this->Monto_usd->Raw = true;
        $this->Monto_usd->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Monto_usd->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Monto_usd'] = &$this->Monto_usd;

        // Saldo
        $this->Saldo = new DbField(
            $this, // Table
            'x_Saldo', // Variable name
            'Saldo', // Name
            '`Saldo`', // Expression
            '`Saldo`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Saldo`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Saldo->InputTextType = "text";
        $this->Saldo->Raw = true;
        $this->Saldo->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Saldo->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Saldo'] = &$this->Saldo;

        // Nota
        $this->Nota = new DbField(
            $this, // Table
            'x_Nota', // Variable name
            'Nota', // Name
            '`Nota`', // Expression
            '`Nota`', // Basic search expression
            200, // Type
            250, // Size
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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "Abonos";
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
            if (!isset($rs['Id']) && !EmptyValue($this->Id->CurrentValue)) {
                $rs['Id'] = $this->Id->CurrentValue;
            }
        }
        if ($success && $this->AuditTrailOnEdit && $rsold) {
            $rsaudit = $rs;
            $fldname = 'Id';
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
        $this->Id->DbValue = $row['Id'];
        $this->Cliente->DbValue = $row['Cliente'];
        $this->Fecha->DbValue = $row['Fecha'];
        $this->Metodo_Pago->DbValue = $row['Metodo_Pago'];
        $this->Referencia->DbValue = $row['Referencia'];
        $this->Reverso->DbValue = $row['Reverso'];
        $this->Monto_Moneda->DbValue = $row['Monto_Moneda'];
        $this->Moneda->DbValue = $row['Moneda'];
        $this->Tasa_Moneda->DbValue = $row['Tasa_Moneda'];
        $this->Monto_bs->DbValue = $row['Monto_bs'];
        $this->Tasa_usd->DbValue = $row['Tasa_usd'];
        $this->Monto_usd->DbValue = $row['Monto_usd'];
        $this->Saldo->DbValue = $row['Saldo'];
        $this->Nota->DbValue = $row['Nota'];
        $this->_Username->DbValue = $row['Username'];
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
        return $_SESSION[$name] ?? GetUrl("AbonosList");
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
            "AbonosView" => $Language->phrase("View"),
            "AbonosEdit" => $Language->phrase("Edit"),
            "AbonosAdd" => $Language->phrase("Add"),
            default => ""
        };
    }

    // Default route URL
    public function getDefaultRouteUrl()
    {
        return "AbonosList";
    }

    // API page name
    public function getApiPageName($action)
    {
        return match (strtolower($action)) {
            Config("API_VIEW_ACTION") => "AbonosView",
            Config("API_ADD_ACTION") => "AbonosAdd",
            Config("API_EDIT_ACTION") => "AbonosEdit",
            Config("API_DELETE_ACTION") => "AbonosDelete",
            Config("API_LIST_ACTION") => "AbonosList",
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
        return "AbonosList";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("AbonosView", $parm);
        } else {
            $url = $this->keyUrl("AbonosView", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "AbonosAdd?" . $parm;
        } else {
            $url = "AbonosAdd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("AbonosEdit", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl("AbonosList", "action=edit");
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        $url = $this->keyUrl("AbonosAdd", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl("AbonosList", "action=copy");
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl($parm = "")
    {
        if ($this->UseAjaxActions && ConvertToBool(Param("infinitescroll")) && CurrentPageID() == "list") {
            return $this->keyUrl(GetApiUrl(Config("API_DELETE_ACTION") . "/" . $this->TableVar));
        } else {
            return $this->keyUrl("AbonosDelete", $parm);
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
        $this->Cliente->setDbValue($row['Cliente']);
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Metodo_Pago->setDbValue($row['Metodo_Pago']);
        $this->Referencia->setDbValue($row['Referencia']);
        $this->Reverso->setDbValue($row['Reverso']);
        $this->Monto_Moneda->setDbValue($row['Monto_Moneda']);
        $this->Moneda->setDbValue($row['Moneda']);
        $this->Tasa_Moneda->setDbValue($row['Tasa_Moneda']);
        $this->Monto_bs->setDbValue($row['Monto_bs']);
        $this->Tasa_usd->setDbValue($row['Tasa_usd']);
        $this->Monto_usd->setDbValue($row['Monto_usd']);
        $this->Saldo->setDbValue($row['Saldo']);
        $this->Nota->setDbValue($row['Nota']);
        $this->_Username->setDbValue($row['Username']);
    }

    // Render list content
    public function renderListContent($filter)
    {
        global $Response;
        $listPage = "AbonosList";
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

        // Cliente

        // Fecha

        // Metodo_Pago

        // Referencia

        // Reverso

        // Monto_Moneda

        // Moneda

        // Tasa_Moneda

        // Monto_bs

        // Tasa_usd

        // Monto_usd

        // Saldo

        // Nota

        // Username

        // Id
        $this->Id->ViewValue = $this->Id->CurrentValue;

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

        // Fecha
        $this->Fecha->ViewValue = $this->Fecha->CurrentValue;
        $this->Fecha->ViewValue = FormatDateTime($this->Fecha->ViewValue, $this->Fecha->formatPattern());

        // Metodo_Pago
        $curVal = strval($this->Metodo_Pago->CurrentValue);
        if ($curVal != "") {
            $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->lookupCacheOption($curVal);
            if ($this->Metodo_Pago->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Metodo_Pago->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Metodo_Pago->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                $lookupFilter = $this->Metodo_Pago->getSelectFilter($this); // PHP
                $sqlWrk = $this->Metodo_Pago->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Metodo_Pago->Lookup->renderViewRow($rswrk[0]);
                    $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->displayValue($arwrk);
                } else {
                    $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->CurrentValue;
                }
            }
        } else {
            $this->Metodo_Pago->ViewValue = null;
        }

        // Referencia
        $this->Referencia->ViewValue = $this->Referencia->CurrentValue;

        // Reverso
        if (strval($this->Reverso->CurrentValue) != "") {
            $this->Reverso->ViewValue = $this->Reverso->optionCaption($this->Reverso->CurrentValue);
        } else {
            $this->Reverso->ViewValue = null;
        }

        // Monto_Moneda
        $this->Monto_Moneda->ViewValue = $this->Monto_Moneda->CurrentValue;
        $this->Monto_Moneda->ViewValue = FormatNumber($this->Monto_Moneda->ViewValue, $this->Monto_Moneda->formatPattern());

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

        // Tasa_Moneda
        $this->Tasa_Moneda->ViewValue = $this->Tasa_Moneda->CurrentValue;
        $this->Tasa_Moneda->ViewValue = FormatNumber($this->Tasa_Moneda->ViewValue, $this->Tasa_Moneda->formatPattern());

        // Monto_bs
        $this->Monto_bs->ViewValue = $this->Monto_bs->CurrentValue;
        $this->Monto_bs->ViewValue = FormatNumber($this->Monto_bs->ViewValue, $this->Monto_bs->formatPattern());

        // Tasa_usd
        $this->Tasa_usd->ViewValue = $this->Tasa_usd->CurrentValue;
        $this->Tasa_usd->ViewValue = FormatNumber($this->Tasa_usd->ViewValue, $this->Tasa_usd->formatPattern());

        // Monto_usd
        $this->Monto_usd->ViewValue = $this->Monto_usd->CurrentValue;
        $this->Monto_usd->ViewValue = FormatNumber($this->Monto_usd->ViewValue, $this->Monto_usd->formatPattern());

        // Saldo
        $this->Saldo->ViewValue = $this->Saldo->CurrentValue;
        $this->Saldo->ViewValue = FormatNumber($this->Saldo->ViewValue, $this->Saldo->formatPattern());

        // Nota
        $this->Nota->ViewValue = $this->Nota->CurrentValue;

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

        // Id
        $this->Id->HrefValue = "";
        $this->Id->TooltipValue = "";

        // Cliente
        $this->Cliente->HrefValue = "";
        $this->Cliente->TooltipValue = "";

        // Fecha
        $this->Fecha->HrefValue = "";
        $this->Fecha->TooltipValue = "";

        // Metodo_Pago
        $this->Metodo_Pago->HrefValue = "";
        $this->Metodo_Pago->TooltipValue = "";

        // Referencia
        $this->Referencia->HrefValue = "";
        $this->Referencia->TooltipValue = "";

        // Reverso
        $this->Reverso->HrefValue = "";
        $this->Reverso->TooltipValue = "";

        // Monto_Moneda
        $this->Monto_Moneda->HrefValue = "";
        $this->Monto_Moneda->TooltipValue = "";

        // Moneda
        $this->Moneda->HrefValue = "";
        $this->Moneda->TooltipValue = "";

        // Tasa_Moneda
        $this->Tasa_Moneda->HrefValue = "";
        $this->Tasa_Moneda->TooltipValue = "";

        // Monto_bs
        $this->Monto_bs->HrefValue = "";
        $this->Monto_bs->TooltipValue = "";

        // Tasa_usd
        $this->Tasa_usd->HrefValue = "";
        $this->Tasa_usd->TooltipValue = "";

        // Monto_usd
        $this->Monto_usd->HrefValue = "";
        $this->Monto_usd->TooltipValue = "";

        // Saldo
        $this->Saldo->HrefValue = "";
        $this->Saldo->TooltipValue = "";

        // Nota
        $this->Nota->HrefValue = "";
        $this->Nota->TooltipValue = "";

        // Username
        $this->_Username->HrefValue = "";
        $this->_Username->TooltipValue = "";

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

        // Cliente
        $this->Cliente->setupEditAttributes();
        $this->Cliente->PlaceHolder = RemoveHtml($this->Cliente->caption());

        // Fecha
        $this->Fecha->setupEditAttributes();
        $this->Fecha->EditValue = FormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Fecha->PlaceHolder = RemoveHtml($this->Fecha->caption());

        // Metodo_Pago
        $this->Metodo_Pago->setupEditAttributes();
        $this->Metodo_Pago->PlaceHolder = RemoveHtml($this->Metodo_Pago->caption());

        // Referencia
        $this->Referencia->setupEditAttributes();
        if (!$this->Referencia->Raw) {
            $this->Referencia->CurrentValue = HtmlDecode($this->Referencia->CurrentValue);
        }
        $this->Referencia->EditValue = $this->Referencia->CurrentValue;
        $this->Referencia->PlaceHolder = RemoveHtml($this->Referencia->caption());

        // Reverso
        $this->Reverso->setupEditAttributes();
        $this->Reverso->EditValue = $this->Reverso->options(true);
        $this->Reverso->PlaceHolder = RemoveHtml($this->Reverso->caption());

        // Monto_Moneda
        $this->Monto_Moneda->setupEditAttributes();
        $this->Monto_Moneda->EditValue = $this->Monto_Moneda->CurrentValue;
        $this->Monto_Moneda->PlaceHolder = RemoveHtml($this->Monto_Moneda->caption());
        if (strval($this->Monto_Moneda->EditValue) != "" && is_numeric($this->Monto_Moneda->EditValue)) {
            $this->Monto_Moneda->EditValue = FormatNumber($this->Monto_Moneda->EditValue, null);
        }

        // Moneda
        $this->Moneda->setupEditAttributes();
        $this->Moneda->PlaceHolder = RemoveHtml($this->Moneda->caption());

        // Tasa_Moneda
        $this->Tasa_Moneda->setupEditAttributes();
        $this->Tasa_Moneda->EditValue = $this->Tasa_Moneda->CurrentValue;
        $this->Tasa_Moneda->PlaceHolder = RemoveHtml($this->Tasa_Moneda->caption());
        if (strval($this->Tasa_Moneda->EditValue) != "" && is_numeric($this->Tasa_Moneda->EditValue)) {
            $this->Tasa_Moneda->EditValue = FormatNumber($this->Tasa_Moneda->EditValue, null);
        }

        // Monto_bs
        $this->Monto_bs->setupEditAttributes();
        $this->Monto_bs->EditValue = $this->Monto_bs->CurrentValue;
        $this->Monto_bs->PlaceHolder = RemoveHtml($this->Monto_bs->caption());
        if (strval($this->Monto_bs->EditValue) != "" && is_numeric($this->Monto_bs->EditValue)) {
            $this->Monto_bs->EditValue = FormatNumber($this->Monto_bs->EditValue, null);
        }

        // Tasa_usd
        $this->Tasa_usd->setupEditAttributes();
        $this->Tasa_usd->EditValue = $this->Tasa_usd->CurrentValue;
        $this->Tasa_usd->PlaceHolder = RemoveHtml($this->Tasa_usd->caption());
        if (strval($this->Tasa_usd->EditValue) != "" && is_numeric($this->Tasa_usd->EditValue)) {
            $this->Tasa_usd->EditValue = FormatNumber($this->Tasa_usd->EditValue, null);
        }

        // Monto_usd
        $this->Monto_usd->setupEditAttributes();
        $this->Monto_usd->EditValue = $this->Monto_usd->CurrentValue;
        $this->Monto_usd->PlaceHolder = RemoveHtml($this->Monto_usd->caption());
        if (strval($this->Monto_usd->EditValue) != "" && is_numeric($this->Monto_usd->EditValue)) {
            $this->Monto_usd->EditValue = FormatNumber($this->Monto_usd->EditValue, null);
        }

        // Saldo
        $this->Saldo->setupEditAttributes();
        $this->Saldo->EditValue = $this->Saldo->CurrentValue;
        $this->Saldo->PlaceHolder = RemoveHtml($this->Saldo->caption());
        if (strval($this->Saldo->EditValue) != "" && is_numeric($this->Saldo->EditValue)) {
            $this->Saldo->EditValue = FormatNumber($this->Saldo->EditValue, null);
        }

        // Nota
        $this->Nota->setupEditAttributes();
        if (!$this->Nota->Raw) {
            $this->Nota->CurrentValue = HtmlDecode($this->Nota->CurrentValue);
        }
        $this->Nota->EditValue = $this->Nota->CurrentValue;
        $this->Nota->PlaceHolder = RemoveHtml($this->Nota->caption());

        // Username
        $this->_Username->setupEditAttributes();
        if (!$this->_Username->Raw) {
            $this->_Username->CurrentValue = HtmlDecode($this->_Username->CurrentValue);
        }
        $this->_Username->EditValue = $this->_Username->CurrentValue;
        $this->_Username->PlaceHolder = RemoveHtml($this->_Username->caption());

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
                    $doc->exportCaption($this->Cliente);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Metodo_Pago);
                    $doc->exportCaption($this->Referencia);
                    $doc->exportCaption($this->Reverso);
                    $doc->exportCaption($this->Monto_Moneda);
                    $doc->exportCaption($this->Moneda);
                    $doc->exportCaption($this->Tasa_Moneda);
                    $doc->exportCaption($this->Monto_bs);
                    $doc->exportCaption($this->Tasa_usd);
                    $doc->exportCaption($this->Monto_usd);
                    $doc->exportCaption($this->Saldo);
                    $doc->exportCaption($this->Nota);
                    $doc->exportCaption($this->_Username);
                } else {
                    $doc->exportCaption($this->Id);
                    $doc->exportCaption($this->Cliente);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Metodo_Pago);
                    $doc->exportCaption($this->Referencia);
                    $doc->exportCaption($this->Reverso);
                    $doc->exportCaption($this->Monto_Moneda);
                    $doc->exportCaption($this->Moneda);
                    $doc->exportCaption($this->Tasa_Moneda);
                    $doc->exportCaption($this->Monto_bs);
                    $doc->exportCaption($this->Tasa_usd);
                    $doc->exportCaption($this->Monto_usd);
                    $doc->exportCaption($this->Saldo);
                    $doc->exportCaption($this->Nota);
                    $doc->exportCaption($this->_Username);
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
                        $doc->exportField($this->Cliente);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Metodo_Pago);
                        $doc->exportField($this->Referencia);
                        $doc->exportField($this->Reverso);
                        $doc->exportField($this->Monto_Moneda);
                        $doc->exportField($this->Moneda);
                        $doc->exportField($this->Tasa_Moneda);
                        $doc->exportField($this->Monto_bs);
                        $doc->exportField($this->Tasa_usd);
                        $doc->exportField($this->Monto_usd);
                        $doc->exportField($this->Saldo);
                        $doc->exportField($this->Nota);
                        $doc->exportField($this->_Username);
                    } else {
                        $doc->exportField($this->Id);
                        $doc->exportField($this->Cliente);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Metodo_Pago);
                        $doc->exportField($this->Referencia);
                        $doc->exportField($this->Reverso);
                        $doc->exportField($this->Monto_Moneda);
                        $doc->exportField($this->Moneda);
                        $doc->exportField($this->Tasa_Moneda);
                        $doc->exportField($this->Monto_bs);
                        $doc->exportField($this->Tasa_usd);
                        $doc->exportField($this->Monto_usd);
                        $doc->exportField($this->Saldo);
                        $doc->exportField($this->Nota);
                        $doc->exportField($this->_Username);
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
        WriteAuditLog(CurrentUserIdentifier(), $typ, 'Abonos');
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
        $key .= $rs['Id'];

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
                WriteAuditLog($usr, "A", 'Abonos', $fldname, $key, "", $newvalue);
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
        $key .= $rsold['Id'];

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
                    WriteAuditLog($usr, "U", 'Abonos', $fldname, $key, $oldvalue, $newvalue);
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
        $key .= $rs['Id'];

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
                WriteAuditLog($usr, "D", 'Abonos', $fldname, $key, $oldvalue);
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
        $moneda = $rsnew["Moneda"];
        $monto_moneda = $rsnew["Monto_Moneda"];
        if($rsnew["Reverso"] == "S") $monto_moneda = (-1)*$monto_moneda;
        $sql = "SELECT Tasa AS tasa FROM Tasa_Cambio 
        		WHERE Moneda = '$moneda' ORDER BY Fecha DESC, Hora DESC LIMIT 0, 1;";
        $tasa = ExecuteScalar($sql);
        $rsnew["Tasa_Moneda"] = $tasa;
        $monto_bs = $tasa * $monto_moneda;
        $rsnew["Monto_bs"] = $monto_bs;
        $sql = "SELECT Tasa AS tasa FROM Tasa_Cambio
        		WHERE moneda = '$' ORDER BY Fecha DESC, Hora DESC LIMIT 0, 1;";
        $tasa_usd = floatval(ExecuteScalar($sql));
        $tasa_usd = $tasa_usd == 0 ? 1 : $tasa_usd;
        $rsnew["Tasa_usd"] = $tasa_usd;
        $rsnew["Monto_usd"] = $monto_bs / $tasa_usd;
        $rsnew["Fecha"] = date("Y-m-d");
        $rsnew["Username"] = CurrentUserName();
        return true;
    }
    // Row Inserted event
    public function rowInserted($rsold, $rsnew)
    {
        //Log("Row Inserted");
        $cliente = $rsnew["Cliente"];
        $sql = "SELECT IFNULL(SUM(Monto_usd), 0) AS saldo FROM Abonos 
        		WHERE Cliente = $cliente; ";
        $saldo = ExecuteScalar($sql);
        $id = $rsnew["Id"];
        $sql = "UPDATE Abonos SET Saldo = $saldo WHERE Id = $id;";
        Execute($sql);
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
