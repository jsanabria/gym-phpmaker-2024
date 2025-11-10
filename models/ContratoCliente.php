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
 * Table class for Contrato_Cliente
 */
class ContratoCliente extends DbTable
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
    public $Fecha;
    public $Plan_Pago;
    public $Dias_Pagados;
    public $Fecha_Vencimiento;
    public $Fecha_Creacion;
    public $Monto_Bs;
    public $Monto_Divisa;
    public $Activo;
    public $Pagado;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $CurrentLanguage, $CurrentLocale;

        // Language object
        $Language = Container("app.language");
        $this->TableVar = "Contrato_Cliente";
        $this->TableName = 'Contrato_Cliente';
        $this->TableType = "TABLE";
        $this->ImportUseTransaction = $this->supportsTransaction() && Config("IMPORT_USE_TRANSACTION");
        $this->UseTransaction = $this->supportsTransaction() && Config("USE_TRANSACTION");

        // Update Table
        $this->UpdateTable = "Contrato_Cliente";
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
            'SELECT' // Edit Tag
        );
        $this->Cliente->addMethod("getDefault", fn() => 0);
        $this->Cliente->InputTextType = "text";
        $this->Cliente->Raw = true;
        $this->Cliente->Nullable = false; // NOT NULL field
        $this->Cliente->Required = true; // Required field
        $this->Cliente->setSelectMultiple(false); // Select one
        $this->Cliente->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Cliente->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Cliente->Lookup = new Lookup($this->Cliente, 'Cliente', false, 'Row_ID', ["Nombre","Apellido","Cedula",""], '', '', [], [], [], [], [], [], false, '', '', "CONCAT(COALESCE(`Nombre`, ''),'" . ValueSeparator(1, $this->Cliente) . "',COALESCE(`Apellido`,''),'" . ValueSeparator(2, $this->Cliente) . "',COALESCE(`Cedula`,''))");
        $this->Cliente->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Cliente->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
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
            'TEXT' // Edit Tag
        );
        $this->Contrato->InputTextType = "text";
        $this->Contrato->Raw = true;
        $this->Contrato->IsAutoIncrement = true; // Autoincrement field
        $this->Contrato->IsPrimaryKey = true; // Primary key field
        $this->Contrato->IsForeignKey = true; // Foreign key field
        $this->Contrato->Nullable = false; // NOT NULL field
        $this->Contrato->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Contrato->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Contrato'] = &$this->Contrato;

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
        $this->Fecha->Required = true; // Required field
        $this->Fecha->DefaultErrorMessage = str_replace("%s", DateFormat(7), $Language->phrase("IncorrectDate"));
        $this->Fecha->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Fecha'] = &$this->Fecha;

        // Plan_Pago
        $this->Plan_Pago = new DbField(
            $this, // Table
            'x_Plan_Pago', // Variable name
            'Plan_Pago', // Name
            '`Plan_Pago`', // Expression
            '`Plan_Pago`', // Basic search expression
            2, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Plan_Pago`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Plan_Pago->InputTextType = "text";
        $this->Plan_Pago->Raw = true;
        $this->Plan_Pago->Required = true; // Required field
        $this->Plan_Pago->setSelectMultiple(false); // Select one
        $this->Plan_Pago->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Plan_Pago->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Plan_Pago->Lookup = new Lookup($this->Plan_Pago, 'Plan_Pago', false, 'Codigo', ["Nombre","","",""], '', '', [], [], [], [], [], [], false, '`Nombre`', '', "`Nombre`");
        $this->Plan_Pago->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Plan_Pago->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Plan_Pago'] = &$this->Plan_Pago;

        // Dias_Pagados
        $this->Dias_Pagados = new DbField(
            $this, // Table
            'x_Dias_Pagados', // Variable name
            'Dias_Pagados', // Name
            '`Dias_Pagados`', // Expression
            '`Dias_Pagados`', // Basic search expression
            2, // Type
            6, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Dias_Pagados`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Dias_Pagados->addMethod("getDefault", fn() => 0);
        $this->Dias_Pagados->InputTextType = "text";
        $this->Dias_Pagados->Raw = true;
        $this->Dias_Pagados->Required = true; // Required field
        $this->Dias_Pagados->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Dias_Pagados->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Dias_Pagados'] = &$this->Dias_Pagados;

        // Fecha_Vencimiento
        $this->Fecha_Vencimiento = new DbField(
            $this, // Table
            'x_Fecha_Vencimiento', // Variable name
            'Fecha_Vencimiento', // Name
            '`Fecha_Vencimiento`', // Expression
            CastDateFieldForLike("`Fecha_Vencimiento`", 7, "DB"), // Basic search expression
            133, // Type
            10, // Size
            7, // Date/Time format
            false, // Is upload field
            '`Fecha_Vencimiento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Fecha_Vencimiento->InputTextType = "text";
        $this->Fecha_Vencimiento->Raw = true;
        $this->Fecha_Vencimiento->DefaultErrorMessage = str_replace("%s", DateFormat(7), $Language->phrase("IncorrectDate"));
        $this->Fecha_Vencimiento->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Fecha_Vencimiento'] = &$this->Fecha_Vencimiento;

        // Fecha_Creacion
        $this->Fecha_Creacion = new DbField(
            $this, // Table
            'x_Fecha_Creacion', // Variable name
            'Fecha_Creacion', // Name
            '`Fecha_Creacion`', // Expression
            CastDateFieldForLike("`Fecha_Creacion`", 7, "DB"), // Basic search expression
            135, // Type
            19, // Size
            7, // Date/Time format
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
        $this->Fecha_Creacion->DefaultErrorMessage = str_replace("%s", DateFormat(7), $Language->phrase("IncorrectDate"));
        $this->Fecha_Creacion->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Fecha_Creacion'] = &$this->Fecha_Creacion;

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

        // Monto_Divisa
        $this->Monto_Divisa = new DbField(
            $this, // Table
            'x_Monto_Divisa', // Variable name
            'Monto_Divisa', // Name
            '`Monto_Divisa`', // Expression
            '`Monto_Divisa`', // Basic search expression
            5, // Type
            22, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Monto_Divisa`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Monto_Divisa->addMethod("getDefault", fn() => 0);
        $this->Monto_Divisa->InputTextType = "text";
        $this->Monto_Divisa->Raw = true;
        $this->Monto_Divisa->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Monto_Divisa->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Monto_Divisa'] = &$this->Monto_Divisa;

        // Activo
        $this->Activo = new DbField(
            $this, // Table
            'x_Activo', // Variable name
            'Activo', // Name
            '`Activo`', // Expression
            '`Activo`', // Basic search expression
            16, // Type
            1, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Activo`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'CHECKBOX' // Edit Tag
        );
        $this->Activo->addMethod("getDefault", fn() => 1);
        $this->Activo->InputTextType = "text";
        $this->Activo->Raw = true;
        $this->Activo->setDataType(DataType::BOOLEAN);
        $this->Activo->Lookup = new Lookup($this->Activo, 'Contrato_Cliente', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Activo->OptionCount = 2;
        $this->Activo->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Activo->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Activo'] = &$this->Activo;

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
        $this->Pagado->addMethod("getDefault", fn() => 0);
        $this->Pagado->InputTextType = "text";
        $this->Pagado->Raw = true;
        $this->Pagado->setDataType(DataType::BOOLEAN);
        $this->Pagado->Lookup = new Lookup($this->Pagado, 'Contrato_Cliente', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Pagado->OptionCount = 2;
        $this->Pagado->DefaultErrorMessage = $Language->phrase("IncorrectField");
        $this->Pagado->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Pagado'] = &$this->Pagado;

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
        if ($this->getCurrentDetailTable() == "Contrato_Pagos") {
            $detailUrl = Container("Contrato_Pagos")->getListUrl() . "?" . Config("TABLE_SHOW_MASTER") . "=" . $this->TableVar;
            $detailUrl .= "&" . GetForeignKeyUrl("fk_Contrato", $this->Contrato->CurrentValue);
        }
        if ($detailUrl == "") {
            $detailUrl = "ContratoClienteList";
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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "Contrato_Cliente";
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
            $this->Contrato->setDbValue($conn->lastInsertId());
            $rs['Contrato'] = $this->Contrato->DbValue;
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
            if (!isset($rs['Contrato']) && !EmptyValue($this->Contrato->CurrentValue)) {
                $rs['Contrato'] = $this->Contrato->CurrentValue;
            }
        }
        if ($success && $this->AuditTrailOnEdit && $rsold) {
            $rsaudit = $rs;
            $fldname = 'Contrato';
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
            if (array_key_exists('Contrato', $rs)) {
                AddFilter($where, QuotedName('Contrato', $this->Dbid) . '=' . QuotedValue($rs['Contrato'], $this->Contrato->DataType, $this->Dbid));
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
        $this->Fecha->DbValue = $row['Fecha'];
        $this->Plan_Pago->DbValue = $row['Plan_Pago'];
        $this->Dias_Pagados->DbValue = $row['Dias_Pagados'];
        $this->Fecha_Vencimiento->DbValue = $row['Fecha_Vencimiento'];
        $this->Fecha_Creacion->DbValue = $row['Fecha_Creacion'];
        $this->Monto_Bs->DbValue = $row['Monto_Bs'];
        $this->Monto_Divisa->DbValue = $row['Monto_Divisa'];
        $this->Activo->DbValue = $row['Activo'];
        $this->Pagado->DbValue = $row['Pagado'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`Contrato` = @Contrato@";
    }

    // Get Key
    public function getKey($current = false, $keySeparator = null)
    {
        $keys = [];
        $val = $current ? $this->Contrato->CurrentValue : $this->Contrato->OldValue;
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
                $this->Contrato->CurrentValue = $keys[0];
            } else {
                $this->Contrato->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null, $current = false)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('Contrato', $row) ? $row['Contrato'] : null;
        } else {
            $val = !EmptyValue($this->Contrato->OldValue) && !$current ? $this->Contrato->OldValue : $this->Contrato->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@Contrato@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("ContratoClienteList");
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
            "ContratoClienteView" => $Language->phrase("View"),
            "ContratoClienteEdit" => $Language->phrase("Edit"),
            "ContratoClienteAdd" => $Language->phrase("Add"),
            default => ""
        };
    }

    // Default route URL
    public function getDefaultRouteUrl()
    {
        return "ContratoClienteList";
    }

    // API page name
    public function getApiPageName($action)
    {
        return match (strtolower($action)) {
            Config("API_VIEW_ACTION") => "ContratoClienteView",
            Config("API_ADD_ACTION") => "ContratoClienteAdd",
            Config("API_EDIT_ACTION") => "ContratoClienteEdit",
            Config("API_DELETE_ACTION") => "ContratoClienteDelete",
            Config("API_LIST_ACTION") => "ContratoClienteList",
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
        return "ContratoClienteList";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ContratoClienteView", $parm);
        } else {
            $url = $this->keyUrl("ContratoClienteView", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "ContratoClienteAdd?" . $parm;
        } else {
            $url = "ContratoClienteAdd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ContratoClienteEdit", $parm);
        } else {
            $url = $this->keyUrl("ContratoClienteEdit", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl("ContratoClienteList", "action=edit");
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ContratoClienteAdd", $parm);
        } else {
            $url = $this->keyUrl("ContratoClienteAdd", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl("ContratoClienteList", "action=copy");
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl($parm = "")
    {
        if ($this->UseAjaxActions && ConvertToBool(Param("infinitescroll")) && CurrentPageID() == "list") {
            return $this->keyUrl(GetApiUrl(Config("API_DELETE_ACTION") . "/" . $this->TableVar));
        } else {
            return $this->keyUrl("ContratoClienteDelete", $parm);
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
        $json .= "\"Contrato\":" . VarToJson($this->Contrato->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->Contrato->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->Contrato->CurrentValue);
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
            if (($keyValue = Param("Contrato") ?? Route("Contrato")) !== null) {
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
                $this->Contrato->CurrentValue = $key;
            } else {
                $this->Contrato->OldValue = $key;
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
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Plan_Pago->setDbValue($row['Plan_Pago']);
        $this->Dias_Pagados->setDbValue($row['Dias_Pagados']);
        $this->Fecha_Vencimiento->setDbValue($row['Fecha_Vencimiento']);
        $this->Fecha_Creacion->setDbValue($row['Fecha_Creacion']);
        $this->Monto_Bs->setDbValue($row['Monto_Bs']);
        $this->Monto_Divisa->setDbValue($row['Monto_Divisa']);
        $this->Activo->setDbValue($row['Activo']);
        $this->Pagado->setDbValue($row['Pagado']);
    }

    // Render list content
    public function renderListContent($filter)
    {
        global $Response;
        $listPage = "ContratoClienteList";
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

        // Fecha

        // Plan_Pago

        // Dias_Pagados

        // Fecha_Vencimiento

        // Fecha_Creacion

        // Monto_Bs

        // Monto_Divisa

        // Activo

        // Pagado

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

        // Contrato
        $this->Contrato->ViewValue = $this->Contrato->CurrentValue;

        // Fecha
        $this->Fecha->ViewValue = $this->Fecha->CurrentValue;
        $this->Fecha->ViewValue = FormatDateTime($this->Fecha->ViewValue, $this->Fecha->formatPattern());

        // Plan_Pago
        $curVal = strval($this->Plan_Pago->CurrentValue);
        if ($curVal != "") {
            $this->Plan_Pago->ViewValue = $this->Plan_Pago->lookupCacheOption($curVal);
            if ($this->Plan_Pago->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Plan_Pago->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Plan_Pago->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                $sqlWrk = $this->Plan_Pago->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Plan_Pago->Lookup->renderViewRow($rswrk[0]);
                    $this->Plan_Pago->ViewValue = $this->Plan_Pago->displayValue($arwrk);
                } else {
                    $this->Plan_Pago->ViewValue = FormatNumber($this->Plan_Pago->CurrentValue, $this->Plan_Pago->formatPattern());
                }
            }
        } else {
            $this->Plan_Pago->ViewValue = null;
        }

        // Dias_Pagados
        $this->Dias_Pagados->ViewValue = $this->Dias_Pagados->CurrentValue;
        $this->Dias_Pagados->ViewValue = FormatNumber($this->Dias_Pagados->ViewValue, $this->Dias_Pagados->formatPattern());

        // Fecha_Vencimiento
        $this->Fecha_Vencimiento->ViewValue = $this->Fecha_Vencimiento->CurrentValue;
        $this->Fecha_Vencimiento->ViewValue = FormatDateTime($this->Fecha_Vencimiento->ViewValue, $this->Fecha_Vencimiento->formatPattern());

        // Fecha_Creacion
        $this->Fecha_Creacion->ViewValue = $this->Fecha_Creacion->CurrentValue;
        $this->Fecha_Creacion->ViewValue = FormatDateTime($this->Fecha_Creacion->ViewValue, $this->Fecha_Creacion->formatPattern());

        // Monto_Bs
        $this->Monto_Bs->ViewValue = $this->Monto_Bs->CurrentValue;
        $this->Monto_Bs->ViewValue = FormatNumber($this->Monto_Bs->ViewValue, $this->Monto_Bs->formatPattern());

        // Monto_Divisa
        $this->Monto_Divisa->ViewValue = $this->Monto_Divisa->CurrentValue;
        $this->Monto_Divisa->ViewValue = FormatNumber($this->Monto_Divisa->ViewValue, $this->Monto_Divisa->formatPattern());

        // Activo
        if (ConvertToBool($this->Activo->CurrentValue)) {
            $this->Activo->ViewValue = $this->Activo->tagCaption(1) != "" ? $this->Activo->tagCaption(1) : "SI";
        } else {
            $this->Activo->ViewValue = $this->Activo->tagCaption(2) != "" ? $this->Activo->tagCaption(2) : "NO";
        }

        // Pagado
        if (ConvertToBool($this->Pagado->CurrentValue)) {
            $this->Pagado->ViewValue = $this->Pagado->tagCaption(1) != "" ? $this->Pagado->tagCaption(1) : "SI";
        } else {
            $this->Pagado->ViewValue = $this->Pagado->tagCaption(2) != "" ? $this->Pagado->tagCaption(2) : "NO";
        }

        // Cliente
        $this->Cliente->HrefValue = "";
        $this->Cliente->TooltipValue = "";

        // Contrato
        $this->Contrato->HrefValue = "";
        $this->Contrato->TooltipValue = "";

        // Fecha
        $this->Fecha->HrefValue = "";
        $this->Fecha->TooltipValue = "";

        // Plan_Pago
        $this->Plan_Pago->HrefValue = "";
        $this->Plan_Pago->TooltipValue = "";

        // Dias_Pagados
        $this->Dias_Pagados->HrefValue = "";
        $this->Dias_Pagados->TooltipValue = "";

        // Fecha_Vencimiento
        $this->Fecha_Vencimiento->HrefValue = "";
        $this->Fecha_Vencimiento->TooltipValue = "";

        // Fecha_Creacion
        $this->Fecha_Creacion->HrefValue = "";
        $this->Fecha_Creacion->TooltipValue = "";

        // Monto_Bs
        $this->Monto_Bs->HrefValue = "";
        $this->Monto_Bs->TooltipValue = "";

        // Monto_Divisa
        $this->Monto_Divisa->HrefValue = "";
        $this->Monto_Divisa->TooltipValue = "";

        // Activo
        $this->Activo->HrefValue = "";
        $this->Activo->TooltipValue = "";

        // Pagado
        $this->Pagado->HrefValue = "";
        $this->Pagado->TooltipValue = "";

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
        $this->Cliente->PlaceHolder = RemoveHtml($this->Cliente->caption());

        // Contrato
        $this->Contrato->setupEditAttributes();
        $this->Contrato->EditValue = $this->Contrato->CurrentValue;

        // Fecha
        $this->Fecha->setupEditAttributes();
        $this->Fecha->EditValue = FormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Fecha->PlaceHolder = RemoveHtml($this->Fecha->caption());

        // Plan_Pago
        $this->Plan_Pago->setupEditAttributes();
        $this->Plan_Pago->PlaceHolder = RemoveHtml($this->Plan_Pago->caption());

        // Dias_Pagados
        $this->Dias_Pagados->setupEditAttributes();
        $this->Dias_Pagados->EditValue = $this->Dias_Pagados->CurrentValue;
        $this->Dias_Pagados->PlaceHolder = RemoveHtml($this->Dias_Pagados->caption());
        if (strval($this->Dias_Pagados->EditValue) != "" && is_numeric($this->Dias_Pagados->EditValue)) {
            $this->Dias_Pagados->EditValue = FormatNumber($this->Dias_Pagados->EditValue, null);
        }

        // Fecha_Vencimiento
        $this->Fecha_Vencimiento->setupEditAttributes();
        $this->Fecha_Vencimiento->EditValue = FormatDateTime($this->Fecha_Vencimiento->CurrentValue, $this->Fecha_Vencimiento->formatPattern());
        $this->Fecha_Vencimiento->PlaceHolder = RemoveHtml($this->Fecha_Vencimiento->caption());

        // Fecha_Creacion
        $this->Fecha_Creacion->setupEditAttributes();
        $this->Fecha_Creacion->EditValue = FormatDateTime($this->Fecha_Creacion->CurrentValue, $this->Fecha_Creacion->formatPattern());
        $this->Fecha_Creacion->PlaceHolder = RemoveHtml($this->Fecha_Creacion->caption());

        // Monto_Bs
        $this->Monto_Bs->setupEditAttributes();
        $this->Monto_Bs->EditValue = $this->Monto_Bs->CurrentValue;
        $this->Monto_Bs->PlaceHolder = RemoveHtml($this->Monto_Bs->caption());
        if (strval($this->Monto_Bs->EditValue) != "" && is_numeric($this->Monto_Bs->EditValue)) {
            $this->Monto_Bs->EditValue = FormatNumber($this->Monto_Bs->EditValue, null);
        }

        // Monto_Divisa
        $this->Monto_Divisa->setupEditAttributes();
        $this->Monto_Divisa->EditValue = $this->Monto_Divisa->CurrentValue;
        $this->Monto_Divisa->PlaceHolder = RemoveHtml($this->Monto_Divisa->caption());
        if (strval($this->Monto_Divisa->EditValue) != "" && is_numeric($this->Monto_Divisa->EditValue)) {
            $this->Monto_Divisa->EditValue = FormatNumber($this->Monto_Divisa->EditValue, null);
        }

        // Activo
        $this->Activo->EditValue = $this->Activo->options(false);
        $this->Activo->PlaceHolder = RemoveHtml($this->Activo->caption());

        // Pagado
        $this->Pagado->EditValue = $this->Pagado->options(false);
        $this->Pagado->PlaceHolder = RemoveHtml($this->Pagado->caption());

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
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Plan_Pago);
                    $doc->exportCaption($this->Dias_Pagados);
                    $doc->exportCaption($this->Fecha_Vencimiento);
                    $doc->exportCaption($this->Fecha_Creacion);
                    $doc->exportCaption($this->Monto_Bs);
                    $doc->exportCaption($this->Monto_Divisa);
                    $doc->exportCaption($this->Activo);
                    $doc->exportCaption($this->Pagado);
                } else {
                    $doc->exportCaption($this->Cliente);
                    $doc->exportCaption($this->Contrato);
                    $doc->exportCaption($this->Fecha);
                    $doc->exportCaption($this->Plan_Pago);
                    $doc->exportCaption($this->Dias_Pagados);
                    $doc->exportCaption($this->Fecha_Vencimiento);
                    $doc->exportCaption($this->Fecha_Creacion);
                    $doc->exportCaption($this->Monto_Bs);
                    $doc->exportCaption($this->Monto_Divisa);
                    $doc->exportCaption($this->Activo);
                    $doc->exportCaption($this->Pagado);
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
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Plan_Pago);
                        $doc->exportField($this->Dias_Pagados);
                        $doc->exportField($this->Fecha_Vencimiento);
                        $doc->exportField($this->Fecha_Creacion);
                        $doc->exportField($this->Monto_Bs);
                        $doc->exportField($this->Monto_Divisa);
                        $doc->exportField($this->Activo);
                        $doc->exportField($this->Pagado);
                    } else {
                        $doc->exportField($this->Cliente);
                        $doc->exportField($this->Contrato);
                        $doc->exportField($this->Fecha);
                        $doc->exportField($this->Plan_Pago);
                        $doc->exportField($this->Dias_Pagados);
                        $doc->exportField($this->Fecha_Vencimiento);
                        $doc->exportField($this->Fecha_Creacion);
                        $doc->exportField($this->Monto_Bs);
                        $doc->exportField($this->Monto_Divisa);
                        $doc->exportField($this->Activo);
                        $doc->exportField($this->Pagado);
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
        WriteAuditLog(CurrentUserIdentifier(), $typ, 'Contrato_Cliente');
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
        $key .= $rs['Contrato'];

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
                WriteAuditLog($usr, "A", 'Contrato_Cliente', $fldname, $key, "", $newvalue);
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
        $key .= $rsold['Contrato'];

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
                    WriteAuditLog($usr, "U", 'Contrato_Cliente', $fldname, $key, $oldvalue, $newvalue);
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
        $key .= $rs['Contrato'];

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
                WriteAuditLog($usr, "D", 'Contrato_Cliente', $fldname, $key, $oldvalue);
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
        if(isset($_GET["xCliente"])) { 
            $Cliente = intval($_GET["xCliente"]);
            AddFilter($filter, "Cliente = $Cliente");
        }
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

        // Crear objetos DateTime para la fecha a validar y la fecha actual
        date_default_timezone_set('America/Caracas');
        $fecha = new \DateTime($rsnew["Fecha"]);
        $fecha->add(new \DateInterval('P1D'));
        $fecha_actual = new \DateTime('today');
        // $fecha_actual->sub(new \DateInterval('P1D'));
        // die($rsnew["Fecha"] . " / " . $fecha->format('Y-m-d H:i:s') . " " . $fecha_actual->format('Y-m-d H:i:s'));

        // Se comenta dado que Richard no quiere esta restricción oir los momnetos
        /*
        if($fecha < $fecha_actual) {
            $this->CancelMessage = "La fecha no puede ser menor a la fecha actual.";
            return false;
        }
        */
        $Cliente = (int)$rsnew["Cliente"];
        $sql = "UPDATE Contrato_Cliente 
                SET
                    Activo = 0
                WHERE Cliente = $Cliente AND Activo = 1;";
        Execute($sql);
        $rsnew["Fecha_Creacion"] = date("Y-m-d");
        $PlanPago = $rsnew["Plan_Pago"];
        $sql = "SELECT Precio_Actual, Precio_Divisa, Suma_Periocidad FROM Plan_Pago WHERE Codigo = $PlanPago;";
        $row = ExecuteRow($sql);
        if((int)$row["Suma_Periocidad"] == 1) {
            $Precio_Actual = (float)$row["Precio_Actual"] * ((int)$rsnew["Dias_Pagados"]);
            $Precio_Divisa = (float)$row["Precio_Divisa"] * ((int)$rsnew["Dias_Pagados"]);
        } 
        else {
            $Precio_Actual = (float)$row["Precio_Actual"];
            $Precio_Divisa = (float)$row["Precio_Divisa"];
        }
        $rsnew["Monto_Bs"] = $Precio_Actual;
        $rsnew["Monto_Divisa"] = $Precio_Divisa;
        return true;
    }
    // Row Inserted event
    public function rowInserted($rsold, $rsnew)
    {
        date_default_timezone_set('America/Caracas');
        $sql = "Select SF_Calcula_Fecha_Pago(" . $rsnew["Cliente"] . ") AS ALIAS";
        $Fecha_Vencimiento = ExecuteScalar($sql);
        $Contrato = (int)$rsnew["Contrato"];
        $Cliente = (int)$rsnew["Cliente"]; 
        $Plan_Contrato = (int)$rsnew["Plan_Pago"]; 
        $Monto = 0;
        $sql = "SELECT Precio_Divisa FROM Plan_Pago WHERE Codigo = $Plan_Contrato;";
        if($row = ExecuteRow($sql)) 
            $Monto = (float)$row["Precio_Divisa"];
        $sql = "UPDATE Contrato_Cliente SET Fecha_Vencimiento='$Fecha_Vencimiento', Activo = 1 WHERE Contrato = $Contrato;";
        Execute($sql);
        //Log("Row Inserted");
    }
    // Row Updating event
    public function rowUpdating($rsold, &$rsnew)
    {
        // Enter your code here
        // To cancel, set return value to false
        $PlanPago = $rsnew["Plan_Pago"];
        $sql = "SELECT Precio_Actual, Precio_Divisa, Suma_Periocidad FROM Plan_Pago WHERE Codigo = $PlanPago;";
        $row = ExecuteRow($sql);
        if((int)$row["Suma_Periocidad"] == 1) {
            $Precio_Actual = (float)$row["Precio_Actual"] * ((int)$rsnew["Dias_Pagados"]);
            $Precio_Divisa = (float)$row["Precio_Divisa"] * ((int)$rsnew["Dias_Pagados"]);
        } 
        else {
            $Precio_Actual = (float)$row["Precio_Actual"];
            $Precio_Divisa = (float)$row["Precio_Divisa"];
        }
        $rsnew["Monto_Bs"] = $Precio_Actual;
        $rsnew["Monto_Divisa"] = $Precio_Divisa;
        return true;
    }
    // Row Updated event
    public function rowUpdated($rsold, $rsnew)
    {
        $sql = "Select SF_Calcula_Fecha_Pago(" . $rsnew["Cliente"] . ") AS ALIAS";
        $Fecha_Vencimiento = ExecuteScalar($sql);
        $Contrato = (int)$rsold["Contrato"];
        $sql = "UPDATE Contrato_Cliente SET Fecha_Vencimiento='$Fecha_Vencimiento', Activo = 1 WHERE Contrato = $Contrato;";
        Execute($sql);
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
