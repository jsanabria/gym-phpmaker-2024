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
 * Table class for Cliente
 */
class Cliente extends DbTable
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
    public $Cedula;
    public $Nacionalidad;
    public $Pais_Origen;
    public $Fecha_Nacimiento;
    public $Sexo;
    public $Nombre;
    public $Apellido;
    public $Direccion_Hab;
    public $Telefono;
    public $Telefono2;
    public $Peso_Inicial_Kilos;
    public $Plan_Inicial;
    public $Fecha_Inscripcion;
    public $Fecha_Creacion;
    public $Objetivo;
    public $Activo;
    public $Row_ID;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $CurrentLanguage, $CurrentLocale;

        // Language object
        $Language = Container("app.language");
        $this->TableVar = "Cliente";
        $this->TableName = 'Cliente';
        $this->TableType = "TABLE";
        $this->ImportUseTransaction = $this->supportsTransaction() && Config("IMPORT_USE_TRANSACTION");
        $this->UseTransaction = $this->supportsTransaction() && Config("USE_TRANSACTION");

        // Update Table
        $this->UpdateTable = "Cliente";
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

        // Cedula
        $this->Cedula = new DbField(
            $this, // Table
            'x_Cedula', // Variable name
            'Cedula', // Name
            '`Cedula`', // Expression
            '`Cedula`', // Basic search expression
            131, // Type
            19, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Cedula`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Cedula->InputTextType = "text";
        $this->Cedula->Raw = true;
        $this->Cedula->Required = true; // Required field
        $this->Cedula->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Cedula'] = &$this->Cedula;

        // Nacionalidad
        $this->Nacionalidad = new DbField(
            $this, // Table
            'x_Nacionalidad', // Variable name
            'Nacionalidad', // Name
            '`Nacionalidad`', // Expression
            '`Nacionalidad`', // Basic search expression
            200, // Type
            1, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Nacionalidad`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Nacionalidad->InputTextType = "text";
        $this->Nacionalidad->Required = true; // Required field
        $this->Nacionalidad->setSelectMultiple(false); // Select one
        $this->Nacionalidad->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Nacionalidad->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Nacionalidad->Lookup = new Lookup($this->Nacionalidad, 'Cliente', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Nacionalidad->OptionCount = 4;
        $this->Nacionalidad->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Nacionalidad'] = &$this->Nacionalidad;

        // Pais_Origen
        $this->Pais_Origen = new DbField(
            $this, // Table
            'x_Pais_Origen', // Variable name
            'Pais_Origen', // Name
            '`Pais_Origen`', // Expression
            '`Pais_Origen`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Pais_Origen`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Pais_Origen->InputTextType = "text";
        $this->Pais_Origen->Raw = true;
        $this->Pais_Origen->Required = true; // Required field
        $this->Pais_Origen->setSelectMultiple(false); // Select one
        $this->Pais_Origen->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Pais_Origen->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Pais_Origen->Lookup = new Lookup($this->Pais_Origen, 'Pais_Origen', false, 'Codigo', ["Nombre","","",""], '', '', [], [], [], [], [], [], false, '`Nombre`', '', "`Nombre`");
        $this->Pais_Origen->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Pais_Origen->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Pais_Origen'] = &$this->Pais_Origen;

        // Fecha_Nacimiento
        $this->Fecha_Nacimiento = new DbField(
            $this, // Table
            'x_Fecha_Nacimiento', // Variable name
            'Fecha_Nacimiento', // Name
            '`Fecha_Nacimiento`', // Expression
            CastDateFieldForLike("`Fecha_Nacimiento`", 7, "DB"), // Basic search expression
            133, // Type
            10, // Size
            7, // Date/Time format
            false, // Is upload field
            '`Fecha_Nacimiento`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Fecha_Nacimiento->InputTextType = "text";
        $this->Fecha_Nacimiento->Raw = true;
        $this->Fecha_Nacimiento->Required = true; // Required field
        $this->Fecha_Nacimiento->DefaultErrorMessage = str_replace("%s", DateFormat(7), $Language->phrase("IncorrectDate"));
        $this->Fecha_Nacimiento->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Fecha_Nacimiento'] = &$this->Fecha_Nacimiento;

        // Sexo
        $this->Sexo = new DbField(
            $this, // Table
            'x_Sexo', // Variable name
            'Sexo', // Name
            '`Sexo`', // Expression
            '`Sexo`', // Basic search expression
            200, // Type
            1, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Sexo`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'RADIO' // Edit Tag
        );
        $this->Sexo->InputTextType = "text";
        $this->Sexo->Required = true; // Required field
        $this->Sexo->Lookup = new Lookup($this->Sexo, 'Cliente', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Sexo->OptionCount = 2;
        $this->Sexo->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Sexo'] = &$this->Sexo;

        // Nombre
        $this->Nombre = new DbField(
            $this, // Table
            'x_Nombre', // Variable name
            'Nombre', // Name
            '`Nombre`', // Expression
            '`Nombre`', // Basic search expression
            200, // Type
            50, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Nombre`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Nombre->InputTextType = "text";
        $this->Nombre->Required = true; // Required field
        $this->Nombre->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Nombre'] = &$this->Nombre;

        // Apellido
        $this->Apellido = new DbField(
            $this, // Table
            'x_Apellido', // Variable name
            'Apellido', // Name
            '`Apellido`', // Expression
            '`Apellido`', // Basic search expression
            200, // Type
            50, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Apellido`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Apellido->InputTextType = "text";
        $this->Apellido->Required = true; // Required field
        $this->Apellido->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Apellido'] = &$this->Apellido;

        // Direccion_Hab
        $this->Direccion_Hab = new DbField(
            $this, // Table
            'x_Direccion_Hab', // Variable name
            'Direccion_Hab', // Name
            '`Direccion_Hab`', // Expression
            '`Direccion_Hab`', // Basic search expression
            200, // Type
            200, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Direccion_Hab`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXTAREA' // Edit Tag
        );
        $this->Direccion_Hab->InputTextType = "text";
        $this->Direccion_Hab->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Direccion_Hab'] = &$this->Direccion_Hab;

        // Telefono
        $this->Telefono = new DbField(
            $this, // Table
            'x_Telefono', // Variable name
            'Telefono', // Name
            '`Telefono`', // Expression
            '`Telefono`', // Basic search expression
            200, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Telefono`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Telefono->InputTextType = "text";
        $this->Telefono->Required = true; // Required field
        $this->Telefono->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Telefono'] = &$this->Telefono;

        // Telefono2
        $this->Telefono2 = new DbField(
            $this, // Table
            'x_Telefono2', // Variable name
            'Telefono2', // Name
            '`Telefono2`', // Expression
            '`Telefono2`', // Basic search expression
            200, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Telefono2`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Telefono2->InputTextType = "text";
        $this->Telefono2->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Telefono2'] = &$this->Telefono2;

        // Peso_Inicial_Kilos
        $this->Peso_Inicial_Kilos = new DbField(
            $this, // Table
            'x_Peso_Inicial_Kilos', // Variable name
            'Peso_Inicial_Kilos', // Name
            '`Peso_Inicial_Kilos`', // Expression
            '`Peso_Inicial_Kilos`', // Basic search expression
            131, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Peso_Inicial_Kilos`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Peso_Inicial_Kilos->addMethod("getDefault", fn() => 0.00);
        $this->Peso_Inicial_Kilos->InputTextType = "text";
        $this->Peso_Inicial_Kilos->Raw = true;
        $this->Peso_Inicial_Kilos->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Peso_Inicial_Kilos->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Peso_Inicial_Kilos'] = &$this->Peso_Inicial_Kilos;

        // Plan_Inicial
        $this->Plan_Inicial = new DbField(
            $this, // Table
            'x_Plan_Inicial', // Variable name
            'Plan_Inicial', // Name
            '`Plan_Inicial`', // Expression
            '`Plan_Inicial`', // Basic search expression
            3, // Type
            11, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Plan_Inicial`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'SELECT' // Edit Tag
        );
        $this->Plan_Inicial->InputTextType = "text";
        $this->Plan_Inicial->Raw = true;
        $this->Plan_Inicial->Required = true; // Required field
        $this->Plan_Inicial->setSelectMultiple(false); // Select one
        $this->Plan_Inicial->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->Plan_Inicial->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->Plan_Inicial->Lookup = new Lookup($this->Plan_Inicial, 'Plan_Entrenamiento', false, 'Codigo', ["Nombre","","",""], '', '', [], [], [], [], [], [], false, '`Nombre`', '', "`Nombre`");
        $this->Plan_Inicial->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Plan_Inicial->SearchOperators = ["=", "<>", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Plan_Inicial'] = &$this->Plan_Inicial;

        // Fecha_Inscripcion
        $this->Fecha_Inscripcion = new DbField(
            $this, // Table
            'x_Fecha_Inscripcion', // Variable name
            'Fecha_Inscripcion', // Name
            '`Fecha_Inscripcion`', // Expression
            CastDateFieldForLike("`Fecha_Inscripcion`", 7, "DB"), // Basic search expression
            133, // Type
            10, // Size
            7, // Date/Time format
            false, // Is upload field
            '`Fecha_Inscripcion`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'TEXT' // Edit Tag
        );
        $this->Fecha_Inscripcion->InputTextType = "text";
        $this->Fecha_Inscripcion->Raw = true;
        $this->Fecha_Inscripcion->Required = true; // Required field
        $this->Fecha_Inscripcion->DefaultErrorMessage = str_replace("%s", DateFormat(7), $Language->phrase("IncorrectDate"));
        $this->Fecha_Inscripcion->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN", "IS NULL", "IS NOT NULL"];
        $this->Fields['Fecha_Inscripcion'] = &$this->Fecha_Inscripcion;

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
        $this->Objetivo->SearchOperators = ["=", "<>", "IN", "NOT IN", "STARTS WITH", "NOT STARTS WITH", "LIKE", "NOT LIKE", "ENDS WITH", "NOT ENDS WITH", "IS EMPTY", "IS NOT EMPTY", "IS NULL", "IS NOT NULL"];
        $this->Fields['Objetivo'] = &$this->Objetivo;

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
        $this->Activo->InputTextType = "text";
        $this->Activo->Raw = true;
        $this->Activo->setDataType(DataType::BOOLEAN);
        $this->Activo->Lookup = new Lookup($this->Activo, 'Cliente', false, '', ["","","",""], '', '', [], [], [], [], [], [], false, '', '', "");
        $this->Activo->OptionCount = 2;
        $this->Activo->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Activo->SearchOperators = ["=", "<>", "IS NULL", "IS NOT NULL"];
        $this->Fields['Activo'] = &$this->Activo;

        // Row_ID
        $this->Row_ID = new DbField(
            $this, // Table
            'x_Row_ID', // Variable name
            'Row_ID', // Name
            '`Row_ID`', // Expression
            '`Row_ID`', // Basic search expression
            20, // Type
            20, // Size
            -1, // Date/Time format
            false, // Is upload field
            '`Row_ID`', // Virtual expression
            false, // Is virtual
            false, // Force selection
            false, // Is Virtual search
            'FORMATTED TEXT', // View Tag
            'NO' // Edit Tag
        );
        $this->Row_ID->InputTextType = "text";
        $this->Row_ID->Raw = true;
        $this->Row_ID->IsAutoIncrement = true; // Autoincrement field
        $this->Row_ID->IsPrimaryKey = true; // Primary key field
        $this->Row_ID->IsForeignKey = true; // Foreign key field
        $this->Row_ID->Nullable = false; // NOT NULL field
        $this->Row_ID->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Row_ID->SearchOperators = ["=", "<>", "IN", "NOT IN", "<", "<=", ">", ">=", "BETWEEN", "NOT BETWEEN"];
        $this->Fields['Row_ID'] = &$this->Row_ID;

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
        if ($this->getCurrentDetailTable() == "Documentos") {
            $detailUrl = Container("Documentos")->getListUrl() . "?" . Config("TABLE_SHOW_MASTER") . "=" . $this->TableVar;
            $detailUrl .= "&" . GetForeignKeyUrl("fk_Row_ID", $this->Row_ID->CurrentValue);
        }
        if ($detailUrl == "") {
            $detailUrl = "ClienteList";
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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "Cliente";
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
            $this->Row_ID->setDbValue($conn->lastInsertId());
            $rs['Row_ID'] = $this->Row_ID->DbValue;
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
        // Cascade Update detail table 'Documentos'
        $cascadeUpdate = false;
        $rscascade = [];
        if ($rsold && (isset($rs['Row_ID']) && $rsold['Row_ID'] != $rs['Row_ID'])) { // Update detail field 'Cliente'
            $cascadeUpdate = true;
            $rscascade['Cliente'] = $rs['Row_ID'];
        }
        if ($cascadeUpdate) {
            $rswrk = Container("Documentos")->loadRs("`Cliente` = " . QuotedValue($rsold['Row_ID'], DataType::NUMBER, 'DB'))->fetchAllAssociative();
            foreach ($rswrk as $rsdtlold) {
                $rskey = [];
                $fldname = 'id';
                $rskey[$fldname] = $rsdtlold[$fldname];
                $rsdtlnew = array_merge($rsdtlold, $rscascade);
                // Call Row_Updating event
                $success = Container("Documentos")->rowUpdating($rsdtlold, $rsdtlnew);
                if ($success) {
                    $success = Container("Documentos")->update($rscascade, $rskey, $rsdtlold);
                }
                if (!$success) {
                    return false;
                }
                // Call Row_Updated event
                Container("Documentos")->rowUpdated($rsdtlold, $rsdtlnew);
            }
        }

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
            if (!isset($rs['Row_ID']) && !EmptyValue($this->Row_ID->CurrentValue)) {
                $rs['Row_ID'] = $this->Row_ID->CurrentValue;
            }
        }
        if ($success && $this->AuditTrailOnEdit && $rsold) {
            $rsaudit = $rs;
            $fldname = 'Row_ID';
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
            if (array_key_exists('Row_ID', $rs)) {
                AddFilter($where, QuotedName('Row_ID', $this->Dbid) . '=' . QuotedValue($rs['Row_ID'], $this->Row_ID->DataType, $this->Dbid));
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

        // Cascade delete detail table 'Documentos'
        $dtlrows = Container("Documentos")->loadRs("`Cliente` = " . QuotedValue($rs['Row_ID'], DataType::NUMBER, "DB"))->fetchAllAssociative();
        // Call Row Deleting event
        foreach ($dtlrows as $dtlrow) {
            $success = Container("Documentos")->rowDeleting($dtlrow);
            if (!$success) {
                break;
            }
        }
        if ($success) {
            foreach ($dtlrows as $dtlrow) {
                $success = Container("Documentos")->delete($dtlrow); // Delete
                if (!$success) {
                    break;
                }
            }
        }
        // Call Row Deleted event
        if ($success) {
            foreach ($dtlrows as $dtlrow) {
                Container("Documentos")->rowDeleted($dtlrow);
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
        $this->Cedula->DbValue = $row['Cedula'];
        $this->Nacionalidad->DbValue = $row['Nacionalidad'];
        $this->Pais_Origen->DbValue = $row['Pais_Origen'];
        $this->Fecha_Nacimiento->DbValue = $row['Fecha_Nacimiento'];
        $this->Sexo->DbValue = $row['Sexo'];
        $this->Nombre->DbValue = $row['Nombre'];
        $this->Apellido->DbValue = $row['Apellido'];
        $this->Direccion_Hab->DbValue = $row['Direccion_Hab'];
        $this->Telefono->DbValue = $row['Telefono'];
        $this->Telefono2->DbValue = $row['Telefono2'];
        $this->Peso_Inicial_Kilos->DbValue = $row['Peso_Inicial_Kilos'];
        $this->Plan_Inicial->DbValue = $row['Plan_Inicial'];
        $this->Fecha_Inscripcion->DbValue = $row['Fecha_Inscripcion'];
        $this->Fecha_Creacion->DbValue = $row['Fecha_Creacion'];
        $this->Objetivo->DbValue = $row['Objetivo'];
        $this->Activo->DbValue = $row['Activo'];
        $this->Row_ID->DbValue = $row['Row_ID'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`Row_ID` = @Row_ID@";
    }

    // Get Key
    public function getKey($current = false, $keySeparator = null)
    {
        $keys = [];
        $val = $current ? $this->Row_ID->CurrentValue : $this->Row_ID->OldValue;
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
                $this->Row_ID->CurrentValue = $keys[0];
            } else {
                $this->Row_ID->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null, $current = false)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('Row_ID', $row) ? $row['Row_ID'] : null;
        } else {
            $val = !EmptyValue($this->Row_ID->OldValue) && !$current ? $this->Row_ID->OldValue : $this->Row_ID->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@Row_ID@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("ClienteList");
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
            "ClienteView" => $Language->phrase("View"),
            "ClienteEdit" => $Language->phrase("Edit"),
            "ClienteAdd" => $Language->phrase("Add"),
            default => ""
        };
    }

    // Default route URL
    public function getDefaultRouteUrl()
    {
        return "ClienteList";
    }

    // API page name
    public function getApiPageName($action)
    {
        return match (strtolower($action)) {
            Config("API_VIEW_ACTION") => "ClienteView",
            Config("API_ADD_ACTION") => "ClienteAdd",
            Config("API_EDIT_ACTION") => "ClienteEdit",
            Config("API_DELETE_ACTION") => "ClienteDelete",
            Config("API_LIST_ACTION") => "ClienteList",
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
        return "ClienteList";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ClienteView", $parm);
        } else {
            $url = $this->keyUrl("ClienteView", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "ClienteAdd?" . $parm;
        } else {
            $url = "ClienteAdd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ClienteEdit", $parm);
        } else {
            $url = $this->keyUrl("ClienteEdit", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl("ClienteList", "action=edit");
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ClienteAdd", $parm);
        } else {
            $url = $this->keyUrl("ClienteAdd", Config("TABLE_SHOW_DETAIL") . "=");
        }
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl("ClienteList", "action=copy");
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl($parm = "")
    {
        if ($this->UseAjaxActions && ConvertToBool(Param("infinitescroll")) && CurrentPageID() == "list") {
            return $this->keyUrl(GetApiUrl(Config("API_DELETE_ACTION") . "/" . $this->TableVar));
        } else {
            return $this->keyUrl("ClienteDelete", $parm);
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
        $json .= "\"Row_ID\":" . VarToJson($this->Row_ID->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->Row_ID->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->Row_ID->CurrentValue);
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
            if (($keyValue = Param("Row_ID") ?? Route("Row_ID")) !== null) {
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
                $this->Row_ID->CurrentValue = $key;
            } else {
                $this->Row_ID->OldValue = $key;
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
        $this->Cedula->setDbValue($row['Cedula']);
        $this->Nacionalidad->setDbValue($row['Nacionalidad']);
        $this->Pais_Origen->setDbValue($row['Pais_Origen']);
        $this->Fecha_Nacimiento->setDbValue($row['Fecha_Nacimiento']);
        $this->Sexo->setDbValue($row['Sexo']);
        $this->Nombre->setDbValue($row['Nombre']);
        $this->Apellido->setDbValue($row['Apellido']);
        $this->Direccion_Hab->setDbValue($row['Direccion_Hab']);
        $this->Telefono->setDbValue($row['Telefono']);
        $this->Telefono2->setDbValue($row['Telefono2']);
        $this->Peso_Inicial_Kilos->setDbValue($row['Peso_Inicial_Kilos']);
        $this->Plan_Inicial->setDbValue($row['Plan_Inicial']);
        $this->Fecha_Inscripcion->setDbValue($row['Fecha_Inscripcion']);
        $this->Fecha_Creacion->setDbValue($row['Fecha_Creacion']);
        $this->Objetivo->setDbValue($row['Objetivo']);
        $this->Activo->setDbValue($row['Activo']);
        $this->Row_ID->setDbValue($row['Row_ID']);
    }

    // Render list content
    public function renderListContent($filter)
    {
        global $Response;
        $listPage = "ClienteList";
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

        // Cedula

        // Nacionalidad

        // Pais_Origen

        // Fecha_Nacimiento

        // Sexo

        // Nombre

        // Apellido

        // Direccion_Hab

        // Telefono

        // Telefono2

        // Peso_Inicial_Kilos

        // Plan_Inicial

        // Fecha_Inscripcion

        // Fecha_Creacion

        // Objetivo

        // Activo

        // Row_ID

        // Cedula
        $this->Cedula->ViewValue = $this->Cedula->CurrentValue;

        // Nacionalidad
        if (strval($this->Nacionalidad->CurrentValue) != "") {
            $this->Nacionalidad->ViewValue = $this->Nacionalidad->optionCaption($this->Nacionalidad->CurrentValue);
        } else {
            $this->Nacionalidad->ViewValue = null;
        }

        // Pais_Origen
        $curVal = strval($this->Pais_Origen->CurrentValue);
        if ($curVal != "") {
            $this->Pais_Origen->ViewValue = $this->Pais_Origen->lookupCacheOption($curVal);
            if ($this->Pais_Origen->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Pais_Origen->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Pais_Origen->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                $sqlWrk = $this->Pais_Origen->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Pais_Origen->Lookup->renderViewRow($rswrk[0]);
                    $this->Pais_Origen->ViewValue = $this->Pais_Origen->displayValue($arwrk);
                } else {
                    $this->Pais_Origen->ViewValue = FormatNumber($this->Pais_Origen->CurrentValue, $this->Pais_Origen->formatPattern());
                }
            }
        } else {
            $this->Pais_Origen->ViewValue = null;
        }

        // Fecha_Nacimiento
        $this->Fecha_Nacimiento->ViewValue = $this->Fecha_Nacimiento->CurrentValue;
        $this->Fecha_Nacimiento->ViewValue = FormatDateTime($this->Fecha_Nacimiento->ViewValue, $this->Fecha_Nacimiento->formatPattern());

        // Sexo
        if (strval($this->Sexo->CurrentValue) != "") {
            $this->Sexo->ViewValue = $this->Sexo->optionCaption($this->Sexo->CurrentValue);
        } else {
            $this->Sexo->ViewValue = null;
        }

        // Nombre
        $this->Nombre->ViewValue = $this->Nombre->CurrentValue;

        // Apellido
        $this->Apellido->ViewValue = $this->Apellido->CurrentValue;

        // Direccion_Hab
        $this->Direccion_Hab->ViewValue = $this->Direccion_Hab->CurrentValue;

        // Telefono
        $this->Telefono->ViewValue = $this->Telefono->CurrentValue;

        // Telefono2
        $this->Telefono2->ViewValue = $this->Telefono2->CurrentValue;

        // Peso_Inicial_Kilos
        $this->Peso_Inicial_Kilos->ViewValue = $this->Peso_Inicial_Kilos->CurrentValue;
        $this->Peso_Inicial_Kilos->ViewValue = FormatNumber($this->Peso_Inicial_Kilos->ViewValue, $this->Peso_Inicial_Kilos->formatPattern());

        // Plan_Inicial
        $curVal = strval($this->Plan_Inicial->CurrentValue);
        if ($curVal != "") {
            $this->Plan_Inicial->ViewValue = $this->Plan_Inicial->lookupCacheOption($curVal);
            if ($this->Plan_Inicial->ViewValue === null) { // Lookup from database
                $filterWrk = SearchFilter($this->Plan_Inicial->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Plan_Inicial->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                $sqlWrk = $this->Plan_Inicial->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Plan_Inicial->Lookup->renderViewRow($rswrk[0]);
                    $this->Plan_Inicial->ViewValue = $this->Plan_Inicial->displayValue($arwrk);
                } else {
                    $this->Plan_Inicial->ViewValue = FormatNumber($this->Plan_Inicial->CurrentValue, $this->Plan_Inicial->formatPattern());
                }
            }
        } else {
            $this->Plan_Inicial->ViewValue = null;
        }

        // Fecha_Inscripcion
        $this->Fecha_Inscripcion->ViewValue = $this->Fecha_Inscripcion->CurrentValue;
        $this->Fecha_Inscripcion->ViewValue = FormatDateTime($this->Fecha_Inscripcion->ViewValue, $this->Fecha_Inscripcion->formatPattern());

        // Fecha_Creacion
        $this->Fecha_Creacion->ViewValue = $this->Fecha_Creacion->CurrentValue;
        $this->Fecha_Creacion->ViewValue = FormatDateTime($this->Fecha_Creacion->ViewValue, $this->Fecha_Creacion->formatPattern());

        // Objetivo
        $this->Objetivo->ViewValue = $this->Objetivo->CurrentValue;

        // Activo
        if (ConvertToBool($this->Activo->CurrentValue)) {
            $this->Activo->ViewValue = $this->Activo->tagCaption(1) != "" ? $this->Activo->tagCaption(1) : "SI";
        } else {
            $this->Activo->ViewValue = $this->Activo->tagCaption(2) != "" ? $this->Activo->tagCaption(2) : "NO";
        }

        // Row_ID
        $this->Row_ID->ViewValue = $this->Row_ID->CurrentValue;

        // Cedula
        $this->Cedula->HrefValue = "";
        $this->Cedula->TooltipValue = "";

        // Nacionalidad
        $this->Nacionalidad->HrefValue = "";
        $this->Nacionalidad->TooltipValue = "";

        // Pais_Origen
        $this->Pais_Origen->HrefValue = "";
        $this->Pais_Origen->TooltipValue = "";

        // Fecha_Nacimiento
        $this->Fecha_Nacimiento->HrefValue = "";
        $this->Fecha_Nacimiento->TooltipValue = "";

        // Sexo
        $this->Sexo->HrefValue = "";
        $this->Sexo->TooltipValue = "";

        // Nombre
        $this->Nombre->HrefValue = "";
        $this->Nombre->TooltipValue = "";

        // Apellido
        $this->Apellido->HrefValue = "";
        $this->Apellido->TooltipValue = "";

        // Direccion_Hab
        $this->Direccion_Hab->HrefValue = "";
        $this->Direccion_Hab->TooltipValue = "";

        // Telefono
        $this->Telefono->HrefValue = "";
        $this->Telefono->TooltipValue = "";

        // Telefono2
        $this->Telefono2->HrefValue = "";
        $this->Telefono2->TooltipValue = "";

        // Peso_Inicial_Kilos
        $this->Peso_Inicial_Kilos->HrefValue = "";
        $this->Peso_Inicial_Kilos->TooltipValue = "";

        // Plan_Inicial
        $this->Plan_Inicial->HrefValue = "";
        $this->Plan_Inicial->TooltipValue = "";

        // Fecha_Inscripcion
        $this->Fecha_Inscripcion->HrefValue = "";
        $this->Fecha_Inscripcion->TooltipValue = "";

        // Fecha_Creacion
        $this->Fecha_Creacion->HrefValue = "";
        $this->Fecha_Creacion->TooltipValue = "";

        // Objetivo
        $this->Objetivo->HrefValue = "";
        $this->Objetivo->TooltipValue = "";

        // Activo
        $this->Activo->HrefValue = "";
        $this->Activo->TooltipValue = "";

        // Row_ID
        $this->Row_ID->HrefValue = "";
        $this->Row_ID->TooltipValue = "";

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

        // Cedula
        $this->Cedula->setupEditAttributes();
        $this->Cedula->EditValue = $this->Cedula->CurrentValue;
        $this->Cedula->PlaceHolder = RemoveHtml($this->Cedula->caption());
        if (strval($this->Cedula->EditValue) != "" && is_numeric($this->Cedula->EditValue)) {
            $this->Cedula->EditValue = FormatNumber($this->Cedula->EditValue, null);
        }

        // Nacionalidad
        $this->Nacionalidad->setupEditAttributes();
        $this->Nacionalidad->EditValue = $this->Nacionalidad->options(true);
        $this->Nacionalidad->PlaceHolder = RemoveHtml($this->Nacionalidad->caption());

        // Pais_Origen
        $this->Pais_Origen->setupEditAttributes();
        $this->Pais_Origen->PlaceHolder = RemoveHtml($this->Pais_Origen->caption());

        // Fecha_Nacimiento
        $this->Fecha_Nacimiento->setupEditAttributes();
        $this->Fecha_Nacimiento->EditValue = FormatDateTime($this->Fecha_Nacimiento->CurrentValue, $this->Fecha_Nacimiento->formatPattern());
        $this->Fecha_Nacimiento->PlaceHolder = RemoveHtml($this->Fecha_Nacimiento->caption());

        // Sexo
        $this->Sexo->EditValue = $this->Sexo->options(false);
        $this->Sexo->PlaceHolder = RemoveHtml($this->Sexo->caption());

        // Nombre
        $this->Nombre->setupEditAttributes();
        if (!$this->Nombre->Raw) {
            $this->Nombre->CurrentValue = HtmlDecode($this->Nombre->CurrentValue);
        }
        $this->Nombre->EditValue = $this->Nombre->CurrentValue;
        $this->Nombre->PlaceHolder = RemoveHtml($this->Nombre->caption());

        // Apellido
        $this->Apellido->setupEditAttributes();
        if (!$this->Apellido->Raw) {
            $this->Apellido->CurrentValue = HtmlDecode($this->Apellido->CurrentValue);
        }
        $this->Apellido->EditValue = $this->Apellido->CurrentValue;
        $this->Apellido->PlaceHolder = RemoveHtml($this->Apellido->caption());

        // Direccion_Hab
        $this->Direccion_Hab->setupEditAttributes();
        $this->Direccion_Hab->EditValue = $this->Direccion_Hab->CurrentValue;
        $this->Direccion_Hab->PlaceHolder = RemoveHtml($this->Direccion_Hab->caption());

        // Telefono
        $this->Telefono->setupEditAttributes();
        if (!$this->Telefono->Raw) {
            $this->Telefono->CurrentValue = HtmlDecode($this->Telefono->CurrentValue);
        }
        $this->Telefono->EditValue = $this->Telefono->CurrentValue;
        $this->Telefono->PlaceHolder = RemoveHtml($this->Telefono->caption());

        // Telefono2
        $this->Telefono2->setupEditAttributes();
        if (!$this->Telefono2->Raw) {
            $this->Telefono2->CurrentValue = HtmlDecode($this->Telefono2->CurrentValue);
        }
        $this->Telefono2->EditValue = $this->Telefono2->CurrentValue;
        $this->Telefono2->PlaceHolder = RemoveHtml($this->Telefono2->caption());

        // Peso_Inicial_Kilos
        $this->Peso_Inicial_Kilos->setupEditAttributes();
        $this->Peso_Inicial_Kilos->EditValue = $this->Peso_Inicial_Kilos->CurrentValue;
        $this->Peso_Inicial_Kilos->PlaceHolder = RemoveHtml($this->Peso_Inicial_Kilos->caption());
        if (strval($this->Peso_Inicial_Kilos->EditValue) != "" && is_numeric($this->Peso_Inicial_Kilos->EditValue)) {
            $this->Peso_Inicial_Kilos->EditValue = FormatNumber($this->Peso_Inicial_Kilos->EditValue, null);
        }

        // Plan_Inicial
        $this->Plan_Inicial->setupEditAttributes();
        $this->Plan_Inicial->PlaceHolder = RemoveHtml($this->Plan_Inicial->caption());

        // Fecha_Inscripcion
        $this->Fecha_Inscripcion->setupEditAttributes();
        $this->Fecha_Inscripcion->EditValue = FormatDateTime($this->Fecha_Inscripcion->CurrentValue, $this->Fecha_Inscripcion->formatPattern());
        $this->Fecha_Inscripcion->PlaceHolder = RemoveHtml($this->Fecha_Inscripcion->caption());

        // Fecha_Creacion
        $this->Fecha_Creacion->setupEditAttributes();
        $this->Fecha_Creacion->EditValue = FormatDateTime($this->Fecha_Creacion->CurrentValue, $this->Fecha_Creacion->formatPattern());
        $this->Fecha_Creacion->PlaceHolder = RemoveHtml($this->Fecha_Creacion->caption());

        // Objetivo
        $this->Objetivo->setupEditAttributes();
        $this->Objetivo->EditValue = $this->Objetivo->CurrentValue;
        $this->Objetivo->PlaceHolder = RemoveHtml($this->Objetivo->caption());

        // Activo
        $this->Activo->EditValue = $this->Activo->options(false);
        $this->Activo->PlaceHolder = RemoveHtml($this->Activo->caption());

        // Row_ID
        $this->Row_ID->setupEditAttributes();
        $this->Row_ID->EditValue = $this->Row_ID->CurrentValue;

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
                    $doc->exportCaption($this->Cedula);
                    $doc->exportCaption($this->Nacionalidad);
                    $doc->exportCaption($this->Pais_Origen);
                    $doc->exportCaption($this->Fecha_Nacimiento);
                    $doc->exportCaption($this->Sexo);
                    $doc->exportCaption($this->Nombre);
                    $doc->exportCaption($this->Apellido);
                    $doc->exportCaption($this->Direccion_Hab);
                    $doc->exportCaption($this->Telefono);
                    $doc->exportCaption($this->Telefono2);
                    $doc->exportCaption($this->Peso_Inicial_Kilos);
                    $doc->exportCaption($this->Plan_Inicial);
                    $doc->exportCaption($this->Fecha_Inscripcion);
                    $doc->exportCaption($this->Fecha_Creacion);
                    $doc->exportCaption($this->Objetivo);
                    $doc->exportCaption($this->Activo);
                } else {
                    $doc->exportCaption($this->Cedula);
                    $doc->exportCaption($this->Nacionalidad);
                    $doc->exportCaption($this->Pais_Origen);
                    $doc->exportCaption($this->Fecha_Nacimiento);
                    $doc->exportCaption($this->Sexo);
                    $doc->exportCaption($this->Nombre);
                    $doc->exportCaption($this->Apellido);
                    $doc->exportCaption($this->Direccion_Hab);
                    $doc->exportCaption($this->Telefono);
                    $doc->exportCaption($this->Telefono2);
                    $doc->exportCaption($this->Peso_Inicial_Kilos);
                    $doc->exportCaption($this->Plan_Inicial);
                    $doc->exportCaption($this->Fecha_Inscripcion);
                    $doc->exportCaption($this->Fecha_Creacion);
                    $doc->exportCaption($this->Objetivo);
                    $doc->exportCaption($this->Activo);
                    $doc->exportCaption($this->Row_ID);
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
                        $doc->exportField($this->Cedula);
                        $doc->exportField($this->Nacionalidad);
                        $doc->exportField($this->Pais_Origen);
                        $doc->exportField($this->Fecha_Nacimiento);
                        $doc->exportField($this->Sexo);
                        $doc->exportField($this->Nombre);
                        $doc->exportField($this->Apellido);
                        $doc->exportField($this->Direccion_Hab);
                        $doc->exportField($this->Telefono);
                        $doc->exportField($this->Telefono2);
                        $doc->exportField($this->Peso_Inicial_Kilos);
                        $doc->exportField($this->Plan_Inicial);
                        $doc->exportField($this->Fecha_Inscripcion);
                        $doc->exportField($this->Fecha_Creacion);
                        $doc->exportField($this->Objetivo);
                        $doc->exportField($this->Activo);
                    } else {
                        $doc->exportField($this->Cedula);
                        $doc->exportField($this->Nacionalidad);
                        $doc->exportField($this->Pais_Origen);
                        $doc->exportField($this->Fecha_Nacimiento);
                        $doc->exportField($this->Sexo);
                        $doc->exportField($this->Nombre);
                        $doc->exportField($this->Apellido);
                        $doc->exportField($this->Direccion_Hab);
                        $doc->exportField($this->Telefono);
                        $doc->exportField($this->Telefono2);
                        $doc->exportField($this->Peso_Inicial_Kilos);
                        $doc->exportField($this->Plan_Inicial);
                        $doc->exportField($this->Fecha_Inscripcion);
                        $doc->exportField($this->Fecha_Creacion);
                        $doc->exportField($this->Objetivo);
                        $doc->exportField($this->Activo);
                        $doc->exportField($this->Row_ID);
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
        WriteAuditLog(CurrentUserIdentifier(), $typ, 'Cliente');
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
        $key .= $rs['Row_ID'];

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
                WriteAuditLog($usr, "A", 'Cliente', $fldname, $key, "", $newvalue);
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
        $key .= $rsold['Row_ID'];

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
                    WriteAuditLog($usr, "U", 'Cliente', $fldname, $key, $oldvalue, $newvalue);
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
        $key .= $rs['Row_ID'];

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
                WriteAuditLog($usr, "D", 'Cliente', $fldname, $key, $oldvalue);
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
        $rsnew["Fecha_Creacion"] = date("Y-m-d");
        $rsnew["Activo"] = 1;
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
