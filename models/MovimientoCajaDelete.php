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
 * Page class
 */
class MovimientoCajaDelete extends MovimientoCaja
{
    use MessagesTrait;

    // Page ID
    public $PageID = "delete";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "MovimientoCajaDelete";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "MovimientoCajaDelete";

    // Audit Trail
    public $AuditTrailOnAdd = true;
    public $AuditTrailOnEdit = true;
    public $AuditTrailOnDelete = true;
    public $AuditTrailOnView = false;
    public $AuditTrailOnViewData = false;
    public $AuditTrailOnSearch = false;

    // Page headings
    public $Heading = "";
    public $Subheading = "";
    public $PageHeader;
    public $PageFooter;

    // Page layout
    public $UseLayout = true;

    // Page terminated
    private $terminated = false;

    // Page heading
    public function pageHeading()
    {
        global $Language;
        if ($this->Heading != "") {
            return $this->Heading;
        }
        if (method_exists($this, "tableCaption")) {
            return $this->tableCaption();
        }
        return "";
    }

    // Page subheading
    public function pageSubheading()
    {
        global $Language;
        if ($this->Subheading != "") {
            return $this->Subheading;
        }
        if ($this->TableName) {
            return $Language->phrase($this->PageID);
        }
        return "";
    }

    // Page name
    public function pageName()
    {
        return CurrentPageName();
    }

    // Page URL
    public function pageUrl($withArgs = true)
    {
        $route = GetRoute();
        $args = RemoveXss($route->getArguments());
        if (!$withArgs) {
            foreach ($args as $key => &$val) {
                $val = "";
            }
            unset($val);
        }
        return rtrim(UrlFor($route->getName(), $args), "/") . "?";
    }

    // Show Page Header
    public function showPageHeader()
    {
        $header = $this->PageHeader;
        $this->pageDataRendering($header);
        if ($header != "") { // Header exists, display
            echo '<div id="ew-page-header">' . $header . '</div>';
        }
    }

    // Show Page Footer
    public function showPageFooter()
    {
        $footer = $this->PageFooter;
        $this->pageDataRendered($footer);
        if ($footer != "") { // Footer exists, display
            echo '<div id="ew-page-footer">' . $footer . '</div>';
        }
    }

