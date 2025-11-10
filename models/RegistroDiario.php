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
 * Table class for Registro_Diario
 */
class RegistroDiario extends DbTable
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
    public $Cliente;
    public $Contrato;
    public $Plan_Entrenamiento;
    public $Objetivo;
    public $Fecha;
    public $Hora;
    public $Pago_Vencido;
    public $Nota;
    public $Fecha_Creacion;
    public $Hora_Salida;
    public $Anulado;
    public $Numero_Registro;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $CurrentLanguage, $CurrentLocale;

        // Language object
        $Language = Container("app.language");
        $this->TableVar = "Registro_Diario";
        $this->TableName = 'Registro_Diario';
        $this->TableType = "TABLE";
        $this->ImportUseTransaction = $this->supportsTransaction() && Config("IMPORT_USE_TRANSACTION");
        $this->UseTransaction = $this->supportsTransaction() && Config("USE_TRANSACTION");

        // Update Table
        $this->UpdateTable = "Registro_Diario";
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

        // Cliente
        $this->Cliente = new DbField(
            $this, // Table
            'x_Cliente', // Variable name
            'Cliente', // Name
            '`Cliente`', // Expression
            '`Cliente`', // Basic search expression
            20, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Cliente`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Cliente->InputTextType = "text";
        $this->Cliente->Raw = true;
        $this->Cliente->Required = true; // Required field
        $this->Cliente->Lookup = new Lookup($this->Cliente, 'Cliente', false, 'Row_ID', ["Nombre","Apellido","Cedula",""], '', '', [], ["x_Contrato"], [], [], [], [], false, '`Nombre`', '', "CONCAT(COALESCE(`Nombre`, ''),'" . ValueSeparator(1, $this->Cliente) . "',COALESCE(`Apellido`,''),'" . ValueSeparator(2, $this->Cliente) . "',COALESCE(`Cedula`,''))");
        $this->Cliente->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Cliente->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Cliente'] = &$this->Cliente;

        // Contrato
        $this->Contrato = new DbField(
            $this, // Table
            'x_Contrato', // Variable name
            'Contrato', // Name
            '`Contrato`', // Expression
            '`Contrato`', // Basic search expression
            20, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Contrato`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Contrato->addMethod("getSelectFilter", fn() => "`Activo` = 1");
        $this->Contrato->InputTextType = "text";
        $this->Contrato->Raw = true;
        $this->Contrato->Required = true; // Required field
        $this->Contrato->setSelectMultiple(false); // Select one
        $this->Contrato->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Contrato->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Contrato->Lookup = new Lookup($this->Contrato, 'Contrato_Cliente', false, 'Contrato', ["Contrato","","",""], '', '', ["x_Cliente"], [], ["Cliente"], ["x_Cliente"], [], [], false, '', '', "`Contrato`");
        $this->Contrato->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Contrato->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Contrato'] = &$this->Contrato;

        // Plan_Entrenamiento
        $this->Plan_Entrenamiento = new DbField(
            $this, // Table
            'x_Plan_Entrenamiento', // Variable name
            'Plan_Entrenamiento', // Name
            '`Plan_Entrenamiento`', // Expression
            '`Plan_Entrenamiento`', // Basic search expression
            2, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Plan_Entrenamiento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Plan_Entrenamiento->addMethod("getDefault", fn() => 0);
        $this->Plan_Entrenamiento->InputTextType = "text";
        $this->Plan_Entrenamiento->Raw = true;
        $this->Plan_Entrenamiento->setSelectMultiple(false); // Select one
        $this->Plan_Entrenamiento->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Plan_Entrenamiento->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Plan_Entrenamiento->Lookup = new Lookup($this->Plan_Entrenamiento, 'Plan_Entrenamiento', false, 'Codigo', ["Nombre","","",""], '', '', [], [], [], [], [], [], false, '`Nombre`', '', "`Nombre`");
        $this->Plan_Entrenamiento->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Plan_Entrenamiento->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Plan_Entrenamiento'] = &$this->Plan_Entrenamiento;

        // Objetivo
        $this->Objetivo = new DbField(
            $this, // Table
            'x_Objetivo', // Variable name
            'Objetivo', // Name
            '`Objetivo`', // Expression
            '`Objetivo`', // Basic search expression
            200, // Type
            50, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Objetivo`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXTAREA' // Edit Tag
        );
        $this->Objetivo->InputTextType = "text";
        $this->Objetivo->Required = true; // Required field
        $this->Objetivo->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Objetivo'] = &$this->Objetivo;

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
        $this->Fecha->Nullable = false; // NOT NULL field
        $this->Fecha->Required = true; // Required field
        $this->Fecha->DefaultErrorMessage = str_replace("%s", DateFormat(7), $Language->phrase("IncorrectDate"));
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

        // Pago_Vencido
        $this->Pago_Vencido = new DbField(
            $this, // Table
            'x_Pago_Vencido', // Variable name
            'Pago_Vencido', // Name
            '`Pago_Vencido`', // Expression
            '`Pago_Vencido`', // Basic search expression
            16, // Type
            1, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Pago_Vencido`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'CHECKBOX' // Edit Tag
        );
        $this->Pago_Vencido->addMethod("getDefault", fn() => 0);
        $this->Pago_Vencido->InputTextType = "text";
        $this->Pago_Vencido->Raw = true;
        $this->Pago_Vencido->setDataType(DataType::BOOLEAN);
        $this->Pago_Vencido->Lookup = new Lookup($this->Pago_Vencido, 'Registro_Diario', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Pago_Vencido->OptionCount = 2;
        $this->Pago_Vencido->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Pago_Vencido->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Pago_Vencido'] = &$this->Pago_Vencido;

        // Nota
        $this->Nota = new DbField(
            $this, // Table
            'x_Nota', // Variable name
            'Nota', // Name
            '`Nota`', // Expression
            '`Nota`', // Basic search expression
            200, // Type
            200, // Size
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

        // Fecha_Creacion
        $this->Fecha_Creacion = new DbField(
            $this, // Table
            'x_Fecha_Creacion', // Variable name
            'Fecha_Creacion', // Name
            '`Fecha_Creacion`', // Expression
            CastDateFieldForLike("`Fecha_Creacion`", 0, "DB"), // Basic search expression
            135, // Type
            19, // Size
            0, // Date/Time format
            false, // Is upload field
            '`Fecha_Creacion`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Fecha_Creacion->InputTextType = "text";
        $this->Fecha_Creacion->Raw = true;
        $this->Fecha_Creacion->DefaultErrorMessage = str_replace("%s", $GLOBALS["DATE_FORMAT"], $Language->phrase("IncorrectDate"));
        $this->Fecha_Creacion->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Fecha_Creacion'] = &$this->Fecha_Creacion;

        // Hora_Salida
        $this->Hora_Salida = new DbField(
            $this, // Table
            'x_Hora_Salida', // Variable name
            'Hora_Salida', // Name
            '`Hora_Salida`', // Expression
            CastDateFieldForLike("`Hora_Salida`", 4, "DB"), // Basic search expression
            134, // Type
            10, // Size
            4, // Date/Time format
            false, // Is upload field
            '`Hora_Salida`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Hora_Salida->InputTextType = "text";
        $this->Hora_Salida->Raw = true;
        $this->Hora_Salida->DefaultErrorMessage = str_replace("%s", DateFormat(4), $Language->phrase("IncorrectTime"));
        $this->Hora_Salida->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Hora_Salida'] = &$this->Hora_Salida;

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
            'CHECKBOX' // Edit Tag
        );
        $this->Anulado->addMethod("getDefault", fn() => 0);
        $this->Anulado->InputTextType = "text";
        $this->Anulado->Raw = true;
        $this->Anulado->Nullable = false; // NOT NULL field
        $this->Anulado->setDataType(DataType::BOOLEAN);
        $this->Anulado->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Anulado->SearchOperators = ["=", "<>"];
        $this->Fields['Anulado'] = &$this->Anulado;

        // Numero_Registro
        $this->Numero_Registro = new DbField(
            $this, // Table
            'x_Numero_Registro', // Variable name
            'Numero_Registro', // Name
            '`Numero_Registro`', // Expression
            '`Numero_Registro`', // Basic search expression
            20, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Numero_Registro`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'NO' // Edit Tag
        );
        $this->Numero_Registro->InputTextType = "text";
        $this->Numero_Registro->Raw = true;
        $this->Numero_Registro->IsAutoIncrement = true; // Autoincrement field
        $this->Numero_Registro->IsPrimaryKey = true; // Primary key field
        $this->Numero_Registro->Nullable = false; // NOT NULL field
        $this->Numero_Registro->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Numero_Registro->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Numero_Registro'] = &$this->Numero_Registro;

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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "Registro_Diario";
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
            $this->Numero_Registro->setDbValue($conn->lastInsertId());
            $rs['Numero_Registro'] = $this->Numero_Registro->DbValue;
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
            if (!isset($rs['Numero_Registro']) && !EmptyValue($this->Numero_Registro->CurrentValue)) {
                $rs['Numero_Registro'] = $this->Numero_Registro->CurrentValue;
            }
        }
        if ($success && $this->AuditTrailOnEdit && $rsold) {
            $rsaudit = $rs;
            $fldname = 'Numero_Registro';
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
            if (array_key_exists('Numero_Registro', $rs)) {
                AddFilter($where, QuotedName('Numero_Registro', $this->Dbid) . '=' . QuotedValue($rs['Numero_Registro'], $this->Numero_Registro->DataType, $this->Dbid));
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
        $this->Cliente->DbValue = $row['Cliente'];
        $this->Contrato->DbValue = $row['Contrato'];
        $this->Plan_Entrenamiento->DbValue = $row['Plan_Entrenamiento'];
        $this->Objetivo->DbValue = $row['Objetivo'];
        $this->Fecha->DbValue = $row['Fecha'];
        $this->Hora->DbValue = $row['Hora'];
        $this->Pago_Vencido->DbValue = $row['Pago_Vencido'];
        $this->Nota->DbValue = $row['Nota'];
        $this->Fecha_Creacion->DbValue = $row['Fecha_Creacion'];
        $this->Hora_Salida->DbValue = $row['Hora_Salida'];
        $this->Anulado->DbValue = $row['Anulado'];
        $this->Numero_Registro->DbValue = $row['Numero_Registro'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`Numero_Registro` = @Numero_Registro@";
    }

    // Get Key
    public function getKey($current = false, $keySeparator = null)
    {
        $keys = [];
        $val = $current ? $this->Numero_Registro->CurrentValue : $this->Numero_Registro->OldValue;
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
                $this->Numero_Registro->CurrentValue = $keys[0];
            } else {
                $this->Numero_Registro->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null, $current = false)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('Numero_Registro', $row) ? $row['Numero_Registro'] : null;
        } else {
            $val = !EmptyValue($this->Numero_Registro->OldValue) && !$current ? $this->Numero_Registro->OldValue : $this->Numero_Registro->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@Numero_Registro@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("RegistroDiarioList");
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
            "RegistroDiarioView" => $Language->phrase("View"),
            "RegistroDiarioEdit" => $Language->phrase("Edit"),
            "RegistroDiarioAdd" => $Language->phrase("Add"),
            default => ""
        };
    }

    // Default route URL
    public function getDefaultRouteUrl()
    {
        return "RegistroDiarioList";
    }

    // API page name
    public function getApiPageName($action)
    {
        return match (strtolower($action)) {
            Config("API_VIEW_ACTION") => "RegistroDiarioView",
            Config("API_ADD_ACTION") => "RegistroDiarioAdd",
            Config("API_EDIT_ACTION") => "RegistroDiarioEdit",
            Config("API_DELETE_ACTION") => "RegistroDiarioDelete",
            Config("API_LIST_ACTION") => "RegistroDiarioList",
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
        return "RegistroDiarioList";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("RegistroDiarioView", $parm);
        } else {
            $url = $this->keyUrl("RegistroDiarioView", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "RegistroDiarioAdd?" . $parm;
        } else {
            $url = "RegistroDiarioAdd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("RegistroDiarioEdit", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl("RegistroDiarioList", "action=edit");
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        $url = $this->keyUrl("RegistroDiarioAdd", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl("RegistroDiarioList", "action=copy");
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl($parm = "")
    {
        if ($this->UseAjaxActions && ConvertToBool(Param("infinitescroll")) && CurrentPageID() == "list") {
            return $this->keyUrl(GetApiUrl(Config("API_DELETE_ACTION") . "/" . $this->TableVar));
        } else {
            return $this->keyUrl("RegistroDiarioDelete", $parm);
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
        $json .= "\"Numero_Registro\":" . VarToJson($this->Numero_Registro->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->Numero_Registro->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->Numero_Registro->CurrentValue);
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
            if (($keyValue = Param("Numero_Registro") ?? Route("Numero_Registro")) !== null) {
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
                $this->Numero_Registro->CurrentValue = $key;
            } else {
                $this->Numero_Registro->OldValue = $key;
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
        $this->Cliente->setDbValue($row['Cliente']);
        $this->Contrato->setDbValue($row['Contrato']);
        $this->Plan_Entrenamiento->setDbValue($row['Plan_Entrenamiento']);
        $this->Objetivo->setDbValue($row['Objetivo']);
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Hora->setDbValue($row['Hora']);
        $this->Pago_Vencido->setDbValue($row['Pago_Vencido']);
        $this->Nota->setDbValue($row['Nota']);
        $this->Fecha_Creacion->setDbValue($row['Fecha_Creacion']);
        $this->Hora_Salida->setDbValue($row['Hora_Salida']);
        $this->Anulado->setDbValue($row['Anulado']);
        $this->Numero_Registro->setDbValue($row['Numero_Registro']);
    }

    // Render list content
    public function renderListContent($filter)
    {
        global $Response;
        $listPage = "RegistroDiarioList";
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

        // Cliente

        // Contrato

        // Plan_Entrenamiento

        // Objetivo

        // Fecha

        // Hora

        // Pago_Vencido

        // Nota

        // Fecha_Creacion

        // Hora_Salida

        // Anulado

        // Numero_Registro

        // Cliente
        $this->Cliente->ViewValue = $this->Cliente->CurrentValue;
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

        // Contrato
        $curVal = strval($this->Contrato->CurrentValue);
        if ($curVal != "") {
            $this->Contrato->ViewValue = $this->Contrato->lookupCacheOption($curVal);
            if ($this->Contrato->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Contrato->Lookup->getTable()->Fields["Contrato"]->searchExpression(), "=", $curVal, $this->Contrato->Lookup->getTable()->Fields["Contrato"]->searchDataType(), "");
                $lookupFilter = $this->Contrato->getSelectFilter($this); // PHP
                $sqlWrk = $this->Contrato->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Contrato->Lookup->renderViewRow($rswrk[0]);
                    $this->Contrato->ViewValue = $this->Contrato->displayValue($arwrk);
                } else {
                    $this->Contrato->ViewValue = FormatNumber($this->Contrato->CurrentValue, $this->Contrato->formatPattern());
                }
            }
        } else {
            $this->Contrato->ViewValue = null;
        }

        // Plan_Entrenamiento
        $curVal = strval($this->Plan_Entrenamiento->CurrentValue);
        if ($curVal != "") {
            $this->Plan_Entrenamiento->ViewValue = $this->Plan_Entrenamiento->lookupCacheOption($curVal);
            if ($this->Plan_Entrenamiento->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Plan_Entrenamiento->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Plan_Entrenamiento->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                $sqlWrk = $this->Plan_Entrenamiento->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Plan_Entrenamiento->Lookup->renderViewRow($rswrk[0]);
                    $this->Plan_Entrenamiento->ViewValue = $this->Plan_Entrenamiento->displayValue($arwrk);
                } else {
                    $this->Plan_Entrenamiento->ViewValue = FormatNumber($this->Plan_Entrenamiento->CurrentValue, $this->Plan_Entrenamiento->formatPattern());
                }
            }
        } else {
            $this->Plan_Entrenamiento->ViewValue = null;
        }

        // Objetivo
        $this->Objetivo->ViewValue = $this->Objetivo->CurrentValue;

        // Fecha
        $this->Fecha->ViewValue = $this->Fecha->CurrentValue;
        $this->Fecha->ViewValue = FormatDateTime($this->Fecha->ViewValue, $this->Fecha->formatPattern());

        // Hora
        $this->Hora->ViewValue = $this->Hora->CurrentValue;
        $this->Hora->ViewValue = FormatDateTime($this->Hora->ViewValue, $this->Hora->formatPattern());

        // Pago_Vencido
        if (ConvertToBool($this->Pago_Vencido->CurrentValue)) {
            $this->Pago_Vencido->ViewValue = $this->Pago_Vencido->tagCaption(1) != "" ? $this->Pago_Vencido->tagCaption(1) : "SI";
        } else {
            $this->Pago_Vencido->ViewValue = $this->Pago_Vencido->tagCaption(2) != "" ? $this->Pago_Vencido->tagCaption(2) : "NO";
        }

        // Nota
        $this->Nota->ViewValue = $this->Nota->CurrentValue;

        // Fecha_Creacion
        $this->Fecha_Creacion->ViewValue = $this->Fecha_Creacion->CurrentValue;
        $this->Fecha_Creacion->ViewValue = FormatDateTime($this->Fecha_Creacion->ViewValue, $this->Fecha_Creacion->formatPattern());

        // Hora_Salida
        $this->Hora_Salida->ViewValue = $this->Hora_Salida->CurrentValue;
        $this->Hora_Salida->ViewValue = FormatDateTime($this->Hora_Salida->ViewValue, $this->Hora_Salida->formatPattern());

        // Anulado
        $this->Anulado->ViewValue = FormatNumber($this->Anulado->ViewValue, $this->Anulado->formatPattern());

        // Numero_Registro
        $this->Numero_Registro->ViewValue = $this->Numero_Registro->CurrentValue;

        // Cliente
        $this->Cliente->HrefValue = "";
        $this->Cliente->TooltipValue = "";

        // Contrato
        $this->Contrato->HrefValue = "";
        $this->Contrato->TooltipValue = "";

        // Plan_Entrenamiento
        $this->Plan_Entrenamiento->HrefValue = "";
        $this->Plan_Entrenamiento->TooltipValue = "";

        // Objetivo
        $this->Objetivo->HrefValue = "";
        $this->Objetivo->TooltipValue = "";

        // Fecha
        $this->Fecha->HrefValue = "";
        $this->Fecha->TooltipValue = "";

        // Hora
        $this->Hora->HrefValue = "";
        $this->Hora->TooltipValue = "";

        // Pago_Vencido
        $this->Pago_Vencido->HrefValue = "";
        $this->Pago_Vencido->TooltipValue = "";

        // Nota
        $this->Nota->HrefValue = "";
        $this->Nota->TooltipValue = "";

        // Fecha_Creacion
        $this->Fecha_Creacion->HrefValue = "";
        $this->Fecha_Creacion->TooltipValue = "";

        // Hora_Salida
        $this->Hora_Salida->HrefValue = "";
        $this->Hora_Salida->TooltipValue = "";

        // Anulado
        $this->Anulado->HrefValue = "";
        $this->Anulado->TooltipValue = "";

        // Numero_Registro
        $this->Numero_Registro->HrefValue = "";
        $this->Numero_Registro->TooltipValue = "";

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

        // Cliente
        $this->Cliente->setupEditAttributes();
        $this->Cliente->EditValue = $this->Cliente->CurrentValue;
        $curVal = strval($this->Cliente->CurrentValue);
        if ($curVal != "") {
            $this->Cliente->EditValue = $this->Cliente->lookupCacheOption($curVal);
            if ($this->Cliente->EditValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Cliente->Lookup->getTable()->Fields["Row_ID"]->searchExpression(), "=", $curVal, $this->Cliente->Lookup->getTable()->Fields["Row_ID"]->searchDataType(), "");
                $sqlWrk = $this->Cliente->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Cliente->Lookup->renderViewRow($rswrk[0]);
                    $this->Cliente->EditValue = $this->Cliente->displayValue($arwrk);
                } else {
                    $this->Cliente->EditValue = FormatNumber($this->Cliente->CurrentValue, $this->Cliente->formatPattern());
                }
            }
        } else {
            $this->Cliente->EditValue = null;
        }

        // Contrato
        $this->Contrato->setupEditAttributes();
        $curVal = strval($this->Contrato->CurrentValue);
        if ($curVal != "") {
            $this->Contrato->EditValue = $this->Contrato->lookupCacheOption($curVal);
            if ($this->Contrato->EditValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Contrato->Lookup->getTable()->Fields["Contrato"]->searchExpression(), "=", $curVal, $this->Contrato->Lookup->getTable()->Fields["Contrato"]->searchDataType(), "");
                $lookupFilter = $this->Contrato->getSelectFilter($this); // PHP
                $sqlWrk = $this->Contrato->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Contrato->Lookup->renderViewRow($rswrk[0]);
                    $this->Contrato->EditValue = $this->Contrato->displayValue($arwrk);
                } else {
                    $this->Contrato->EditValue = FormatNumber($this->Contrato->CurrentValue, $this->Contrato->formatPattern());
                }
            }
        } else {
            $this->Contrato->EditValue = null;
        }

        // Plan_Entrenamiento
        $this->Plan_Entrenamiento->setupEditAttributes();
        $curVal = strval($this->Plan_Entrenamiento->CurrentValue);
        if ($curVal != "") {
            $this->Plan_Entrenamiento->EditValue = $this->Plan_Entrenamiento->lookupCacheOption($curVal);
            if ($this->Plan_Entrenamiento->EditValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Plan_Entrenamiento->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Plan_Entrenamiento->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                $sqlWrk = $this->Plan_Entrenamiento->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Plan_Entrenamiento->Lookup->renderViewRow($rswrk[0]);
                    $this->Plan_Entrenamiento->EditValue = $this->Plan_Entrenamiento->displayValue($arwrk);
                } else {
                    $this->Plan_Entrenamiento->EditValue = FormatNumber($this->Plan_Entrenamiento->CurrentValue, $this->Plan_Entrenamiento->formatPattern());
                }
            }
        } else {
            $this->Plan_Entrenamiento->EditValue = null;
        }

        // Objetivo
        $this->Objetivo->setupEditAttributes();
        $this->Objetivo->EditValue = $this->Objetivo->CurrentValue;
        $this->Objetivo->PlaceHolder = RemoveHtml($this->Objetivo->caption());

        // Fecha
        $this->Fecha->setupEditAttributes();
        $this->Fecha->EditValue = $this->Fecha->CurrentValue;
        $this->Fecha->EditValue = FormatDateTime($this->Fecha->EditValue, $this->Fecha->formatPattern());

        // Hora
        $this->Hora->setupEditAttributes();
        $this->Hora->EditValue = $this->Hora->CurrentValue;
        $this->Hora->EditValue = FormatDateTime($this->Hora->EditValue, $this->Hora->formatPattern());

        // Pago_Vencido
        $this->Pago_Vencido->setupEditAttributes();
        if (ConvertToBool($this->Pago_Vencido->CurrentValue)) {
            $this->Pago_Vencido->EditValue = $this->Pago_Vencido->tagCaption(1) != "" ? $this->Pago_Vencido->tagCaption(1) : "SI";
        } else {
            $this->Pago_Vencido->EditValue = $this->Pago_Vencido->tagCaption(2) != "" ? $this->Pago_Vencido->tagCaption(2) : "NO";
        }

        // Nota
        $this->Nota->setupEditAttributes();
        $this->Nota->EditValue = $this->Nota->CurrentValue;
        $this->Nota->PlaceHolder = RemoveHtml($this->Nota->caption());

        // Fecha_Creacion
        $this->Fecha_Creacion->setupEditAttributes();
        $this->Fecha_Creacion->EditValue = FormatDateTime($this->Fecha_Creacion->CurrentValue, $this->Fecha_Creacion->formatPattern());
        $this->Fecha_Creacion->PlaceHolder = RemoveHtml($this->Fecha_Creacion->caption());

        // Hora_Salida
        $this->Hora_Salida->setupEditAttributes();
        $this->Hora_Salida->EditValue = $this->Hora_Salida->CurrentValue;
        $this->Hora_Salida->EditValue = FormatDateTime($this->Hora_Salida->EditValue, $this->Hora_Salida->formatPattern());

        // Anulado
        $this->Anulado->PlaceHolder = RemoveHtml($this->Anulado->caption());
        if (strval($this->Anulado->EditValue) != "" && is_numeric($this->Anulado->EditValue)) {
            $this->Anulado->EditValue = FormatNumber($this->Anulado->EditValue, null);
        }

        // Numero_Registro
        $this->Numero_Registro->setupEditAttributes();
        $this->Numero_Registro->EditValue = $this->Numero_Registro->CurrentValue;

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
                    $doc->exportCaption($this->Cliente);
                    $doc->exportCaption($this->Contrato);
                    $doc->exportCaption($this->Plan_Entrenamiento);
                    $doc->exportCaption($this->Objetivo);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Hora);
                    $doc->exportCaption($this->Pago_Vencido);
                    $doc->exportCaption($this->Nota);
                    $doc->exportCaption($this->Fecha_Creacion);
                    $doc->exportCaption($this->Hora_Salida);
                    $doc->exportCaption($this->Anulado);
                    $doc->exportCaption($this->Numero_Registro);
                } else {
                    $doc->exportCaption($this->Cliente);
                    $doc->exportCaption($this->Contrato);
                    $doc->exportCaption($this->Plan_Entrenamiento);
                    $doc->exportCaption($this->Objetivo);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Hora);
                    $doc->exportCaption($this->Pago_Vencido);
                    $doc->exportCaption($this->Nota);
                    $doc->exportCaption($this->Fecha_Creacion);
                    $doc->exportCaption($this->Hora_Salida);
                    $doc->exportCaption($this->Anulado);
                    $doc->exportCaption($this->Numero_Registro);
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
                        $doc->exportField($this->Cliente);
                        $doc->exportField($this->Contrato);
                        $doc->exportField($this->Plan_Entrenamiento);
                        $doc->exportField($this->Objetivo);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Hora);
                        $doc->exportField($this->Pago_Vencido);
                        $doc->exportField($this->Nota);
                        $doc->exportField($this->Fecha_Creacion);
                        $doc->exportField($this->Hora_Salida);
                        $doc->exportField($this->Anulado);
                        $doc->exportField($this->Numero_Registro);
                    } else {
                        $doc->exportField($this->Cliente);
                        $doc->exportField($this->Contrato);
                        $doc->exportField($this->Plan_Entrenamiento);
                        $doc->exportField($this->Objetivo);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Hora);
                        $doc->exportField($this->Pago_Vencido);
                        $doc->exportField($this->Nota);
                        $doc->exportField($this->Fecha_Creacion);
                        $doc->exportField($this->Hora_Salida);
                        $doc->exportField($this->Anulado);
                        $doc->exportField($this->Numero_Registro);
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
        WriteAuditLog(CurrentUserIdentifier(), $typ, 'Registro_Diario');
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
        $key .= $rs['Numero_Registro'];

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
                WriteAuditLog($usr, "A", 'Registro_Diario', $fldname, $key, "", $newvalue);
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
        $key .= $rsold['Numero_Registro'];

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
                    WriteAuditLog($usr, "U", 'Registro_Diario', $fldname, $key, $oldvalue, $newvalue);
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
        $key .= $rs['Numero_Registro'];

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
                WriteAuditLog($usr, "D", 'Registro_Diario', $fldname, $key, $oldvalue);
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
        date_default_timezone_set('America/Caracas');
        $rsnew["Cliente"] = $_POST["x_Cliente"];
        $Cliente = (int)$rsnew["Cliente"];
        $sql = "SELECT 
    				Plan_Inicial AS PlanEntrenamiento 
    			FROM 
    				Cliente  
    			WHERE 
    				Row_ID = $Cliente;";
        $row = ExecuteRow($sql);
        $PlanEntrenamiento = (int)$row["PlanEntrenamiento"];
        if((int)$rsnew["Plan_Entrenamiento"] > 0) {
            $PlanEntrenamiento = (int)$rsnew["Plan_Entrenamiento"];
            $sql = "UPDATE Cliente SET Plan_Inicial = $PlanEntrenamiento WHERE Row_ID = $Cliente;";
            Execute($sql);
        }
        $sql = "SELECT 
    				Contrato, Plan_Pago, Pagado, Activo 
    			FROM 
    				Contrato_Cliente 
    			WHERE 
    				Cliente = $Cliente AND Activo = 1;";
        if($row = ExecuteRow($sql)) {
            $Contrato = (int)$row["Contrato"];
            $PlanPago = $row["Plan_Pago"];
            $Pagado = $row["Pagado"];
            $Activo = $row["Activo"];
        } 
        else {
            $this->CancelMessage = "No tiene contrato activo; verifique por favor!.";
            return false;
        }
        if($pagado == 1) $PlanVencido = 0;
        else $PlanVencido = 1;
        $sql = "SELECT Precio_Actual, Precio_Divisa FROM Plan_Pago WHERE Codigo = $PlanPago;";
        $row = ExecuteRow($sql);
        $Precio_Actual = (float)$row["Precio_Actual"];
        $Precio_Divisa = (float)$row["Precio_Divisa"];
        $rsnew["Contrato"] = $Contrato;
        $rsnew["Pago_Vencido"] = $PlanVencido;
        $rsnew["Plan_Entrenamiento"] = $PlanEntrenamiento;
        $rsnew["Fecha"] = date("Y-m-d");
        $rsnew["Hora"] = date("H:i:s");
        $rsnew["Fecha_Creacion"] = date("Y-m-d H:i:s");
        $rsnew["Precio_Bs"] = $Precio_Actual;
        $rsnew["Precio_Divisa"] = $Precio_Divisa;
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
        date_default_timezone_set('America/Caracas');
        if($rsnew["Anulado"] != $rsold["Anulado"]) {
            $rsnew["Anulado"] = $rsold["Anulado"];
            $rsnew["Hora_Salida"] = date("H:i:s");
        }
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
