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
class RegistroDiarioEdit extends RegistroDiario
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "RegistroDiarioEdit";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "RegistroDiarioEdit";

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
        $this->Plan_Entrenamiento->setVisibility();
        $this->Objetivo->setVisibility();
        $this->Fecha->setVisibility();
        $this->Hora->setVisibility();
        $this->Pago_Vencido->setVisibility();
        $this->Nota->setVisibility();
        $this->Fecha_Creacion->Visible = false;
        $this->Hora_Salida->Visible = false;
        $this->Anulado->setVisibility();
        $this->Numero_Registro->Visible = false;
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Registro_Diario';
        $this->TableName = 'Registro_Diario';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-edit-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Registro_Diario)
        if (!isset($GLOBALS["Registro_Diario"]) || $GLOBALS["Registro_Diario"]::class == PROJECT_NAMESPACE . "Registro_Diario") {
            $GLOBALS["Registro_Diario"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Registro_Diario');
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
                        $result["view"] = SameString($pageName, "RegistroDiarioView"); // If View page, no primary button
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
            $key .= @$ar['Numero_Registro'];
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
            $this->Numero_Registro->Visible = false;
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
        $this->Cliente->Required = false;
        $this->Fecha->Required = false;
        $this->Hora->Required = false;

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
        $this->setupLookupOptions($this->Contrato);
        $this->setupLookupOptions($this->Plan_Entrenamiento);
        $this->setupLookupOptions($this->Pago_Vencido);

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
            if (($keyValue = Get("Numero_Registro") ?? Key(0) ?? Route(2)) !== null) {
                $this->Numero_Registro->setQueryStringValue($keyValue);
                $this->Numero_Registro->setOldValue($this->Numero_Registro->QueryStringValue);
            } elseif (Post("Numero_Registro") !== null) {
                $this->Numero_Registro->setFormValue(Post("Numero_Registro"));
                $this->Numero_Registro->setOldValue($this->Numero_Registro->FormValue);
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
                if (($keyValue = Get("Numero_Registro") ?? Route("Numero_Registro")) !== null) {
                    $this->Numero_Registro->setQueryStringValue($keyValue);
                    $loadByQuery = true;
                } else {
                    $this->Numero_Registro->CurrentValue = null;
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
                        $this->terminate("RegistroDiarioList"); // No matching record, return to list
                        return;
                    }
                break;
            case "update": // Update
                $returnUrl = $this->getReturnUrl();
                if (GetPageName($returnUrl) == "RegistroDiarioList") {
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
                        if (GetPageName($returnUrl) != "RegistroDiarioList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "RegistroDiarioList"; // Return list page content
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

        // Check field name 'Cliente' first before field var 'x_Cliente'
        $val = $CurrentForm->hasValue("Cliente") ? $CurrentForm->getValue("Cliente") : $CurrentForm->getValue("x_Cliente");
        if (!$this->Cliente->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Cliente->Visible = false; // Disable update for API request
            } else {
                $this->Cliente->setFormValue($val);
            }
        }

        // Check field name 'Plan_Entrenamiento' first before field var 'x_Plan_Entrenamiento'
        $val = $CurrentForm->hasValue("Plan_Entrenamiento") ? $CurrentForm->getValue("Plan_Entrenamiento") : $CurrentForm->getValue("x_Plan_Entrenamiento");
        if (!$this->Plan_Entrenamiento->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Plan_Entrenamiento->Visible = false; // Disable update for API request
            } else {
                $this->Plan_Entrenamiento->setFormValue($val);
            }
        }

        // Check field name 'Objetivo' first before field var 'x_Objetivo'
        $val = $CurrentForm->hasValue("Objetivo") ? $CurrentForm->getValue("Objetivo") : $CurrentForm->getValue("x_Objetivo");
        if (!$this->Objetivo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Objetivo->Visible = false; // Disable update for API request
            } else {
                $this->Objetivo->setFormValue($val);
            }
        }

        // Check field name 'Fecha' first before field var 'x_Fecha'
        $val = $CurrentForm->hasValue("Fecha") ? $CurrentForm->getValue("Fecha") : $CurrentForm->getValue("x_Fecha");
        if (!$this->Fecha->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Fecha->Visible = false; // Disable update for API request
            } else {
                $this->Fecha->setFormValue($val);
            }
            $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        }

        // Check field name 'Hora' first before field var 'x_Hora'
        $val = $CurrentForm->hasValue("Hora") ? $CurrentForm->getValue("Hora") : $CurrentForm->getValue("x_Hora");
        if (!$this->Hora->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Hora->Visible = false; // Disable update for API request
            } else {
                $this->Hora->setFormValue($val);
            }
            $this->Hora->CurrentValue = UnFormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern());
        }

        // Check field name 'Pago_Vencido' first before field var 'x_Pago_Vencido'
        $val = $CurrentForm->hasValue("Pago_Vencido") ? $CurrentForm->getValue("Pago_Vencido") : $CurrentForm->getValue("x_Pago_Vencido");
        if (!$this->Pago_Vencido->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Pago_Vencido->Visible = false; // Disable update for API request
            } else {
                $this->Pago_Vencido->setFormValue($val);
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

        // Check field name 'Anulado' first before field var 'x_Anulado'
        $val = $CurrentForm->hasValue("Anulado") ? $CurrentForm->getValue("Anulado") : $CurrentForm->getValue("x_Anulado");
        if (!$this->Anulado->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Anulado->Visible = false; // Disable update for API request
            } else {
                $this->Anulado->setFormValue($val);
            }
        }

        // Check field name 'Numero_Registro' first before field var 'x_Numero_Registro'
        $val = $CurrentForm->hasValue("Numero_Registro") ? $CurrentForm->getValue("Numero_Registro") : $CurrentForm->getValue("x_Numero_Registro");
        if (!$this->Numero_Registro->IsDetailKey) {
            $this->Numero_Registro->setFormValue($val);
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Numero_Registro->CurrentValue = $this->Numero_Registro->FormValue;
        $this->Cliente->CurrentValue = $this->Cliente->FormValue;
        $this->Plan_Entrenamiento->CurrentValue = $this->Plan_Entrenamiento->FormValue;
        $this->Objetivo->CurrentValue = $this->Objetivo->FormValue;
        $this->Fecha->CurrentValue = $this->Fecha->FormValue;
        $this->Fecha->CurrentValue = UnFormatDateTime($this->Fecha->CurrentValue, $this->Fecha->formatPattern());
        $this->Hora->CurrentValue = $this->Hora->FormValue;
        $this->Hora->CurrentValue = UnFormatDateTime($this->Hora->CurrentValue, $this->Hora->formatPattern());
        $this->Pago_Vencido->CurrentValue = $this->Pago_Vencido->FormValue;
        $this->Nota->CurrentValue = $this->Nota->FormValue;
        $this->Anulado->CurrentValue = $this->Anulado->FormValue;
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
        $this->Plan_Entrenamiento->setDbValue($row['Plan_Entrenamiento']);
        $this->Objetivo->setDbValue($row['Objetivo']);
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Hora->setDbValue($row['Hora']);
        $this->Pago_Vencido->setDbValue($row['Pago_Vencido']);
        $this->Nota->setDbValue($row['Nota']);
        $this->Fecha_Creacion->setDbValue($row['Fecha_Creacion']);
        $this->Hora_Salida->setDbValue($row['Hora_Salida']);
        $this->Anulado->setDbValue($row['Anulado']);
        $this->Numero_Registro->setDbValue($row['Numero_Registro']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Cliente'] = $this->Cliente->DefaultValue;
        $row['Contrato'] = $this->Contrato->DefaultValue;
        $row['Plan_Entrenamiento'] = $this->Plan_Entrenamiento->DefaultValue;
        $row['Objetivo'] = $this->Objetivo->DefaultValue;
        $row['Fecha'] = $this->Fecha->DefaultValue;
        $row['Hora'] = $this->Hora->DefaultValue;
        $row['Pago_Vencido'] = $this->Pago_Vencido->DefaultValue;
        $row['Nota'] = $this->Nota->DefaultValue;
        $row['Fecha_Creacion'] = $this->Fecha_Creacion->DefaultValue;
        $row['Hora_Salida'] = $this->Hora_Salida->DefaultValue;
        $row['Anulado'] = $this->Anulado->DefaultValue;
        $row['Numero_Registro'] = $this->Numero_Registro->DefaultValue;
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

        // Plan_Entrenamiento
        $this->Plan_Entrenamiento->RowCssClass = "row";

        // Objetivo
        $this->Objetivo->RowCssClass = "row";

        // Fecha
        $this->Fecha->RowCssClass = "row";

        // Hora
        $this->Hora->RowCssClass = "row";

        // Pago_Vencido
        $this->Pago_Vencido->RowCssClass = "row";

        // Nota
        $this->Nota->RowCssClass = "row";

        // Fecha_Creacion
        $this->Fecha_Creacion->RowCssClass = "row";

        // Hora_Salida
        $this->Hora_Salida->RowCssClass = "row";

        // Anulado
        $this->Anulado->RowCssClass = "row";

        // Numero_Registro
        $this->Numero_Registro->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
            // Cliente
            $this->Cliente->ViewValue = $this->Cliente->CurrentValue;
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
            $curVal = strval($this->Contrato->CurrentValue);
            if ($curVal != "") {
                $this->Contrato->ViewValue = $this->Contrato->lookupCacheOption($curVal);
                if ($this->Contrato->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Contrato->Lookup->getTable()->Fields["Contrato"]->searchExpression(), "=", $curVal, $this->Contrato->Lookup->getTable()->Fields["Contrato"]->searchDataType(), "");
                    $lookupFilter = $this->Contrato->getSelectFilter($this); // PHP
                    $sqlWrk = $this->Contrato->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Contrato->Lookup->renderViewRow($rswrk[0]);
                        $this->Contrato->ViewValue = $this->Contrato->displayValue($arwrk);
                    } else {
                        $this->Contrato->ViewValue = FormatNumber($this->Contrato->CurrentValue, $this->Contrato->formatPattern());
                    }
                }
            } else {
                $this->Contrato->ViewValue = null;
            }

            // Plan_Entrenamiento
            $curVal = strval($this->Plan_Entrenamiento->CurrentValue);
            if ($curVal != "") {
                $this->Plan_Entrenamiento->ViewValue = $this->Plan_Entrenamiento->lookupCacheOption($curVal);
                if ($this->Plan_Entrenamiento->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Plan_Entrenamiento->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Plan_Entrenamiento->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                    $sqlWrk = $this->Plan_Entrenamiento->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Plan_Entrenamiento->Lookup->renderViewRow($rswrk[0]);
                        $this->Plan_Entrenamiento->ViewValue = $this->Plan_Entrenamiento->displayValue($arwrk);
                    } else {
                        $this->Plan_Entrenamiento->ViewValue = FormatNumber($this->Plan_Entrenamiento->CurrentValue, $this->Plan_Entrenamiento->formatPattern());
                    }
                }
            } else {
                $this->Plan_Entrenamiento->ViewValue = null;
            }

            // Objetivo
            $this->Objetivo->ViewValue = $this->Objetivo->CurrentValue;

            // Fecha
            $this->Fecha->ViewValue = $this->Fecha->CurrentValue;
            $this->Fecha->ViewValue = FormatDateTime($this->Fecha->ViewValue, $this->Fecha->formatPattern());

            // Hora
            $this->Hora->ViewValue = $this->Hora->CurrentValue;
            $this->Hora->ViewValue = FormatDateTime($this->Hora->ViewValue, $this->Hora->formatPattern());

            // Pago_Vencido
            if (ConvertToBool($this->Pago_Vencido->CurrentValue)) {
                $this->Pago_Vencido->ViewValue = $this->Pago_Vencido->tagCaption(1) != "" ? $this->Pago_Vencido->tagCaption(1) : "SI";
            } else {
                $this->Pago_Vencido->ViewValue = $this->Pago_Vencido->tagCaption(2) != "" ? $this->Pago_Vencido->tagCaption(2) : "NO";
            }

            // Nota
            $this->Nota->ViewValue = $this->Nota->CurrentValue;

            // Fecha_Creacion
            $this->Fecha_Creacion->ViewValue = $this->Fecha_Creacion->CurrentValue;
            $this->Fecha_Creacion->ViewValue = FormatDateTime($this->Fecha_Creacion->ViewValue, $this->Fecha_Creacion->formatPattern());

            // Hora_Salida
            $this->Hora_Salida->ViewValue = $this->Hora_Salida->CurrentValue;
            $this->Hora_Salida->ViewValue = FormatDateTime($this->Hora_Salida->ViewValue, $this->Hora_Salida->formatPattern());

            // Anulado
            $this->Anulado->ViewValue = FormatNumber($this->Anulado->ViewValue, $this->Anulado->formatPattern());

            // Numero_Registro
            $this->Numero_Registro->ViewValue = $this->Numero_Registro->CurrentValue;

            // Cliente
            $this->Cliente->HrefValue = "";
            $this->Cliente->TooltipValue = "";

            // Plan_Entrenamiento
            $this->Plan_Entrenamiento->HrefValue = "";
            $this->Plan_Entrenamiento->TooltipValue = "";

            // Objetivo
            $this->Objetivo->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";
            $this->Fecha->TooltipValue = "";

            // Hora
            $this->Hora->HrefValue = "";
            $this->Hora->TooltipValue = "";

            // Pago_Vencido
            $this->Pago_Vencido->HrefValue = "";
            $this->Pago_Vencido->TooltipValue = "";

            // Nota
            $this->Nota->HrefValue = "";

            // Anulado
            $this->Anulado->HrefValue = "";
        } elseif ($this->RowType == RowType::EDIT) {
            // Cliente
            $this->Cliente->setupEditAttributes();
            $this->Cliente->EditValue = $this->Cliente->CurrentValue;
            $curVal = strval($this->Cliente->CurrentValue);
            if ($curVal != "") {
                $this->Cliente->EditValue = $this->Cliente->lookupCacheOption($curVal);
                if ($this->Cliente->EditValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Cliente->Lookup->getTable()->Fields["Row_ID"]->searchExpression(), "=", $curVal, $this->Cliente->Lookup->getTable()->Fields["Row_ID"]->searchDataType(), "");
                    $sqlWrk = $this->Cliente->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Cliente->Lookup->renderViewRow($rswrk[0]);
                        $this->Cliente->EditValue = $this->Cliente->displayValue($arwrk);
                    } else {
                        $this->Cliente->EditValue = FormatNumber($this->Cliente->CurrentValue, $this->Cliente->formatPattern());
                    }
                }
            } else {
                $this->Cliente->EditValue = null;
            }

            // Plan_Entrenamiento
            $this->Plan_Entrenamiento->setupEditAttributes();
            $curVal = strval($this->Plan_Entrenamiento->CurrentValue);
            if ($curVal != "") {
                $this->Plan_Entrenamiento->EditValue = $this->Plan_Entrenamiento->lookupCacheOption($curVal);
                if ($this->Plan_Entrenamiento->EditValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Plan_Entrenamiento->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Plan_Entrenamiento->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                    $sqlWrk = $this->Plan_Entrenamiento->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Plan_Entrenamiento->Lookup->renderViewRow($rswrk[0]);
                        $this->Plan_Entrenamiento->EditValue = $this->Plan_Entrenamiento->displayValue($arwrk);
                    } else {
                        $this->Plan_Entrenamiento->EditValue = FormatNumber($this->Plan_Entrenamiento->CurrentValue, $this->Plan_Entrenamiento->formatPattern());
                    }
                }
            } else {
                $this->Plan_Entrenamiento->EditValue = null;
            }

            // Objetivo
            $this->Objetivo->setupEditAttributes();
            $this->Objetivo->EditValue = HtmlEncode($this->Objetivo->CurrentValue);
            $this->Objetivo->PlaceHolder = RemoveHtml($this->Objetivo->caption());

            // Fecha
            $this->Fecha->setupEditAttributes();
            $this->Fecha->EditValue = $this->Fecha->CurrentValue;
            $this->Fecha->EditValue = FormatDateTime($this->Fecha->EditValue, $this->Fecha->formatPattern());

            // Hora
            $this->Hora->setupEditAttributes();
            $this->Hora->EditValue = $this->Hora->CurrentValue;
            $this->Hora->EditValue = FormatDateTime($this->Hora->EditValue, $this->Hora->formatPattern());

            // Pago_Vencido
            $this->Pago_Vencido->setupEditAttributes();
            if (ConvertToBool($this->Pago_Vencido->CurrentValue)) {
                $this->Pago_Vencido->EditValue = $this->Pago_Vencido->tagCaption(1) != "" ? $this->Pago_Vencido->tagCaption(1) : "SI";
            } else {
                $this->Pago_Vencido->EditValue = $this->Pago_Vencido->tagCaption(2) != "" ? $this->Pago_Vencido->tagCaption(2) : "NO";
            }

            // Nota
            $this->Nota->setupEditAttributes();
            $this->Nota->EditValue = HtmlEncode($this->Nota->CurrentValue);
            $this->Nota->PlaceHolder = RemoveHtml($this->Nota->caption());

            // Anulado
            $this->Anulado->PlaceHolder = RemoveHtml($this->Anulado->caption());
            if (strval($this->Anulado->EditValue) != "" && is_numeric($this->Anulado->EditValue)) {
                $this->Anulado->EditValue = FormatNumber($this->Anulado->EditValue, null);
            }

            // Edit refer script

            // Cliente
            $this->Cliente->HrefValue = "";
            $this->Cliente->TooltipValue = "";

            // Plan_Entrenamiento
            $this->Plan_Entrenamiento->HrefValue = "";
            $this->Plan_Entrenamiento->TooltipValue = "";

            // Objetivo
            $this->Objetivo->HrefValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";
            $this->Fecha->TooltipValue = "";

            // Hora
            $this->Hora->HrefValue = "";
            $this->Hora->TooltipValue = "";

            // Pago_Vencido
            $this->Pago_Vencido->HrefValue = "";
            $this->Pago_Vencido->TooltipValue = "";

            // Nota
            $this->Nota->HrefValue = "";

            // Anulado
            $this->Anulado->HrefValue = "";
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
            if ($this->Plan_Entrenamiento->Visible && $this->Plan_Entrenamiento->Required) {
                if (!$this->Plan_Entrenamiento->IsDetailKey && EmptyValue($this->Plan_Entrenamiento->FormValue)) {
                    $this->Plan_Entrenamiento->addErrorMessage(str_replace("%s", $this->Plan_Entrenamiento->caption(), $this->Plan_Entrenamiento->RequiredErrorMessage));
                }
            }
            if ($this->Objetivo->Visible && $this->Objetivo->Required) {
                if (!$this->Objetivo->IsDetailKey && EmptyValue($this->Objetivo->FormValue)) {
                    $this->Objetivo->addErrorMessage(str_replace("%s", $this->Objetivo->caption(), $this->Objetivo->RequiredErrorMessage));
                }
            }
            if ($this->Fecha->Visible && $this->Fecha->Required) {
                if (!$this->Fecha->IsDetailKey && EmptyValue($this->Fecha->FormValue)) {
                    $this->Fecha->addErrorMessage(str_replace("%s", $this->Fecha->caption(), $this->Fecha->RequiredErrorMessage));
                }
            }
            if ($this->Hora->Visible && $this->Hora->Required) {
                if (!$this->Hora->IsDetailKey && EmptyValue($this->Hora->FormValue)) {
                    $this->Hora->addErrorMessage(str_replace("%s", $this->Hora->caption(), $this->Hora->RequiredErrorMessage));
                }
            }
            if ($this->Pago_Vencido->Visible && $this->Pago_Vencido->Required) {
                if ($this->Pago_Vencido->FormValue == "") {
                    $this->Pago_Vencido->addErrorMessage(str_replace("%s", $this->Pago_Vencido->caption(), $this->Pago_Vencido->RequiredErrorMessage));
                }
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

        // Objetivo
        $this->Objetivo->setDbValueDef($rsnew, $this->Objetivo->CurrentValue, $this->Objetivo->ReadOnly);

        // Nota
        $this->Nota->setDbValueDef($rsnew, $this->Nota->CurrentValue, $this->Nota->ReadOnly);

        // Anulado
        $tmpBool = $this->Anulado->CurrentValue;
        if ($tmpBool != "1" && $tmpBool != "0") {
            $tmpBool = !empty($tmpBool) ? "1" : "0";
        }
        $this->Anulado->setDbValueDef($rsnew, $tmpBool, $this->Anulado->ReadOnly);
        return $rsnew;
    }

    /**
     * Restore edit form from row
     * @param array $row Row
     */
    protected function restoreEditFormFromRow($row)
    {
        if (isset($row['Objetivo'])) { // Objetivo
            $this->Objetivo->CurrentValue = $row['Objetivo'];
        }
        if (isset($row['Nota'])) { // Nota
            $this->Nota->CurrentValue = $row['Nota'];
        }
        if (isset($row['Anulado'])) { // Anulado
            $this->Anulado->CurrentValue = $row['Anulado'];
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("RegistroDiarioList"), "", $this->TableVar, true);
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
                case "x_Contrato":
                    $lookupFilter = $fld->getSelectFilter(); // PHP
                    break;
                case "x_Plan_Entrenamiento":
                    break;
                case "x_Pago_Vencido":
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
        $xHoraSalida = $this->Hora_Salida->CurrentValue;
        if($xHoraSalida != "") {
            $url = "RegistroDiarioRg";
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
