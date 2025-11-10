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
class MovimientoCajaAdd extends MovimientoCaja
{
    use MessagesTrait;

    // Page ID
    public $PageID = "add";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "MovimientoCajaAdd";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "MovimientoCajaAdd";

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
        $this->Numero_Movimiento->Visible = false;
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
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-add-table";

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

            // Handle modal response
            if ($this->IsModal) { // Show as modal
                $pageName = GetPageName($url);
                $result = ["url" => GetUrl($url), "modal" => "1"];  // Assume return to modal for simplicity
                if (
                    SameString($pageName, GetPageName($this->getListUrl())) ||
                    SameString($pageName, GetPageName($this->getViewUrl())) ||
                    SameString($pageName, GetPageName(CurrentMasterTable()?->getViewUrl() ?? ""))
                ) { // List / View / Master View page
                    if (!SameString($pageName, GetPageName($this->getListUrl()))) { // Not List page
                        $result["caption"] = $this->getModalCaption($pageName);
                        $result["view"] = SameString($pageName, "MovimientoCajaView"); // If View page, no primary button
                    } else { // List page
                        $result["error"] = $this->getFailureMessage(); // List page should not be shown as modal => error
                        $this->clearFailureMessage();
                    }
                } else { // Other pages (add messages and then clear messages)
                    $result = array_merge($this->getMessages(), ["modal" => "1"]);
                    $this->clearMessages();
                }
                WriteJson($result);
            } else {
                SaveDebugMessage();
                Redirect(GetUrl($url));
            }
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
    public $FormClassName = "ew-form ew-add-form";
    public $IsModal = false;
    public $IsMobileOrModal = false;
    public $DbMasterFilter = "";
    public $DbDetailFilter = "";
    public $StartRecord;
    public $Priv = 0;
    public $CopyRecord;

