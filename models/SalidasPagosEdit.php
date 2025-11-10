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
class SalidasPagosEdit extends SalidasPagos
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "SalidasPagosEdit";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "SalidasPagosEdit";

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
        $this->Salida->setVisibility();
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
        $this->TableVar = 'Salidas_Pagos';
        $this->TableName = 'Salidas_Pagos';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-edit-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Salidas_Pagos)
        if (!isset($GLOBALS["Salidas_Pagos"]) || $GLOBALS["Salidas_Pagos"]::class == PROJECT_NAMESPACE . "Salidas_Pagos") {
            $GLOBALS["Salidas_Pagos"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Salidas_Pagos');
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
                        $result["view"] = SameString($pageName, "SalidasPagosView"); // If View page, no primary button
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
        $this->setupLookupOptions($this->Metodo_Pago);
        $this->setupLookupOptions($this->Banco);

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

            // Set up master detail parameters
            $this->setupMasterParms();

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
                        $this->terminate("SalidasPagosList"); // No matching record, return to list
                        return;
                    }
                break;
            case "update": // Update
                $returnUrl = $this->getReturnUrl();
                if (GetPageName($returnUrl) == "SalidasPagosList") {
                    $returnUrl = $this->addMasterUrl($returnUrl); // List page, return to List page with correct master key if necessary
                }
                $this->SendEmail = true; // Send email on update success
                if ($this->editRow()) { // Update record based on key
                    if ($this->getSuccessMessage() == "") {
                        $this->setSuccessMessage($Language->phrase("UpdateSuccess")); // Update success
                    }

                    // Handle UseAjaxActions with return page
                    if ($this->IsModal && $this->UseAjaxActions && !$this->getCurrentMasterTable()) {
                        $this->IsModal = false;
                        if (GetPageName($returnUrl) != "SalidasPagosList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "SalidasPagosList"; // Return list page content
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

        // Check field name 'Salida' first before field var 'x_Salida'
        $val = $CurrentForm->hasValue("Salida") ? $CurrentForm->getValue("Salida") : $CurrentForm->getValue("x_Salida");
        if (!$this->Salida->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Salida->Visible = false; // Disable update for API request
            } else {
                $this->Salida->setFormValue($val, true, $validate);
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
                $this->Banco->setFormValue($val);
            }
        }

        // Check field name 'Id' first before field var 'x_Id'
        $val = $CurrentForm->hasValue("Id") ? $CurrentForm->getValue("Id") : $CurrentForm->getValue("x_Id");
        if (!$this->Id->IsDetailKey) {
            $this->Id->setFormValue($val);
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Id->CurrentValue = $this->Id->FormValue;
        $this->Salida->CurrentValue = $this->Salida->FormValue;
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
        $this->Salida->setDbValue($row['Salida']);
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
        $row['Salida'] = $this->Salida->DefaultValue;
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

        // Salida
        $this->Salida->RowCssClass = "row";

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

            // Salida
            $this->Salida->ViewValue = $this->Salida->CurrentValue;
            $this->Salida->ViewValue = FormatNumber($this->Salida->ViewValue, $this->Salida->formatPattern());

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

            // Salida
            $this->Salida->HrefValue = "";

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
        } elseif ($this->RowType == RowType::EDIT) {
            // Salida
            $this->Salida->setupEditAttributes();
            if ($this->Salida->getSessionValue() != "") {
                $this->Salida->CurrentValue = GetForeignKeyValue($this->Salida->getSessionValue());
                $this->Salida->ViewValue = $this->Salida->CurrentValue;
                $this->Salida->ViewValue = FormatNumber($this->Salida->ViewValue, $this->Salida->formatPattern());
            } else {
                $this->Salida->EditValue = $this->Salida->CurrentValue;
                $this->Salida->PlaceHolder = RemoveHtml($this->Salida->caption());
                if (strval($this->Salida->EditValue) != "" && is_numeric($this->Salida->EditValue)) {
                    $this->Salida->EditValue = FormatNumber($this->Salida->EditValue, null);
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

            // Edit refer script

            // Salida
            $this->Salida->HrefValue = "";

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
            if ($this->Salida->Visible && $this->Salida->Required) {
                if (!$this->Salida->IsDetailKey && EmptyValue($this->Salida->FormValue)) {
                    $this->Salida->addErrorMessage(str_replace("%s", $this->Salida->caption(), $this->Salida->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Salida->FormValue)) {
                $this->Salida->addErrorMessage($this->Salida->getErrorMessage(false));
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

        // Salida
        if ($this->Salida->getSessionValue() != "") {
            $this->Salida->ReadOnly = true;
        }
        $this->Salida->setDbValueDef($rsnew, $this->Salida->CurrentValue, $this->Salida->ReadOnly);

        // Metodo_Pago
        $this->Metodo_Pago->setDbValueDef($rsnew, $this->Metodo_Pago->CurrentValue, $this->Metodo_Pago->ReadOnly);

        // Referencia
        $this->Referencia->setDbValueDef($rsnew, $this->Referencia->CurrentValue, $this->Referencia->ReadOnly);

        // Monto_Moneda
        $this->Monto_Moneda->setDbValueDef($rsnew, $this->Monto_Moneda->CurrentValue, $this->Monto_Moneda->ReadOnly);

        // Moneda
        $this->Moneda->setDbValueDef($rsnew, $this->Moneda->CurrentValue, $this->Moneda->ReadOnly);

        // Tasa_Moneda
        $this->Tasa_Moneda->setDbValueDef($rsnew, $this->Tasa_Moneda->CurrentValue, $this->Tasa_Moneda->ReadOnly);

        // Monto_Bs
        $this->Monto_Bs->setDbValueDef($rsnew, $this->Monto_Bs->CurrentValue, $this->Monto_Bs->ReadOnly);

        // Tasa_USD
        $this->Tasa_USD->setDbValueDef($rsnew, $this->Tasa_USD->CurrentValue, $this->Tasa_USD->ReadOnly);

        // Monto_USD
        $this->Monto_USD->setDbValueDef($rsnew, $this->Monto_USD->CurrentValue, $this->Monto_USD->ReadOnly);

        // Banco
        $this->Banco->setDbValueDef($rsnew, $this->Banco->CurrentValue, $this->Banco->ReadOnly);
        return $rsnew;
    }

    /**
     * Restore edit form from row
     * @param array $row Row
     */
    protected function restoreEditFormFromRow($row)
    {
        if (isset($row['Salida'])) { // Salida
            $this->Salida->CurrentValue = $row['Salida'];
        }
        if (isset($row['Metodo_Pago'])) { // Metodo_Pago
            $this->Metodo_Pago->CurrentValue = $row['Metodo_Pago'];
        }
        if (isset($row['Referencia'])) { // Referencia
            $this->Referencia->CurrentValue = $row['Referencia'];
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
        if (isset($row['Monto_Bs'])) { // Monto_Bs
            $this->Monto_Bs->CurrentValue = $row['Monto_Bs'];
        }
        if (isset($row['Tasa_USD'])) { // Tasa_USD
            $this->Tasa_USD->CurrentValue = $row['Tasa_USD'];
        }
        if (isset($row['Monto_USD'])) { // Monto_USD
            $this->Monto_USD->CurrentValue = $row['Monto_USD'];
        }
        if (isset($row['Banco'])) { // Banco
            $this->Banco->CurrentValue = $row['Banco'];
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
            if ($masterTblVar == "Salidas") {
                $validMaster = true;
                $masterTbl = Container("Salidas");
                if (($parm = Get("fk_Id", Get("Salida"))) !== null) {
                    $masterTbl->Id->setQueryStringValue($parm);
                    $this->Salida->QueryStringValue = $masterTbl->Id->QueryStringValue; // DO NOT change, master/detail key data type can be different
                    $this->Salida->setSessionValue($this->Salida->QueryStringValue);
                    $foreignKeys["Salida"] = $this->Salida->QueryStringValue;
                    if (!is_numeric($masterTbl->Id->QueryStringValue)) {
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
            if ($masterTblVar == "Salidas") {
                $validMaster = true;
                $masterTbl = Container("Salidas");
                if (($parm = Post("fk_Id", Post("Salida"))) !== null) {
                    $masterTbl->Id->setFormValue($parm);
                    $this->Salida->FormValue = $masterTbl->Id->FormValue;
                    $this->Salida->setSessionValue($this->Salida->FormValue);
                    $foreignKeys["Salida"] = $this->Salida->FormValue;
                    if (!is_numeric($masterTbl->Id->FormValue)) {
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
            $this->setSessionWhere($this->getDetailFilterFromSession());

            // Reset start record counter (new master key)
            if (!$this->isAddOrEdit() && !$this->isGridUpdate()) {
                $this->StartRecord = 1;
                $this->setStartRecordNumber($this->StartRecord);
            }

            // Clear previous master key from Session
            if ($masterTblVar != "Salidas") {
                if (!array_key_exists("Salida", $foreignKeys)) { // Not current foreign key
                    $this->Salida->setSessionValue("");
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
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("SalidasPagosList"), "", $this->TableVar, true);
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
                case "x_Metodo_Pago":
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
