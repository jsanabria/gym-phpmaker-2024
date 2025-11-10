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
 * Table class for Entradas_Salidas
 */
class EntradasSalidas extends DbTable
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
    public $Id_Documento;
    public $Articulo;
    public $Cantidad_Movimiento;
    public $Costo_Unidad;
    public $Costo;
    public $Precio_Unidad;
    public $Precio;
    public $Alicuota;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $CurrentLanguage, $CurrentLocale;

        // Language object
        $Language = Container("app.language");
        $this->TableVar = "Entradas_Salidas";
        $this->TableName = 'Entradas_Salidas';
        $this->TableType = "TABLE";
        $this->ImportUseTransaction = $this->supportsTransaction() && Config("IMPORT_USE_TRANSACTION");
        $this->UseTransaction = $this->supportsTransaction() && Config("USE_TRANSACTION");

        // Update Table
        $this->UpdateTable = "Entradas_Salidas";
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
        $this->DetailAdd = true; // Allow detail add
        $this->DetailEdit = true; // Allow detail edit
        $this->DetailView = true; // Allow detail view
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
            'TEXT' // Edit Tag
        );
        $this->Tipo_Documento->InputTextType = "text";
        $this->Tipo_Documento->IsForeignKey = true; // Foreign key field
        $this->Tipo_Documento->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Tipo_Documento'] = &$this->Tipo_Documento;

        // Id_Documento
        $this->Id_Documento = new DbField(
            $this, // Table
            'x_Id_Documento', // Variable name
            'Id_Documento', // Name
            '`Id_Documento`', // Expression
            '`Id_Documento`', // Basic search expression
            19, // Type
            10, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Id_Documento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Id_Documento->InputTextType = "text";
        $this->Id_Documento->Raw = true;
        $this->Id_Documento->IsForeignKey = true; // Foreign key field
        $this->Id_Documento->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Id_Documento->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Id_Documento'] = &$this->Id_Documento;

        // Articulo
        $this->Articulo = new DbField(
            $this, // Table
            'x_Articulo', // Variable name
            'Articulo', // Name
            '`Articulo`', // Expression
            '`Articulo`', // Basic search expression
            19, // Type
            10, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Articulo`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Articulo->InputTextType = "text";
        $this->Articulo->Raw = true;
        $this->Articulo->Required = true; // Required field
        $this->Articulo->setSelectMultiple(false); // Select one
        $this->Articulo->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Articulo->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Articulo->Lookup = new Lookup($this->Articulo, 'Articulo', false, 'Id', ["Nombre","Categoria","",""], '', '', [], [], [], [], [], [], false, '`Nombre`', '', "CONCAT(COALESCE(`Nombre`, ''),'" . ValueSeparator(1, $this->Articulo) . "',COALESCE(`Categoria`,''))");
        $this->Articulo->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Articulo->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Articulo'] = &$this->Articulo;

        // Cantidad_Movimiento
        $this->Cantidad_Movimiento = new DbField(
            $this, // Table
            'x_Cantidad_Movimiento', // Variable name
            'Cantidad_Movimiento', // Name
            '`Cantidad_Movimiento`', // Expression
            '`Cantidad_Movimiento`', // Basic search expression
            131, // Type
            12, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Cantidad_Movimiento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Cantidad_Movimiento->InputTextType = "text";
        $this->Cantidad_Movimiento->Raw = true;
        $this->Cantidad_Movimiento->Required = true; // Required field
        $this->Cantidad_Movimiento->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Cantidad_Movimiento->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Cantidad_Movimiento'] = &$this->Cantidad_Movimiento;

        // Costo_Unidad
        $this->Costo_Unidad = new DbField(
            $this, // Table
            'x_Costo_Unidad', // Variable name
            'Costo_Unidad', // Name
            '`Costo_Unidad`', // Expression
            '`Costo_Unidad`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Costo_Unidad`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Costo_Unidad->InputTextType = "text";
        $this->Costo_Unidad->Raw = true;
        $this->Costo_Unidad->Required = true; // Required field
        $this->Costo_Unidad->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Costo_Unidad->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Costo_Unidad'] = &$this->Costo_Unidad;

        // Costo
        $this->Costo = new DbField(
            $this, // Table
            'x_Costo', // Variable name
            'Costo', // Name
            '`Costo`', // Expression
            '`Costo`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Costo`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Costo->InputTextType = "text";
        $this->Costo->Raw = true;
        $this->Costo->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Costo->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Costo'] = &$this->Costo;

        // Precio_Unidad
        $this->Precio_Unidad = new DbField(
            $this, // Table
            'x_Precio_Unidad', // Variable name
            'Precio_Unidad', // Name
            '`Precio_Unidad`', // Expression
            '`Precio_Unidad`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Precio_Unidad`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Precio_Unidad->InputTextType = "text";
        $this->Precio_Unidad->Raw = true;
        $this->Precio_Unidad->Required = true; // Required field
        $this->Precio_Unidad->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Precio_Unidad->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Precio_Unidad'] = &$this->Precio_Unidad;

        // Precio
        $this->Precio = new DbField(
            $this, // Table
            'x_Precio', // Variable name
            'Precio', // Name
            '`Precio`', // Expression
            '`Precio`', // Basic search expression
            131, // Type
            16, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Precio`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Precio->InputTextType = "text";
        $this->Precio->Raw = true;
        $this->Precio->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Precio->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Precio'] = &$this->Precio;

        // Alicuota
        $this->Alicuota = new DbField(
            $this, // Table
            'x_Alicuota', // Variable name
            'Alicuota', // Name
            '`Alicuota`', // Expression
            '`Alicuota`', // Basic search expression
            131, // Type
            7, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Alicuota`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Alicuota->InputTextType = "text";
        $this->Alicuota->Raw = true;
        $this->Alicuota->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Alicuota->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Alicuota'] = &$this->Alicuota;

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

    // Current master table name
    public function getCurrentMasterTable()
    {
        return Session(PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_MASTER_TABLE"));
    }

    public function setCurrentMasterTable($v)
    {
        $_SESSION[PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_MASTER_TABLE")] = $v;
    }

    // Get master WHERE clause from session values
    public function getMasterFilterFromSession()
    {
        // Master filter
        $masterFilter = "";
        if ($this->getCurrentMasterTable() == "Entradas") {
            $masterTable = Container("Entradas");
            if ($this->Tipo_Documento->getSessionValue() != "") {
                $masterFilter .= "" . GetKeyFilter($masterTable->Tipo_Documento, $this->Tipo_Documento->getSessionValue(), $masterTable->Tipo_Documento->DataType, $masterTable->Dbid);
            } else {
                return "";
            }
            if ($this->Id_Documento->getSessionValue() != "") {
                $masterFilter .= " AND " . GetKeyFilter($masterTable->Id, $this->Id_Documento->getSessionValue(), $masterTable->Id->DataType, $masterTable->Dbid);
            } else {
                return "";
            }
        }
        if ($this->getCurrentMasterTable() == "Salidas") {
            $masterTable = Container("Salidas");
            if ($this->Tipo_Documento->getSessionValue() != "") {
                $masterFilter .= "" . GetKeyFilter($masterTable->Tipo_Documento, $this->Tipo_Documento->getSessionValue(), $masterTable->Tipo_Documento->DataType, $masterTable->Dbid);
            } else {
                return "";
            }
            if ($this->Id_Documento->getSessionValue() != "") {
                $masterFilter .= " AND " . GetKeyFilter($masterTable->Id, $this->Id_Documento->getSessionValue(), $masterTable->Id->DataType, $masterTable->Dbid);
            } else {
                return "";
            }
        }
        return $masterFilter;
    }

    // Get detail WHERE clause from session values
    public function getDetailFilterFromSession()
    {
        // Detail filter
        $detailFilter = "";
        if ($this->getCurrentMasterTable() == "Entradas") {
            $masterTable = Container("Entradas");
            if ($this->Tipo_Documento->getSessionValue() != "") {
                $detailFilter .= "" . GetKeyFilter($this->Tipo_Documento, $this->Tipo_Documento->getSessionValue(), $masterTable->Tipo_Documento->DataType, $this->Dbid);
            } else {
                return "";
            }
            if ($this->Id_Documento->getSessionValue() != "") {
                $detailFilter .= " AND " . GetKeyFilter($this->Id_Documento, $this->Id_Documento->getSessionValue(), $masterTable->Id->DataType, $this->Dbid);
            } else {
                return "";
            }
        }
        if ($this->getCurrentMasterTable() == "Salidas") {
            $masterTable = Container("Salidas");
            if ($this->Tipo_Documento->getSessionValue() != "") {
                $detailFilter .= "" . GetKeyFilter($this->Tipo_Documento, $this->Tipo_Documento->getSessionValue(), $masterTable->Tipo_Documento->DataType, $this->Dbid);
            } else {
                return "";
            }
            if ($this->Id_Documento->getSessionValue() != "") {
                $detailFilter .= " AND " . GetKeyFilter($this->Id_Documento, $this->Id_Documento->getSessionValue(), $masterTable->Id->DataType, $this->Dbid);
            } else {
                return "";
            }
        }
        return $detailFilter;
    }

    /**
     * Get master filter
     *
     * @param object $masterTable Master Table
     * @param array $keys Detail Keys
     * @return mixed NULL is returned if all keys are empty, Empty string is returned if some keys are empty and is required
     */
    public function getMasterFilter($masterTable, $keys)
    {
        $validKeys = true;
        switch ($masterTable->TableVar) {
            case "Entradas":
                $key = $keys["Tipo_Documento"] ?? "";
                if (EmptyValue($key)) {
                    if ($masterTable->Tipo_Documento->Required) { // Required field and empty value
                        return ""; // Return empty filter
                    }
                    $validKeys = false;
                } elseif (!$validKeys) { // Already has empty key
                    return ""; // Return empty filter
                }
                $key = $keys["Id_Documento"] ?? "";
                if (EmptyValue($key)) {
                    if ($masterTable->Id->Required) { // Required field and empty value
                        return ""; // Return empty filter
                    }
                    $validKeys = false;
                } elseif (!$validKeys) { // Already has empty key
                    return ""; // Return empty filter
                }
                if ($validKeys) {
                    return GetKeyFilter($masterTable->Tipo_Documento, $keys["Tipo_Documento"], $this->Tipo_Documento->DataType, $this->Dbid) . " AND " . GetKeyFilter($masterTable->Id, $keys["Id_Documento"], $this->Id_Documento->DataType, $this->Dbid);
                }
                break;
            case "Salidas":
                $key = $keys["Tipo_Documento"] ?? "";
                if (EmptyValue($key)) {
                    if ($masterTable->Tipo_Documento->Required) { // Required field and empty value
                        return ""; // Return empty filter
                    }
                    $validKeys = false;
                } elseif (!$validKeys) { // Already has empty key
                    return ""; // Return empty filter
                }
                $key = $keys["Id_Documento"] ?? "";
                if (EmptyValue($key)) {
                    if ($masterTable->Id->Required) { // Required field and empty value
                        return ""; // Return empty filter
                    }
                    $validKeys = false;
                } elseif (!$validKeys) { // Already has empty key
                    return ""; // Return empty filter
                }
                if ($validKeys) {
                    return GetKeyFilter($masterTable->Tipo_Documento, $keys["Tipo_Documento"], $this->Tipo_Documento->DataType, $this->Dbid) . " AND " . GetKeyFilter($masterTable->Id, $keys["Id_Documento"], $this->Id_Documento->DataType, $this->Dbid);
                }
                break;
        }
        return null; // All null values and no required fields
    }

    // Get detail filter
    public function getDetailFilter($masterTable)
    {
        switch ($masterTable->TableVar) {
            case "Entradas":
                return GetKeyFilter($this->Tipo_Documento, $masterTable->Tipo_Documento->DbValue, $masterTable->Tipo_Documento->DataType, $masterTable->Dbid) . " AND " . GetKeyFilter($this->Id_Documento, $masterTable->Id->DbValue, $masterTable->Id->DataType, $masterTable->Dbid);
            case "Salidas":
                return GetKeyFilter($this->Tipo_Documento, $masterTable->Tipo_Documento->DbValue, $masterTable->Tipo_Documento->DataType, $masterTable->Dbid) . " AND " . GetKeyFilter($this->Id_Documento, $masterTable->Id->DbValue, $masterTable->Id->DataType, $masterTable->Dbid);
        }
        return "";
    }

    // Render X Axis for chart
    public function renderChartXAxis($chartVar, $chartRow)
    {
        return $chartRow;
    }

    // Get FROM clause
    public function getSqlFrom()
    {
        return ($this->SqlFrom != "") ? $this->SqlFrom : "Entradas_Salidas";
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
        $this->Id_Documento->DbValue = $row['Id_Documento'];
        $this->Articulo->DbValue = $row['Articulo'];
        $this->Cantidad_Movimiento->DbValue = $row['Cantidad_Movimiento'];
        $this->Costo_Unidad->DbValue = $row['Costo_Unidad'];
        $this->Costo->DbValue = $row['Costo'];
        $this->Precio_Unidad->DbValue = $row['Precio_Unidad'];
        $this->Precio->DbValue = $row['Precio'];
        $this->Alicuota->DbValue = $row['Alicuota'];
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
        return $_SESSION[$name] ?? GetUrl("EntradasSalidasList");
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
            "EntradasSalidasView" => $Language->phrase("View"),
            "EntradasSalidasEdit" => $Language->phrase("Edit"),
            "EntradasSalidasAdd" => $Language->phrase("Add"),
            default => ""
        };
    }

    // Default route URL
    public function getDefaultRouteUrl()
    {
        return "EntradasSalidasList";
    }

    // API page name
    public function getApiPageName($action)
    {
        return match (strtolower($action)) {
            Config("API_VIEW_ACTION") => "EntradasSalidasView",
            Config("API_ADD_ACTION") => "EntradasSalidasAdd",
            Config("API_EDIT_ACTION") => "EntradasSalidasEdit",
            Config("API_DELETE_ACTION") => "EntradasSalidasDelete",
            Config("API_LIST_ACTION") => "EntradasSalidasList",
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
        return "EntradasSalidasList";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("EntradasSalidasView", $parm);
        } else {
            $url = $this->keyUrl("EntradasSalidasView", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "EntradasSalidasAdd?" . $parm;
        } else {
            $url = "EntradasSalidasAdd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("EntradasSalidasEdit", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl("EntradasSalidasList", "action=edit");
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        $url = $this->keyUrl("EntradasSalidasAdd", $parm);
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl("EntradasSalidasList", "action=copy");
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl($parm = "")
    {
        if ($this->UseAjaxActions && ConvertToBool(Param("infinitescroll")) && CurrentPageID() == "list") {
            return $this->keyUrl(GetApiUrl(Config("API_DELETE_ACTION") . "/" . $this->TableVar));
        } else {
            return $this->keyUrl("EntradasSalidasDelete", $parm);
        }
    }

    // Add master url
    public function addMasterUrl($url)
    {
        if ($this->getCurrentMasterTable() == "Entradas" && !ContainsString($url, Config("TABLE_SHOW_MASTER") . "=")) {
            $url .= (ContainsString($url, "?") ? "&" : "?") . Config("TABLE_SHOW_MASTER") . "=" . $this->getCurrentMasterTable();
            $url .= "&" . GetForeignKeyUrl("fk_Tipo_Documento", $this->Tipo_Documento->getSessionValue()); // Use Session Value
            $url .= "&" . GetForeignKeyUrl("fk_Id", $this->Id_Documento->getSessionValue()); // Use Session Value
        }
        if ($this->getCurrentMasterTable() == "Salidas" && !ContainsString($url, Config("TABLE_SHOW_MASTER") . "=")) {
            $url .= (ContainsString($url, "?") ? "&" : "?") . Config("TABLE_SHOW_MASTER") . "=" . $this->getCurrentMasterTable();
            $url .= "&" . GetForeignKeyUrl("fk_Tipo_Documento", $this->Tipo_Documento->getSessionValue()); // Use Session Value
            $url .= "&" . GetForeignKeyUrl("fk_Id", $this->Id_Documento->getSessionValue()); // Use Session Value
        }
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
        $this->Id_Documento->setDbValue($row['Id_Documento']);
        $this->Articulo->setDbValue($row['Articulo']);
        $this->Cantidad_Movimiento->setDbValue($row['Cantidad_Movimiento']);
        $this->Costo_Unidad->setDbValue($row['Costo_Unidad']);
        $this->Costo->setDbValue($row['Costo']);
        $this->Precio_Unidad->setDbValue($row['Precio_Unidad']);
        $this->Precio->setDbValue($row['Precio']);
        $this->Alicuota->setDbValue($row['Alicuota']);
    }

    // Render list content
    public function renderListContent($filter)
    {
        global $Response;
        $listPage = "EntradasSalidasList";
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

        // Id_Documento

        // Articulo

        // Cantidad_Movimiento

        // Costo_Unidad

        // Costo

        // Precio_Unidad

        // Precio

        // Alicuota

        // Id
        $this->Id->ViewValue = $this->Id->CurrentValue;

        // Tipo_Documento
        $this->Tipo_Documento->ViewValue = $this->Tipo_Documento->CurrentValue;

        // Id_Documento
        $this->Id_Documento->ViewValue = $this->Id_Documento->CurrentValue;
        $this->Id_Documento->ViewValue = FormatNumber($this->Id_Documento->ViewValue, $this->Id_Documento->formatPattern());

        // Articulo
        $curVal = strval($this->Articulo->CurrentValue);
        if ($curVal != "") {
            $this->Articulo->ViewValue = $this->Articulo->lookupCacheOption($curVal);
            if ($this->Articulo->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Articulo->Lookup->getTable()->Fields["Id"]->searchExpression(), "=", $curVal, $this->Articulo->Lookup->getTable()->Fields["Id"]->searchDataType(), "");
                $sqlWrk = $this->Articulo->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Articulo->Lookup->renderViewRow($rswrk[0]);
                    $this->Articulo->ViewValue = $this->Articulo->displayValue($arwrk);
                } else {
                    $this->Articulo->ViewValue = FormatNumber($this->Articulo->CurrentValue, $this->Articulo->formatPattern());
                }
            }
        } else {
            $this->Articulo->ViewValue = null;
        }

        // Cantidad_Movimiento
        $this->Cantidad_Movimiento->ViewValue = $this->Cantidad_Movimiento->CurrentValue;
        $this->Cantidad_Movimiento->ViewValue = FormatNumber($this->Cantidad_Movimiento->ViewValue, $this->Cantidad_Movimiento->formatPattern());

        // Costo_Unidad
        $this->Costo_Unidad->ViewValue = $this->Costo_Unidad->CurrentValue;
        $this->Costo_Unidad->ViewValue = FormatNumber($this->Costo_Unidad->ViewValue, $this->Costo_Unidad->formatPattern());

        // Costo
        $this->Costo->ViewValue = $this->Costo->CurrentValue;
        $this->Costo->ViewValue = FormatNumber($this->Costo->ViewValue, $this->Costo->formatPattern());

        // Precio_Unidad
        $this->Precio_Unidad->ViewValue = $this->Precio_Unidad->CurrentValue;
        $this->Precio_Unidad->ViewValue = FormatNumber($this->Precio_Unidad->ViewValue, $this->Precio_Unidad->formatPattern());

        // Precio
        $this->Precio->ViewValue = $this->Precio->CurrentValue;
        $this->Precio->ViewValue = FormatNumber($this->Precio->ViewValue, $this->Precio->formatPattern());

        // Alicuota
        $this->Alicuota->ViewValue = $this->Alicuota->CurrentValue;
        $this->Alicuota->ViewValue = FormatNumber($this->Alicuota->ViewValue, $this->Alicuota->formatPattern());

        // Id
        $this->Id->HrefValue = "";
        $this->Id->TooltipValue = "";

        // Tipo_Documento
        $this->Tipo_Documento->HrefValue = "";
        $this->Tipo_Documento->TooltipValue = "";

        // Id_Documento
        $this->Id_Documento->HrefValue = "";
        $this->Id_Documento->TooltipValue = "";

        // Articulo
        $this->Articulo->HrefValue = "";
        $this->Articulo->TooltipValue = "";

        // Cantidad_Movimiento
        $this->Cantidad_Movimiento->HrefValue = "";
        $this->Cantidad_Movimiento->TooltipValue = "";

        // Costo_Unidad
        $this->Costo_Unidad->HrefValue = "";
        $this->Costo_Unidad->TooltipValue = "";

        // Costo
        $this->Costo->HrefValue = "";
        $this->Costo->TooltipValue = "";

        // Precio_Unidad
        $this->Precio_Unidad->HrefValue = "";
        $this->Precio_Unidad->TooltipValue = "";

        // Precio
        $this->Precio->HrefValue = "";
        $this->Precio->TooltipValue = "";

        // Alicuota
        $this->Alicuota->HrefValue = "";
        $this->Alicuota->TooltipValue = "";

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
        if ($this->Tipo_Documento->getSessionValue() != "") {
            $this->Tipo_Documento->CurrentValue = GetForeignKeyValue($this->Tipo_Documento->getSessionValue());
            $this->Tipo_Documento->ViewValue = $this->Tipo_Documento->CurrentValue;
        } else {
            if (!$this->Tipo_Documento->Raw) {
                $this->Tipo_Documento->CurrentValue = HtmlDecode($this->Tipo_Documento->CurrentValue);
            }
            $this->Tipo_Documento->EditValue = $this->Tipo_Documento->CurrentValue;
            $this->Tipo_Documento->PlaceHolder = RemoveHtml($this->Tipo_Documento->caption());
        }

        // Id_Documento
        $this->Id_Documento->setupEditAttributes();
        if ($this->Id_Documento->getSessionValue() != "") {
            $this->Id_Documento->CurrentValue = GetForeignKeyValue($this->Id_Documento->getSessionValue());
            $this->Id_Documento->ViewValue = $this->Id_Documento->CurrentValue;
            $this->Id_Documento->ViewValue = FormatNumber($this->Id_Documento->ViewValue, $this->Id_Documento->formatPattern());
        } else {
            $this->Id_Documento->EditValue = $this->Id_Documento->CurrentValue;
            $this->Id_Documento->PlaceHolder = RemoveHtml($this->Id_Documento->caption());
            if (strval($this->Id_Documento->EditValue) != "" && is_numeric($this->Id_Documento->EditValue)) {
                $this->Id_Documento->EditValue = FormatNumber($this->Id_Documento->EditValue, null);
            }
        }

        // Articulo
        $this->Articulo->setupEditAttributes();
        $this->Articulo->PlaceHolder = RemoveHtml($this->Articulo->caption());

        // Cantidad_Movimiento
        $this->Cantidad_Movimiento->setupEditAttributes();
        $this->Cantidad_Movimiento->EditValue = $this->Cantidad_Movimiento->CurrentValue;
        $this->Cantidad_Movimiento->PlaceHolder = RemoveHtml($this->Cantidad_Movimiento->caption());
        if (strval($this->Cantidad_Movimiento->EditValue) != "" && is_numeric($this->Cantidad_Movimiento->EditValue)) {
            $this->Cantidad_Movimiento->EditValue = FormatNumber($this->Cantidad_Movimiento->EditValue, null);
        }

        // Costo_Unidad
        $this->Costo_Unidad->setupEditAttributes();
        $this->Costo_Unidad->EditValue = $this->Costo_Unidad->CurrentValue;
        $this->Costo_Unidad->PlaceHolder = RemoveHtml($this->Costo_Unidad->caption());
        if (strval($this->Costo_Unidad->EditValue) != "" && is_numeric($this->Costo_Unidad->EditValue)) {
            $this->Costo_Unidad->EditValue = FormatNumber($this->Costo_Unidad->EditValue, null);
        }

        // Costo
        $this->Costo->setupEditAttributes();
        $this->Costo->EditValue = $this->Costo->CurrentValue;
        $this->Costo->PlaceHolder = RemoveHtml($this->Costo->caption());
        if (strval($this->Costo->EditValue) != "" && is_numeric($this->Costo->EditValue)) {
            $this->Costo->EditValue = FormatNumber($this->Costo->EditValue, null);
        }

        // Precio_Unidad
        $this->Precio_Unidad->setupEditAttributes();
        $this->Precio_Unidad->EditValue = $this->Precio_Unidad->CurrentValue;
        $this->Precio_Unidad->PlaceHolder = RemoveHtml($this->Precio_Unidad->caption());
        if (strval($this->Precio_Unidad->EditValue) != "" && is_numeric($this->Precio_Unidad->EditValue)) {
            $this->Precio_Unidad->EditValue = FormatNumber($this->Precio_Unidad->EditValue, null);
        }

        // Precio
        $this->Precio->setupEditAttributes();
        $this->Precio->EditValue = $this->Precio->CurrentValue;
        $this->Precio->PlaceHolder = RemoveHtml($this->Precio->caption());
        if (strval($this->Precio->EditValue) != "" && is_numeric($this->Precio->EditValue)) {
            $this->Precio->EditValue = FormatNumber($this->Precio->EditValue, null);
        }

        // Alicuota
        $this->Alicuota->setupEditAttributes();
        $this->Alicuota->EditValue = $this->Alicuota->CurrentValue;
        $this->Alicuota->PlaceHolder = RemoveHtml($this->Alicuota->caption());
        if (strval($this->Alicuota->EditValue) != "" && is_numeric($this->Alicuota->EditValue)) {
            $this->Alicuota->EditValue = FormatNumber($this->Alicuota->EditValue, null);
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
                    $doc->exportCaption($this->Articulo);
                    $doc->exportCaption($this->Cantidad_Movimiento);
                    $doc->exportCaption($this->Costo_Unidad);
                    $doc->exportCaption($this->Costo);
                    $doc->exportCaption($this->Precio_Unidad);
                    $doc->exportCaption($this->Precio);
                    $doc->exportCaption($this->Alicuota);
                } else {
                    $doc->exportCaption($this->Id);
                    $doc->exportCaption($this->Tipo_Documento);
                    $doc->exportCaption($this->Id_Documento);
                    $doc->exportCaption($this->Articulo);
                    $doc->exportCaption($this->Cantidad_Movimiento);
                    $doc->exportCaption($this->Costo_Unidad);
                    $doc->exportCaption($this->Costo);
                    $doc->exportCaption($this->Precio_Unidad);
                    $doc->exportCaption($this->Precio);
                    $doc->exportCaption($this->Alicuota);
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
                        $doc->exportField($this->Articulo);
                        $doc->exportField($this->Cantidad_Movimiento);
                        $doc->exportField($this->Costo_Unidad);
                        $doc->exportField($this->Costo);
                        $doc->exportField($this->Precio_Unidad);
                        $doc->exportField($this->Precio);
                        $doc->exportField($this->Alicuota);
                    } else {
                        $doc->exportField($this->Id);
                        $doc->exportField($this->Tipo_Documento);
                        $doc->exportField($this->Id_Documento);
                        $doc->exportField($this->Articulo);
                        $doc->exportField($this->Cantidad_Movimiento);
                        $doc->exportField($this->Costo_Unidad);
                        $doc->exportField($this->Costo);
                        $doc->exportField($this->Precio_Unidad);
                        $doc->exportField($this->Precio);
                        $doc->exportField($this->Alicuota);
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
        $rsnew["Costo"] = intval($rsnew["Cantidad_Movimiento"]) * floatval($rsnew["Costo_Unidad"]);
        $rsnew["Precio"] = intval($rsnew["Cantidad_Movimiento"]) * floatval($rsnew["Precio_Unidad"]);
        if( $rsnew["Tipo_Documento"] == "TDCNET" or $rsnew["Tipo_Documento"] == "TDCASA" ) {
            $rsnew["Cantidad_Movimiento"] = (-1) * floatval($rsnew["Cantidad_Movimiento"]);
        }
        return true;
    }
    // Row Inserted event
    public function rowInserted($rsold, $rsnew)
    {
        CalcularTotales($rsnew["Tipo_Documento"], $rsnew["Id_Documento"]);
    }
    // Row Updating event
    public function rowUpdating($rsold, &$rsnew)
    {
        // Enter your code here
        // To cancel, set return value to false
        $rsnew["Costo"] = intval($rsnew["Cantidad_Movimiento"]) * floatval($rsnew["Costo_Unidad"]);
        $rsnew["Precio"] = intval($rsnew["Cantidad_Movimiento"]) * floatval($rsnew["Precio_Unidad"]);
        if( $rsold["Tipo_Documento"] == "TDCNET" or $rsold["Tipo_Documento"] == "TDCASA" ) {
            $rsnew["Cantidad_Movimiento"] = (-1) * floatval($rsnew["Cantidad_Movimiento"]);
        }
        return true;
    }
    // Row Updated event
    public function rowUpdated($rsold, $rsnew)
    {
        CalcularTotales($rsold["Tipo_Documento"], $rsold["Id_Documento"]);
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
        CalcularTotales($rs["Tipo_Documento"], $rs["Id_Documento"]);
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