    /**
     * Page run
     *
     * @return void
     */
    public function run()
    {
        global $ExportType, $Language, $Security, $CurrentForm, $SkipHeaderFooter;

        // Is modal
        $this->IsModal = ConvertToBool(Param("modal"));
        $this->UseLayout = $this->UseLayout && !$this->IsModal;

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

        // Load default values for add
        $this->loadDefaultValues();

        // Check modal
        if ($this->IsModal) {
            $SkipHeaderFooter = true;
        }
        $this->IsMobileOrModal = IsMobile() || $this->IsModal;
        $postBack = false;

        // Set up current action
        if (IsApi()) {
            $this->CurrentAction = "insert"; // Add record directly
            $postBack = true;
        } elseif (Post("action", "") !== "") {
            $this->CurrentAction = Post("action"); // Get form action
            $this->setKey(Post($this->OldKeyName));
            $postBack = true;
        } else {
            // Load key values from QueryString
            if (($keyValue = Get("Numero_Movimiento") ?? Route("Numero_Movimiento")) !== null) {
                $this->Numero_Movimiento->setQueryStringValue($keyValue);
            }
            $this->OldKey = $this->getKey(true); // Get from CurrentValue
            $this->CopyRecord = !EmptyValue($this->OldKey);
            if ($this->CopyRecord) {
                $this->CurrentAction = "copy"; // Copy record
                $this->setKey($this->OldKey); // Set up record key
            } else {
                $this->CurrentAction = "show"; // Display blank record
            }
        }

        // Load old record or default values
        $rsold = $this->loadOldRecord();

        // Load form values
        if ($postBack) {
            $this->loadFormValues(); // Load form values
        }

        // Validate form if post back
        if ($postBack) {
            if (!$this->validateForm()) {
                $this->EventCancelled = true; // Event cancelled
                $this->restoreFormValues(); // Restore form values
                if (IsApi()) {
                    $this->terminate();
                    return;
                } else {
                    $this->CurrentAction = "show"; // Form error, reset action
                }
            }
        }

        // Perform current action
        switch ($this->CurrentAction) {
            case "copy": // Copy an existing record
                if (!$rsold) { // Record not loaded
                    if ($this->getFailureMessage() == "") {
                        $this->setFailureMessage($Language->phrase("NoRecord")); // No record found
                    }
                    $this->terminate("MovimientoCajaList"); // No matching record, return to list
                    return;
                }
                break;
            case "insert": // Add new record
                $this->SendEmail = true; // Send email on add success
                if ($this->addRow($rsold)) { // Add successful
                    if ($this->getSuccessMessage() == "" && Post("addopt") != "1") { // Skip success message for addopt (done in JavaScript)
                        $this->setSuccessMessage($Language->phrase("AddSuccess")); // Set up success message
                    }
                    $returnUrl = $this->getReturnUrl();
                    if (GetPageName($returnUrl) == "MovimientoCajaList") {
                        $returnUrl = $this->addMasterUrl($returnUrl); // List page, return to List page with correct master key if necessary
                    } elseif (GetPageName($returnUrl) == "MovimientoCajaView") {
                        $returnUrl = $this->getViewUrl(); // View page, return to View page with keyurl directly
                    }

                    // Handle UseAjaxActions with return page
                    if ($this->IsModal && $this->UseAjaxActions) {
                        $this->IsModal = false;
                        if (GetPageName($returnUrl) != "MovimientoCajaList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "MovimientoCajaList"; // Return list page content
                        }
                    }
                    if (IsJsonResponse()) { // Return to caller
                        $this->terminate(true);
                        return;
                    } else {
                        $this->terminate($returnUrl);
                        return;
                    }
                } elseif (IsApi()) { // API request, return
                    $this->terminate();
                    return;
                } elseif ($this->IsModal && $this->UseAjaxActions) { // Return JSON error message
                    WriteJson(["success" => false, "validation" => $this->getValidationErrors(), "error" => $this->getFailureMessage()]);
                    $this->clearFailureMessage();
                    $this->terminate();
                    return;
                } else {
                    $this->EventCancelled = true; // Event cancelled
                    $this->restoreFormValues(); // Add failed, restore form values
                }
        }

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Render row based on row type
        $this->RowType = RowType::ADD; // Render add type

        // Render row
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
        $this->Numero_Cobro_Pago->DefaultValue = $this->Numero_Cobro_Pago->getDefault(); // PHP
        $this->Numero_Cobro_Pago->OldValue = $this->Numero_Cobro_Pago->DefaultValue;
        $this->Tipo_Cuenta->DefaultValue = $this->Tipo_Cuenta->getDefault(); // PHP
        $this->Tipo_Cuenta->OldValue = $this->Tipo_Cuenta->DefaultValue;
        $this->Signo->DefaultValue = $this->Signo->getDefault(); // PHP
        $this->Signo->OldValue = $this->Signo->DefaultValue;
        $this->Metodo_Pago->DefaultValue = $this->Metodo_Pago->getDefault(); // PHP
        $this->Metodo_Pago->OldValue = $this->Metodo_Pago->DefaultValue;
        $this->Monto->DefaultValue = $this->Monto->getDefault(); // PHP
        $this->Monto->OldValue = $this->Monto->DefaultValue;
        $this->Monto_Bs->DefaultValue = $this->Monto_Bs->getDefault(); // PHP
        $this->Monto_Bs->OldValue = $this->Monto_Bs->DefaultValue;
        $this->Anulado->DefaultValue = $this->Anulado->getDefault(); // PHP
        $this->Anulado->OldValue = $this->Anulado->DefaultValue;
        $this->ID_Pago_Contrato->DefaultValue = $this->ID_Pago_Contrato->getDefault(); // PHP
        $this->ID_Pago_Contrato->OldValue = $this->ID_Pago_Contrato->DefaultValue;
        $this->Tipo_Movimiento->DefaultValue = $this->Tipo_Movimiento->getDefault(); // PHP
        $this->Tipo_Movimiento->OldValue = $this->Tipo_Movimiento->DefaultValue;
        $this->Tasa_Moneda->DefaultValue = $this->Tasa_Moneda->getDefault(); // PHP
        $this->Tasa_Moneda->OldValue = $this->Tasa_Moneda->DefaultValue;
        $this->Monto_USD->DefaultValue = $this->Monto_USD->getDefault(); // PHP
        $this->Monto_USD->OldValue = $this->Monto_USD->DefaultValue;
        $this->Tasa_USD->DefaultValue = $this->Tasa_USD->getDefault(); // PHP
        $this->Tasa_USD->OldValue = $this->Tasa_USD->DefaultValue;
    }

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'Numero_Cobro_Pago' first before field var 'x_Numero_Cobro_Pago'
        $val = $CurrentForm->hasValue("Numero_Cobro_Pago") ? $CurrentForm->getValue("Numero_Cobro_Pago") : $CurrentForm->getValue("x_Numero_Cobro_Pago");
        if (!$this->Numero_Cobro_Pago->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Numero_Cobro_Pago->Visible = false; // Disable update for API request
            } else {
                $this->Numero_Cobro_Pago->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Tipo_Cuenta' first before field var 'x_Tipo_Cuenta'
        $val = $CurrentForm->hasValue("Tipo_Cuenta") ? $CurrentForm->getValue("Tipo_Cuenta") : $CurrentForm->getValue("x_Tipo_Cuenta");
        if (!$this->Tipo_Cuenta->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tipo_Cuenta->Visible = false; // Disable update for API request
            } else {
                $this->Tipo_Cuenta->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Fecha' first before field var 'x_Fecha'
        $val = $CurrentForm->hasValue("Fecha") ? $CurrentForm->getValue("Fecha") : $CurrentForm->getValue("x_Fecha");
        if (!$this->Fecha->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Fecha->Visible = false; // Disable update for API request
            } else {
                $this->Fecha->setFormValue($val, true, $validate);
            }
            $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        }

        // Check field name 'Hora' first before field var 'x_Hora'
        $val = $CurrentForm->hasValue("Hora") ? $CurrentForm->getValue("Hora") : $CurrentForm->getValue("x_Hora");
        if (!$this->Hora->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Hora->Visible = false; // Disable update for API request
            } else {
                $this->Hora->setFormValue($val, true, $validate);
            }
            $this->Hora->CurrentValue = UnFormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern());
        }

        // Check field name 'Moneda' first before field var 'x_Moneda'
        $val = $CurrentForm->hasValue("Moneda") ? $CurrentForm->getValue("Moneda") : $CurrentForm->getValue("x_Moneda");
        if (!$this->Moneda->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Moneda->Visible = false; // Disable update for API request
            } else {
                $this->Moneda->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Signo' first before field var 'x_Signo'
        $val = $CurrentForm->hasValue("Signo") ? $CurrentForm->getValue("Signo") : $CurrentForm->getValue("x_Signo");
        if (!$this->Signo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Signo->Visible = false; // Disable update for API request
            } else {
                $this->Signo->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Metodo_Pago' first before field var 'x_Metodo_Pago'
        $val = $CurrentForm->hasValue("Metodo_Pago") ? $CurrentForm->getValue("Metodo_Pago") : $CurrentForm->getValue("x_Metodo_Pago");
        if (!$this->Metodo_Pago->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Metodo_Pago->Visible = false; // Disable update for API request
            } else {
                $this->Metodo_Pago->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Monto' first before field var 'x_Monto'
        $val = $CurrentForm->hasValue("Monto") ? $CurrentForm->getValue("Monto") : $CurrentForm->getValue("x_Monto");
        if (!$this->Monto->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto->Visible = false; // Disable update for API request
            } else {
                $this->Monto->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Monto_Bs' first before field var 'x_Monto_Bs'
        $val = $CurrentForm->hasValue("Monto_Bs") ? $CurrentForm->getValue("Monto_Bs") : $CurrentForm->getValue("x_Monto_Bs");
        if (!$this->Monto_Bs->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto_Bs->Visible = false; // Disable update for API request
            } else {
                $this->Monto_Bs->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Referencia' first before field var 'x_Referencia'
        $val = $CurrentForm->hasValue("Referencia") ? $CurrentForm->getValue("Referencia") : $CurrentForm->getValue("x_Referencia");
        if (!$this->Referencia->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Referencia->Visible = false; // Disable update for API request
            } else {
                $this->Referencia->setFormValue($val);
            }
        }

        // Check field name 'Banco' first before field var 'x_Banco'
        $val = $CurrentForm->hasValue("Banco") ? $CurrentForm->getValue("Banco") : $CurrentForm->getValue("x_Banco");
        if (!$this->Banco->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Banco->Visible = false; // Disable update for API request
            } else {
                $this->Banco->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Nota' first before field var 'x_Nota'
        $val = $CurrentForm->hasValue("Nota") ? $CurrentForm->getValue("Nota") : $CurrentForm->getValue("x_Nota");
        if (!$this->Nota->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Nota->Visible = false; // Disable update for API request
            } else {
                $this->Nota->setFormValue($val);
            }
        }

        // Check field name 'Fecha_Registro' first before field var 'x_Fecha_Registro'
        $val = $CurrentForm->hasValue("Fecha_Registro") ? $CurrentForm->getValue("Fecha_Registro") : $CurrentForm->getValue("x_Fecha_Registro");
        if (!$this->Fecha_Registro->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Fecha_Registro->Visible = false; // Disable update for API request
            } else {
                $this->Fecha_Registro->setFormValue($val, true, $validate);
            }
            $this->Fecha_Registro->CurrentValue = UnFormatDateTime($this->Fecha_Registro->CurrentValue, $this->Fecha_Registro->formatPattern());
        }

        // Check field name 'Usuario' first before field var 'x_Usuario'
        $val = $CurrentForm->hasValue("Usuario") ? $CurrentForm->getValue("Usuario") : $CurrentForm->getValue("x_Usuario");
        if (!$this->Usuario->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Usuario->Visible = false; // Disable update for API request
            } else {
                $this->Usuario->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Anulado' first before field var 'x_Anulado'
        $val = $CurrentForm->hasValue("Anulado") ? $CurrentForm->getValue("Anulado") : $CurrentForm->getValue("x_Anulado");
        if (!$this->Anulado->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Anulado->Visible = false; // Disable update for API request
            } else {
                $this->Anulado->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'ID_Pago_Contrato' first before field var 'x_ID_Pago_Contrato'
        $val = $CurrentForm->hasValue("ID_Pago_Contrato") ? $CurrentForm->getValue("ID_Pago_Contrato") : $CurrentForm->getValue("x_ID_Pago_Contrato");
        if (!$this->ID_Pago_Contrato->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->ID_Pago_Contrato->Visible = false; // Disable update for API request
            } else {
                $this->ID_Pago_Contrato->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Tipo_Movimiento' first before field var 'x_Tipo_Movimiento'
        $val = $CurrentForm->hasValue("Tipo_Movimiento") ? $CurrentForm->getValue("Tipo_Movimiento") : $CurrentForm->getValue("x_Tipo_Movimiento");
        if (!$this->Tipo_Movimiento->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tipo_Movimiento->Visible = false; // Disable update for API request
            } else {
                $this->Tipo_Movimiento->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Tasa_Moneda' first before field var 'x_Tasa_Moneda'
        $val = $CurrentForm->hasValue("Tasa_Moneda") ? $CurrentForm->getValue("Tasa_Moneda") : $CurrentForm->getValue("x_Tasa_Moneda");
        if (!$this->Tasa_Moneda->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tasa_Moneda->Visible = false; // Disable update for API request
            } else {
                $this->Tasa_Moneda->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Monto_USD' first before field var 'x_Monto_USD'
        $val = $CurrentForm->hasValue("Monto_USD") ? $CurrentForm->getValue("Monto_USD") : $CurrentForm->getValue("x_Monto_USD");
        if (!$this->Monto_USD->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto_USD->Visible = false; // Disable update for API request
            } else {
                $this->Monto_USD->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Tasa_USD' first before field var 'x_Tasa_USD'
        $val = $CurrentForm->hasValue("Tasa_USD") ? $CurrentForm->getValue("Tasa_USD") : $CurrentForm->getValue("x_Tasa_USD");
        if (!$this->Tasa_USD->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tasa_USD->Visible = false; // Disable update for API request
            } else {
                $this->Tasa_USD->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Numero_Movimiento' first before field var 'x_Numero_Movimiento'
        $val = $CurrentForm->hasValue("Numero_Movimiento") ? $CurrentForm->getValue("Numero_Movimiento") : $CurrentForm->getValue("x_Numero_Movimiento");
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Numero_Cobro_Pago->CurrentValue = $this->Numero_Cobro_Pago->FormValue;
        $this->Tipo_Cuenta->CurrentValue = $this->Tipo_Cuenta->FormValue;
        $this->Fecha->CurrentValue = $this->Fecha->FormValue;
        $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Hora->CurrentValue = $this->Hora->FormValue;
        $this->Hora->CurrentValue = UnFormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern());
        $this->Moneda->CurrentValue = $this->Moneda->FormValue;
        $this->Signo->CurrentValue = $this->Signo->FormValue;
        $this->Metodo_Pago->CurrentValue = $this->Metodo_Pago->FormValue;
        $this->Monto->CurrentValue = $this->Monto->FormValue;
        $this->Monto_Bs->CurrentValue = $this->Monto_Bs->FormValue;
        $this->Referencia->CurrentValue = $this->Referencia->FormValue;
        $this->Banco->CurrentValue = $this->Banco->FormValue;
        $this->Nota->CurrentValue = $this->Nota->FormValue;
        $this->Fecha_Registro->CurrentValue = $this->Fecha_Registro->FormValue;
        $this->Fecha_Registro->CurrentValue = UnFormatDateTime($this->Fecha_Registro->CurrentValue, $this->Fecha_Registro->formatPattern());
        $this->Usuario->CurrentValue = $this->Usuario->FormValue;
        $this->Anulado->CurrentValue = $this->Anulado->FormValue;
        $this->ID_Pago_Contrato->CurrentValue = $this->ID_Pago_Contrato->FormValue;
        $this->Tipo_Movimiento->CurrentValue = $this->Tipo_Movimiento->FormValue;
        $this->Tasa_Moneda->CurrentValue = $this->Tasa_Moneda->FormValue;
        $this->Monto_USD->CurrentValue = $this->Monto_USD->FormValue;
        $this->Tasa_USD->CurrentValue = $this->Tasa_USD->FormValue;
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

    // Load old record
    protected function loadOldRecord()
    {
        // Load old record
        if ($this->OldKey != "") {
            $this->setKey($this->OldKey);
            $this->CurrentFilter = $this->getRecordFilter();
            $sql = $this->getCurrentSql();
            $conn = $this->getConnection();
            $rs = ExecuteQuery($sql, $conn);
            if ($row = $rs->fetch()) {
                $this->loadRowValues($row); // Load row values
                return $row;
            }
        }
        $this->loadRowValues(); // Load default row values
        return null;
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
        $this->Numero_Movimiento->RowCssClass = "row";

        // Numero_Cobro_Pago
        $this->Numero_Cobro_Pago->RowCssClass = "row";

        // Tipo_Cuenta
        $this->Tipo_Cuenta->RowCssClass = "row";

        // Fecha
        $this->Fecha->RowCssClass = "row";

        // Hora
        $this->Hora->RowCssClass = "row";

        // Moneda
        $this->Moneda->RowCssClass = "row";

        // Signo
        $this->Signo->RowCssClass = "row";

        // Metodo_Pago
        $this->Metodo_Pago->RowCssClass = "row";

        // Monto
        $this->Monto->RowCssClass = "row";

        // Monto_Bs
        $this->Monto_Bs->RowCssClass = "row";

        // Referencia
        $this->Referencia->RowCssClass = "row";

        // Banco
        $this->Banco->RowCssClass = "row";

        // Nota
        $this->Nota->RowCssClass = "row";

        // Fecha_Registro
        $this->Fecha_Registro->RowCssClass = "row";

        // Usuario
        $this->Usuario->RowCssClass = "row";

        // Anulado
        $this->Anulado->RowCssClass = "row";

        // ID_Pago_Contrato
        $this->ID_Pago_Contrato->RowCssClass = "row";

        // Tipo_Movimiento
        $this->Tipo_Movimiento->RowCssClass = "row";

        // Tasa_Moneda
        $this->Tasa_Moneda->RowCssClass = "row";

        // Monto_USD
        $this->Monto_USD->RowCssClass = "row";

        // Tasa_USD
        $this->Tasa_USD->RowCssClass = "row";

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

            // Numero_Cobro_Pago
            $this->Numero_Cobro_Pago->HrefValue = "";

            // Tipo_Cuenta
            $this->Tipo_Cuenta->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Hora
            $this->Hora->HrefValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";

            // Signo
            $this->Signo->HrefValue = "";

            // Metodo_Pago
            $this->Metodo_Pago->HrefValue = "";

            // Monto
            $this->Monto->HrefValue = "";

            // Monto_Bs
            $this->Monto_Bs->HrefValue = "";

            // Referencia
            $this->Referencia->HrefValue = "";

            // Banco
            $this->Banco->HrefValue = "";

            // Nota
            $this->Nota->HrefValue = "";

            // Fecha_Registro
            $this->Fecha_Registro->HrefValue = "";

            // Usuario
            $this->Usuario->HrefValue = "";

            // Anulado
            $this->Anulado->HrefValue = "";

            // ID_Pago_Contrato
            $this->ID_Pago_Contrato->HrefValue = "";

            // Tipo_Movimiento
            $this->Tipo_Movimiento->HrefValue = "";

            // Tasa_Moneda
            $this->Tasa_Moneda->HrefValue = "";

            // Monto_USD
            $this->Monto_USD->HrefValue = "";

            // Tasa_USD
            $this->Tasa_USD->HrefValue = "";
        } elseif ($this->RowType == RowType::ADD) {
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
            $this->Fecha->EditValue = HtmlEncode(FormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern()));
            $this->Fecha->PlaceHolder = RemoveHtml($this->Fecha->caption());

            // Hora
            $this->Hora->setupEditAttributes();
            $this->Hora->EditValue = HtmlEncode(FormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern()));
            $this->Hora->PlaceHolder = RemoveHtml($this->Hora->caption());

            // Moneda
            $this->Moneda->setupEditAttributes();
            if (!$this->Moneda->Raw) {
                $this->Moneda->CurrentValue = HtmlDecode($this->Moneda->CurrentValue);
            }
            $this->Moneda->EditValue = HtmlEncode($this->Moneda->CurrentValue);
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
            $this->Referencia->EditValue = HtmlEncode($this->Referencia->CurrentValue);
            $this->Referencia->PlaceHolder = RemoveHtml($this->Referencia->caption());

            // Banco
            $this->Banco->setupEditAttributes();
            if (!$this->Banco->Raw) {
                $this->Banco->CurrentValue = HtmlDecode($this->Banco->CurrentValue);
            }
            $this->Banco->EditValue = HtmlEncode($this->Banco->CurrentValue);
            $this->Banco->PlaceHolder = RemoveHtml($this->Banco->caption());

            // Nota
            $this->Nota->setupEditAttributes();
            if (!$this->Nota->Raw) {
                $this->Nota->CurrentValue = HtmlDecode($this->Nota->CurrentValue);
            }
            $this->Nota->EditValue = HtmlEncode($this->Nota->CurrentValue);
            $this->Nota->PlaceHolder = RemoveHtml($this->Nota->caption());

            // Fecha_Registro
            $this->Fecha_Registro->setupEditAttributes();
            $this->Fecha_Registro->EditValue = HtmlEncode(FormatDateTime($this->Fecha_Registro->CurrentValue, $this->Fecha_Registro->formatPattern()));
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

            // Add refer script

            // Numero_Cobro_Pago
            $this->Numero_Cobro_Pago->HrefValue = "";

            // Tipo_Cuenta
            $this->Tipo_Cuenta->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Hora
            $this->Hora->HrefValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";

            // Signo
            $this->Signo->HrefValue = "";

            // Metodo_Pago
            $this->Metodo_Pago->HrefValue = "";

            // Monto
            $this->Monto->HrefValue = "";

            // Monto_Bs
            $this->Monto_Bs->HrefValue = "";

            // Referencia
            $this->Referencia->HrefValue = "";

            // Banco
            $this->Banco->HrefValue = "";

            // Nota
            $this->Nota->HrefValue = "";

            // Fecha_Registro
            $this->Fecha_Registro->HrefValue = "";

            // Usuario
            $this->Usuario->HrefValue = "";

            // Anulado
            $this->Anulado->HrefValue = "";

            // ID_Pago_Contrato
            $this->ID_Pago_Contrato->HrefValue = "";

            // Tipo_Movimiento
            $this->Tipo_Movimiento->HrefValue = "";

            // Tasa_Moneda
            $this->Tasa_Moneda->HrefValue = "";

            // Monto_USD
            $this->Monto_USD->HrefValue = "";

            // Tasa_USD
            $this->Tasa_USD->HrefValue = "";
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
            if ($this->Numero_Cobro_Pago->Visible && $this->Numero_Cobro_Pago->Required) {
                if (!$this->Numero_Cobro_Pago->IsDetailKey && EmptyValue($this->Numero_Cobro_Pago->FormValue)) {
                    $this->Numero_Cobro_Pago->addErrorMessage(str_replace("%s", $this->Numero_Cobro_Pago->caption(), $this->Numero_Cobro_Pago->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Numero_Cobro_Pago->FormValue)) {
                $this->Numero_Cobro_Pago->addErrorMessage($this->Numero_Cobro_Pago->getErrorMessage(false));
            }
            if ($this->Tipo_Cuenta->Visible && $this->Tipo_Cuenta->Required) {
                if (!$this->Tipo_Cuenta->IsDetailKey && EmptyValue($this->Tipo_Cuenta->FormValue)) {
                    $this->Tipo_Cuenta->addErrorMessage(str_replace("%s", $this->Tipo_Cuenta->caption(), $this->Tipo_Cuenta->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Tipo_Cuenta->FormValue)) {
                $this->Tipo_Cuenta->addErrorMessage($this->Tipo_Cuenta->getErrorMessage(false));
            }
            if ($this->Fecha->Visible && $this->Fecha->Required) {
                if (!$this->Fecha->IsDetailKey && EmptyValue($this->Fecha->FormValue)) {
                    $this->Fecha->addErrorMessage(str_replace("%s", $this->Fecha->caption(), $this->Fecha->RequiredErrorMessage));
                }
            }
            if (!CheckDate($this->Fecha->FormValue, $this->Fecha->formatPattern())) {
                $this->Fecha->addErrorMessage($this->Fecha->getErrorMessage(false));
            }
            if ($this->Hora->Visible && $this->Hora->Required) {
                if (!$this->Hora->IsDetailKey && EmptyValue($this->Hora->FormValue)) {
                    $this->Hora->addErrorMessage(str_replace("%s", $this->Hora->caption(), $this->Hora->RequiredErrorMessage));
                }
            }
            if (!CheckTime($this->Hora->FormValue, $this->Hora->formatPattern())) {
                $this->Hora->addErrorMessage($this->Hora->getErrorMessage(false));
            }
            if ($this->Moneda->Visible && $this->Moneda->Required) {
                if (!$this->Moneda->IsDetailKey && EmptyValue($this->Moneda->FormValue)) {
                    $this->Moneda->addErrorMessage(str_replace("%s", $this->Moneda->caption(), $this->Moneda->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Moneda->FormValue)) {
                $this->Moneda->addErrorMessage($this->Moneda->getErrorMessage(false));
            }
            if ($this->Signo->Visible && $this->Signo->Required) {
                if (!$this->Signo->IsDetailKey && EmptyValue($this->Signo->FormValue)) {
                    $this->Signo->addErrorMessage(str_replace("%s", $this->Signo->caption(), $this->Signo->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Signo->FormValue)) {
                $this->Signo->addErrorMessage($this->Signo->getErrorMessage(false));
            }
            if ($this->Metodo_Pago->Visible && $this->Metodo_Pago->Required) {
                if (!$this->Metodo_Pago->IsDetailKey && EmptyValue($this->Metodo_Pago->FormValue)) {
                    $this->Metodo_Pago->addErrorMessage(str_replace("%s", $this->Metodo_Pago->caption(), $this->Metodo_Pago->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Metodo_Pago->FormValue)) {
                $this->Metodo_Pago->addErrorMessage($this->Metodo_Pago->getErrorMessage(false));
            }
            if ($this->Monto->Visible && $this->Monto->Required) {
                if (!$this->Monto->IsDetailKey && EmptyValue($this->Monto->FormValue)) {
                    $this->Monto->addErrorMessage(str_replace("%s", $this->Monto->caption(), $this->Monto->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto->FormValue)) {
                $this->Monto->addErrorMessage($this->Monto->getErrorMessage(false));
            }
            if ($this->Monto_Bs->Visible && $this->Monto_Bs->Required) {
                if (!$this->Monto_Bs->IsDetailKey && EmptyValue($this->Monto_Bs->FormValue)) {
                    $this->Monto_Bs->addErrorMessage(str_replace("%s", $this->Monto_Bs->caption(), $this->Monto_Bs->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_Bs->FormValue)) {
                $this->Monto_Bs->addErrorMessage($this->Monto_Bs->getErrorMessage(false));
            }
            if ($this->Referencia->Visible && $this->Referencia->Required) {
                if (!$this->Referencia->IsDetailKey && EmptyValue($this->Referencia->FormValue)) {
                    $this->Referencia->addErrorMessage(str_replace("%s", $this->Referencia->caption(), $this->Referencia->RequiredErrorMessage));
                }
            }
            if ($this->Banco->Visible && $this->Banco->Required) {
                if (!$this->Banco->IsDetailKey && EmptyValue($this->Banco->FormValue)) {
                    $this->Banco->addErrorMessage(str_replace("%s", $this->Banco->caption(), $this->Banco->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Banco->FormValue)) {
                $this->Banco->addErrorMessage($this->Banco->getErrorMessage(false));
            }
            if ($this->Nota->Visible && $this->Nota->Required) {
                if (!$this->Nota->IsDetailKey && EmptyValue($this->Nota->FormValue)) {
                    $this->Nota->addErrorMessage(str_replace("%s", $this->Nota->caption(), $this->Nota->RequiredErrorMessage));
                }
            }
            if ($this->Fecha_Registro->Visible && $this->Fecha_Registro->Required) {
                if (!$this->Fecha_Registro->IsDetailKey && EmptyValue($this->Fecha_Registro->FormValue)) {
                    $this->Fecha_Registro->addErrorMessage(str_replace("%s", $this->Fecha_Registro->caption(), $this->Fecha_Registro->RequiredErrorMessage));
                }
            }
            if (!CheckDate($this->Fecha_Registro->FormValue, $this->Fecha_Registro->formatPattern())) {
                $this->Fecha_Registro->addErrorMessage($this->Fecha_Registro->getErrorMessage(false));
            }
            if ($this->Usuario->Visible && $this->Usuario->Required) {
                if (!$this->Usuario->IsDetailKey && EmptyValue($this->Usuario->FormValue)) {
                    $this->Usuario->addErrorMessage(str_replace("%s", $this->Usuario->caption(), $this->Usuario->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Usuario->FormValue)) {
                $this->Usuario->addErrorMessage($this->Usuario->getErrorMessage(false));
            }
            if ($this->Anulado->Visible && $this->Anulado->Required) {
                if (!$this->Anulado->IsDetailKey && EmptyValue($this->Anulado->FormValue)) {
                    $this->Anulado->addErrorMessage(str_replace("%s", $this->Anulado->caption(), $this->Anulado->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Anulado->FormValue)) {
                $this->Anulado->addErrorMessage($this->Anulado->getErrorMessage(false));
            }
            if ($this->ID_Pago_Contrato->Visible && $this->ID_Pago_Contrato->Required) {
                if (!$this->ID_Pago_Contrato->IsDetailKey && EmptyValue($this->ID_Pago_Contrato->FormValue)) {
                    $this->ID_Pago_Contrato->addErrorMessage(str_replace("%s", $this->ID_Pago_Contrato->caption(), $this->ID_Pago_Contrato->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->ID_Pago_Contrato->FormValue)) {
                $this->ID_Pago_Contrato->addErrorMessage($this->ID_Pago_Contrato->getErrorMessage(false));
            }
            if ($this->Tipo_Movimiento->Visible && $this->Tipo_Movimiento->Required) {
                if (!$this->Tipo_Movimiento->IsDetailKey && EmptyValue($this->Tipo_Movimiento->FormValue)) {
                    $this->Tipo_Movimiento->addErrorMessage(str_replace("%s", $this->Tipo_Movimiento->caption(), $this->Tipo_Movimiento->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Tipo_Movimiento->FormValue)) {
                $this->Tipo_Movimiento->addErrorMessage($this->Tipo_Movimiento->getErrorMessage(false));
            }
            if ($this->Tasa_Moneda->Visible && $this->Tasa_Moneda->Required) {
                if (!$this->Tasa_Moneda->IsDetailKey && EmptyValue($this->Tasa_Moneda->FormValue)) {
                    $this->Tasa_Moneda->addErrorMessage(str_replace("%s", $this->Tasa_Moneda->caption(), $this->Tasa_Moneda->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Tasa_Moneda->FormValue)) {
                $this->Tasa_Moneda->addErrorMessage($this->Tasa_Moneda->getErrorMessage(false));
            }
            if ($this->Monto_USD->Visible && $this->Monto_USD->Required) {
                if (!$this->Monto_USD->IsDetailKey && EmptyValue($this->Monto_USD->FormValue)) {
                    $this->Monto_USD->addErrorMessage(str_replace("%s", $this->Monto_USD->caption(), $this->Monto_USD->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_USD->FormValue)) {
                $this->Monto_USD->addErrorMessage($this->Monto_USD->getErrorMessage(false));
            }
            if ($this->Tasa_USD->Visible && $this->Tasa_USD->Required) {
                if (!$this->Tasa_USD->IsDetailKey && EmptyValue($this->Tasa_USD->FormValue)) {
                    $this->Tasa_USD->addErrorMessage(str_replace("%s", $this->Tasa_USD->caption(), $this->Tasa_USD->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Tasa_USD->FormValue)) {
                $this->Tasa_USD->addErrorMessage($this->Tasa_USD->getErrorMessage(false));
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

    // Add record
    protected function addRow($rsold = null)
    {
        global $Language, $Security;

        // Get new row
        $rsnew = $this->getAddRow();

        // Update current values
        $this->setCurrentValues($rsnew);
        $conn = $this->getConnection();

        // Load db values from old row
        $this->loadDbValues($rsold);

        // Call Row Inserting event
        $insertRow = $this->rowInserting($rsold, $rsnew);
        if ($insertRow) {
            $addRow = $this->insert($rsnew);
            if ($addRow) {
            } elseif (!EmptyValue($this->DbErrorMessage)) { // Show database error
                $this->setFailureMessage($this->DbErrorMessage);
            }
        } else {
            if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                // Use the message, do nothing
            } elseif ($this->CancelMessage != "") {
                $this->setFailureMessage($this->CancelMessage);
                $this->CancelMessage = "";
            } else {
                $this->setFailureMessage($Language->phrase("InsertCancelled"));
            }
            $addRow = false;
        }
        if ($addRow) {
            // Call Row Inserted event
            $this->rowInserted($rsold, $rsnew);
        }

        // Write JSON response
        if (IsJsonResponse() && $addRow) {
            $row = $this->getRecordsFromRecordset([$rsnew], true);
            $table = $this->TableVar;
            WriteJson(["success" => true, "action" => Config("API_ADD_ACTION"), $table => $row]);
        }
        return $addRow;
    }

    /**
     * Get add row
     *
     * @return array
     */
    protected function getAddRow()
    {
        global $Security;
        $rsnew = [];

        // Numero_Cobro_Pago
        $this->Numero_Cobro_Pago->setDbValueDef($rsnew, $this->Numero_Cobro_Pago->CurrentValue, strval($this->Numero_Cobro_Pago->CurrentValue) == "");

        // Tipo_Cuenta
        $this->Tipo_Cuenta->setDbValueDef($rsnew, $this->Tipo_Cuenta->CurrentValue, strval($this->Tipo_Cuenta->CurrentValue) == "");

        // Fecha
        $this->Fecha->setDbValueDef($rsnew, UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern()), false);

        // Hora
        $this->Hora->setDbValueDef($rsnew, UnFormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern()), false);

        // Moneda
        $this->Moneda->setDbValueDef($rsnew, $this->Moneda->CurrentValue, false);

        // Signo
        $this->Signo->setDbValueDef($rsnew, $this->Signo->CurrentValue, strval($this->Signo->CurrentValue) == "");

        // Metodo_Pago
        $this->Metodo_Pago->setDbValueDef($rsnew, $this->Metodo_Pago->CurrentValue, strval($this->Metodo_Pago->CurrentValue) == "");

        // Monto
        $this->Monto->setDbValueDef($rsnew, $this->Monto->CurrentValue, strval($this->Monto->CurrentValue) == "");

        // Monto_Bs
        $this->Monto_Bs->setDbValueDef($rsnew, $this->Monto_Bs->CurrentValue, strval($this->Monto_Bs->CurrentValue) == "");

        // Referencia
        $this->Referencia->setDbValueDef($rsnew, $this->Referencia->CurrentValue, false);

        // Banco
        $this->Banco->setDbValueDef($rsnew, $this->Banco->CurrentValue, false);

        // Nota
        $this->Nota->setDbValueDef($rsnew, $this->Nota->CurrentValue, false);

        // Fecha_Registro
        $this->Fecha_Registro->setDbValueDef($rsnew, UnFormatDateTime($this->Fecha_Registro->CurrentValue, $this->Fecha_Registro->formatPattern()), false);

        // Usuario
        $this->Usuario->setDbValueDef($rsnew, $this->Usuario->CurrentValue, false);

        // Anulado
        $this->Anulado->setDbValueDef($rsnew, $this->Anulado->CurrentValue, strval($this->Anulado->CurrentValue) == "");

        // ID_Pago_Contrato
        $this->ID_Pago_Contrato->setDbValueDef($rsnew, $this->ID_Pago_Contrato->CurrentValue, strval($this->ID_Pago_Contrato->CurrentValue) == "");

        // Tipo_Movimiento
        $this->Tipo_Movimiento->setDbValueDef($rsnew, $this->Tipo_Movimiento->CurrentValue, strval($this->Tipo_Movimiento->CurrentValue) == "");

        // Tasa_Moneda
        $this->Tasa_Moneda->setDbValueDef($rsnew, $this->Tasa_Moneda->CurrentValue, strval($this->Tasa_Moneda->CurrentValue) == "");

        // Monto_USD
        $this->Monto_USD->setDbValueDef($rsnew, $this->Monto_USD->CurrentValue, strval($this->Monto_USD->CurrentValue) == "");

        // Tasa_USD
        $this->Tasa_USD->setDbValueDef($rsnew, $this->Tasa_USD->CurrentValue, strval($this->Tasa_USD->CurrentValue) == "");
        return $rsnew;
    }

    /**
     * Restore add form from row
     * @param array $row Row
     */
    protected function restoreAddFormFromRow($row)
    {
        if (isset($row['Numero_Cobro_Pago'])) { // Numero_Cobro_Pago
            $this->Numero_Cobro_Pago->setFormValue($row['Numero_Cobro_Pago']);
        }
        if (isset($row['Tipo_Cuenta'])) { // Tipo_Cuenta
            $this->Tipo_Cuenta->setFormValue($row['Tipo_Cuenta']);
        }
        if (isset($row['Fecha'])) { // Fecha
            $this->Fecha->setFormValue($row['Fecha']);
        }
        if (isset($row['Hora'])) { // Hora
            $this->Hora->setFormValue($row['Hora']);
        }
        if (isset($row['Moneda'])) { // Moneda
            $this->Moneda->setFormValue($row['Moneda']);
        }
        if (isset($row['Signo'])) { // Signo
            $this->Signo->setFormValue($row['Signo']);
        }
        if (isset($row['Metodo_Pago'])) { // Metodo_Pago
            $this->Metodo_Pago->setFormValue($row['Metodo_Pago']);
        }
        if (isset($row['Monto'])) { // Monto
            $this->Monto->setFormValue($row['Monto']);
        }
        if (isset($row['Monto_Bs'])) { // Monto_Bs
            $this->Monto_Bs->setFormValue($row['Monto_Bs']);
        }
        if (isset($row['Referencia'])) { // Referencia
            $this->Referencia->setFormValue($row['Referencia']);
        }
        if (isset($row['Banco'])) { // Banco
            $this->Banco->setFormValue($row['Banco']);
        }
        if (isset($row['Nota'])) { // Nota
            $this->Nota->setFormValue($row['Nota']);
        }
        if (isset($row['Fecha_Registro'])) { // Fecha_Registro
            $this->Fecha_Registro->setFormValue($row['Fecha_Registro']);
        }
        if (isset($row['Usuario'])) { // Usuario
            $this->Usuario->setFormValue($row['Usuario']);
        }
        if (isset($row['Anulado'])) { // Anulado
            $this->Anulado->setFormValue($row['Anulado']);
        }
        if (isset($row['ID_Pago_Contrato'])) { // ID_Pago_Contrato
            $this->ID_Pago_Contrato->setFormValue($row['ID_Pago_Contrato']);
        }
        if (isset($row['Tipo_Movimiento'])) { // Tipo_Movimiento
            $this->Tipo_Movimiento->setFormValue($row['Tipo_Movimiento']);
        }
        if (isset($row['Tasa_Moneda'])) { // Tasa_Moneda
            $this->Tasa_Moneda->setFormValue($row['Tasa_Moneda']);
        }
        if (isset($row['Monto_USD'])) { // Monto_USD
            $this->Monto_USD->setFormValue($row['Monto_USD']);
        }
        if (isset($row['Tasa_USD'])) { // Tasa_USD
            $this->Tasa_USD->setFormValue($row['Tasa_USD']);
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("MovimientoCajaList"), "", $this->TableVar, true);
        $pageId = ($this->isCopy()) ? "Copy" : "Add";
        $Breadcrumb->add("add", $pageId, $url);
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

    // Form Custom Validate event
    public function formCustomValidate(&$customError)
    {
        // Return error message in $customError
        return true;
    }
}
