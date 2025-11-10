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
class ContratoClienteAddopt extends ContratoCliente
{
    use MessagesTrait;

    // Page ID
    public $PageID = "addopt";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "ContratoClienteAddopt";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "ContratoClienteAddopt";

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
        $this->Cliente->setVisibility();
        $this->Contrato->Visible = false;
        $this->Fecha->setVisibility();
        $this->Plan_Pago->setVisibility();
        $this->Dias_Pagados->setVisibility();
        $this->Fecha_Vencimiento->Visible = false;
        $this->Fecha_Creacion->Visible = false;
        $this->Monto_Bs->setVisibility();
        $this->Monto_Divisa->setVisibility();
        $this->Activo->Visible = false;
        $this->Pagado->setVisibility();
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Contrato_Cliente';
        $this->TableName = 'Contrato_Cliente';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-view-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Contrato_Cliente)
        if (!isset($GLOBALS["Contrato_Cliente"]) || $GLOBALS["Contrato_Cliente"]::class == PROJECT_NAMESPACE . "Contrato_Cliente") {
            $GLOBALS["Contrato_Cliente"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Contrato_Cliente');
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
            $key .= @$ar['Contrato'];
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
            $this->Contrato->Visible = false;
        }
    }

    // Lookup data
    public function lookup(array $req = [], bool $response = true)
    {
        global $Language, $Security;

        // Get lookup object
        $fieldName = $req["field"] ?? null;
        if (!$fieldName) {
            return [];
        }
        $fld = $this->Fields[$fieldName];
        $lookup = $fld->Lookup;
        $name = $req["name"] ?? "";
        if (ContainsString($name, "query_builder_rule")) {
            $lookup->FilterFields = []; // Skip parent fields if any
        }

        // Get lookup parameters
        $lookupType = $req["ajax"] ?? "unknown";
        $pageSize = -1;
        $offset = -1;
        $searchValue = "";
        if (SameText($lookupType, "modal") || SameText($lookupType, "filter")) {
            $searchValue = $req["q"] ?? $req["sv"] ?? "";
            $pageSize = $req["n"] ?? $req["recperpage"] ?? 10;
        } elseif (SameText($lookupType, "autosuggest")) {
            $searchValue = $req["q"] ?? "";
            $pageSize = $req["n"] ?? -1;
            $pageSize = is_numeric($pageSize) ? (int)$pageSize : -1;
            if ($pageSize <= 0) {
                $pageSize = Config("AUTO_SUGGEST_MAX_ENTRIES");
            }
        }
        $start = $req["start"] ?? -1;
        $start = is_numeric($start) ? (int)$start : -1;
        $page = $req["page"] ?? -1;
        $page = is_numeric($page) ? (int)$page : -1;
        $offset = $start >= 0 ? $start : ($page > 0 && $pageSize > 0 ? ($page - 1) * $pageSize : 0);
        $userSelect = Decrypt($req["s"] ?? "");
        $userFilter = Decrypt($req["f"] ?? "");
        $userOrderBy = Decrypt($req["o"] ?? "");
        $keys = $req["keys"] ?? null;
        $lookup->LookupType = $lookupType; // Lookup type
        $lookup->FilterValues = []; // Clear filter values first
        if ($keys !== null) { // Selected records from modal
            if (is_array($keys)) {
                $keys = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $keys);
            }
            $lookup->FilterFields = []; // Skip parent fields if any
            $lookup->FilterValues[] = $keys; // Lookup values
            $pageSize = -1; // Show all records
        } else { // Lookup values
            $lookup->FilterValues[] = $req["v0"] ?? $req["lookupValue"] ?? "";
        }
        $cnt = is_array($lookup->FilterFields) ? count($lookup->FilterFields) : 0;
        for ($i = 1; $i <= $cnt; $i++) {
            $lookup->FilterValues[] = $req["v" . $i] ?? "";
        }
        $lookup->SearchValue = $searchValue;
        $lookup->PageSize = $pageSize;
        $lookup->Offset = $offset;
        if ($userSelect != "") {
            $lookup->UserSelect = $userSelect;
        }
        if ($userFilter != "") {
            $lookup->UserFilter = $userFilter;
        }
        if ($userOrderBy != "") {
            $lookup->UserOrderBy = $userOrderBy;
        }
        return $lookup->toJson($this, $response); // Use settings from current page
    }
    public $IsModal = false;
    public $IsMobileOrModal = true; // Add option page is always modal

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

        // Create form object
        $CurrentForm = new HttpForm();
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

        // Set up lookup cache
        $this->setupLookupOptions($this->Cliente);
        $this->setupLookupOptions($this->Plan_Pago);
        $this->setupLookupOptions($this->Activo);
        $this->setupLookupOptions($this->Pagado);

        // Load default values for add
        $this->loadDefaultValues();

        // Set up Breadcrumb
        // $this->setupBreadcrumb(); // Not used
        $this->loadRowValues(); // Load default values

        // Render row
        $this->RowType = RowType::ADD; // Render add type
        $this->resetAttributes();
        $this->renderRow();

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

    // Get upload files
    protected function getUploadFiles()
    {
        global $CurrentForm, $Language;
    }

    // Load default values
    protected function loadDefaultValues()
    {
        $this->Cliente->DefaultValue = $this->Cliente->getDefault(); // PHP
        $this->Cliente->OldValue = $this->Cliente->DefaultValue;
        $this->Dias_Pagados->DefaultValue = $this->Dias_Pagados->getDefault(); // PHP
        $this->Dias_Pagados->OldValue = $this->Dias_Pagados->DefaultValue;
        $this->Monto_Bs->DefaultValue = $this->Monto_Bs->getDefault(); // PHP
        $this->Monto_Bs->OldValue = $this->Monto_Bs->DefaultValue;
        $this->Monto_Divisa->DefaultValue = $this->Monto_Divisa->getDefault(); // PHP
        $this->Monto_Divisa->OldValue = $this->Monto_Divisa->DefaultValue;
        $this->Activo->DefaultValue = $this->Activo->getDefault(); // PHP
        $this->Activo->OldValue = $this->Activo->DefaultValue;
        $this->Pagado->DefaultValue = $this->Pagado->getDefault(); // PHP
        $this->Pagado->OldValue = $this->Pagado->DefaultValue;
    }

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'Cliente' first before field var 'x_Cliente'
        $val = $CurrentForm->hasValue("Cliente") ? $CurrentForm->getValue("Cliente") : $CurrentForm->getValue("x_Cliente");
        if (!$this->Cliente->IsDetailKey) {
            $this->Cliente->setFormValue($val);
        }

        // Check field name 'Fecha' first before field var 'x_Fecha'
        $val = $CurrentForm->hasValue("Fecha") ? $CurrentForm->getValue("Fecha") : $CurrentForm->getValue("x_Fecha");
        if (!$this->Fecha->IsDetailKey) {
            $this->Fecha->setFormValue($val, true, $validate);
            $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        }

        // Check field name 'Plan_Pago' first before field var 'x_Plan_Pago'
        $val = $CurrentForm->hasValue("Plan_Pago") ? $CurrentForm->getValue("Plan_Pago") : $CurrentForm->getValue("x_Plan_Pago");
        if (!$this->Plan_Pago->IsDetailKey) {
            $this->Plan_Pago->setFormValue($val);
        }

        // Check field name 'Dias_Pagados' first before field var 'x_Dias_Pagados'
        $val = $CurrentForm->hasValue("Dias_Pagados") ? $CurrentForm->getValue("Dias_Pagados") : $CurrentForm->getValue("x_Dias_Pagados");
        if (!$this->Dias_Pagados->IsDetailKey) {
            $this->Dias_Pagados->setFormValue($val, true, $validate);
        }

        // Check field name 'Monto_Bs' first before field var 'x_Monto_Bs'
        $val = $CurrentForm->hasValue("Monto_Bs") ? $CurrentForm->getValue("Monto_Bs") : $CurrentForm->getValue("x_Monto_Bs");
        if (!$this->Monto_Bs->IsDetailKey) {
            $this->Monto_Bs->setFormValue($val, true, $validate);
        }

        // Check field name 'Monto_Divisa' first before field var 'x_Monto_Divisa'
        $val = $CurrentForm->hasValue("Monto_Divisa") ? $CurrentForm->getValue("Monto_Divisa") : $CurrentForm->getValue("x_Monto_Divisa");
        if (!$this->Monto_Divisa->IsDetailKey) {
            $this->Monto_Divisa->setFormValue($val, true, $validate);
        }

        // Check field name 'Pagado' first before field var 'x_Pagado'
        $val = $CurrentForm->hasValue("Pagado") ? $CurrentForm->getValue("Pagado") : $CurrentForm->getValue("x_Pagado");
        if (!$this->Pagado->IsDetailKey) {
            $this->Pagado->setFormValue($val);
        }

        // Check field name 'Contrato' first before field var 'x_Contrato'
        $val = $CurrentForm->hasValue("Contrato") ? $CurrentForm->getValue("Contrato") : $CurrentForm->getValue("x_Contrato");
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Cliente->CurrentValue = ConvertToUtf8($this->Cliente->FormValue);
        $this->Fecha->CurrentValue = ConvertToUtf8($this->Fecha->FormValue);
        $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Plan_Pago->CurrentValue = ConvertToUtf8($this->Plan_Pago->FormValue);
        $this->Dias_Pagados->CurrentValue = ConvertToUtf8($this->Dias_Pagados->FormValue);
        $this->Monto_Bs->CurrentValue = ConvertToUtf8($this->Monto_Bs->FormValue);
        $this->Monto_Divisa->CurrentValue = ConvertToUtf8($this->Monto_Divisa->FormValue);
        $this->Pagado->CurrentValue = ConvertToUtf8($this->Pagado->FormValue);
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

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Cliente'] = $this->Cliente->DefaultValue;
        $row['Contrato'] = $this->Contrato->DefaultValue;
        $row['Fecha'] = $this->Fecha->DefaultValue;
        $row['Plan_Pago'] = $this->Plan_Pago->DefaultValue;
        $row['Dias_Pagados'] = $this->Dias_Pagados->DefaultValue;
        $row['Fecha_Vencimiento'] = $this->Fecha_Vencimiento->DefaultValue;
        $row['Fecha_Creacion'] = $this->Fecha_Creacion->DefaultValue;
        $row['Monto_Bs'] = $this->Monto_Bs->DefaultValue;
        $row['Monto_Divisa'] = $this->Monto_Divisa->DefaultValue;
        $row['Activo'] = $this->Activo->DefaultValue;
        $row['Pagado'] = $this->Pagado->DefaultValue;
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

        // Cliente
        $this->Cliente->RowCssClass = "row";

        // Contrato
        $this->Contrato->RowCssClass = "row";

        // Fecha
        $this->Fecha->RowCssClass = "row";

        // Plan_Pago
        $this->Plan_Pago->RowCssClass = "row";

        // Dias_Pagados
        $this->Dias_Pagados->RowCssClass = "row";

        // Fecha_Vencimiento
        $this->Fecha_Vencimiento->RowCssClass = "row";

        // Fecha_Creacion
        $this->Fecha_Creacion->RowCssClass = "row";

        // Monto_Bs
        $this->Monto_Bs->RowCssClass = "row";

        // Monto_Divisa
        $this->Monto_Divisa->RowCssClass = "row";

        // Activo
        $this->Activo->RowCssClass = "row";

        // Pagado
        $this->Pagado->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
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

            // Fecha
            $this->Fecha->HrefValue = "";
            $this->Fecha->TooltipValue = "";

            // Plan_Pago
            $this->Plan_Pago->HrefValue = "";
            $this->Plan_Pago->TooltipValue = "";

            // Dias_Pagados
            $this->Dias_Pagados->HrefValue = "";
            $this->Dias_Pagados->TooltipValue = "";

            // Monto_Bs
            $this->Monto_Bs->HrefValue = "";
            $this->Monto_Bs->TooltipValue = "";

            // Monto_Divisa
            $this->Monto_Divisa->HrefValue = "";
            $this->Monto_Divisa->TooltipValue = "";

            // Pagado
            $this->Pagado->HrefValue = "";
            $this->Pagado->TooltipValue = "";
        } elseif ($this->RowType == RowType::ADD) {
            // Cliente
            $curVal = trim(strval($this->Cliente->CurrentValue));
            if ($curVal != "") {
                $this->Cliente->ViewValue = $this->Cliente->lookupCacheOption($curVal);
            } else {
                $this->Cliente->ViewValue = $this->Cliente->Lookup !== null && is_array($this->Cliente->lookupOptions()) && count($this->Cliente->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Cliente->ViewValue !== null) { // Load from cache
                $this->Cliente->EditValue = array_values($this->Cliente->lookupOptions());
                if ($this->Cliente->ViewValue == "") {
                    $this->Cliente->ViewValue = $Language->phrase("PleaseSelect");
                }
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Cliente->Lookup->getTable()->Fields["Row_ID"]->searchExpression(), "=", $this->Cliente->CurrentValue, $this->Cliente->Lookup->getTable()->Fields["Row_ID"]->searchDataType(), "");
                }
                $sqlWrk = $this->Cliente->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Cliente->Lookup->renderViewRow($rswrk[0]);
                    $this->Cliente->ViewValue = $this->Cliente->displayValue($arwrk);
                } else {
                    $this->Cliente->ViewValue = $Language->phrase("PleaseSelect");
                }
                $arwrk = $rswrk;
                $this->Cliente->EditValue = $arwrk;
            }
            $this->Cliente->PlaceHolder = RemoveHtml($this->Cliente->caption());

            // Fecha
            $this->Fecha->setupEditAttributes();
            $this->Fecha->EditValue = HtmlEncode(FormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern()));
            $this->Fecha->PlaceHolder = RemoveHtml($this->Fecha->caption());

            // Plan_Pago
            $this->Plan_Pago->setupEditAttributes();
            $curVal = trim(strval($this->Plan_Pago->CurrentValue));
            if ($curVal != "") {
                $this->Plan_Pago->ViewValue = $this->Plan_Pago->lookupCacheOption($curVal);
            } else {
                $this->Plan_Pago->ViewValue = $this->Plan_Pago->Lookup !== null && is_array($this->Plan_Pago->lookupOptions()) && count($this->Plan_Pago->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Plan_Pago->ViewValue !== null) { // Load from cache
                $this->Plan_Pago->EditValue = array_values($this->Plan_Pago->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Plan_Pago->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $this->Plan_Pago->CurrentValue, $this->Plan_Pago->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                }
                $sqlWrk = $this->Plan_Pago->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->Plan_Pago->EditValue = $arwrk;
            }
            $this->Plan_Pago->PlaceHolder = RemoveHtml($this->Plan_Pago->caption());

            // Dias_Pagados
            $this->Dias_Pagados->setupEditAttributes();
            $this->Dias_Pagados->EditValue = $this->Dias_Pagados->CurrentValue;
            $this->Dias_Pagados->PlaceHolder = RemoveHtml($this->Dias_Pagados->caption());
            if (strval($this->Dias_Pagados->EditValue) != "" && is_numeric($this->Dias_Pagados->EditValue)) {
                $this->Dias_Pagados->EditValue = FormatNumber($this->Dias_Pagados->EditValue, null);
            }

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

            // Pagado
            $this->Pagado->EditValue = $this->Pagado->options(false);
            $this->Pagado->PlaceHolder = RemoveHtml($this->Pagado->caption());

            // Add refer script

            // Cliente
            $this->Cliente->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Plan_Pago
            $this->Plan_Pago->HrefValue = "";

            // Dias_Pagados
            $this->Dias_Pagados->HrefValue = "";

            // Monto_Bs
            $this->Monto_Bs->HrefValue = "";

            // Monto_Divisa
            $this->Monto_Divisa->HrefValue = "";

            // Pagado
            $this->Pagado->HrefValue = "";
        }
        if ($this->RowType == RowType::ADD || $this->RowType == RowType::EDIT || $this->RowType == RowType::SEARCH) { // Add/Edit/Search row
            $this->setupFieldTitles();
        }

        // Call Row Rendered event
        if ($this->RowType != RowType::AGGREGATEINIT) {
            $this->rowRendered();
        }
    }

    // Validate form
    protected function validateForm()
    {
        global $Language, $Security;

        // Check if validation required
        if (!Config("SERVER_VALIDATE")) {
            return true;
        }
        $validateForm = true;
            if ($this->Cliente->Visible && $this->Cliente->Required) {
                if (!$this->Cliente->IsDetailKey && EmptyValue($this->Cliente->FormValue)) {
                    $this->Cliente->addErrorMessage(str_replace("%s", $this->Cliente->caption(), $this->Cliente->RequiredErrorMessage));
                }
            }
            if ($this->Fecha->Visible && $this->Fecha->Required) {
                if (!$this->Fecha->IsDetailKey && EmptyValue($this->Fecha->FormValue)) {
                    $this->Fecha->addErrorMessage(str_replace("%s", $this->Fecha->caption(), $this->Fecha->RequiredErrorMessage));
                }
            }
            if (!CheckDate($this->Fecha->FormValue, $this->Fecha->formatPattern())) {
                $this->Fecha->addErrorMessage($this->Fecha->getErrorMessage(false));
            }
            if ($this->Plan_Pago->Visible && $this->Plan_Pago->Required) {
                if (!$this->Plan_Pago->IsDetailKey && EmptyValue($this->Plan_Pago->FormValue)) {
                    $this->Plan_Pago->addErrorMessage(str_replace("%s", $this->Plan_Pago->caption(), $this->Plan_Pago->RequiredErrorMessage));
                }
            }
            if ($this->Dias_Pagados->Visible && $this->Dias_Pagados->Required) {
                if (!$this->Dias_Pagados->IsDetailKey && EmptyValue($this->Dias_Pagados->FormValue)) {
                    $this->Dias_Pagados->addErrorMessage(str_replace("%s", $this->Dias_Pagados->caption(), $this->Dias_Pagados->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Dias_Pagados->FormValue)) {
                $this->Dias_Pagados->addErrorMessage($this->Dias_Pagados->getErrorMessage(false));
            }
            if ($this->Monto_Bs->Visible && $this->Monto_Bs->Required) {
                if (!$this->Monto_Bs->IsDetailKey && EmptyValue($this->Monto_Bs->FormValue)) {
                    $this->Monto_Bs->addErrorMessage(str_replace("%s", $this->Monto_Bs->caption(), $this->Monto_Bs->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_Bs->FormValue)) {
                $this->Monto_Bs->addErrorMessage($this->Monto_Bs->getErrorMessage(false));
            }
            if ($this->Monto_Divisa->Visible && $this->Monto_Divisa->Required) {
                if (!$this->Monto_Divisa->IsDetailKey && EmptyValue($this->Monto_Divisa->FormValue)) {
                    $this->Monto_Divisa->addErrorMessage(str_replace("%s", $this->Monto_Divisa->caption(), $this->Monto_Divisa->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_Divisa->FormValue)) {
                $this->Monto_Divisa->addErrorMessage($this->Monto_Divisa->getErrorMessage(false));
            }
            if ($this->Pagado->Visible && $this->Pagado->Required) {
                if ($this->Pagado->FormValue == "") {
                    $this->Pagado->addErrorMessage(str_replace("%s", $this->Pagado->caption(), $this->Pagado->RequiredErrorMessage));
                }
            }

        // Return validate result
        $validateForm = $validateForm && !$this->hasInvalidFields();

        // Call Form_CustomValidate event
        $formCustomError = "";
        $validateForm = $validateForm && $this->formCustomValidate($formCustomError);
        if ($formCustomError != "") {
            $this->setFailureMessage($formCustomError);
        }
        return $validateForm;
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ContratoClienteList"), "", $this->TableVar, true);
        $pageId = "addopt";
        $Breadcrumb->add("addopt", $pageId, $url);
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
                case "x_Cliente":
                    break;
                case "x_Plan_Pago":
                    break;
                case "x_Activo":
                    break;
                case "x_Pagado":
                    break;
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
