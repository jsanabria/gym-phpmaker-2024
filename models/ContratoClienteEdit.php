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
class ContratoClienteEdit extends ContratoCliente
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "ContratoClienteEdit";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "ContratoClienteEdit";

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
        $this->Contrato->setVisibility();
        $this->Fecha->setVisibility();
        $this->Plan_Pago->setVisibility();
        $this->Dias_Pagados->setVisibility();
        $this->Fecha_Vencimiento->Visible = false;
        $this->Fecha_Creacion->Visible = false;
        $this->Monto_Bs->Visible = false;
        $this->Monto_Divisa->Visible = false;
        $this->Activo->setVisibility();
        $this->Pagado->Visible = false;
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Contrato_Cliente';
        $this->TableName = 'Contrato_Cliente';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-edit-table";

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
                        $result["view"] = SameString($pageName, "ContratoClienteView"); // If View page, no primary button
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

    // Properties
    public $FormClassName = "ew-form ew-edit-form overlay-wrapper";
    public $IsModal = false;
    public $IsMobileOrModal = false;
    public $DbMasterFilter;
    public $DbDetailFilter;
    public $HashValue; // Hash Value
    public $DisplayRecords = 1;
    public $StartRecord;
    public $StopRecord;
    public $TotalRecords = 0;
    public $RecordRange = 10;
    public $RecordCount;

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
        $this->setupLookupOptions($this->Cliente);
        $this->setupLookupOptions($this->Plan_Pago);
        $this->setupLookupOptions($this->Activo);
        $this->setupLookupOptions($this->Pagado);

        // Check modal
        if ($this->IsModal) {
            $SkipHeaderFooter = true;
        }
        $this->IsMobileOrModal = IsMobile() || $this->IsModal;
        $loaded = false;
        $postBack = false;

        // Set up current action and primary key
        if (IsApi()) {
            // Load key values
            $loaded = true;
            if (($keyValue = Get("Contrato") ?? Key(0) ?? Route(2)) !== null) {
                $this->Contrato->setQueryStringValue($keyValue);
                $this->Contrato->setOldValue($this->Contrato->QueryStringValue);
            } elseif (Post("Contrato") !== null) {
                $this->Contrato->setFormValue(Post("Contrato"));
                $this->Contrato->setOldValue($this->Contrato->FormValue);
            } else {
                $loaded = false; // Unable to load key
            }

            // Load record
            if ($loaded) {
                $loaded = $this->loadRow();
            }
            if (!$loaded) {
                $this->setFailureMessage($Language->phrase("NoRecord")); // Set no record message
                $this->terminate();
                return;
            }
            $this->CurrentAction = "update"; // Update record directly
            $this->OldKey = $this->getKey(true); // Get from CurrentValue
            $postBack = true;
        } else {
            if (Post("action", "") !== "") {
                $this->CurrentAction = Post("action"); // Get action code
                if (!$this->isShow()) { // Not reload record, handle as postback
                    $postBack = true;
                }

                // Get key from Form
                $this->setKey(Post($this->OldKeyName), $this->isShow());
            } else {
                $this->CurrentAction = "show"; // Default action is display

                // Load key from QueryString
                $loadByQuery = false;
                if (($keyValue = Get("Contrato") ?? Route("Contrato")) !== null) {
                    $this->Contrato->setQueryStringValue($keyValue);
                    $loadByQuery = true;
                } else {
                    $this->Contrato->CurrentValue = null;
                }
            }

            // Load result set
            if ($this->isShow()) {
                    // Load current record
                    $loaded = $this->loadRow();
                $this->OldKey = $loaded ? $this->getKey(true) : ""; // Get from CurrentValue
            }
        }

        // Process form if post back
        if ($postBack) {
            $this->loadFormValues(); // Get form values

            // Set up detail parameters
            $this->setupDetailParms();
        }

        // Validate form if post back
        if ($postBack) {
            if (!$this->validateForm()) {
                $this->EventCancelled = true; // Event cancelled
                $this->restoreFormValues();
                if (IsApi()) {
                    $this->terminate();
                    return;
                } else {
                    $this->CurrentAction = ""; // Form error, reset action
                }
            }
        }

        // Perform current action
        switch ($this->CurrentAction) {
            case "show": // Get a record to display
                    if (!$loaded) { // Load record based on key
                        if ($this->getFailureMessage() == "") {
                            $this->setFailureMessage($Language->phrase("NoRecord")); // No record found
                        }
                        $this->terminate("ContratoClienteList"); // No matching record, return to list
                        return;
                    }

                // Set up detail parameters
                $this->setupDetailParms();
                break;
            case "update": // Update
                if ($this->getCurrentDetailTable() != "") { // Master/detail edit
                    $returnUrl = $this->getViewUrl(Config("TABLE_SHOW_DETAIL") . "=" . $this->getCurrentDetailTable()); // Master/Detail view page
                } else {
                    $returnUrl = $this->getReturnUrl();
                }
                if (GetPageName($returnUrl) == "ContratoClienteList") {
                    $returnUrl = $this->addMasterUrl($returnUrl); // List page, return to List page with correct master key if necessary
                }
                $this->SendEmail = true; // Send email on update success
                if ($this->editRow()) { // Update record based on key
                    if ($this->getSuccessMessage() == "") {
                        $this->setSuccessMessage($Language->phrase("UpdateSuccess")); // Update success
                    }

                    // Handle UseAjaxActions with return page
                    if ($this->IsModal && $this->UseAjaxActions) {
                        $this->IsModal = false;
                        if (GetPageName($returnUrl) != "ContratoClienteList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "ContratoClienteList"; // Return list page content
                        }
                    }
                    if (IsJsonResponse()) {
                        $this->terminate(true);
                        return;
                    } else {
                        $this->terminate($returnUrl); // Return to caller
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
                } elseif ($this->getFailureMessage() == $Language->phrase("NoRecord")) {
                    $this->terminate($returnUrl); // Return to caller
                    return;
                } else {
                    $this->EventCancelled = true; // Event cancelled
                    $this->restoreFormValues(); // Restore form values if update failed

                    // Set up detail parameters
                    $this->setupDetailParms();
                }
        }

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Render the record
        $this->RowType = RowType::EDIT; // Render as Edit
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

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'Cliente' first before field var 'x_Cliente'
        $val = $CurrentForm->hasValue("Cliente") ? $CurrentForm->getValue("Cliente") : $CurrentForm->getValue("x_Cliente");
        if (!$this->Cliente->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Cliente->Visible = false; // Disable update for API request
            } else {
                $this->Cliente->setFormValue($val);
            }
        }

        // Check field name 'Contrato' first before field var 'x_Contrato'
        $val = $CurrentForm->hasValue("Contrato") ? $CurrentForm->getValue("Contrato") : $CurrentForm->getValue("x_Contrato");
        if (!$this->Contrato->IsDetailKey) {
            $this->Contrato->setFormValue($val);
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

        // Check field name 'Plan_Pago' first before field var 'x_Plan_Pago'
        $val = $CurrentForm->hasValue("Plan_Pago") ? $CurrentForm->getValue("Plan_Pago") : $CurrentForm->getValue("x_Plan_Pago");
        if (!$this->Plan_Pago->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Plan_Pago->Visible = false; // Disable update for API request
            } else {
                $this->Plan_Pago->setFormValue($val);
            }
        }

        // Check field name 'Dias_Pagados' first before field var 'x_Dias_Pagados'
        $val = $CurrentForm->hasValue("Dias_Pagados") ? $CurrentForm->getValue("Dias_Pagados") : $CurrentForm->getValue("x_Dias_Pagados");
        if (!$this->Dias_Pagados->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Dias_Pagados->Visible = false; // Disable update for API request
            } else {
                $this->Dias_Pagados->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Activo' first before field var 'x_Activo'
        $val = $CurrentForm->hasValue("Activo") ? $CurrentForm->getValue("Activo") : $CurrentForm->getValue("x_Activo");
        if (!$this->Activo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Activo->Visible = false; // Disable update for API request
            } else {
                $this->Activo->setFormValue($val);
            }
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Cliente->CurrentValue = $this->Cliente->FormValue;
        $this->Contrato->CurrentValue = $this->Contrato->FormValue;
        $this->Fecha->CurrentValue = $this->Fecha->FormValue;
        $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Plan_Pago->CurrentValue = $this->Plan_Pago->FormValue;
        $this->Dias_Pagados->CurrentValue = $this->Dias_Pagados->FormValue;
        $this->Activo->CurrentValue = $this->Activo->FormValue;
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

            // Contrato
            $this->Contrato->HrefValue = "";
            $this->Contrato->TooltipValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Plan_Pago
            $this->Plan_Pago->HrefValue = "";

            // Dias_Pagados
            $this->Dias_Pagados->HrefValue = "";

            // Activo
            $this->Activo->HrefValue = "";
        } elseif ($this->RowType == RowType::EDIT) {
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

            // Contrato
            $this->Contrato->setupEditAttributes();
            $this->Contrato->EditValue = $this->Contrato->CurrentValue;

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

            // Activo
            $this->Activo->EditValue = $this->Activo->options(false);
            $this->Activo->PlaceHolder = RemoveHtml($this->Activo->caption());

            // Edit refer script

            // Cliente
            $this->Cliente->HrefValue = "";

            // Contrato
            $this->Contrato->HrefValue = "";
            $this->Contrato->TooltipValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Plan_Pago
            $this->Plan_Pago->HrefValue = "";

            // Dias_Pagados
            $this->Dias_Pagados->HrefValue = "";

            // Activo
            $this->Activo->HrefValue = "";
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
            if ($this->Contrato->Visible && $this->Contrato->Required) {
                if (!$this->Contrato->IsDetailKey && EmptyValue($this->Contrato->FormValue)) {
                    $this->Contrato->addErrorMessage(str_replace("%s", $this->Contrato->caption(), $this->Contrato->RequiredErrorMessage));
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
            if ($this->Activo->Visible && $this->Activo->Required) {
                if ($this->Activo->FormValue == "") {
                    $this->Activo->addErrorMessage(str_replace("%s", $this->Activo->caption(), $this->Activo->RequiredErrorMessage));
                }
            }

        // Validate detail grid
        $detailTblVar = explode(",", $this->getCurrentDetailTable());
        $detailPage = Container("ContratoPagosGrid");
        if (in_array("Contrato_Pagos", $detailTblVar) && $detailPage->DetailEdit) {
            $detailPage->run();
            $validateForm = $validateForm && $detailPage->validateGridForm();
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

    // Update record based on key values
    protected function editRow()
    {
        global $Security, $Language;
        $oldKeyFilter = $this->getRecordFilter();
        $filter = $this->applyUserIDFilters($oldKeyFilter);
        $conn = $this->getConnection();

        // Load old row
        $this->CurrentFilter = $filter;
        $sql = $this->getCurrentSql();
        $rsold = $conn->fetchAssociative($sql);
        if (!$rsold) {
            $this->setFailureMessage($Language->phrase("NoRecord")); // Set no record message
            return false; // Update Failed
        } else {
            // Load old values
            $this->loadDbValues($rsold);
        }

        // Get new row
        $rsnew = $this->getEditRow($rsold);

        // Update current values
        $this->setCurrentValues($rsnew);

        // Begin transaction
        if ($this->getCurrentDetailTable() != "" && $this->UseTransaction) {
            $conn->beginTransaction();
        }

        // Call Row Updating event
        $updateRow = $this->rowUpdating($rsold, $rsnew);
        if ($updateRow) {
            if (count($rsnew) > 0) {
                $this->CurrentFilter = $filter; // Set up current filter
                $editRow = $this->update($rsnew, "", $rsold);
                if (!$editRow && !EmptyValue($this->DbErrorMessage)) { // Show database error
                    $this->setFailureMessage($this->DbErrorMessage);
                }
            } else {
                $editRow = true; // No field to update
            }
            if ($editRow) {
            }

            // Update detail records
            $detailTblVar = explode(",", $this->getCurrentDetailTable());
            $detailPage = Container("ContratoPagosGrid");
            if (in_array("Contrato_Pagos", $detailTblVar) && $detailPage->DetailEdit && $editRow) {
                $Security->loadCurrentUserLevel($this->ProjectID . "Contrato_Pagos"); // Load user level of detail table
                $editRow = $detailPage->gridUpdate();
                $Security->loadCurrentUserLevel($this->ProjectID . $this->TableName); // Restore user level of master table
            }

            // Commit/Rollback transaction
            if ($this->getCurrentDetailTable() != "") {
                if ($editRow) {
                    if ($this->UseTransaction) { // Commit transaction
                        if ($conn->isTransactionActive()) {
                            $conn->commit();
                        }
                    }
                } else {
                    if ($this->UseTransaction) { // Rollback transaction
                        if ($conn->isTransactionActive()) {
                            $conn->rollback();
                        }
                    }
                }
            }
        } else {
            if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                // Use the message, do nothing
            } elseif ($this->CancelMessage != "") {
                $this->setFailureMessage($this->CancelMessage);
                $this->CancelMessage = "";
            } else {
                $this->setFailureMessage($Language->phrase("UpdateCancelled"));
            }
            $editRow = false;
        }

        // Call Row_Updated event
        if ($editRow) {
            $this->rowUpdated($rsold, $rsnew);
        }

        // Write JSON response
        if (IsJsonResponse() && $editRow) {
            $row = $this->getRecordsFromRecordset([$rsnew], true);
            $table = $this->TableVar;
            WriteJson(["success" => true, "action" => Config("API_EDIT_ACTION"), $table => $row]);
        }
        return $editRow;
    }

    /**
     * Get edit row
     *
     * @return array
     */
    protected function getEditRow($rsold)
    {
        global $Security;
        $rsnew = [];

        // Cliente
        $this->Cliente->setDbValueDef($rsnew, $this->Cliente->CurrentValue, $this->Cliente->ReadOnly);

        // Fecha
        $this->Fecha->setDbValueDef($rsnew, UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern()), $this->Fecha->ReadOnly);

        // Plan_Pago
        $this->Plan_Pago->setDbValueDef($rsnew, $this->Plan_Pago->CurrentValue, $this->Plan_Pago->ReadOnly);

        // Dias_Pagados
        $this->Dias_Pagados->setDbValueDef($rsnew, $this->Dias_Pagados->CurrentValue, $this->Dias_Pagados->ReadOnly);

        // Activo
        $tmpBool = $this->Activo->CurrentValue;
        if ($tmpBool != "1" && $tmpBool != "0") {
            $tmpBool = !empty($tmpBool) ? "1" : "0";
        }
        $this->Activo->setDbValueDef($rsnew, $tmpBool, $this->Activo->ReadOnly);
        return $rsnew;
    }

    /**
     * Restore edit form from row
     * @param array $row Row
     */
    protected function restoreEditFormFromRow($row)
    {
        if (isset($row['Cliente'])) { // Cliente
            $this->Cliente->CurrentValue = $row['Cliente'];
        }
        if (isset($row['Fecha'])) { // Fecha
            $this->Fecha->CurrentValue = $row['Fecha'];
        }
        if (isset($row['Plan_Pago'])) { // Plan_Pago
            $this->Plan_Pago->CurrentValue = $row['Plan_Pago'];
        }
        if (isset($row['Dias_Pagados'])) { // Dias_Pagados
            $this->Dias_Pagados->CurrentValue = $row['Dias_Pagados'];
        }
        if (isset($row['Activo'])) { // Activo
            $this->Activo->CurrentValue = $row['Activo'];
        }
    }

    // Set up detail parms based on QueryString
    protected function setupDetailParms()
    {
        // Get the keys for master table
        $detailTblVar = Get(Config("TABLE_SHOW_DETAIL"));
        if ($detailTblVar !== null) {
            $this->setCurrentDetailTable($detailTblVar);
        } else {
            $detailTblVar = $this->getCurrentDetailTable();
        }
        if ($detailTblVar != "") {
            $detailTblVar = explode(",", $detailTblVar);
            if (in_array("Contrato_Pagos", $detailTblVar)) {
                $detailPageObj = Container("ContratoPagosGrid");
                if ($detailPageObj->DetailEdit) {
                    $detailPageObj->EventCancelled = $this->EventCancelled;
                    $detailPageObj->CurrentMode = "edit";
                    $detailPageObj->CurrentAction = "gridedit";

                    // Save current master table to detail table
                    $detailPageObj->setCurrentMasterTable($this->TableVar);
                    $detailPageObj->setStartRecordNumber(1);
                    $detailPageObj->Contrato->IsDetailKey = true;
                    $detailPageObj->Contrato->CurrentValue = $this->Contrato->CurrentValue;
                    $detailPageObj->Contrato->setSessionValue($detailPageObj->Contrato->CurrentValue);
                }
            }
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ContratoClienteList"), "", $this->TableVar, true);
        $pageId = "edit";
        $Breadcrumb->add("edit", $pageId, $url);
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

    // Set up starting record parameters
    public function setupStartRecord()
    {
        if ($this->DisplayRecords == 0) {
            return;
        }
        $pageNo = Get(Config("TABLE_PAGE_NUMBER"));
        $startRec = Get(Config("TABLE_START_REC"));
        $infiniteScroll = false;
        $recordNo = $pageNo ?? $startRec; // Record number = page number or start record
        if ($recordNo !== null && is_numeric($recordNo)) {
            $this->StartRecord = $recordNo;
        } else {
            $this->StartRecord = $this->getStartRecordNumber();
        }

        // Check if correct start record counter
        if (!is_numeric($this->StartRecord) || intval($this->StartRecord) <= 0) { // Avoid invalid start record counter
            $this->StartRecord = 1; // Reset start record counter
        } elseif ($this->StartRecord > $this->TotalRecords) { // Avoid starting record > total records
            $this->StartRecord = (int)(($this->TotalRecords - 1) / $this->DisplayRecords) * $this->DisplayRecords + 1; // Point to last page first record
        } elseif (($this->StartRecord - 1) % $this->DisplayRecords != 0) {
            $this->StartRecord = (int)(($this->StartRecord - 1) / $this->DisplayRecords) * $this->DisplayRecords + 1; // Point to page boundary
        }
        if (!$infiniteScroll) {
            $this->setStartRecordNumber($this->StartRecord);
        }
    }

    // Get page count
    public function pageCount() {
        return ceil($this->TotalRecords / $this->DisplayRecords);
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
        if(intval($this->Activo->CurrentValue) == 0 or intval($this->Pagado->CurrentValue) == 1)
            $url = "ContratoClienteList";
        else {
            $sql = "SELECT * FROM Registro_Diario WHERE Contrato = " . $this->Contrato->CurrentValue . " AND Anulado = 0;";
            if($row = ExecuteRow($sql)) {
                $url = "ContratoClienteList";
            }
        }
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