    // Set field visibility
    public function setVisibility()
    {
        $this->Numero_Movimiento->setVisibility();
        $this->Numero_Cobro_Pago->setVisibility();
        $this->Tipo_Cuenta->setVisibility();
        $this->Fecha->setVisibility();
        $this->Hora->setVisibility();
        $this->Moneda->setVisibility();
        $this->Signo->setVisibility();
        $this->Metodo_Pago->setVisibility();
        $this->Monto->setVisibility();
        $this->Monto_Bs->setVisibility();
        $this->Referencia->setVisibility();
        $this->Banco->setVisibility();
        $this->Nota->setVisibility();
        $this->Fecha_Registro->setVisibility();
        $this->Usuario->setVisibility();
        $this->Anulado->setVisibility();
        $this->ID_Pago_Contrato->setVisibility();
        $this->Tipo_Movimiento->setVisibility();
        $this->Tasa_Moneda->setVisibility();
        $this->Monto_USD->setVisibility();
        $this->Tasa_USD->setVisibility();
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Movimiento_Caja';
        $this->TableName = 'Movimiento_Caja';

        // Table CSS class
        $this->TableClass = "table table-bordered table-hover table-sm ew-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Movimiento_Caja)
        if (!isset($GLOBALS["Movimiento_Caja"]) || $GLOBALS["Movimiento_Caja"]::class == PROJECT_NAMESPACE . "Movimiento_Caja") {
            $GLOBALS["Movimiento_Caja"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Movimiento_Caja');
        }

        // Start timer
        $DebugTimer = Container("debug.timer");

        // Debug message
        LoadDebugMessage();

        // Open connection
        $GLOBALS["Conn"] ??= $this->getConnection();

        // User table object
        $UserTable = Container("usertable");
    }

    // Get content from stream
    public function getContents(): string
    {
        global $Response;
        return $Response?->getBody() ?? ob_get_clean();
    }

    // Is lookup
    public function isLookup()
    {
        return SameText(Route(0), Config("API_LOOKUP_ACTION"));
    }

    // Is AutoFill
    public function isAutoFill()
    {
        return $this->isLookup() && SameText(Post("ajax"), "autofill");
    }

    // Is AutoSuggest
    public function isAutoSuggest()
    {
        return $this->isLookup() && SameText(Post("ajax"), "autosuggest");
    }

    // Is modal lookup
    public function isModalLookup()
    {
        return $this->isLookup() && SameText(Post("ajax"), "modal");
    }

    // Is terminated
    public function isTerminated()
    {
        return $this->terminated;
    }

    /**
     * Terminate page
     *
     * @param string $url URL for direction
     * @return void
     */
    public function terminate($url = "")
    {
        if ($this->terminated) {
            return;
        }
        global $TempImages, $DashboardReport, $Response;

        // Page is terminated
        $this->terminated = true;

        // Page Unload event
        if (method_exists($this, "pageUnload")) {
            $this->pageUnload();
        }
        DispatchEvent(new PageUnloadedEvent($this), PageUnloadedEvent::NAME);
        if (!IsApi() && method_exists($this, "pageRedirecting")) {
            $this->pageRedirecting($url);
        }

        // Close connection
        CloseConnections();

        // Return for API
        if (IsApi()) {
            $res = $url === true;
            if (!$res) { // Show response for API
                $ar = array_merge($this->getMessages(), $url ? ["url" => GetUrl($url)] : []);
                WriteJson($ar);
            }
            $this->clearMessages(); // Clear messages for API request
            return;
        } else { // Check if response is JSON
            if (WithJsonResponse()) { // With JSON response
                $this->clearMessages();
                return;
            }
        }

        // Go to URL if specified
        if ($url != "") {
            if (!Config("DEBUG") && ob_get_length()) {
                ob_end_clean();
            }
            SaveDebugMessage();
            Redirect(GetUrl($url));
        }
        return; // Return to controller
    }

    // Get records from result set
    protected function getRecordsFromRecordset($rs, $current = false)
    {
        $rows = [];
        if (is_object($rs)) { // Result set
            while ($row = $rs->fetch()) {
                $this->loadRowValues($row); // Set up DbValue/CurrentValue
                $row = $this->getRecordFromArray($row);
                if ($current) {
                    return $row;
                } else {
                    $rows[] = $row;
                }
            }
        } elseif (is_array($rs)) {
            foreach ($rs as $ar) {
                $row = $this->getRecordFromArray($ar);
                if ($current) {
                    return $row;
                } else {
                    $rows[] = $row;
                }
            }
        }
        return $rows;
    }

    // Get record from array
    protected function getRecordFromArray($ar)
    {
        $row = [];
        if (is_array($ar)) {
            foreach ($ar as $fldname => $val) {
                if (array_key_exists($fldname, $this->Fields) && ($this->Fields[$fldname]->Visible || $this->Fields[$fldname]->IsPrimaryKey)) { // Primary key or Visible
                    $fld = &$this->Fields[$fldname];
                    if ($fld->HtmlTag == "FILE") { // Upload field
                        if (EmptyValue($val)) {
                            $row[$fldname] = null;
                        } else {
                            if ($fld->DataType == DataType::BLOB) {
                                $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                    "/" . $fld->TableVar . "/" . $fld->Param . "/" . rawurlencode($this->getRecordKeyValue($ar))));
                                $row[$fldname] = ["type" => ContentType($val), "url" => $url, "name" => $fld->Param . ContentExtension($val)];
                            } elseif (!$fld->UploadMultiple || !ContainsString($val, Config("MULTIPLE_UPLOAD_SEPARATOR"))) { // Single file
                                $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                    "/" . $fld->TableVar . "/" . Encrypt($fld->physicalUploadPath() . $val)));
                                $row[$fldname] = ["type" => MimeContentType($val), "url" => $url, "name" => $val];
                            } else { // Multiple files
                                $files = explode(Config("MULTIPLE_UPLOAD_SEPARATOR"), $val);
                                $ar = [];
                                foreach ($files as $file) {
                                    $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                        "/" . $fld->TableVar . "/" . Encrypt($fld->physicalUploadPath() . $file)));
                                    if (!EmptyValue($file)) {
                                        $ar[] = ["type" => MimeContentType($file), "url" => $url, "name" => $file];
                                    }
                                }
                                $row[$fldname] = $ar;
                            }
                        }
                    } else {
                        $row[$fldname] = $val;
                    }
                }
            }
        }
        return $row;
    }

    // Get record key value from array
    protected function getRecordKeyValue($ar)
    {
        $key = "";
        if (is_array($ar)) {
            $key .= @$ar['Numero_Movimiento'];
        }
        return $key;
    }

    /**
     * Hide fields for add/edit
     *
     * @return void
     */
    protected function hideFieldsForAddEdit()
    {
        if ($this->isAdd() || $this->isCopy() || $this->isGridAdd()) {
            $this->Numero_Movimiento->Visible = false;
        }
    }
    public $DbMasterFilter = "";
    public $DbDetailFilter = "";
    public $StartRecord;
    public $TotalRecords = 0;
    public $RecordCount;
    public $RecKeys = [];
    public $StartRowCount = 1;

    /**
     * Page run
     *
     * @return void
     */
    public function run()
    {
        global $ExportType, $Language, $Security, $CurrentForm;

        // Use layout
        $this->UseLayout = $this->UseLayout && ConvertToBool(Param(Config("PAGE_LAYOUT"), true));

        // View
        $this->View = Get(Config("VIEW"));

        // Load user profile
        if (IsLoggedIn()) {
            Profile()->setUserName(CurrentUserName())->loadFromStorage();
        }
        $this->CurrentAction = Param("action"); // Set up current action
        $this->setVisibility();

        // Set lookup cache
        if (!in_array($this->PageID, Config("LOOKUP_CACHE_PAGE_IDS"))) {
            $this->setUseLookupCache(false);
        }

        // Global Page Loading event (in userfn*.php)
        DispatchEvent(new PageLoadingEvent($this), PageLoadingEvent::NAME);

        // Page Load event
        if (method_exists($this, "pageLoad")) {
            $this->pageLoad();
        }

        // Hide fields for add/edit
        if (!$this->UseAjaxActions) {
            $this->hideFieldsForAddEdit();
        }
        // Use inline delete
        if ($this->UseAjaxActions) {
            $this->InlineDelete = true;
        }

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Load key parameters
        $this->RecKeys = $this->getRecordKeys(); // Load record keys
        $filter = $this->getFilterFromRecordKeys();
        if ($filter == "") {
            $this->terminate("MovimientoCajaList"); // Prevent SQL injection, return to list
            return;
        }

        // Set up filter (WHERE Clause)
        $this->CurrentFilter = $filter;

        // Get action
        if (IsApi()) {
            $this->CurrentAction = "delete"; // Delete record directly
        } elseif (Param("action") !== null) {
            $this->CurrentAction = Param("action") == "delete" ? "delete" : "show";
        } else {
            $this->CurrentAction = $this->InlineDelete ?
                "delete" : // Delete record directly
                "show"; // Display record
        }
        if ($this->isDelete()) {
            $this->SendEmail = true; // Send email on delete success
            if ($this->deleteRows()) { // Delete rows
                if ($this->getSuccessMessage() == "") {
                    $this->setSuccessMessage($Language->phrase("DeleteSuccess")); // Set up success message
                }
                if (IsJsonResponse()) {
                    $this->terminate(true);
                    return;
                } else {
                    $this->terminate($this->getReturnUrl()); // Return to caller
                    return;
                }
            } else { // Delete failed
                if (IsJsonResponse()) {
                    $this->terminate();
                    return;
                }
                // Return JSON error message if UseAjaxActions
                if ($this->UseAjaxActions) {
                    WriteJson(["success" => false, "error" => $this->getFailureMessage()]);
                    $this->clearFailureMessage();
                    $this->terminate();
                    return;
                }
                if ($this->InlineDelete) {
                    $this->terminate($this->getReturnUrl()); // Return to caller
                    return;
                } else {
                    $this->CurrentAction = "show"; // Display record
                }
            }
        }
        if ($this->isShow()) { // Load records for display
            $this->Recordset = $this->loadRecordset();
            if ($this->TotalRecords <= 0) { // No record found, exit
                $this->Recordset?->free();
                $this->terminate("MovimientoCajaList"); // Return to list
                return;
            }
        }

        // Set LoginStatus / Page_Rendering / Page_Render
        if (!IsApi() && !$this->isTerminated()) {
            // Setup login status
            SetupLoginStatus();

            // Pass login status to client side
            SetClientVar("login", LoginStatus());

            // Global Page Rendering event (in userfn*.php)
            DispatchEvent(new PageRenderingEvent($this), PageRenderingEvent::NAME);

            // Page Render event
            if (method_exists($this, "pageRender")) {
                $this->pageRender();
            }

            // Render search option
            if (method_exists($this, "renderSearchOptions")) {
                $this->renderSearchOptions();
            }
        }
    }

    /**
     * Load result set
     *
     * @param int $offset Offset
     * @param int $rowcnt Maximum number of rows
     * @return Doctrine\DBAL\Result Result
     */
    public function loadRecordset($offset = -1, $rowcnt = -1)
    {
        // Load List page SQL (QueryBuilder)
        $sql = $this->getListSql();

        // Load result set
        if ($offset > -1) {
            $sql->setFirstResult($offset);
        }
        if ($rowcnt > 0) {
            $sql->setMaxResults($rowcnt);
        }
        $result = $sql->executeQuery();
        if (property_exists($this, "TotalRecords") && $rowcnt < 0) {
            $this->TotalRecords = $result->rowCount();
            if ($this->TotalRecords <= 0) { // Handle database drivers that does not return rowCount()
                $this->TotalRecords = $this->getRecordCount($this->getListSql());
            }
        }

        // Call Recordset Selected event
        $this->recordsetSelected($result);
        return $result;
    }

    /**
     * Load records as associative array
     *
     * @param int $offset Offset
     * @param int $rowcnt Maximum number of rows
     * @return void
     */
    public function loadRows($offset = -1, $rowcnt = -1)
    {
        // Load List page SQL (QueryBuilder)
        $sql = $this->getListSql();

        // Load result set
        if ($offset > -1) {
            $sql->setFirstResult($offset);
        }
        if ($rowcnt > 0) {
            $sql->setMaxResults($rowcnt);
        }
        $result = $sql->executeQuery();
        return $result->fetchAllAssociative();
    }

    /**
     * Load row based on key values
     *
     * @return void
     */
    public function loadRow()
    {
        global $Security, $Language;
        $filter = $this->getRecordFilter();

        // Call Row Selecting event
        $this->rowSelecting($filter);

        // Load SQL based on filter
        $this->CurrentFilter = $filter;
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        $res = false;
        $row = $conn->fetchAssociative($sql);
        if ($row) {
            $res = true;
            $this->loadRowValues($row); // Load row values
        }
        return $res;
    }

    /**
     * Load row values from result set or record
     *
     * @param array $row Record
     * @return void
     */
    public function loadRowValues($row = null)
    {
        $row = is_array($row) ? $row : $this->newRow();

        // Call Row Selected event
        $this->rowSelected($row);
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

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Numero_Movimiento'] = $this->Numero_Movimiento->DefaultValue;
        $row['Numero_Cobro_Pago'] = $this->Numero_Cobro_Pago->DefaultValue;
        $row['Tipo_Cuenta'] = $this->Tipo_Cuenta->DefaultValue;
        $row['Fecha'] = $this->Fecha->DefaultValue;
        $row['Hora'] = $this->Hora->DefaultValue;
        $row['Moneda'] = $this->Moneda->DefaultValue;
        $row['Signo'] = $this->Signo->DefaultValue;
        $row['Metodo_Pago'] = $this->Metodo_Pago->DefaultValue;
        $row['Monto'] = $this->Monto->DefaultValue;
        $row['Monto_Bs'] = $this->Monto_Bs->DefaultValue;
        $row['Referencia'] = $this->Referencia->DefaultValue;
        $row['Banco'] = $this->Banco->DefaultValue;
        $row['Nota'] = $this->Nota->DefaultValue;
        $row['Fecha_Registro'] = $this->Fecha_Registro->DefaultValue;
        $row['Usuario'] = $this->Usuario->DefaultValue;
        $row['Anulado'] = $this->Anulado->DefaultValue;
        $row['ID_Pago_Contrato'] = $this->ID_Pago_Contrato->DefaultValue;
        $row['Tipo_Movimiento'] = $this->Tipo_Movimiento->DefaultValue;
        $row['Tasa_Moneda'] = $this->Tasa_Moneda->DefaultValue;
        $row['Monto_USD'] = $this->Monto_USD->DefaultValue;
        $row['Tasa_USD'] = $this->Tasa_USD->DefaultValue;
        return $row;
    }

    // Render row values based on field settings
    public function renderRow()
    {
        global $Security, $Language, $CurrentLanguage;

        // Initialize URLs

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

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

        // View row
        if ($this->RowType == RowType::VIEW) {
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
        }

        // Call Row Rendered event
        if ($this->RowType != RowType::AGGREGATEINIT) {
            $this->rowRendered();
        }
    }

    // Delete records based on current filter
    protected function deleteRows()
    {
        global $Language, $Security;
        if (!$Security->canDelete()) {
            $this->setFailureMessage($Language->phrase("NoDeletePermission")); // No delete permission
            return false;
        }
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        $rows = $conn->fetchAllAssociative($sql);
        if (count($rows) == 0) {
            $this->setFailureMessage($Language->phrase("NoRecord")); // No record found
            return false;
        }
        if ($this->UseTransaction) {
            $conn->beginTransaction();
        }
        if ($this->AuditTrailOnDelete) {
            $this->writeAuditTrailDummy($Language->phrase("BatchDeleteBegin")); // Batch delete begin
        }

        // Clone old rows
        $rsold = $rows;
        $successKeys = [];
        $failKeys = [];
        foreach ($rsold as $row) {
            $thisKey = "";
            if ($thisKey != "") {
                $thisKey .= Config("COMPOSITE_KEY_SEPARATOR");
            }
            $thisKey .= $row['Numero_Movimiento'];

            // Call row deleting event
            $deleteRow = $this->rowDeleting($row);
            if ($deleteRow) { // Delete
                $deleteRow = $this->delete($row);
                if (!$deleteRow && !EmptyValue($this->DbErrorMessage)) { // Show database error
                    $this->setFailureMessage($this->DbErrorMessage);
                }
            }
            if ($deleteRow === false) {
                if ($this->UseTransaction) {
                    $successKeys = []; // Reset success keys
                    break;
                }
                $failKeys[] = $thisKey;
            } else {
                if (Config("DELETE_UPLOADED_FILES")) { // Delete old files
                    $this->deleteUploadedFiles($row);
                }

                // Call Row Deleted event
                $this->rowDeleted($row);
                $successKeys[] = $thisKey;
            }
        }

        // Any records deleted
        $deleteRows = count($successKeys) > 0;
        if (!$deleteRows) {
            // Set up error message
            if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                // Use the message, do nothing
            } elseif ($this->CancelMessage != "") {
                $this->setFailureMessage($this->CancelMessage);
                $this->CancelMessage = "";
            } else {
                $this->setFailureMessage($Language->phrase("DeleteCancelled"));
            }
        }
        if ($deleteRows) {
            if ($this->UseTransaction) { // Commit transaction
                if ($conn->isTransactionActive()) {
                    $conn->commit();
                }
            }

            // Set warning message if delete some records failed
            if (count($failKeys) > 0) {
                $this->setWarningMessage(str_replace("%k", explode(", ", $failKeys), $Language->phrase("DeleteRecordsFailed")));
            }
            if ($this->AuditTrailOnDelete) {
                $this->writeAuditTrailDummy($Language->phrase("BatchDeleteSuccess")); // Batch delete success
            }
        } else {
            if ($this->UseTransaction) { // Rollback transaction
                if ($conn->isTransactionActive()) {
                    $conn->rollback();
                }
            }
            if ($this->AuditTrailOnDelete) {
                $this->writeAuditTrailDummy($Language->phrase("BatchDeleteRollback")); // Batch delete rollback
            }
        }

        // Write JSON response
        if ((IsJsonResponse() || ConvertToBool(Param("infinitescroll"))) && $deleteRows) {
            $rows = $this->getRecordsFromRecordset($rsold);
            $table = $this->TableVar;
            if (Param("key_m") === null) { // Single delete
                $rows = $rows[0]; // Return object
            }
            WriteJson(["success" => true, "action" => Config("API_DELETE_ACTION"), $table => $rows]);
        }
        return $deleteRows;
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("MovimientoCajaList"), "", $this->TableVar, true);
        $pageId = "delete";
        $Breadcrumb->add("delete", $pageId, $url);
    }

    // Setup lookup options
    public function setupLookupOptions($fld)
    {
        if ($fld->Lookup && $fld->Lookup->Options === null) {
            // Get default connection and filter
            $conn = $this->getConnection();
            $lookupFilter = "";

            // No need to check any more
            $fld->Lookup->Options = [];

            // Set up lookup SQL and connection
            switch ($fld->FieldVar) {
                default:
                    $lookupFilter = "";
                    break;
            }

            // Always call to Lookup->getSql so that user can setup Lookup->Options in Lookup_Selecting server event
            $sql = $fld->Lookup->getSql(false, "", $lookupFilter, $this);

            // Set up lookup cache
            if (!$fld->hasLookupOptions() && $fld->UseLookupCache && $sql != "" && count($fld->Lookup->Options) == 0 && count($fld->Lookup->FilterFields) == 0) {
                $totalCnt = $this->getRecordCount($sql, $conn);
                if ($totalCnt > $fld->LookupCacheCount) { // Total count > cache count, do not cache
                    return;
                }
                $rows = $conn->executeQuery($sql)->fetchAll();
                $ar = [];
                foreach ($rows as $row) {
                    $row = $fld->Lookup->renderViewRow($row, Container($fld->Lookup->LinkTable));
                    $key = $row["lf"];
                    if (IsFloatType($fld->Type)) { // Handle float field
                        $key = (float)$key;
                    }
                    $ar[strval($key)] = $row;
                }
                $fld->Lookup->Options = $ar;
            }
        }
    }

    // Page Load event
    public function pageLoad()
    {
        //Log("Page Load");
    }

    // Page Unload event
    public function pageUnload()
    {
        //Log("Page Unload");
    }

    // Page Redirecting event
    public function pageRedirecting(&$url)
    {
        // Example:
        //$url = "your URL";
    }

    // Message Showing event
    // $type = ''|'success'|'failure'|'warning'
    public function messageShowing(&$msg, $type)
    {
        if ($type == "success") {
            //$msg = "your success message";
        } elseif ($type == "failure") {
            //$msg = "your failure message";
        } elseif ($type == "warning") {
            //$msg = "your warning message";
        } else {
            //$msg = "your message";
        }
    }

    // Page Render event
    public function pageRender()
    {
        //Log("Page Render");
    }

    // Page Data Rendering event
    public function pageDataRendering(&$header)
    {
        // Example:
        //$header = "your header";
    }

    // Page Data Rendered event
    public function pageDataRendered(&$footer)
    {
        // Example:
        //$footer = "your footer";
    }

    // Page Breaking event
    public function pageBreaking(&$break, &$content)
    {
        // Example:
        //$break = false; // Skip page break, or
        //$content = "<div style=\"break-after:page;\"></div>"; // Modify page break content
    }
}
