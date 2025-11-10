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
class AbonosEdit extends Abonos
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "AbonosEdit";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "AbonosEdit";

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
        $this->Id->setVisibility();
        $this->Cliente->setVisibility();
        $this->Fecha->setVisibility();
        $this->Metodo_Pago->setVisibility();
        $this->Referencia->setVisibility();
        $this->Reverso->setVisibility();
        $this->Monto_Moneda->setVisibility();
        $this->Moneda->setVisibility();
        $this->Tasa_Moneda->setVisibility();
        $this->Monto_bs->setVisibility();
        $this->Tasa_usd->setVisibility();
        $this->Monto_usd->setVisibility();
        $this->Saldo->setVisibility();
        $this->Nota->Visible = false;
        $this->_Username->Visible = false;
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Abonos';
        $this->TableName = 'Abonos';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-edit-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Abonos)
        if (!isset($GLOBALS["Abonos"]) || $GLOBALS["Abonos"]::class == PROJECT_NAMESPACE . "Abonos") {
            $GLOBALS["Abonos"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Abonos');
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
                        $result["view"] = SameString($pageName, "AbonosView"); // If View page, no primary button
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
        $this->setupLookupOptions($this->Metodo_Pago);
        $this->setupLookupOptions($this->Reverso);
        $this->setupLookupOptions($this->Moneda);
        $this->setupLookupOptions($this->_Username);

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
            if (($keyValue = Get("Id") ?? Key(0) ?? Route(2)) !== null) {
                $this->Id->setQueryStringValue($keyValue);
                $this->Id->setOldValue($this->Id->QueryStringValue);
            } elseif (Post("Id") !== null) {
                $this->Id->setFormValue(Post("Id"));
                $this->Id->setOldValue($this->Id->FormValue);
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
                if (($keyValue = Get("Id") ?? Route("Id")) !== null) {
                    $this->Id->setQueryStringValue($keyValue);
                    $loadByQuery = true;
                } else {
                    $this->Id->CurrentValue = null;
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
                        $this->terminate("AbonosList"); // No matching record, return to list
                        return;
                    }
                break;
            case "update": // Update
                $returnUrl = $this->getReturnUrl();
                if (GetPageName($returnUrl) == "AbonosList") {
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
                        if (GetPageName($returnUrl) != "AbonosList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "AbonosList"; // Return list page content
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

        // Check field name 'Id' first before field var 'x_Id'
        $val = $CurrentForm->hasValue("Id") ? $CurrentForm->getValue("Id") : $CurrentForm->getValue("x_Id");
        if (!$this->Id->IsDetailKey) {
            $this->Id->setFormValue($val);
        }

        // Check field name 'Cliente' first before field var 'x_Cliente'
        $val = $CurrentForm->hasValue("Cliente") ? $CurrentForm->getValue("Cliente") : $CurrentForm->getValue("x_Cliente");
        if (!$this->Cliente->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Cliente->Visible = false; // Disable update for API request
            } else {
                $this->Cliente->setFormValue($val);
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

        // Check field name 'Metodo_Pago' first before field var 'x_Metodo_Pago'
        $val = $CurrentForm->hasValue("Metodo_Pago") ? $CurrentForm->getValue("Metodo_Pago") : $CurrentForm->getValue("x_Metodo_Pago");
        if (!$this->Metodo_Pago->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Metodo_Pago->Visible = false; // Disable update for API request
            } else {
                $this->Metodo_Pago->setFormValue($val);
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

        // Check field name 'Reverso' first before field var 'x_Reverso'
        $val = $CurrentForm->hasValue("Reverso") ? $CurrentForm->getValue("Reverso") : $CurrentForm->getValue("x_Reverso");
        if (!$this->Reverso->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Reverso->Visible = false; // Disable update for API request
            } else {
                $this->Reverso->setFormValue($val);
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

        // Check field name 'Monto_bs' first before field var 'x_Monto_bs'
        $val = $CurrentForm->hasValue("Monto_bs") ? $CurrentForm->getValue("Monto_bs") : $CurrentForm->getValue("x_Monto_bs");
        if (!$this->Monto_bs->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto_bs->Visible = false; // Disable update for API request
            } else {
                $this->Monto_bs->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Tasa_usd' first before field var 'x_Tasa_usd'
        $val = $CurrentForm->hasValue("Tasa_usd") ? $CurrentForm->getValue("Tasa_usd") : $CurrentForm->getValue("x_Tasa_usd");
        if (!$this->Tasa_usd->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tasa_usd->Visible = false; // Disable update for API request
            } else {
                $this->Tasa_usd->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Monto_usd' first before field var 'x_Monto_usd'
        $val = $CurrentForm->hasValue("Monto_usd") ? $CurrentForm->getValue("Monto_usd") : $CurrentForm->getValue("x_Monto_usd");
        if (!$this->Monto_usd->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto_usd->Visible = false; // Disable update for API request
            } else {
                $this->Monto_usd->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Saldo' first before field var 'x_Saldo'
        $val = $CurrentForm->hasValue("Saldo") ? $CurrentForm->getValue("Saldo") : $CurrentForm->getValue("x_Saldo");
        if (!$this->Saldo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Saldo->Visible = false; // Disable update for API request
            } else {
                $this->Saldo->setFormValue($val, true, $validate);
            }
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Id->CurrentValue = $this->Id->FormValue;
        $this->Cliente->CurrentValue = $this->Cliente->FormValue;
        $this->Fecha->CurrentValue = $this->Fecha->FormValue;
        $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Metodo_Pago->CurrentValue = $this->Metodo_Pago->FormValue;
        $this->Referencia->CurrentValue = $this->Referencia->FormValue;
        $this->Reverso->CurrentValue = $this->Reverso->FormValue;
        $this->Monto_Moneda->CurrentValue = $this->Monto_Moneda->FormValue;
        $this->Moneda->CurrentValue = $this->Moneda->FormValue;
        $this->Tasa_Moneda->CurrentValue = $this->Tasa_Moneda->FormValue;
        $this->Monto_bs->CurrentValue = $this->Monto_bs->FormValue;
        $this->Tasa_usd->CurrentValue = $this->Tasa_usd->FormValue;
        $this->Monto_usd->CurrentValue = $this->Monto_usd->FormValue;
        $this->Saldo->CurrentValue = $this->Saldo->FormValue;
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

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Id'] = $this->Id->DefaultValue;
        $row['Cliente'] = $this->Cliente->DefaultValue;
        $row['Fecha'] = $this->Fecha->DefaultValue;
        $row['Metodo_Pago'] = $this->Metodo_Pago->DefaultValue;
        $row['Referencia'] = $this->Referencia->DefaultValue;
        $row['Reverso'] = $this->Reverso->DefaultValue;
        $row['Monto_Moneda'] = $this->Monto_Moneda->DefaultValue;
        $row['Moneda'] = $this->Moneda->DefaultValue;
        $row['Tasa_Moneda'] = $this->Tasa_Moneda->DefaultValue;
        $row['Monto_bs'] = $this->Monto_bs->DefaultValue;
        $row['Tasa_usd'] = $this->Tasa_usd->DefaultValue;
        $row['Monto_usd'] = $this->Monto_usd->DefaultValue;
        $row['Saldo'] = $this->Saldo->DefaultValue;
        $row['Nota'] = $this->Nota->DefaultValue;
        $row['Username'] = $this->_Username->DefaultValue;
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

        // Cliente
        $this->Cliente->RowCssClass = "row";

        // Fecha
        $this->Fecha->RowCssClass = "row";

        // Metodo_Pago
        $this->Metodo_Pago->RowCssClass = "row";

        // Referencia
        $this->Referencia->RowCssClass = "row";

        // Reverso
        $this->Reverso->RowCssClass = "row";

        // Monto_Moneda
        $this->Monto_Moneda->RowCssClass = "row";

        // Moneda
        $this->Moneda->RowCssClass = "row";

        // Tasa_Moneda
        $this->Tasa_Moneda->RowCssClass = "row";

        // Monto_bs
        $this->Monto_bs->RowCssClass = "row";

        // Tasa_usd
        $this->Tasa_usd->RowCssClass = "row";

        // Monto_usd
        $this->Monto_usd->RowCssClass = "row";

        // Saldo
        $this->Saldo->RowCssClass = "row";

        // Nota
        $this->Nota->RowCssClass = "row";

        // Username
        $this->_Username->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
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

            // Cliente
            $this->Cliente->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Metodo_Pago
            $this->Metodo_Pago->HrefValue = "";

            // Referencia
            $this->Referencia->HrefValue = "";

            // Reverso
            $this->Reverso->HrefValue = "";

            // Monto_Moneda
            $this->Monto_Moneda->HrefValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";

            // Tasa_Moneda
            $this->Tasa_Moneda->HrefValue = "";

            // Monto_bs
            $this->Monto_bs->HrefValue = "";

            // Tasa_usd
            $this->Tasa_usd->HrefValue = "";

            // Monto_usd
            $this->Monto_usd->HrefValue = "";

            // Saldo
            $this->Saldo->HrefValue = "";
        } elseif ($this->RowType == RowType::EDIT) {
            // Id
            $this->Id->setupEditAttributes();
            $this->Id->EditValue = $this->Id->CurrentValue;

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

            // Metodo_Pago
            $this->Metodo_Pago->setupEditAttributes();
            $curVal = trim(strval($this->Metodo_Pago->CurrentValue));
            if ($curVal != "") {
                $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->lookupCacheOption($curVal);
            } else {
                $this->Metodo_Pago->ViewValue = $this->Metodo_Pago->Lookup !== null && is_array($this->Metodo_Pago->lookupOptions()) && count($this->Metodo_Pago->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Metodo_Pago->ViewValue !== null) { // Load from cache
                $this->Metodo_Pago->EditValue = array_values($this->Metodo_Pago->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Metodo_Pago->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $this->Metodo_Pago->CurrentValue, $this->Metodo_Pago->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                }
                $lookupFilter = $this->Metodo_Pago->getSelectFilter($this); // PHP
                $sqlWrk = $this->Metodo_Pago->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->Metodo_Pago->EditValue = $arwrk;
            }
            $this->Metodo_Pago->PlaceHolder = RemoveHtml($this->Metodo_Pago->caption());

            // Referencia
            $this->Referencia->setupEditAttributes();
            if (!$this->Referencia->Raw) {
                $this->Referencia->CurrentValue = HtmlDecode($this->Referencia->CurrentValue);
            }
            $this->Referencia->EditValue = HtmlEncode($this->Referencia->CurrentValue);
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
            $curVal = trim(strval($this->Moneda->CurrentValue));
            if ($curVal != "") {
                $this->Moneda->ViewValue = $this->Moneda->lookupCacheOption($curVal);
            } else {
                $this->Moneda->ViewValue = $this->Moneda->Lookup !== null && is_array($this->Moneda->lookupOptions()) && count($this->Moneda->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Moneda->ViewValue !== null) { // Load from cache
                $this->Moneda->EditValue = array_values($this->Moneda->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Moneda->Lookup->getTable()->Fields["Abrevia"]->searchExpression(), "=", $this->Moneda->CurrentValue, $this->Moneda->Lookup->getTable()->Fields["Abrevia"]->searchDataType(), "");
                }
                $sqlWrk = $this->Moneda->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->Moneda->EditValue = $arwrk;
            }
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

            // Edit refer script

            // Id
            $this->Id->HrefValue = "";

            // Cliente
            $this->Cliente->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Metodo_Pago
            $this->Metodo_Pago->HrefValue = "";

            // Referencia
            $this->Referencia->HrefValue = "";

            // Reverso
            $this->Reverso->HrefValue = "";

            // Monto_Moneda
            $this->Monto_Moneda->HrefValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";

            // Tasa_Moneda
            $this->Tasa_Moneda->HrefValue = "";

            // Monto_bs
            $this->Monto_bs->HrefValue = "";

            // Tasa_usd
            $this->Tasa_usd->HrefValue = "";

            // Monto_usd
            $this->Monto_usd->HrefValue = "";

            // Saldo
            $this->Saldo->HrefValue = "";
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
            if ($this->Id->Visible && $this->Id->Required) {
                if (!$this->Id->IsDetailKey && EmptyValue($this->Id->FormValue)) {
                    $this->Id->addErrorMessage(str_replace("%s", $this->Id->caption(), $this->Id->RequiredErrorMessage));
                }
            }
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
            if ($this->Metodo_Pago->Visible && $this->Metodo_Pago->Required) {
                if (!$this->Metodo_Pago->IsDetailKey && EmptyValue($this->Metodo_Pago->FormValue)) {
                    $this->Metodo_Pago->addErrorMessage(str_replace("%s", $this->Metodo_Pago->caption(), $this->Metodo_Pago->RequiredErrorMessage));
                }
            }
            if ($this->Referencia->Visible && $this->Referencia->Required) {
                if (!$this->Referencia->IsDetailKey && EmptyValue($this->Referencia->FormValue)) {
                    $this->Referencia->addErrorMessage(str_replace("%s", $this->Referencia->caption(), $this->Referencia->RequiredErrorMessage));
                }
            }
            if ($this->Reverso->Visible && $this->Reverso->Required) {
                if (!$this->Reverso->IsDetailKey && EmptyValue($this->Reverso->FormValue)) {
                    $this->Reverso->addErrorMessage(str_replace("%s", $this->Reverso->caption(), $this->Reverso->RequiredErrorMessage));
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
            if ($this->Monto_bs->Visible && $this->Monto_bs->Required) {
                if (!$this->Monto_bs->IsDetailKey && EmptyValue($this->Monto_bs->FormValue)) {
                    $this->Monto_bs->addErrorMessage(str_replace("%s", $this->Monto_bs->caption(), $this->Monto_bs->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_bs->FormValue)) {
                $this->Monto_bs->addErrorMessage($this->Monto_bs->getErrorMessage(false));
            }
            if ($this->Tasa_usd->Visible && $this->Tasa_usd->Required) {
                if (!$this->Tasa_usd->IsDetailKey && EmptyValue($this->Tasa_usd->FormValue)) {
                    $this->Tasa_usd->addErrorMessage(str_replace("%s", $this->Tasa_usd->caption(), $this->Tasa_usd->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Tasa_usd->FormValue)) {
                $this->Tasa_usd->addErrorMessage($this->Tasa_usd->getErrorMessage(false));
            }
            if ($this->Monto_usd->Visible && $this->Monto_usd->Required) {
                if (!$this->Monto_usd->IsDetailKey && EmptyValue($this->Monto_usd->FormValue)) {
                    $this->Monto_usd->addErrorMessage(str_replace("%s", $this->Monto_usd->caption(), $this->Monto_usd->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_usd->FormValue)) {
                $this->Monto_usd->addErrorMessage($this->Monto_usd->getErrorMessage(false));
            }
            if ($this->Saldo->Visible && $this->Saldo->Required) {
                if (!$this->Saldo->IsDetailKey && EmptyValue($this->Saldo->FormValue)) {
                    $this->Saldo->addErrorMessage(str_replace("%s", $this->Saldo->caption(), $this->Saldo->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Saldo->FormValue)) {
                $this->Saldo->addErrorMessage($this->Saldo->getErrorMessage(false));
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

        // Metodo_Pago
        $this->Metodo_Pago->setDbValueDef($rsnew, $this->Metodo_Pago->CurrentValue, $this->Metodo_Pago->ReadOnly);

        // Referencia
        $this->Referencia->setDbValueDef($rsnew, $this->Referencia->CurrentValue, $this->Referencia->ReadOnly);

        // Reverso
        $this->Reverso->setDbValueDef($rsnew, $this->Reverso->CurrentValue, $this->Reverso->ReadOnly);

        // Monto_Moneda
        $this->Monto_Moneda->setDbValueDef($rsnew, $this->Monto_Moneda->CurrentValue, $this->Monto_Moneda->ReadOnly);

        // Moneda
        $this->Moneda->setDbValueDef($rsnew, $this->Moneda->CurrentValue, $this->Moneda->ReadOnly);

        // Tasa_Moneda
        $this->Tasa_Moneda->setDbValueDef($rsnew, $this->Tasa_Moneda->CurrentValue, $this->Tasa_Moneda->ReadOnly);

        // Monto_bs
        $this->Monto_bs->setDbValueDef($rsnew, $this->Monto_bs->CurrentValue, $this->Monto_bs->ReadOnly);

        // Tasa_usd
        $this->Tasa_usd->setDbValueDef($rsnew, $this->Tasa_usd->CurrentValue, $this->Tasa_usd->ReadOnly);

        // Monto_usd
        $this->Monto_usd->setDbValueDef($rsnew, $this->Monto_usd->CurrentValue, $this->Monto_usd->ReadOnly);

        // Saldo
        $this->Saldo->setDbValueDef($rsnew, $this->Saldo->CurrentValue, $this->Saldo->ReadOnly);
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
        if (isset($row['Metodo_Pago'])) { // Metodo_Pago
            $this->Metodo_Pago->CurrentValue = $row['Metodo_Pago'];
        }
        if (isset($row['Referencia'])) { // Referencia
            $this->Referencia->CurrentValue = $row['Referencia'];
        }
        if (isset($row['Reverso'])) { // Reverso
            $this->Reverso->CurrentValue = $row['Reverso'];
        }
        if (isset($row['Monto_Moneda'])) { // Monto_Moneda
            $this->Monto_Moneda->CurrentValue = $row['Monto_Moneda'];
        }
        if (isset($row['Moneda'])) { // Moneda
            $this->Moneda->CurrentValue = $row['Moneda'];
        }
        if (isset($row['Tasa_Moneda'])) { // Tasa_Moneda
            $this->Tasa_Moneda->CurrentValue = $row['Tasa_Moneda'];
        }
        if (isset($row['Monto_bs'])) { // Monto_bs
            $this->Monto_bs->CurrentValue = $row['Monto_bs'];
        }
        if (isset($row['Tasa_usd'])) { // Tasa_usd
            $this->Tasa_usd->CurrentValue = $row['Tasa_usd'];
        }
        if (isset($row['Monto_usd'])) { // Monto_usd
            $this->Monto_usd->CurrentValue = $row['Monto_usd'];
        }
        if (isset($row['Saldo'])) { // Saldo
            $this->Saldo->CurrentValue = $row['Saldo'];
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("AbonosList"), "", $this->TableVar, true);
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
                case "x_Metodo_Pago":
                    $lookupFilter = $fld->getSelectFilter(); // PHP
                    break;
                case "x_Reverso":
                    break;
                case "x_Moneda":
                    break;
                case "x__Username":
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
