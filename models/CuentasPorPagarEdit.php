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
class CuentasPorPagarEdit extends CuentasPorPagar
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "CuentasPorPagarEdit";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "CuentasPorPagarEdit";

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
        $this->Numero_CxP->setVisibility();
        $this->Numero_Documento->setVisibility();
        $this->Fecha->setVisibility();
        $this->Hora->setVisibility();
        $this->Proveedor->setVisibility();
        $this->Monto->setVisibility();
        $this->Abonado->setVisibility();
        $this->Monto_Divisa->setVisibility();
        $this->Abonado_Divisa->setVisibility();
        $this->Cancelado->setVisibility();
        $this->Fecha_Cancelado->setVisibility();
        $this->Nota->setVisibility();
        $this->Anulado->setVisibility();
        $this->ID_Entrada->setVisibility();
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Cuentas_Por_Pagar';
        $this->TableName = 'Cuentas_Por_Pagar';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-edit-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Cuentas_Por_Pagar)
        if (!isset($GLOBALS["Cuentas_Por_Pagar"]) || $GLOBALS["Cuentas_Por_Pagar"]::class == PROJECT_NAMESPACE . "Cuentas_Por_Pagar") {
            $GLOBALS["Cuentas_Por_Pagar"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Cuentas_Por_Pagar');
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
                        $result["view"] = SameString($pageName, "CuentasPorPagarView"); // If View page, no primary button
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
            $key .= @$ar['Numero_CxP'];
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
            $this->Numero_CxP->Visible = false;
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
        $this->setupLookupOptions($this->Cancelado);
        $this->setupLookupOptions($this->Anulado);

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
            if (($keyValue = Get("Numero_CxP") ?? Key(0) ?? Route(2)) !== null) {
                $this->Numero_CxP->setQueryStringValue($keyValue);
                $this->Numero_CxP->setOldValue($this->Numero_CxP->QueryStringValue);
            } elseif (Post("Numero_CxP") !== null) {
                $this->Numero_CxP->setFormValue(Post("Numero_CxP"));
                $this->Numero_CxP->setOldValue($this->Numero_CxP->FormValue);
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
                if (($keyValue = Get("Numero_CxP") ?? Route("Numero_CxP")) !== null) {
                    $this->Numero_CxP->setQueryStringValue($keyValue);
                    $loadByQuery = true;
                } else {
                    $this->Numero_CxP->CurrentValue = null;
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
                        $this->terminate("CuentasPorPagarList"); // No matching record, return to list
                        return;
                    }
                break;
            case "update": // Update
                $returnUrl = $this->getReturnUrl();
                if (GetPageName($returnUrl) == "CuentasPorPagarList") {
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
                        if (GetPageName($returnUrl) != "CuentasPorPagarList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "CuentasPorPagarList"; // Return list page content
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

        // Check field name 'Numero_CxP' first before field var 'x_Numero_CxP'
        $val = $CurrentForm->hasValue("Numero_CxP") ? $CurrentForm->getValue("Numero_CxP") : $CurrentForm->getValue("x_Numero_CxP");
        if (!$this->Numero_CxP->IsDetailKey) {
            $this->Numero_CxP->setFormValue($val);
        }

        // Check field name 'Numero_Documento' first before field var 'x_Numero_Documento'
        $val = $CurrentForm->hasValue("Numero_Documento") ? $CurrentForm->getValue("Numero_Documento") : $CurrentForm->getValue("x_Numero_Documento");
        if (!$this->Numero_Documento->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Numero_Documento->Visible = false; // Disable update for API request
            } else {
                $this->Numero_Documento->setFormValue($val, true, $validate);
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

        // Check field name 'Proveedor' first before field var 'x_Proveedor'
        $val = $CurrentForm->hasValue("Proveedor") ? $CurrentForm->getValue("Proveedor") : $CurrentForm->getValue("x_Proveedor");
        if (!$this->Proveedor->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Proveedor->Visible = false; // Disable update for API request
            } else {
                $this->Proveedor->setFormValue($val, true, $validate);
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

        // Check field name 'Abonado' first before field var 'x_Abonado'
        $val = $CurrentForm->hasValue("Abonado") ? $CurrentForm->getValue("Abonado") : $CurrentForm->getValue("x_Abonado");
        if (!$this->Abonado->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Abonado->Visible = false; // Disable update for API request
            } else {
                $this->Abonado->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Monto_Divisa' first before field var 'x_Monto_Divisa'
        $val = $CurrentForm->hasValue("Monto_Divisa") ? $CurrentForm->getValue("Monto_Divisa") : $CurrentForm->getValue("x_Monto_Divisa");
        if (!$this->Monto_Divisa->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Monto_Divisa->Visible = false; // Disable update for API request
            } else {
                $this->Monto_Divisa->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Abonado_Divisa' first before field var 'x_Abonado_Divisa'
        $val = $CurrentForm->hasValue("Abonado_Divisa") ? $CurrentForm->getValue("Abonado_Divisa") : $CurrentForm->getValue("x_Abonado_Divisa");
        if (!$this->Abonado_Divisa->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Abonado_Divisa->Visible = false; // Disable update for API request
            } else {
                $this->Abonado_Divisa->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Cancelado' first before field var 'x_Cancelado'
        $val = $CurrentForm->hasValue("Cancelado") ? $CurrentForm->getValue("Cancelado") : $CurrentForm->getValue("x_Cancelado");
        if (!$this->Cancelado->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Cancelado->Visible = false; // Disable update for API request
            } else {
                $this->Cancelado->setFormValue($val);
            }
        }

        // Check field name 'Fecha_Cancelado' first before field var 'x_Fecha_Cancelado'
        $val = $CurrentForm->hasValue("Fecha_Cancelado") ? $CurrentForm->getValue("Fecha_Cancelado") : $CurrentForm->getValue("x_Fecha_Cancelado");
        if (!$this->Fecha_Cancelado->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Fecha_Cancelado->Visible = false; // Disable update for API request
            } else {
                $this->Fecha_Cancelado->setFormValue($val, true, $validate);
            }
            $this->Fecha_Cancelado->CurrentValue = UnFormatDateTime($this->Fecha_Cancelado->CurrentValue, $this->Fecha_Cancelado->formatPattern());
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

        // Check field name 'Anulado' first before field var 'x_Anulado'
        $val = $CurrentForm->hasValue("Anulado") ? $CurrentForm->getValue("Anulado") : $CurrentForm->getValue("x_Anulado");
        if (!$this->Anulado->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Anulado->Visible = false; // Disable update for API request
            } else {
                $this->Anulado->setFormValue($val);
            }
        }

        // Check field name 'ID_Entrada' first before field var 'x_ID_Entrada'
        $val = $CurrentForm->hasValue("ID_Entrada") ? $CurrentForm->getValue("ID_Entrada") : $CurrentForm->getValue("x_ID_Entrada");
        if (!$this->ID_Entrada->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->ID_Entrada->Visible = false; // Disable update for API request
            } else {
                $this->ID_Entrada->setFormValue($val, true, $validate);
            }
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Numero_CxP->CurrentValue = $this->Numero_CxP->FormValue;
        $this->Numero_Documento->CurrentValue = $this->Numero_Documento->FormValue;
        $this->Fecha->CurrentValue = $this->Fecha->FormValue;
        $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Hora->CurrentValue = $this->Hora->FormValue;
        $this->Hora->CurrentValue = UnFormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern());
        $this->Proveedor->CurrentValue = $this->Proveedor->FormValue;
        $this->Monto->CurrentValue = $this->Monto->FormValue;
        $this->Abonado->CurrentValue = $this->Abonado->FormValue;
        $this->Monto_Divisa->CurrentValue = $this->Monto_Divisa->FormValue;
        $this->Abonado_Divisa->CurrentValue = $this->Abonado_Divisa->FormValue;
        $this->Cancelado->CurrentValue = $this->Cancelado->FormValue;
        $this->Fecha_Cancelado->CurrentValue = $this->Fecha_Cancelado->FormValue;
        $this->Fecha_Cancelado->CurrentValue = UnFormatDateTime($this->Fecha_Cancelado->CurrentValue, $this->Fecha_Cancelado->formatPattern());
        $this->Nota->CurrentValue = $this->Nota->FormValue;
        $this->Anulado->CurrentValue = $this->Anulado->FormValue;
        $this->ID_Entrada->CurrentValue = $this->ID_Entrada->FormValue;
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
        $this->Numero_CxP->setDbValue($row['Numero_CxP']);
        $this->Numero_Documento->setDbValue($row['Numero_Documento']);
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Hora->setDbValue($row['Hora']);
        $this->Proveedor->setDbValue($row['Proveedor']);
        $this->Monto->setDbValue($row['Monto']);
        $this->Abonado->setDbValue($row['Abonado']);
        $this->Monto_Divisa->setDbValue($row['Monto_Divisa']);
        $this->Abonado_Divisa->setDbValue($row['Abonado_Divisa']);
        $this->Cancelado->setDbValue($row['Cancelado']);
        $this->Fecha_Cancelado->setDbValue($row['Fecha_Cancelado']);
        $this->Nota->setDbValue($row['Nota']);
        $this->Anulado->setDbValue($row['Anulado']);
        $this->ID_Entrada->setDbValue($row['ID_Entrada']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Numero_CxP'] = $this->Numero_CxP->DefaultValue;
        $row['Numero_Documento'] = $this->Numero_Documento->DefaultValue;
        $row['Fecha'] = $this->Fecha->DefaultValue;
        $row['Hora'] = $this->Hora->DefaultValue;
        $row['Proveedor'] = $this->Proveedor->DefaultValue;
        $row['Monto'] = $this->Monto->DefaultValue;
        $row['Abonado'] = $this->Abonado->DefaultValue;
        $row['Monto_Divisa'] = $this->Monto_Divisa->DefaultValue;
        $row['Abonado_Divisa'] = $this->Abonado_Divisa->DefaultValue;
        $row['Cancelado'] = $this->Cancelado->DefaultValue;
        $row['Fecha_Cancelado'] = $this->Fecha_Cancelado->DefaultValue;
        $row['Nota'] = $this->Nota->DefaultValue;
        $row['Anulado'] = $this->Anulado->DefaultValue;
        $row['ID_Entrada'] = $this->ID_Entrada->DefaultValue;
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

        // Numero_CxP
        $this->Numero_CxP->RowCssClass = "row";

        // Numero_Documento
        $this->Numero_Documento->RowCssClass = "row";

        // Fecha
        $this->Fecha->RowCssClass = "row";

        // Hora
        $this->Hora->RowCssClass = "row";

        // Proveedor
        $this->Proveedor->RowCssClass = "row";

        // Monto
        $this->Monto->RowCssClass = "row";

        // Abonado
        $this->Abonado->RowCssClass = "row";

        // Monto_Divisa
        $this->Monto_Divisa->RowCssClass = "row";

        // Abonado_Divisa
        $this->Abonado_Divisa->RowCssClass = "row";

        // Cancelado
        $this->Cancelado->RowCssClass = "row";

        // Fecha_Cancelado
        $this->Fecha_Cancelado->RowCssClass = "row";

        // Nota
        $this->Nota->RowCssClass = "row";

        // Anulado
        $this->Anulado->RowCssClass = "row";

        // ID_Entrada
        $this->ID_Entrada->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
            // Numero_CxP
            $this->Numero_CxP->ViewValue = $this->Numero_CxP->CurrentValue;

            // Numero_Documento
            $this->Numero_Documento->ViewValue = $this->Numero_Documento->CurrentValue;
            $this->Numero_Documento->ViewValue = FormatNumber($this->Numero_Documento->ViewValue, $this->Numero_Documento->formatPattern());

            // Fecha
            $this->Fecha->ViewValue = $this->Fecha->CurrentValue;
            $this->Fecha->ViewValue = FormatDateTime($this->Fecha->ViewValue, $this->Fecha->formatPattern());

            // Hora
            $this->Hora->ViewValue = $this->Hora->CurrentValue;
            $this->Hora->ViewValue = FormatDateTime($this->Hora->ViewValue, $this->Hora->formatPattern());

            // Proveedor
            $this->Proveedor->ViewValue = $this->Proveedor->CurrentValue;
            $this->Proveedor->ViewValue = FormatNumber($this->Proveedor->ViewValue, $this->Proveedor->formatPattern());

            // Monto
            $this->Monto->ViewValue = $this->Monto->CurrentValue;
            $this->Monto->ViewValue = FormatNumber($this->Monto->ViewValue, $this->Monto->formatPattern());

            // Abonado
            $this->Abonado->ViewValue = $this->Abonado->CurrentValue;
            $this->Abonado->ViewValue = FormatNumber($this->Abonado->ViewValue, $this->Abonado->formatPattern());

            // Monto_Divisa
            $this->Monto_Divisa->ViewValue = $this->Monto_Divisa->CurrentValue;
            $this->Monto_Divisa->ViewValue = FormatNumber($this->Monto_Divisa->ViewValue, $this->Monto_Divisa->formatPattern());

            // Abonado_Divisa
            $this->Abonado_Divisa->ViewValue = $this->Abonado_Divisa->CurrentValue;
            $this->Abonado_Divisa->ViewValue = FormatNumber($this->Abonado_Divisa->ViewValue, $this->Abonado_Divisa->formatPattern());

            // Cancelado
            if (ConvertToBool($this->Cancelado->CurrentValue)) {
                $this->Cancelado->ViewValue = $this->Cancelado->tagCaption(1) != "" ? $this->Cancelado->tagCaption(1) : "Yes";
            } else {
                $this->Cancelado->ViewValue = $this->Cancelado->tagCaption(2) != "" ? $this->Cancelado->tagCaption(2) : "No";
            }

            // Fecha_Cancelado
            $this->Fecha_Cancelado->ViewValue = $this->Fecha_Cancelado->CurrentValue;
            $this->Fecha_Cancelado->ViewValue = FormatDateTime($this->Fecha_Cancelado->ViewValue, $this->Fecha_Cancelado->formatPattern());

            // Nota
            $this->Nota->ViewValue = $this->Nota->CurrentValue;

            // Anulado
            if (ConvertToBool($this->Anulado->CurrentValue)) {
                $this->Anulado->ViewValue = $this->Anulado->tagCaption(1) != "" ? $this->Anulado->tagCaption(1) : "Yes";
            } else {
                $this->Anulado->ViewValue = $this->Anulado->tagCaption(2) != "" ? $this->Anulado->tagCaption(2) : "No";
            }

            // ID_Entrada
            $this->ID_Entrada->ViewValue = $this->ID_Entrada->CurrentValue;
            $this->ID_Entrada->ViewValue = FormatNumber($this->ID_Entrada->ViewValue, $this->ID_Entrada->formatPattern());

            // Numero_CxP
            $this->Numero_CxP->HrefValue = "";

            // Numero_Documento
            $this->Numero_Documento->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Hora
            $this->Hora->HrefValue = "";

            // Proveedor
            $this->Proveedor->HrefValue = "";

            // Monto
            $this->Monto->HrefValue = "";

            // Abonado
            $this->Abonado->HrefValue = "";

            // Monto_Divisa
            $this->Monto_Divisa->HrefValue = "";

            // Abonado_Divisa
            $this->Abonado_Divisa->HrefValue = "";

            // Cancelado
            $this->Cancelado->HrefValue = "";

            // Fecha_Cancelado
            $this->Fecha_Cancelado->HrefValue = "";

            // Nota
            $this->Nota->HrefValue = "";

            // Anulado
            $this->Anulado->HrefValue = "";

            // ID_Entrada
            $this->ID_Entrada->HrefValue = "";
        } elseif ($this->RowType == RowType::EDIT) {
            // Numero_CxP
            $this->Numero_CxP->setupEditAttributes();
            $this->Numero_CxP->EditValue = $this->Numero_CxP->CurrentValue;

            // Numero_Documento
            $this->Numero_Documento->setupEditAttributes();
            $this->Numero_Documento->EditValue = $this->Numero_Documento->CurrentValue;
            $this->Numero_Documento->PlaceHolder = RemoveHtml($this->Numero_Documento->caption());
            if (strval($this->Numero_Documento->EditValue) != "" && is_numeric($this->Numero_Documento->EditValue)) {
                $this->Numero_Documento->EditValue = FormatNumber($this->Numero_Documento->EditValue, null);
            }

            // Fecha
            $this->Fecha->setupEditAttributes();
            $this->Fecha->EditValue = HtmlEncode(FormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern()));
            $this->Fecha->PlaceHolder = RemoveHtml($this->Fecha->caption());

            // Hora
            $this->Hora->setupEditAttributes();
            $this->Hora->EditValue = HtmlEncode(FormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern()));
            $this->Hora->PlaceHolder = RemoveHtml($this->Hora->caption());

            // Proveedor
            $this->Proveedor->setupEditAttributes();
            $this->Proveedor->EditValue = $this->Proveedor->CurrentValue;
            $this->Proveedor->PlaceHolder = RemoveHtml($this->Proveedor->caption());
            if (strval($this->Proveedor->EditValue) != "" && is_numeric($this->Proveedor->EditValue)) {
                $this->Proveedor->EditValue = FormatNumber($this->Proveedor->EditValue, null);
            }

            // Monto
            $this->Monto->setupEditAttributes();
            $this->Monto->EditValue = $this->Monto->CurrentValue;
            $this->Monto->PlaceHolder = RemoveHtml($this->Monto->caption());
            if (strval($this->Monto->EditValue) != "" && is_numeric($this->Monto->EditValue)) {
                $this->Monto->EditValue = FormatNumber($this->Monto->EditValue, null);
            }

            // Abonado
            $this->Abonado->setupEditAttributes();
            $this->Abonado->EditValue = $this->Abonado->CurrentValue;
            $this->Abonado->PlaceHolder = RemoveHtml($this->Abonado->caption());
            if (strval($this->Abonado->EditValue) != "" && is_numeric($this->Abonado->EditValue)) {
                $this->Abonado->EditValue = FormatNumber($this->Abonado->EditValue, null);
            }

            // Monto_Divisa
            $this->Monto_Divisa->setupEditAttributes();
            $this->Monto_Divisa->EditValue = $this->Monto_Divisa->CurrentValue;
            $this->Monto_Divisa->PlaceHolder = RemoveHtml($this->Monto_Divisa->caption());
            if (strval($this->Monto_Divisa->EditValue) != "" && is_numeric($this->Monto_Divisa->EditValue)) {
                $this->Monto_Divisa->EditValue = FormatNumber($this->Monto_Divisa->EditValue, null);
            }

            // Abonado_Divisa
            $this->Abonado_Divisa->setupEditAttributes();
            $this->Abonado_Divisa->EditValue = $this->Abonado_Divisa->CurrentValue;
            $this->Abonado_Divisa->PlaceHolder = RemoveHtml($this->Abonado_Divisa->caption());
            if (strval($this->Abonado_Divisa->EditValue) != "" && is_numeric($this->Abonado_Divisa->EditValue)) {
                $this->Abonado_Divisa->EditValue = FormatNumber($this->Abonado_Divisa->EditValue, null);
            }

            // Cancelado
            $this->Cancelado->EditValue = $this->Cancelado->options(false);
            $this->Cancelado->PlaceHolder = RemoveHtml($this->Cancelado->caption());

            // Fecha_Cancelado
            $this->Fecha_Cancelado->setupEditAttributes();
            $this->Fecha_Cancelado->EditValue = HtmlEncode(FormatDateTime($this->Fecha_Cancelado->CurrentValue, $this->Fecha_Cancelado->formatPattern()));
            $this->Fecha_Cancelado->PlaceHolder = RemoveHtml($this->Fecha_Cancelado->caption());

            // Nota
            $this->Nota->setupEditAttributes();
            if (!$this->Nota->Raw) {
                $this->Nota->CurrentValue = HtmlDecode($this->Nota->CurrentValue);
            }
            $this->Nota->EditValue = HtmlEncode($this->Nota->CurrentValue);
            $this->Nota->PlaceHolder = RemoveHtml($this->Nota->caption());

            // Anulado
            $this->Anulado->EditValue = $this->Anulado->options(false);
            $this->Anulado->PlaceHolder = RemoveHtml($this->Anulado->caption());

            // ID_Entrada
            $this->ID_Entrada->setupEditAttributes();
            $this->ID_Entrada->EditValue = $this->ID_Entrada->CurrentValue;
            $this->ID_Entrada->PlaceHolder = RemoveHtml($this->ID_Entrada->caption());
            if (strval($this->ID_Entrada->EditValue) != "" && is_numeric($this->ID_Entrada->EditValue)) {
                $this->ID_Entrada->EditValue = FormatNumber($this->ID_Entrada->EditValue, null);
            }

            // Edit refer script

            // Numero_CxP
            $this->Numero_CxP->HrefValue = "";

            // Numero_Documento
            $this->Numero_Documento->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";

            // Hora
            $this->Hora->HrefValue = "";

            // Proveedor
            $this->Proveedor->HrefValue = "";

            // Monto
            $this->Monto->HrefValue = "";

            // Abonado
            $this->Abonado->HrefValue = "";

            // Monto_Divisa
            $this->Monto_Divisa->HrefValue = "";

            // Abonado_Divisa
            $this->Abonado_Divisa->HrefValue = "";

            // Cancelado
            $this->Cancelado->HrefValue = "";

            // Fecha_Cancelado
            $this->Fecha_Cancelado->HrefValue = "";

            // Nota
            $this->Nota->HrefValue = "";

            // Anulado
            $this->Anulado->HrefValue = "";

            // ID_Entrada
            $this->ID_Entrada->HrefValue = "";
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
            if ($this->Numero_CxP->Visible && $this->Numero_CxP->Required) {
                if (!$this->Numero_CxP->IsDetailKey && EmptyValue($this->Numero_CxP->FormValue)) {
                    $this->Numero_CxP->addErrorMessage(str_replace("%s", $this->Numero_CxP->caption(), $this->Numero_CxP->RequiredErrorMessage));
                }
            }
            if ($this->Numero_Documento->Visible && $this->Numero_Documento->Required) {
                if (!$this->Numero_Documento->IsDetailKey && EmptyValue($this->Numero_Documento->FormValue)) {
                    $this->Numero_Documento->addErrorMessage(str_replace("%s", $this->Numero_Documento->caption(), $this->Numero_Documento->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Numero_Documento->FormValue)) {
                $this->Numero_Documento->addErrorMessage($this->Numero_Documento->getErrorMessage(false));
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
            if ($this->Proveedor->Visible && $this->Proveedor->Required) {
                if (!$this->Proveedor->IsDetailKey && EmptyValue($this->Proveedor->FormValue)) {
                    $this->Proveedor->addErrorMessage(str_replace("%s", $this->Proveedor->caption(), $this->Proveedor->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->Proveedor->FormValue)) {
                $this->Proveedor->addErrorMessage($this->Proveedor->getErrorMessage(false));
            }
            if ($this->Monto->Visible && $this->Monto->Required) {
                if (!$this->Monto->IsDetailKey && EmptyValue($this->Monto->FormValue)) {
                    $this->Monto->addErrorMessage(str_replace("%s", $this->Monto->caption(), $this->Monto->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto->FormValue)) {
                $this->Monto->addErrorMessage($this->Monto->getErrorMessage(false));
            }
            if ($this->Abonado->Visible && $this->Abonado->Required) {
                if (!$this->Abonado->IsDetailKey && EmptyValue($this->Abonado->FormValue)) {
                    $this->Abonado->addErrorMessage(str_replace("%s", $this->Abonado->caption(), $this->Abonado->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Abonado->FormValue)) {
                $this->Abonado->addErrorMessage($this->Abonado->getErrorMessage(false));
            }
            if ($this->Monto_Divisa->Visible && $this->Monto_Divisa->Required) {
                if (!$this->Monto_Divisa->IsDetailKey && EmptyValue($this->Monto_Divisa->FormValue)) {
                    $this->Monto_Divisa->addErrorMessage(str_replace("%s", $this->Monto_Divisa->caption(), $this->Monto_Divisa->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Monto_Divisa->FormValue)) {
                $this->Monto_Divisa->addErrorMessage($this->Monto_Divisa->getErrorMessage(false));
            }
            if ($this->Abonado_Divisa->Visible && $this->Abonado_Divisa->Required) {
                if (!$this->Abonado_Divisa->IsDetailKey && EmptyValue($this->Abonado_Divisa->FormValue)) {
                    $this->Abonado_Divisa->addErrorMessage(str_replace("%s", $this->Abonado_Divisa->caption(), $this->Abonado_Divisa->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Abonado_Divisa->FormValue)) {
                $this->Abonado_Divisa->addErrorMessage($this->Abonado_Divisa->getErrorMessage(false));
            }
            if ($this->Cancelado->Visible && $this->Cancelado->Required) {
                if ($this->Cancelado->FormValue == "") {
                    $this->Cancelado->addErrorMessage(str_replace("%s", $this->Cancelado->caption(), $this->Cancelado->RequiredErrorMessage));
                }
            }
            if ($this->Fecha_Cancelado->Visible && $this->Fecha_Cancelado->Required) {
                if (!$this->Fecha_Cancelado->IsDetailKey && EmptyValue($this->Fecha_Cancelado->FormValue)) {
                    $this->Fecha_Cancelado->addErrorMessage(str_replace("%s", $this->Fecha_Cancelado->caption(), $this->Fecha_Cancelado->RequiredErrorMessage));
                }
            }
            if (!CheckDate($this->Fecha_Cancelado->FormValue, $this->Fecha_Cancelado->formatPattern())) {
                $this->Fecha_Cancelado->addErrorMessage($this->Fecha_Cancelado->getErrorMessage(false));
            }
            if ($this->Nota->Visible && $this->Nota->Required) {
                if (!$this->Nota->IsDetailKey && EmptyValue($this->Nota->FormValue)) {
                    $this->Nota->addErrorMessage(str_replace("%s", $this->Nota->caption(), $this->Nota->RequiredErrorMessage));
                }
            }
            if ($this->Anulado->Visible && $this->Anulado->Required) {
                if ($this->Anulado->FormValue == "") {
                    $this->Anulado->addErrorMessage(str_replace("%s", $this->Anulado->caption(), $this->Anulado->RequiredErrorMessage));
                }
            }
            if ($this->ID_Entrada->Visible && $this->ID_Entrada->Required) {
                if (!$this->ID_Entrada->IsDetailKey && EmptyValue($this->ID_Entrada->FormValue)) {
                    $this->ID_Entrada->addErrorMessage(str_replace("%s", $this->ID_Entrada->caption(), $this->ID_Entrada->RequiredErrorMessage));
                }
            }
            if (!CheckInteger($this->ID_Entrada->FormValue)) {
                $this->ID_Entrada->addErrorMessage($this->ID_Entrada->getErrorMessage(false));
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

        // Numero_Documento
        $this->Numero_Documento->setDbValueDef($rsnew, $this->Numero_Documento->CurrentValue, $this->Numero_Documento->ReadOnly);

        // Fecha
        $this->Fecha->setDbValueDef($rsnew, UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern()), $this->Fecha->ReadOnly);

        // Hora
        $this->Hora->setDbValueDef($rsnew, UnFormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern()), $this->Hora->ReadOnly);

        // Proveedor
        $this->Proveedor->setDbValueDef($rsnew, $this->Proveedor->CurrentValue, $this->Proveedor->ReadOnly);

        // Monto
        $this->Monto->setDbValueDef($rsnew, $this->Monto->CurrentValue, $this->Monto->ReadOnly);

        // Abonado
        $this->Abonado->setDbValueDef($rsnew, $this->Abonado->CurrentValue, $this->Abonado->ReadOnly);

        // Monto_Divisa
        $this->Monto_Divisa->setDbValueDef($rsnew, $this->Monto_Divisa->CurrentValue, $this->Monto_Divisa->ReadOnly);

        // Abonado_Divisa
        $this->Abonado_Divisa->setDbValueDef($rsnew, $this->Abonado_Divisa->CurrentValue, $this->Abonado_Divisa->ReadOnly);

        // Cancelado
        $tmpBool = $this->Cancelado->CurrentValue;
        if ($tmpBool != "1" && $tmpBool != "0") {
            $tmpBool = !empty($tmpBool) ? "1" : "0";
        }
        $this->Cancelado->setDbValueDef($rsnew, $tmpBool, $this->Cancelado->ReadOnly);

        // Fecha_Cancelado
        $this->Fecha_Cancelado->setDbValueDef($rsnew, UnFormatDateTime($this->Fecha_Cancelado->CurrentValue, $this->Fecha_Cancelado->formatPattern()), $this->Fecha_Cancelado->ReadOnly);

        // Nota
        $this->Nota->setDbValueDef($rsnew, $this->Nota->CurrentValue, $this->Nota->ReadOnly);

        // Anulado
        $tmpBool = $this->Anulado->CurrentValue;
        if ($tmpBool != "1" && $tmpBool != "0") {
            $tmpBool = !empty($tmpBool) ? "1" : "0";
        }
        $this->Anulado->setDbValueDef($rsnew, $tmpBool, $this->Anulado->ReadOnly);

        // ID_Entrada
        $this->ID_Entrada->setDbValueDef($rsnew, $this->ID_Entrada->CurrentValue, $this->ID_Entrada->ReadOnly);
        return $rsnew;
    }

    /**
     * Restore edit form from row
     * @param array $row Row
     */
    protected function restoreEditFormFromRow($row)
    {
        if (isset($row['Numero_Documento'])) { // Numero_Documento
            $this->Numero_Documento->CurrentValue = $row['Numero_Documento'];
        }
        if (isset($row['Fecha'])) { // Fecha
            $this->Fecha->CurrentValue = $row['Fecha'];
        }
        if (isset($row['Hora'])) { // Hora
            $this->Hora->CurrentValue = $row['Hora'];
        }
        if (isset($row['Proveedor'])) { // Proveedor
            $this->Proveedor->CurrentValue = $row['Proveedor'];
        }
        if (isset($row['Monto'])) { // Monto
            $this->Monto->CurrentValue = $row['Monto'];
        }
        if (isset($row['Abonado'])) { // Abonado
            $this->Abonado->CurrentValue = $row['Abonado'];
        }
        if (isset($row['Monto_Divisa'])) { // Monto_Divisa
            $this->Monto_Divisa->CurrentValue = $row['Monto_Divisa'];
        }
        if (isset($row['Abonado_Divisa'])) { // Abonado_Divisa
            $this->Abonado_Divisa->CurrentValue = $row['Abonado_Divisa'];
        }
        if (isset($row['Cancelado'])) { // Cancelado
            $this->Cancelado->CurrentValue = $row['Cancelado'];
        }
        if (isset($row['Fecha_Cancelado'])) { // Fecha_Cancelado
            $this->Fecha_Cancelado->CurrentValue = $row['Fecha_Cancelado'];
        }
        if (isset($row['Nota'])) { // Nota
            $this->Nota->CurrentValue = $row['Nota'];
        }
        if (isset($row['Anulado'])) { // Anulado
            $this->Anulado->CurrentValue = $row['Anulado'];
        }
        if (isset($row['ID_Entrada'])) { // ID_Entrada
            $this->ID_Entrada->CurrentValue = $row['ID_Entrada'];
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("CuentasPorPagarList"), "", $this->TableVar, true);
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
                case "x_Cancelado":
                    break;
                case "x_Anulado":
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
