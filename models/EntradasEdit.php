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
class EntradasEdit extends Entradas
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "EntradasEdit";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "EntradasEdit";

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
        $this->Tipo_Documento->setVisibility();
        $this->_Username->Visible = false;
        $this->Fecha->Visible = false;
        $this->Proveedor->setVisibility();
        $this->Nro_Documento->setVisibility();
        $this->Monto_Total->Visible = false;
        $this->Alicuota_IVA->Visible = false;
        $this->IVA->Visible = false;
        $this->Total->Visible = false;
        $this->Moneda->setVisibility();
        $this->Tasa_Divisa->setVisibility();
        $this->Tasa_USD->setVisibility();
        $this->Nota->setVisibility();
        $this->Estatus->Visible = false;
        $this->Pagado->Visible = false;
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Entradas';
        $this->TableName = 'Entradas';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-edit-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Entradas)
        if (!isset($GLOBALS["Entradas"]) || $GLOBALS["Entradas"]::class == PROJECT_NAMESPACE . "Entradas") {
            $GLOBALS["Entradas"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Entradas');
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
                        $result["view"] = SameString($pageName, "EntradasView"); // If View page, no primary button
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
        $this->Tipo_Documento->Required = false;
        $this->Nro_Documento->Required = false;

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
        $this->setupLookupOptions($this->Tipo_Documento);
        $this->setupLookupOptions($this->_Username);
        $this->setupLookupOptions($this->Proveedor);
        $this->setupLookupOptions($this->Moneda);
        $this->setupLookupOptions($this->Tasa_Divisa);
        $this->setupLookupOptions($this->Tasa_USD);
        $this->setupLookupOptions($this->Estatus);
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
                        $this->terminate("EntradasList"); // No matching record, return to list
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
                if (GetPageName($returnUrl) == "EntradasList") {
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
                        if (GetPageName($returnUrl) != "EntradasList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "EntradasList"; // Return list page content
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

        // Check field name 'Id' first before field var 'x_Id'
        $val = $CurrentForm->hasValue("Id") ? $CurrentForm->getValue("Id") : $CurrentForm->getValue("x_Id");
        if (!$this->Id->IsDetailKey) {
            $this->Id->setFormValue($val);
        }

        // Check field name 'Tipo_Documento' first before field var 'x_Tipo_Documento'
        $val = $CurrentForm->hasValue("Tipo_Documento") ? $CurrentForm->getValue("Tipo_Documento") : $CurrentForm->getValue("x_Tipo_Documento");
        if (!$this->Tipo_Documento->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tipo_Documento->Visible = false; // Disable update for API request
            } else {
                $this->Tipo_Documento->setFormValue($val);
            }
        }

        // Check field name 'Proveedor' first before field var 'x_Proveedor'
        $val = $CurrentForm->hasValue("Proveedor") ? $CurrentForm->getValue("Proveedor") : $CurrentForm->getValue("x_Proveedor");
        if (!$this->Proveedor->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Proveedor->Visible = false; // Disable update for API request
            } else {
                $this->Proveedor->setFormValue($val);
            }
        }

        // Check field name 'Nro_Documento' first before field var 'x_Nro_Documento'
        $val = $CurrentForm->hasValue("Nro_Documento") ? $CurrentForm->getValue("Nro_Documento") : $CurrentForm->getValue("x_Nro_Documento");
        if (!$this->Nro_Documento->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Nro_Documento->Visible = false; // Disable update for API request
            } else {
                $this->Nro_Documento->setFormValue($val);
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

        // Check field name 'Tasa_Divisa' first before field var 'x_Tasa_Divisa'
        $val = $CurrentForm->hasValue("Tasa_Divisa") ? $CurrentForm->getValue("Tasa_Divisa") : $CurrentForm->getValue("x_Tasa_Divisa");
        if (!$this->Tasa_Divisa->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tasa_Divisa->Visible = false; // Disable update for API request
            } else {
                $this->Tasa_Divisa->setFormValue($val);
            }
        }

        // Check field name 'Tasa_USD' first before field var 'x_Tasa_USD'
        $val = $CurrentForm->hasValue("Tasa_USD") ? $CurrentForm->getValue("Tasa_USD") : $CurrentForm->getValue("x_Tasa_USD");
        if (!$this->Tasa_USD->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tasa_USD->Visible = false; // Disable update for API request
            } else {
                $this->Tasa_USD->setFormValue($val);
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
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Id->CurrentValue = $this->Id->FormValue;
        $this->Tipo_Documento->CurrentValue = $this->Tipo_Documento->FormValue;
        $this->Proveedor->CurrentValue = $this->Proveedor->FormValue;
        $this->Nro_Documento->CurrentValue = $this->Nro_Documento->FormValue;
        $this->Moneda->CurrentValue = $this->Moneda->FormValue;
        $this->Tasa_Divisa->CurrentValue = $this->Tasa_Divisa->FormValue;
        $this->Tasa_USD->CurrentValue = $this->Tasa_USD->FormValue;
        $this->Nota->CurrentValue = $this->Nota->FormValue;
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
        $this->Tipo_Documento->setDbValue($row['Tipo_Documento']);
        $this->_Username->setDbValue($row['Username']);
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Proveedor->setDbValue($row['Proveedor']);
        $this->Nro_Documento->setDbValue($row['Nro_Documento']);
        $this->Monto_Total->setDbValue($row['Monto_Total']);
        $this->Alicuota_IVA->setDbValue($row['Alicuota_IVA']);
        $this->IVA->setDbValue($row['IVA']);
        $this->Total->setDbValue($row['Total']);
        $this->Moneda->setDbValue($row['Moneda']);
        $this->Tasa_Divisa->setDbValue($row['Tasa_Divisa']);
        $this->Tasa_USD->setDbValue($row['Tasa_USD']);
        $this->Nota->setDbValue($row['Nota']);
        $this->Estatus->setDbValue($row['Estatus']);
        $this->Pagado->setDbValue($row['Pagado']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Id'] = $this->Id->DefaultValue;
        $row['Tipo_Documento'] = $this->Tipo_Documento->DefaultValue;
        $row['Username'] = $this->_Username->DefaultValue;
        $row['Fecha'] = $this->Fecha->DefaultValue;
        $row['Proveedor'] = $this->Proveedor->DefaultValue;
        $row['Nro_Documento'] = $this->Nro_Documento->DefaultValue;
        $row['Monto_Total'] = $this->Monto_Total->DefaultValue;
        $row['Alicuota_IVA'] = $this->Alicuota_IVA->DefaultValue;
        $row['IVA'] = $this->IVA->DefaultValue;
        $row['Total'] = $this->Total->DefaultValue;
        $row['Moneda'] = $this->Moneda->DefaultValue;
        $row['Tasa_Divisa'] = $this->Tasa_Divisa->DefaultValue;
        $row['Tasa_USD'] = $this->Tasa_USD->DefaultValue;
        $row['Nota'] = $this->Nota->DefaultValue;
        $row['Estatus'] = $this->Estatus->DefaultValue;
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

        // Id
        $this->Id->RowCssClass = "row";

        // Tipo_Documento
        $this->Tipo_Documento->RowCssClass = "row";

        // Username
        $this->_Username->RowCssClass = "row";

        // Fecha
        $this->Fecha->RowCssClass = "row";

        // Proveedor
        $this->Proveedor->RowCssClass = "row";

        // Nro_Documento
        $this->Nro_Documento->RowCssClass = "row";

        // Monto_Total
        $this->Monto_Total->RowCssClass = "row";

        // Alicuota_IVA
        $this->Alicuota_IVA->RowCssClass = "row";

        // IVA
        $this->IVA->RowCssClass = "row";

        // Total
        $this->Total->RowCssClass = "row";

        // Moneda
        $this->Moneda->RowCssClass = "row";

        // Tasa_Divisa
        $this->Tasa_Divisa->RowCssClass = "row";

        // Tasa_USD
        $this->Tasa_USD->RowCssClass = "row";

        // Nota
        $this->Nota->RowCssClass = "row";

        // Estatus
        $this->Estatus->RowCssClass = "row";

        // Pagado
        $this->Pagado->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
            // Id
            $this->Id->ViewValue = $this->Id->CurrentValue;

            // Tipo_Documento
            if (strval($this->Tipo_Documento->CurrentValue) != "") {
                $this->Tipo_Documento->ViewValue = $this->Tipo_Documento->optionCaption($this->Tipo_Documento->CurrentValue);
            } else {
                $this->Tipo_Documento->ViewValue = null;
            }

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

            // Fecha
            $this->Fecha->ViewValue = $this->Fecha->CurrentValue;
            $this->Fecha->ViewValue = FormatDateTime($this->Fecha->ViewValue, $this->Fecha->formatPattern());

            // Proveedor
            $curVal = strval($this->Proveedor->CurrentValue);
            if ($curVal != "") {
                $this->Proveedor->ViewValue = $this->Proveedor->lookupCacheOption($curVal);
                if ($this->Proveedor->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Proveedor->Lookup->getTable()->Fields["Row_ID"]->searchExpression(), "=", $curVal, $this->Proveedor->Lookup->getTable()->Fields["Row_ID"]->searchDataType(), "");
                    $sqlWrk = $this->Proveedor->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Proveedor->Lookup->renderViewRow($rswrk[0]);
                        $this->Proveedor->ViewValue = $this->Proveedor->displayValue($arwrk);
                    } else {
                        $this->Proveedor->ViewValue = FormatNumber($this->Proveedor->CurrentValue, $this->Proveedor->formatPattern());
                    }
                }
            } else {
                $this->Proveedor->ViewValue = null;
            }

            // Nro_Documento
            $this->Nro_Documento->ViewValue = $this->Nro_Documento->CurrentValue;

            // Monto_Total
            $this->Monto_Total->ViewValue = $this->Monto_Total->CurrentValue;
            $this->Monto_Total->ViewValue = FormatNumber($this->Monto_Total->ViewValue, $this->Monto_Total->formatPattern());

            // Alicuota_IVA
            $this->Alicuota_IVA->ViewValue = $this->Alicuota_IVA->CurrentValue;
            $this->Alicuota_IVA->ViewValue = FormatNumber($this->Alicuota_IVA->ViewValue, $this->Alicuota_IVA->formatPattern());

            // IVA
            $this->IVA->ViewValue = $this->IVA->CurrentValue;
            $this->IVA->ViewValue = FormatNumber($this->IVA->ViewValue, $this->IVA->formatPattern());

            // Total
            $this->Total->ViewValue = $this->Total->CurrentValue;
            $this->Total->ViewValue = FormatNumber($this->Total->ViewValue, $this->Total->formatPattern());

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

            // Tasa_Divisa
            $curVal = strval($this->Tasa_Divisa->CurrentValue);
            if ($curVal != "") {
                $this->Tasa_Divisa->ViewValue = $this->Tasa_Divisa->lookupCacheOption($curVal);
                if ($this->Tasa_Divisa->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Tasa_Divisa->Lookup->getTable()->Fields["Tasa"]->searchExpression(), "=", $curVal, $this->Tasa_Divisa->Lookup->getTable()->Fields["Tasa"]->searchDataType(), "");
                    $sqlWrk = $this->Tasa_Divisa->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Tasa_Divisa->Lookup->renderViewRow($rswrk[0]);
                        $this->Tasa_Divisa->ViewValue = $this->Tasa_Divisa->displayValue($arwrk);
                    } else {
                        $this->Tasa_Divisa->ViewValue = FormatNumber($this->Tasa_Divisa->CurrentValue, $this->Tasa_Divisa->formatPattern());
                    }
                }
            } else {
                $this->Tasa_Divisa->ViewValue = null;
            }

            // Tasa_USD
            $curVal = strval($this->Tasa_USD->CurrentValue);
            if ($curVal != "") {
                $this->Tasa_USD->ViewValue = $this->Tasa_USD->lookupCacheOption($curVal);
                if ($this->Tasa_USD->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Tasa_USD->Lookup->getTable()->Fields["Tasa"]->searchExpression(), "=", $curVal, $this->Tasa_USD->Lookup->getTable()->Fields["Tasa"]->searchDataType(), "");
                    $lookupFilter = $this->Tasa_USD->getSelectFilter($this); // PHP
                    $sqlWrk = $this->Tasa_USD->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Tasa_USD->Lookup->renderViewRow($rswrk[0]);
                        $this->Tasa_USD->ViewValue = $this->Tasa_USD->displayValue($arwrk);
                    } else {
                        $this->Tasa_USD->ViewValue = FormatNumber($this->Tasa_USD->CurrentValue, $this->Tasa_USD->formatPattern());
                    }
                }
            } else {
                $this->Tasa_USD->ViewValue = null;
            }

            // Nota
            $this->Nota->ViewValue = $this->Nota->CurrentValue;

            // Estatus
            $this->Estatus->ViewValue = $this->Estatus->CurrentValue;

            // Pagado
            if (ConvertToBool($this->Pagado->CurrentValue)) {
                $this->Pagado->ViewValue = $this->Pagado->tagCaption(1) != "" ? $this->Pagado->tagCaption(1) : "SI";
            } else {
                $this->Pagado->ViewValue = $this->Pagado->tagCaption(2) != "" ? $this->Pagado->tagCaption(2) : "NO";
            }

            // Id
            $this->Id->HrefValue = "";

            // Tipo_Documento
            $this->Tipo_Documento->HrefValue = "";
            $this->Tipo_Documento->TooltipValue = "";

            // Proveedor
            $this->Proveedor->HrefValue = "";

            // Nro_Documento
            $this->Nro_Documento->HrefValue = "";
            $this->Nro_Documento->TooltipValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";

            // Tasa_Divisa
            $this->Tasa_Divisa->HrefValue = "";

            // Tasa_USD
            $this->Tasa_USD->HrefValue = "";

            // Nota
            $this->Nota->HrefValue = "";
        } elseif ($this->RowType == RowType::EDIT) {
            // Id
            $this->Id->setupEditAttributes();
            $this->Id->EditValue = $this->Id->CurrentValue;

            // Tipo_Documento
            $this->Tipo_Documento->setupEditAttributes();
            if (strval($this->Tipo_Documento->CurrentValue) != "") {
                $this->Tipo_Documento->EditValue = $this->Tipo_Documento->optionCaption($this->Tipo_Documento->CurrentValue);
            } else {
                $this->Tipo_Documento->EditValue = null;
            }

            // Proveedor
            $curVal = trim(strval($this->Proveedor->CurrentValue));
            if ($curVal != "") {
                $this->Proveedor->ViewValue = $this->Proveedor->lookupCacheOption($curVal);
            } else {
                $this->Proveedor->ViewValue = $this->Proveedor->Lookup !== null && is_array($this->Proveedor->lookupOptions()) && count($this->Proveedor->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Proveedor->ViewValue !== null) { // Load from cache
                $this->Proveedor->EditValue = array_values($this->Proveedor->lookupOptions());
                if ($this->Proveedor->ViewValue == "") {
                    $this->Proveedor->ViewValue = $Language->phrase("PleaseSelect");
                }
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Proveedor->Lookup->getTable()->Fields["Row_ID"]->searchExpression(), "=", $this->Proveedor->CurrentValue, $this->Proveedor->Lookup->getTable()->Fields["Row_ID"]->searchDataType(), "");
                }
                $sqlWrk = $this->Proveedor->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Proveedor->Lookup->renderViewRow($rswrk[0]);
                    $this->Proveedor->ViewValue = $this->Proveedor->displayValue($arwrk);
                } else {
                    $this->Proveedor->ViewValue = $Language->phrase("PleaseSelect");
                }
                $arwrk = $rswrk;
                foreach ($arwrk as &$row) {
                    $row = $this->Proveedor->Lookup->renderViewRow($row);
                }
                $this->Proveedor->EditValue = $arwrk;
            }
            $this->Proveedor->PlaceHolder = RemoveHtml($this->Proveedor->caption());

            // Nro_Documento
            $this->Nro_Documento->setupEditAttributes();
            $this->Nro_Documento->EditValue = $this->Nro_Documento->CurrentValue;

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

            // Tasa_Divisa
            $this->Tasa_Divisa->setupEditAttributes();
            $curVal = trim(strval($this->Tasa_Divisa->CurrentValue));
            if ($curVal != "") {
                $this->Tasa_Divisa->ViewValue = $this->Tasa_Divisa->lookupCacheOption($curVal);
            } else {
                $this->Tasa_Divisa->ViewValue = $this->Tasa_Divisa->Lookup !== null && is_array($this->Tasa_Divisa->lookupOptions()) && count($this->Tasa_Divisa->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Tasa_Divisa->ViewValue !== null) { // Load from cache
                $this->Tasa_Divisa->EditValue = array_values($this->Tasa_Divisa->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Tasa_Divisa->Lookup->getTable()->Fields["Tasa"]->searchExpression(), "=", $this->Tasa_Divisa->CurrentValue, $this->Tasa_Divisa->Lookup->getTable()->Fields["Tasa"]->searchDataType(), "");
                }
                $sqlWrk = $this->Tasa_Divisa->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                foreach ($arwrk as &$row) {
                    $row = $this->Tasa_Divisa->Lookup->renderViewRow($row);
                }
                $this->Tasa_Divisa->EditValue = $arwrk;
            }
            $this->Tasa_Divisa->PlaceHolder = RemoveHtml($this->Tasa_Divisa->caption());

            // Tasa_USD
            $this->Tasa_USD->setupEditAttributes();
            $curVal = trim(strval($this->Tasa_USD->CurrentValue));
            if ($curVal != "") {
                $this->Tasa_USD->ViewValue = $this->Tasa_USD->lookupCacheOption($curVal);
            } else {
                $this->Tasa_USD->ViewValue = $this->Tasa_USD->Lookup !== null && is_array($this->Tasa_USD->lookupOptions()) && count($this->Tasa_USD->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Tasa_USD->ViewValue !== null) { // Load from cache
                $this->Tasa_USD->EditValue = array_values($this->Tasa_USD->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Tasa_USD->Lookup->getTable()->Fields["Tasa"]->searchExpression(), "=", $this->Tasa_USD->CurrentValue, $this->Tasa_USD->Lookup->getTable()->Fields["Tasa"]->searchDataType(), "");
                }
                $lookupFilter = $this->Tasa_USD->getSelectFilter($this); // PHP
                $sqlWrk = $this->Tasa_USD->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                foreach ($arwrk as &$row) {
                    $row = $this->Tasa_USD->Lookup->renderViewRow($row);
                }
                $this->Tasa_USD->EditValue = $arwrk;
            }
            $this->Tasa_USD->PlaceHolder = RemoveHtml($this->Tasa_USD->caption());

            // Nota
            $this->Nota->setupEditAttributes();
            $this->Nota->EditValue = HtmlEncode($this->Nota->CurrentValue);
            $this->Nota->PlaceHolder = RemoveHtml($this->Nota->caption());

            // Edit refer script

            // Id
            $this->Id->HrefValue = "";

            // Tipo_Documento
            $this->Tipo_Documento->HrefValue = "";
            $this->Tipo_Documento->TooltipValue = "";

            // Proveedor
            $this->Proveedor->HrefValue = "";

            // Nro_Documento
            $this->Nro_Documento->HrefValue = "";
            $this->Nro_Documento->TooltipValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";

            // Tasa_Divisa
            $this->Tasa_Divisa->HrefValue = "";

            // Tasa_USD
            $this->Tasa_USD->HrefValue = "";

            // Nota
            $this->Nota->HrefValue = "";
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
            if ($this->Tipo_Documento->Visible && $this->Tipo_Documento->Required) {
                if (!$this->Tipo_Documento->IsDetailKey && EmptyValue($this->Tipo_Documento->FormValue)) {
                    $this->Tipo_Documento->addErrorMessage(str_replace("%s", $this->Tipo_Documento->caption(), $this->Tipo_Documento->RequiredErrorMessage));
                }
            }
            if ($this->Proveedor->Visible && $this->Proveedor->Required) {
                if (!$this->Proveedor->IsDetailKey && EmptyValue($this->Proveedor->FormValue)) {
                    $this->Proveedor->addErrorMessage(str_replace("%s", $this->Proveedor->caption(), $this->Proveedor->RequiredErrorMessage));
                }
            }
            if ($this->Nro_Documento->Visible && $this->Nro_Documento->Required) {
                if (!$this->Nro_Documento->IsDetailKey && EmptyValue($this->Nro_Documento->FormValue)) {
                    $this->Nro_Documento->addErrorMessage(str_replace("%s", $this->Nro_Documento->caption(), $this->Nro_Documento->RequiredErrorMessage));
                }
            }
            if ($this->Moneda->Visible && $this->Moneda->Required) {
                if (!$this->Moneda->IsDetailKey && EmptyValue($this->Moneda->FormValue)) {
                    $this->Moneda->addErrorMessage(str_replace("%s", $this->Moneda->caption(), $this->Moneda->RequiredErrorMessage));
                }
            }
            if ($this->Tasa_Divisa->Visible && $this->Tasa_Divisa->Required) {
                if (!$this->Tasa_Divisa->IsDetailKey && EmptyValue($this->Tasa_Divisa->FormValue)) {
                    $this->Tasa_Divisa->addErrorMessage(str_replace("%s", $this->Tasa_Divisa->caption(), $this->Tasa_Divisa->RequiredErrorMessage));
                }
            }
            if ($this->Tasa_USD->Visible && $this->Tasa_USD->Required) {
                if (!$this->Tasa_USD->IsDetailKey && EmptyValue($this->Tasa_USD->FormValue)) {
                    $this->Tasa_USD->addErrorMessage(str_replace("%s", $this->Tasa_USD->caption(), $this->Tasa_USD->RequiredErrorMessage));
                }
            }
            if ($this->Nota->Visible && $this->Nota->Required) {
                if (!$this->Nota->IsDetailKey && EmptyValue($this->Nota->FormValue)) {
                    $this->Nota->addErrorMessage(str_replace("%s", $this->Nota->caption(), $this->Nota->RequiredErrorMessage));
                }
            }

        // Validate detail grid
        $detailTblVar = explode(",", $this->getCurrentDetailTable());
        $detailPage = Container("EntradasSalidasGrid");
        if (in_array("Entradas_Salidas", $detailTblVar) && $detailPage->DetailEdit) {
            $detailPage->run();
            $validateForm = $validateForm && $detailPage->validateGridForm();
        }
        $detailPage = Container("EntradasPagosGrid");
        if (in_array("Entradas_Pagos", $detailTblVar) && $detailPage->DetailEdit) {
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
            $detailPage = Container("EntradasSalidasGrid");
            if (in_array("Entradas_Salidas", $detailTblVar) && $detailPage->DetailEdit && $editRow) {
                $Security->loadCurrentUserLevel($this->ProjectID . "Entradas_Salidas"); // Load user level of detail table
                $editRow = $detailPage->gridUpdate();
                $Security->loadCurrentUserLevel($this->ProjectID . $this->TableName); // Restore user level of master table
            }
            $detailPage = Container("EntradasPagosGrid");
            if (in_array("Entradas_Pagos", $detailTblVar) && $detailPage->DetailEdit && $editRow) {
                $Security->loadCurrentUserLevel($this->ProjectID . "Entradas_Pagos"); // Load user level of detail table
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

        // Proveedor
        $this->Proveedor->setDbValueDef($rsnew, $this->Proveedor->CurrentValue, $this->Proveedor->ReadOnly);

        // Moneda
        $this->Moneda->setDbValueDef($rsnew, $this->Moneda->CurrentValue, $this->Moneda->ReadOnly);

        // Tasa_Divisa
        $this->Tasa_Divisa->setDbValueDef($rsnew, $this->Tasa_Divisa->CurrentValue, $this->Tasa_Divisa->ReadOnly);

        // Tasa_USD
        $this->Tasa_USD->setDbValueDef($rsnew, $this->Tasa_USD->CurrentValue, $this->Tasa_USD->ReadOnly);

        // Nota
        $this->Nota->setDbValueDef($rsnew, $this->Nota->CurrentValue, $this->Nota->ReadOnly);
        return $rsnew;
    }

    /**
     * Restore edit form from row
     * @param array $row Row
     */
    protected function restoreEditFormFromRow($row)
    {
        if (isset($row['Proveedor'])) { // Proveedor
            $this->Proveedor->CurrentValue = $row['Proveedor'];
        }
        if (isset($row['Moneda'])) { // Moneda
            $this->Moneda->CurrentValue = $row['Moneda'];
        }
        if (isset($row['Tasa_Divisa'])) { // Tasa_Divisa
            $this->Tasa_Divisa->CurrentValue = $row['Tasa_Divisa'];
        }
        if (isset($row['Tasa_USD'])) { // Tasa_USD
            $this->Tasa_USD->CurrentValue = $row['Tasa_USD'];
        }
        if (isset($row['Nota'])) { // Nota
            $this->Nota->CurrentValue = $row['Nota'];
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
            if (in_array("Entradas_Salidas", $detailTblVar)) {
                $detailPageObj = Container("EntradasSalidasGrid");
                if ($detailPageObj->DetailEdit) {
                    $detailPageObj->EventCancelled = $this->EventCancelled;
                    $detailPageObj->CurrentMode = "edit";
                    $detailPageObj->CurrentAction = "gridedit";

                    // Save current master table to detail table
                    $detailPageObj->setCurrentMasterTable($this->TableVar);
                    $detailPageObj->setStartRecordNumber(1);
                    $detailPageObj->Tipo_Documento->IsDetailKey = true;
                    $detailPageObj->Tipo_Documento->CurrentValue = $this->Tipo_Documento->CurrentValue;
                    $detailPageObj->Tipo_Documento->setSessionValue($detailPageObj->Tipo_Documento->CurrentValue);
                    $detailPageObj->Id_Documento->IsDetailKey = true;
                    $detailPageObj->Id_Documento->CurrentValue = $this->Id->CurrentValue;
                    $detailPageObj->Id_Documento->setSessionValue($detailPageObj->Id_Documento->CurrentValue);
                }
            }
            if (in_array("Entradas_Pagos", $detailTblVar)) {
                $detailPageObj = Container("EntradasPagosGrid");
                if ($detailPageObj->DetailEdit) {
                    $detailPageObj->EventCancelled = $this->EventCancelled;
                    $detailPageObj->CurrentMode = "edit";
                    $detailPageObj->CurrentAction = "gridedit";

                    // Save current master table to detail table
                    $detailPageObj->setCurrentMasterTable($this->TableVar);
                    $detailPageObj->setStartRecordNumber(1);
                    $detailPageObj->Entrada->IsDetailKey = true;
                    $detailPageObj->Entrada->CurrentValue = $this->Id->CurrentValue;
                    $detailPageObj->Entrada->setSessionValue($detailPageObj->Entrada->CurrentValue);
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
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("EntradasList"), "", $this->TableVar, true);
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
                case "x_Tipo_Documento":
                    break;
                case "x__Username":
                    break;
                case "x_Proveedor":
                    break;
                case "x_Moneda":
                    break;
                case "x_Tasa_Divisa":
                    break;
                case "x_Tasa_USD":
                    $lookupFilter = $fld->getSelectFilter(); // PHP
                    break;
                case "x_Estatus":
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
        $header = '<input type="hidden" id="_tipo" name="_tipo" value="ENTRADAS">';
        $header .= '<h4>Sub-Total: <span class="badge bg-secondary"><span id="_Subtotal">0.00</span></h4>';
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
