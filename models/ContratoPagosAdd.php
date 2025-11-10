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
class ContratoPagosAdd extends ContratoPagos
{
    use MessagesTrait;

    // Page ID
    public $PageID = "add";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "ContratoPagosAdd";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "ContratoPagosAdd";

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
        $this->Id->Visible = false;
        $this->Contrato->setVisibility();
        $this->Metodo_Pago->setVisibility();
        $this->Referencia->setVisibility();
        $this->Monto_Moneda->setVisibility();
        $this->Moneda->setVisibility();
        $this->Tasa_Moneda->setVisibility();
        $this->Monto_Bs->setVisibility();
        $this->Tasa_USD->setVisibility();
        $this->Monto_USD->setVisibility();
        $this->Banco->setVisibility();
        $this->Abono_Link_ID->Visible = false;
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Contrato_Pagos';
        $this->TableName = 'Contrato_Pagos';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-add-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Contrato_Pagos)
        if (!isset($GLOBALS["Contrato_Pagos"]) || $GLOBALS["Contrato_Pagos"]::class == PROJECT_NAMESPACE . "Contrato_Pagos") {
            $GLOBALS["Contrato_Pagos"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Contrato_Pagos');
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
                        $result["view"] = SameString($pageName, "ContratoPagosView"); // If View page, no primary button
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
            $key .= @$ar['Id'];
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
            $this->Id->Visible = false;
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

        // Set up lookup cache
        $this->setupLookupOptions($this->Metodo_Pago);
        $this->setupLookupOptions($this->Moneda);
        $this->setupLookupOptions($this->Banco);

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
            if (($keyValue = Get("Id") ?? Route("Id")) !== null) {
                $this->Id->setQueryStringValue($keyValue);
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

        // Set up master/detail parameters
        // NOTE: Must be after loadOldRecord to prevent master key values being overwritten
        $this->setupMasterParms();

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
                    $this->terminate("ContratoPagosList"); // No matching record, return to list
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
                    if (GetPageName($returnUrl) == "ContratoPagosList") {
                        $returnUrl = $this->addMasterUrl($returnUrl); // List page, return to List page with correct master key if necessary
                    } elseif (GetPageName($returnUrl) == "ContratoPagosView") {
                        $returnUrl = $this->getViewUrl(); // View page, return to View page with keyurl directly
                    }

                    // Handle UseAjaxActions with return page
                    if ($this->IsModal && $this->UseAjaxActions && !$this->getCurrentMasterTable()) {
                        $this->IsModal = false;
                        if (GetPageName($returnUrl) != "ContratoPagosList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "ContratoPagosList"; // Return list page content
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
    }

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'Contrato' first before field var 'x_Contrato'
        $val = $CurrentForm->hasValue("Contrato") ? $CurrentForm->getValue("Contrato") : $CurrentForm->getValue("x_Contrato");
        if (!$this->Contrato->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Contrato->Visible = false; // Disable update for API request
            } else {
                $this->Contrato->setFormValue($val, true, $validate);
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

        // Check field name 'Referencia' first before field var 'x_Referencia'
        $val = $CurrentForm->hasValue("Referencia") ? $CurrentForm->getValue("Referencia") : $CurrentForm->getValue("x_Referencia");
        if (!$this->Referencia->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Referencia->Visible = false; // Disable update for API request
            } else {
                $this->Referencia->setFormValue($val);
            }
        }

        // Check field name 'Monto_Moneda' first before field var 'x_Monto_Moneda'
        $val = $CurrentForm->hasValue("Monto_Moneda") ? $CurrentForm->getValue("Monto_Moneda") : $CurrentForm->getValue("x_Monto_Moneda");
        if (!$this->Monto_Moneda->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto_Moneda->Visible = false; // Disable update for API request
            } else {
                $this->Monto_Moneda->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Moneda' first before field var 'x_Moneda'
        $val = $CurrentForm->hasValue("Moneda") ? $CurrentForm->getValue("Moneda") : $CurrentForm->getValue("x_Moneda");
        if (!$this->Moneda->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Moneda->Visible = false; // Disable update for API request
            } else {
                $this->Moneda->setFormValue($val);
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

        // Check field name 'Monto_Bs' first before field var 'x_Monto_Bs'
        $val = $CurrentForm->hasValue("Monto_Bs") ? $CurrentForm->getValue("Monto_Bs") : $CurrentForm->getValue("x_Monto_Bs");
        if (!$this->Monto_Bs->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto_Bs->Visible = false; // Disable update for API request
            } else {
                $this->Monto_Bs->setFormValue($val, true, $validate);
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

        // Check field name 'Monto_USD' first before field var 'x_Monto_USD'
        $val = $CurrentForm->hasValue("Monto_USD") ? $CurrentForm->getValue("Monto_USD") : $CurrentForm->getValue("x_Monto_USD");
        if (!$this->Monto_USD->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto_USD->Visible = false; // Disable update for API request
            } else {
                $this->Monto_USD->setFormValue($val, true, $validate);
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

        // Check field name 'Id' first before field var 'x_Id'
        $val = $CurrentForm->hasValue("Id") ? $CurrentForm->getValue("Id") : $CurrentForm->getValue("x_Id");
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Contrato->CurrentValue = $this->Contrato->FormValue;
        $this->Metodo_Pago->CurrentValue = $this->Metodo_Pago->FormValue;
        $this->Referencia->CurrentValue = $this->Referencia->FormValue;
        $this->Monto_Moneda->CurrentValue = $this->Monto_Moneda->FormValue;
        $this->Moneda->CurrentValue = $this->Moneda->FormValue;
        $this->Tasa_Moneda->CurrentValue = $this->Tasa_Moneda->FormValue;
        $this->Monto_Bs->CurrentValue = $this->Monto_Bs->FormValue;
        $this->Tasa_USD->CurrentValue = $this->Tasa_USD->FormValue;
        $this->Monto_USD->CurrentValue = $this->Monto_USD->FormValue;
        $this->Banco->CurrentValue = $this->Banco->FormValue;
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
        $this->Id->setDbValue($row['Id']);
        $this->Contrato->setDbValue($row['Contrato']);
        $this->Metodo_Pago->setDbValue($row['Metodo_Pago']);
        $this->Referencia->setDbValue($row['Referencia']);
        $this->Monto_Moneda->setDbValue($row['Monto_Moneda']);
        $this->Moneda->setDbValue($row['Moneda']);
        $this->Tasa_Moneda->setDbValue($row['Tasa_Moneda']);
        $this->Monto_Bs->setDbValue($row['Monto_Bs']);
        $this->Tasa_USD->setDbValue($row['Tasa_USD']);
        $this->Monto_USD->setDbValue($row['Monto_USD']);
        $this->Banco->setDbValue($row['Banco']);
        $this->Abono_Link_ID->setDbValue($row['Abono_Link_ID']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Id'] = $this->Id->DefaultValue;
        $row['Contrato'] = $this->Contrato->DefaultValue;
        $row['Metodo_Pago'] = $this->Metodo_Pago->DefaultValue;
        $row['Referencia'] = $this->Referencia->DefaultValue;
        $row['Monto_Moneda'] = $this->Monto_Moneda->DefaultValue;
        $row['Moneda'] = $this->Moneda->DefaultValue;
        $row['Tasa_Moneda'] = $this->Tasa_Moneda->DefaultValue;
        $row['Monto_Bs'] = $this->Monto_Bs->DefaultValue;
        $row['Tasa_USD'] = $this->Tasa_USD->DefaultValue;
        $row['Monto_USD'] = $this->Monto_USD->DefaultValue;
        $row['Banco'] = $this->Banco->DefaultValue;
        $row['Abono_Link_ID'] = $this->Abono_Link_ID->DefaultValue;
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

        // Id
        $this->Id->RowCssClass = "row";

        // Contrato
        $this->Contrato->RowCssClass = "row";

        // Metodo_Pago
        $this->Metodo_Pago->RowCssClass = "row";

        // Referencia
        $this->Referencia->RowCssClass = "row";

        // Monto_Moneda
        $this->Monto_Moneda->RowCssClass = "row";

        // Moneda
        $this->Moneda->RowCssClass = "row";

        // Tasa_Moneda
        $this->Tasa_Moneda->RowCssClass = "row";

        // Monto_Bs
        $this->Monto_Bs->RowCssClass = "row";

        // Tasa_USD
        $this->Tasa_USD->RowCssClass = "row";

        // Monto_USD
        $this->Monto_USD->RowCssClass = "row";

        // Banco
        $this->Banco->RowCssClass = "row";

        // Abono_Link_ID
        $this->Abono_Link_ID->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
            // Id
            $this->Id->ViewValue = $this->Id->CurrentValue;

            // Contrato
            $this->Contrato->ViewValue = $this->Contrato->CurrentValue;
            $this->Contrato->ViewValue = FormatNumber($this->Contrato->ViewValue, $this->Contrato->formatPattern());

            // Metodo_Pago
            $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->CurrentValue;
            $curVal = strval($this->Metodo_Pago->CurrentValue);
            if ($curVal != "") {
                $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->lookupCacheOption($curVal);
                if ($this->Metodo_Pago->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Metodo_Pago->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Metodo_Pago->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                    $sqlWrk = $this->Metodo_Pago->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Metodo_Pago->Lookup->renderViewRow($rswrk[0]);
                        $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->displayValue($arwrk);
                    } else {
                        $this->Metodo_Pago->ViewValue = FormatNumber($this->Metodo_Pago->CurrentValue, $this->Metodo_Pago->formatPattern());
                    }
                }
            } else {
                $this->Metodo_Pago->ViewValue = null;
            }

            // Referencia
            $this->Referencia->ViewValue = $this->Referencia->CurrentValue;

            // Monto_Moneda
            $this->Monto_Moneda->ViewValue = $this->Monto_Moneda->CurrentValue;
            $this->Monto_Moneda->ViewValue = FormatNumber($this->Monto_Moneda->ViewValue, $this->Monto_Moneda->formatPattern());

            // Moneda
            $this->Moneda->ViewValue = $this->Moneda->CurrentValue;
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

            // Monto_Bs
            $this->Monto_Bs->ViewValue = $this->Monto_Bs->CurrentValue;
            $this->Monto_Bs->ViewValue = FormatNumber($this->Monto_Bs->ViewValue, $this->Monto_Bs->formatPattern());

            // Tasa_USD
            $this->Tasa_USD->ViewValue = $this->Tasa_USD->CurrentValue;
            $this->Tasa_USD->ViewValue = FormatNumber($this->Tasa_USD->ViewValue, $this->Tasa_USD->formatPattern());

            // Monto_USD
            $this->Monto_USD->ViewValue = $this->Monto_USD->CurrentValue;
            $this->Monto_USD->ViewValue = FormatNumber($this->Monto_USD->ViewValue, $this->Monto_USD->formatPattern());

            // Banco
            $this->Banco->ViewValue = $this->Banco->CurrentValue;
            $curVal = strval($this->Banco->CurrentValue);
            if ($curVal != "") {
                $this->Banco->ViewValue = $this->Banco->lookupCacheOption($curVal);
                if ($this->Banco->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Banco->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Banco->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                    $sqlWrk = $this->Banco->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Banco->Lookup->renderViewRow($rswrk[0]);
                        $this->Banco->ViewValue = $this->Banco->displayValue($arwrk);
                    } else {
                        $this->Banco->ViewValue = $this->Banco->CurrentValue;
                    }
                }
            } else {
                $this->Banco->ViewValue = null;
            }

            // Abono_Link_ID
            $this->Abono_Link_ID->ViewValue = $this->Abono_Link_ID->CurrentValue;
            $this->Abono_Link_ID->ViewValue = FormatNumber($this->Abono_Link_ID->ViewValue, $this->Abono_Link_ID->formatPattern());

            // Contrato
            $this->Contrato->HrefValue = "";

            // Metodo_Pago
            $this->Metodo_Pago->HrefValue = "";

            // Referencia
            $this->Referencia->HrefValue = "";

            // Monto_Moneda
            $this->Monto_Moneda->HrefValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";

            // Tasa_Moneda
            $this->Tasa_Moneda->HrefValue = "";

            // Monto_Bs
            $this->Monto_Bs->HrefValue = "";

            // Tasa_USD
            $this->Tasa_USD->HrefValue = "";

            // Monto_USD
            $this->Monto_USD->HrefValue = "";

            // Banco
            $this->Banco->HrefValue = "";
        } elseif ($this->RowType == RowType::ADD) {
            // Contrato
            $this->Contrato->setupEditAttributes();
            if ($this->Contrato->getSessionValue() != "") {
                $this->Contrato->CurrentValue = GetForeignKeyValue($this->Contrato->getSessionValue());
                $this->Contrato->ViewValue = $this->Contrato->CurrentValue;
                $this->Contrato->ViewValue = FormatNumber($this->Contrato->ViewValue, $this->Contrato->formatPattern());
            } else {
                $this->Contrato->EditValue = $this->Contrato->CurrentValue;
                $this->Contrato->PlaceHolder = RemoveHtml($this->Contrato->caption());
                if (strval($this->Contrato->EditValue) != "" && is_numeric($this->Contrato->EditValue)) {
                    $this->Contrato->EditValue = FormatNumber($this->Contrato->EditValue, null);
                }
            }

            // Metodo_Pago
            $this->Metodo_Pago->setupEditAttributes();
            $this->Metodo_Pago->EditValue = $this->Metodo_Pago->CurrentValue;
            $curVal = strval($this->Metodo_Pago->CurrentValue);
            if ($curVal != "") {
                $this->Metodo_Pago->EditValue = $this->Metodo_Pago->lookupCacheOption($curVal);
                if ($this->Metodo_Pago->EditValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Metodo_Pago->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Metodo_Pago->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                    $sqlWrk = $this->Metodo_Pago->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Metodo_Pago->Lookup->renderViewRow($rswrk[0]);
                        $this->Metodo_Pago->EditValue = $this->Metodo_Pago->displayValue($arwrk);
                    } else {
                        $this->Metodo_Pago->EditValue = HtmlEncode(FormatNumber($this->Metodo_Pago->CurrentValue, $this->Metodo_Pago->formatPattern()));
                    }
                }
            } else {
                $this->Metodo_Pago->EditValue = null;
            }
            $this->Metodo_Pago->PlaceHolder = RemoveHtml($this->Metodo_Pago->caption());

            // Referencia
            $this->Referencia->setupEditAttributes();
            if (!$this->Referencia->Raw) {
                $this->Referencia->CurrentValue = HtmlDecode($this->Referencia->CurrentValue);
            }
            $this->Referencia->EditValue = HtmlEncode($this->Referencia->CurrentValue);
            $this->Referencia->PlaceHolder = RemoveHtml($this->Referencia->caption());

            // Monto_Moneda
            $this->Monto_Moneda->setupEditAttributes();
            $this->Monto_Moneda->EditValue = $this->Monto_Moneda->CurrentValue;
            $this->Monto_Moneda->PlaceHolder = RemoveHtml($this->Monto_Moneda->caption());
            if (strval($this->Monto_Moneda->EditValue) != "" && is_numeric($this->Monto_Moneda->EditValue)) {
                $this->Monto_Moneda->EditValue = FormatNumber($this->Monto_Moneda->EditValue, null);
            }

            // Moneda
            $this->Moneda->setupEditAttributes();
            if (!$this->Moneda->Raw) {
                $this->Moneda->CurrentValue = HtmlDecode($this->Moneda->CurrentValue);
            }
            $this->Moneda->EditValue = HtmlEncode($this->Moneda->CurrentValue);
            $curVal = strval($this->Moneda->CurrentValue);
            if ($curVal != "") {
                $this->Moneda->EditValue = $this->Moneda->lookupCacheOption($curVal);
                if ($this->Moneda->EditValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Moneda->Lookup->getTable()->Fields["Abrevia"]->searchExpression(), "=", $curVal, $this->Moneda->Lookup->getTable()->Fields["Abrevia"]->searchDataType(), "");
                    $sqlWrk = $this->Moneda->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Moneda->Lookup->renderViewRow($rswrk[0]);
                        $this->Moneda->EditValue = $this->Moneda->displayValue($arwrk);
                    } else {
                        $this->Moneda->EditValue = HtmlEncode($this->Moneda->CurrentValue);
                    }
                }
            } else {
                $this->Moneda->EditValue = null;
            }
            $this->Moneda->PlaceHolder = RemoveHtml($this->Moneda->caption());

            // Tasa_Moneda
            $this->Tasa_Moneda->setupEditAttributes();
            $this->Tasa_Moneda->EditValue = $this->Tasa_Moneda->CurrentValue;
            $this->Tasa_Moneda->PlaceHolder = RemoveHtml($this->Tasa_Moneda->caption());
            if (strval($this->Tasa_Moneda->EditValue) != "" && is_numeric($this->Tasa_Moneda->EditValue)) {
                $this->Tasa_Moneda->EditValue = FormatNumber($this->Tasa_Moneda->EditValue, null);
            }

            // Monto_Bs
            $this->Monto_Bs->setupEditAttributes();
            $this->Monto_Bs->EditValue = $this->Monto_Bs->CurrentValue;
            $this->Monto_Bs->PlaceHolder = RemoveHtml($this->Monto_Bs->caption());
            if (strval($this->Monto_Bs->EditValue) != "" && is_numeric($this->Monto_Bs->EditValue)) {
                $this->Monto_Bs->EditValue = FormatNumber($this->Monto_Bs->EditValue, null);
            }

            // Tasa_USD
            $this->Tasa_USD->setupEditAttributes();
            $this->Tasa_USD->EditValue = $this->Tasa_USD->CurrentValue;
            $this->Tasa_USD->PlaceHolder = RemoveHtml($this->Tasa_USD->caption());
            if (strval($this->Tasa_USD->EditValue) != "" && is_numeric($this->Tasa_USD->EditValue)) {
                $this->Tasa_USD->EditValue = FormatNumber($this->Tasa_USD->EditValue, null);
            }

            // Monto_USD
            $this->Monto_USD->setupEditAttributes();
            $this->Monto_USD->EditValue = $this->Monto_USD->CurrentValue;
            $this->Monto_USD->PlaceHolder = RemoveHtml($this->Monto_USD->caption());
            if (strval($this->Monto_USD->EditValue) != "" && is_numeric($this->Monto_USD->EditValue)) {
                $this->Monto_USD->EditValue = FormatNumber($this->Monto_USD->EditValue, null);
            }

            // Banco
            $this->Banco->setupEditAttributes();
            if (!$this->Banco->Raw) {
                $this->Banco->CurrentValue = HtmlDecode($this->Banco->CurrentValue);
            }
            $this->Banco->EditValue = HtmlEncode($this->Banco->CurrentValue);
            $curVal = strval($this->Banco->CurrentValue);
            if ($curVal != "") {
                $this->Banco->EditValue = $this->Banco->lookupCacheOption($curVal);
                if ($this->Banco->EditValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Banco->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Banco->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                    $sqlWrk = $this->Banco->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Banco->Lookup->renderViewRow($rswrk[0]);
                        $this->Banco->EditValue = $this->Banco->displayValue($arwrk);
                    } else {
                        $this->Banco->EditValue = HtmlEncode($this->Banco->CurrentValue);
                    }
                }
            } else {
                $this->Banco->EditValue = null;
            }
            $this->Banco->PlaceHolder = RemoveHtml($this->Banco->caption());

            // Add refer script

            // Contrato
            $this->Contrato->HrefValue = "";

            // Metodo_Pago
            $this->Metodo_Pago->HrefValue = "";

            // Referencia
            $this->Referencia->HrefValue = "";

            // Monto_Moneda
            $this->Monto_Moneda->HrefValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";

            // Tasa_Moneda
            $this->Tasa_Moneda->HrefValue = "";

            // Monto_Bs
            $this->Monto_Bs->HrefValue = "";

            // Tasa_USD
            $this->Tasa_USD->HrefValue = "";

            // Monto_USD
            $this->Monto_USD->HrefValue = "";

            // Banco
            $this->Banco->HrefValue = "";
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
            if ($this->Contrato->Visible && $this->Contrato->Required) {
                if (!$this->Contrato->IsDetailKey && EmptyValue($this->Contrato->FormValue)) {
                    $this->Contrato->addErrorMessage(str_replace("%s", $this->Contrato->caption(), $this->Contrato->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Contrato->FormValue)) {
                $this->Contrato->addErrorMessage($this->Contrato->getErrorMessage(false));
            }
            if ($this->Metodo_Pago->Visible && $this->Metodo_Pago->Required) {
                if (!$this->Metodo_Pago->IsDetailKey && EmptyValue($this->Metodo_Pago->FormValue)) {
                    $this->Metodo_Pago->addErrorMessage(str_replace("%s", $this->Metodo_Pago->caption(), $this->Metodo_Pago->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Metodo_Pago->FormValue)) {
                $this->Metodo_Pago->addErrorMessage($this->Metodo_Pago->getErrorMessage(false));
            }
            if ($this->Referencia->Visible && $this->Referencia->Required) {
                if (!$this->Referencia->IsDetailKey && EmptyValue($this->Referencia->FormValue)) {
                    $this->Referencia->addErrorMessage(str_replace("%s", $this->Referencia->caption(), $this->Referencia->RequiredErrorMessage));
                }
            }
            if ($this->Monto_Moneda->Visible && $this->Monto_Moneda->Required) {
                if (!$this->Monto_Moneda->IsDetailKey && EmptyValue($this->Monto_Moneda->FormValue)) {
                    $this->Monto_Moneda->addErrorMessage(str_replace("%s", $this->Monto_Moneda->caption(), $this->Monto_Moneda->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_Moneda->FormValue)) {
                $this->Monto_Moneda->addErrorMessage($this->Monto_Moneda->getErrorMessage(false));
            }
            if ($this->Moneda->Visible && $this->Moneda->Required) {
                if (!$this->Moneda->IsDetailKey && EmptyValue($this->Moneda->FormValue)) {
                    $this->Moneda->addErrorMessage(str_replace("%s", $this->Moneda->caption(), $this->Moneda->RequiredErrorMessage));
                }
            }
            if ($this->Tasa_Moneda->Visible && $this->Tasa_Moneda->Required) {
                if (!$this->Tasa_Moneda->IsDetailKey && EmptyValue($this->Tasa_Moneda->FormValue)) {
                    $this->Tasa_Moneda->addErrorMessage(str_replace("%s", $this->Tasa_Moneda->caption(), $this->Tasa_Moneda->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Tasa_Moneda->FormValue)) {
                $this->Tasa_Moneda->addErrorMessage($this->Tasa_Moneda->getErrorMessage(false));
            }
            if ($this->Monto_Bs->Visible && $this->Monto_Bs->Required) {
                if (!$this->Monto_Bs->IsDetailKey && EmptyValue($this->Monto_Bs->FormValue)) {
                    $this->Monto_Bs->addErrorMessage(str_replace("%s", $this->Monto_Bs->caption(), $this->Monto_Bs->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_Bs->FormValue)) {
                $this->Monto_Bs->addErrorMessage($this->Monto_Bs->getErrorMessage(false));
            }
            if ($this->Tasa_USD->Visible && $this->Tasa_USD->Required) {
                if (!$this->Tasa_USD->IsDetailKey && EmptyValue($this->Tasa_USD->FormValue)) {
                    $this->Tasa_USD->addErrorMessage(str_replace("%s", $this->Tasa_USD->caption(), $this->Tasa_USD->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Tasa_USD->FormValue)) {
                $this->Tasa_USD->addErrorMessage($this->Tasa_USD->getErrorMessage(false));
            }
            if ($this->Monto_USD->Visible && $this->Monto_USD->Required) {
                if (!$this->Monto_USD->IsDetailKey && EmptyValue($this->Monto_USD->FormValue)) {
                    $this->Monto_USD->addErrorMessage(str_replace("%s", $this->Monto_USD->caption(), $this->Monto_USD->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_USD->FormValue)) {
                $this->Monto_USD->addErrorMessage($this->Monto_USD->getErrorMessage(false));
            }
            if ($this->Banco->Visible && $this->Banco->Required) {
                if (!$this->Banco->IsDetailKey && EmptyValue($this->Banco->FormValue)) {
                    $this->Banco->addErrorMessage(str_replace("%s", $this->Banco->caption(), $this->Banco->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Banco->FormValue)) {
                $this->Banco->addErrorMessage($this->Banco->getErrorMessage(false));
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

        // Contrato
        $this->Contrato->setDbValueDef($rsnew, $this->Contrato->CurrentValue, false);

        // Metodo_Pago
        $this->Metodo_Pago->setDbValueDef($rsnew, $this->Metodo_Pago->CurrentValue, false);

        // Referencia
        $this->Referencia->setDbValueDef($rsnew, $this->Referencia->CurrentValue, false);

        // Monto_Moneda
        $this->Monto_Moneda->setDbValueDef($rsnew, $this->Monto_Moneda->CurrentValue, false);

        // Moneda
        $this->Moneda->setDbValueDef($rsnew, $this->Moneda->CurrentValue, false);

        // Tasa_Moneda
        $this->Tasa_Moneda->setDbValueDef($rsnew, $this->Tasa_Moneda->CurrentValue, false);

        // Monto_Bs
        $this->Monto_Bs->setDbValueDef($rsnew, $this->Monto_Bs->CurrentValue, false);

        // Tasa_USD
        $this->Tasa_USD->setDbValueDef($rsnew, $this->Tasa_USD->CurrentValue, false);

        // Monto_USD
        $this->Monto_USD->setDbValueDef($rsnew, $this->Monto_USD->CurrentValue, false);

        // Banco
        $this->Banco->setDbValueDef($rsnew, $this->Banco->CurrentValue, false);
        return $rsnew;
    }

    /**
     * Restore add form from row
     * @param array $row Row
     */
    protected function restoreAddFormFromRow($row)
    {
        if (isset($row['Contrato'])) { // Contrato
            $this->Contrato->setFormValue($row['Contrato']);
        }
        if (isset($row['Metodo_Pago'])) { // Metodo_Pago
            $this->Metodo_Pago->setFormValue($row['Metodo_Pago']);
        }
        if (isset($row['Referencia'])) { // Referencia
            $this->Referencia->setFormValue($row['Referencia']);
        }
        if (isset($row['Monto_Moneda'])) { // Monto_Moneda
            $this->Monto_Moneda->setFormValue($row['Monto_Moneda']);
        }
        if (isset($row['Moneda'])) { // Moneda
            $this->Moneda->setFormValue($row['Moneda']);
        }
        if (isset($row['Tasa_Moneda'])) { // Tasa_Moneda
            $this->Tasa_Moneda->setFormValue($row['Tasa_Moneda']);
        }
        if (isset($row['Monto_Bs'])) { // Monto_Bs
            $this->Monto_Bs->setFormValue($row['Monto_Bs']);
        }
        if (isset($row['Tasa_USD'])) { // Tasa_USD
            $this->Tasa_USD->setFormValue($row['Tasa_USD']);
        }
        if (isset($row['Monto_USD'])) { // Monto_USD
            $this->Monto_USD->setFormValue($row['Monto_USD']);
        }
        if (isset($row['Banco'])) { // Banco
            $this->Banco->setFormValue($row['Banco']);
        }
    }

    // Set up master/detail based on QueryString
    protected function setupMasterParms()
    {
        $validMaster = false;
        $foreignKeys = [];
        // Get the keys for master table
        if (($master = Get(Config("TABLE_SHOW_MASTER"), Get(Config("TABLE_MASTER")))) !== null) {
            $masterTblVar = $master;
            if ($masterTblVar == "") {
                $validMaster = true;
                $this->DbMasterFilter = "";
                $this->DbDetailFilter = "";
            }
            if ($masterTblVar == "Contrato_Cliente") {
                $validMaster = true;
                $masterTbl = Container("Contrato_Cliente");
                if (($parm = Get("fk_Contrato", Get("Contrato"))) !== null) {
                    $masterTbl->Contrato->setQueryStringValue($parm);
                    $this->Contrato->QueryStringValue = $masterTbl->Contrato->QueryStringValue; // DO NOT change, master/detail key data type can be different
                    $this->Contrato->setSessionValue($this->Contrato->QueryStringValue);
                    $foreignKeys["Contrato"] = $this->Contrato->QueryStringValue;
                    if (!is_numeric($masterTbl->Contrato->QueryStringValue)) {
                        $validMaster = false;
                    }
                } else {
                    $validMaster = false;
                }
            }
        } elseif (($master = Post(Config("TABLE_SHOW_MASTER"), Post(Config("TABLE_MASTER")))) !== null) {
            $masterTblVar = $master;
            if ($masterTblVar == "") {
                    $validMaster = true;
                    $this->DbMasterFilter = "";
                    $this->DbDetailFilter = "";
            }
            if ($masterTblVar == "Contrato_Cliente") {
                $validMaster = true;
                $masterTbl = Container("Contrato_Cliente");
                if (($parm = Post("fk_Contrato", Post("Contrato"))) !== null) {
                    $masterTbl->Contrato->setFormValue($parm);
                    $this->Contrato->FormValue = $masterTbl->Contrato->FormValue;
                    $this->Contrato->setSessionValue($this->Contrato->FormValue);
                    $foreignKeys["Contrato"] = $this->Contrato->FormValue;
                    if (!is_numeric($masterTbl->Contrato->FormValue)) {
                        $validMaster = false;
                    }
                } else {
                    $validMaster = false;
                }
            }
        }
        if ($validMaster) {
            // Save current master table
            $this->setCurrentMasterTable($masterTblVar);

            // Reset start record counter (new master key)
            if (!$this->isAddOrEdit() && !$this->isGridUpdate()) {
                $this->StartRecord = 1;
                $this->setStartRecordNumber($this->StartRecord);
            }

            // Clear previous master key from Session
            if ($masterTblVar != "Contrato_Cliente") {
                if (!array_key_exists("Contrato", $foreignKeys)) { // Not current foreign key
                    $this->Contrato->setSessionValue("");
                }
            }
        }
        $this->DbMasterFilter = $this->getMasterFilterFromSession(); // Get master filter from session
        $this->DbDetailFilter = $this->getDetailFilterFromSession(); // Get detail filter from session
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ContratoPagosList"), "", $this->TableVar, true);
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
                case "x_Metodo_Pago":
                    break;
                case "x_Moneda":
                    break;
                case "x_Banco":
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

    // Form Custom Validate event
    public function formCustomValidate(&$customError)
    {
        // Return error message in $customError
        return true;
    }
}
