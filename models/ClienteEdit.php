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
class ClienteEdit extends Cliente
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "ClienteEdit";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "ClienteEdit";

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
        $this->Cedula->setVisibility();
        $this->Nacionalidad->setVisibility();
        $this->Pais_Origen->setVisibility();
        $this->Fecha_Nacimiento->setVisibility();
        $this->Sexo->setVisibility();
        $this->Nombre->setVisibility();
        $this->Apellido->setVisibility();
        $this->Direccion_Hab->setVisibility();
        $this->Telefono->setVisibility();
        $this->Telefono2->setVisibility();
        $this->Peso_Inicial_Kilos->setVisibility();
        $this->Plan_Inicial->setVisibility();
        $this->Fecha_Inscripcion->setVisibility();
        $this->Fecha_Creacion->Visible = false;
        $this->Objetivo->setVisibility();
        $this->Activo->setVisibility();
        $this->Row_ID->Visible = false;
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Cliente';
        $this->TableName = 'Cliente';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-edit-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Cliente)
        if (!isset($GLOBALS["Cliente"]) || $GLOBALS["Cliente"]::class == PROJECT_NAMESPACE . "Cliente") {
            $GLOBALS["Cliente"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Cliente');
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
                        $result["view"] = SameString($pageName, "ClienteView"); // If View page, no primary button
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
            $key .= @$ar['Row_ID'];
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
            $this->Row_ID->Visible = false;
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
        $this->setupLookupOptions($this->Nacionalidad);
        $this->setupLookupOptions($this->Pais_Origen);
        $this->setupLookupOptions($this->Sexo);
        $this->setupLookupOptions($this->Plan_Inicial);
        $this->setupLookupOptions($this->Activo);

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
            if (($keyValue = Get("Row_ID") ?? Key(0) ?? Route(2)) !== null) {
                $this->Row_ID->setQueryStringValue($keyValue);
                $this->Row_ID->setOldValue($this->Row_ID->QueryStringValue);
            } elseif (Post("Row_ID") !== null) {
                $this->Row_ID->setFormValue(Post("Row_ID"));
                $this->Row_ID->setOldValue($this->Row_ID->FormValue);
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
                if (($keyValue = Get("Row_ID") ?? Route("Row_ID")) !== null) {
                    $this->Row_ID->setQueryStringValue($keyValue);
                    $loadByQuery = true;
                } else {
                    $this->Row_ID->CurrentValue = null;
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
                        $this->terminate("ClienteList"); // No matching record, return to list
                        return;
                    }

                // Set up detail parameters
                $this->setupDetailParms();
                break;
            case "update": // Update
                $returnUrl = $this->getViewUrl();
                if (GetPageName($returnUrl) == "ClienteList") {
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
                        if (GetPageName($returnUrl) != "ClienteList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "ClienteList"; // Return list page content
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

        // Check field name 'Cedula' first before field var 'x_Cedula'
        $val = $CurrentForm->hasValue("Cedula") ? $CurrentForm->getValue("Cedula") : $CurrentForm->getValue("x_Cedula");
        if (!$this->Cedula->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Cedula->Visible = false; // Disable update for API request
            } else {
                $this->Cedula->setFormValue($val);
            }
        }

        // Check field name 'Nacionalidad' first before field var 'x_Nacionalidad'
        $val = $CurrentForm->hasValue("Nacionalidad") ? $CurrentForm->getValue("Nacionalidad") : $CurrentForm->getValue("x_Nacionalidad");
        if (!$this->Nacionalidad->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Nacionalidad->Visible = false; // Disable update for API request
            } else {
                $this->Nacionalidad->setFormValue($val);
            }
        }

        // Check field name 'Pais_Origen' first before field var 'x_Pais_Origen'
        $val = $CurrentForm->hasValue("Pais_Origen") ? $CurrentForm->getValue("Pais_Origen") : $CurrentForm->getValue("x_Pais_Origen");
        if (!$this->Pais_Origen->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Pais_Origen->Visible = false; // Disable update for API request
            } else {
                $this->Pais_Origen->setFormValue($val);
            }
        }

        // Check field name 'Fecha_Nacimiento' first before field var 'x_Fecha_Nacimiento'
        $val = $CurrentForm->hasValue("Fecha_Nacimiento") ? $CurrentForm->getValue("Fecha_Nacimiento") : $CurrentForm->getValue("x_Fecha_Nacimiento");
        if (!$this->Fecha_Nacimiento->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Fecha_Nacimiento->Visible = false; // Disable update for API request
            } else {
                $this->Fecha_Nacimiento->setFormValue($val, true, $validate);
            }
            $this->Fecha_Nacimiento->CurrentValue = UnFormatDateTime($this->Fecha_Nacimiento->CurrentValue, $this->Fecha_Nacimiento->formatPattern());
        }

        // Check field name 'Sexo' first before field var 'x_Sexo'
        $val = $CurrentForm->hasValue("Sexo") ? $CurrentForm->getValue("Sexo") : $CurrentForm->getValue("x_Sexo");
        if (!$this->Sexo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Sexo->Visible = false; // Disable update for API request
            } else {
                $this->Sexo->setFormValue($val);
            }
        }

        // Check field name 'Nombre' first before field var 'x_Nombre'
        $val = $CurrentForm->hasValue("Nombre") ? $CurrentForm->getValue("Nombre") : $CurrentForm->getValue("x_Nombre");
        if (!$this->Nombre->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Nombre->Visible = false; // Disable update for API request
            } else {
                $this->Nombre->setFormValue($val);
            }
        }

        // Check field name 'Apellido' first before field var 'x_Apellido'
        $val = $CurrentForm->hasValue("Apellido") ? $CurrentForm->getValue("Apellido") : $CurrentForm->getValue("x_Apellido");
        if (!$this->Apellido->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Apellido->Visible = false; // Disable update for API request
            } else {
                $this->Apellido->setFormValue($val);
            }
        }

        // Check field name 'Direccion_Hab' first before field var 'x_Direccion_Hab'
        $val = $CurrentForm->hasValue("Direccion_Hab") ? $CurrentForm->getValue("Direccion_Hab") : $CurrentForm->getValue("x_Direccion_Hab");
        if (!$this->Direccion_Hab->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Direccion_Hab->Visible = false; // Disable update for API request
            } else {
                $this->Direccion_Hab->setFormValue($val);
            }
        }

        // Check field name 'Telefono' first before field var 'x_Telefono'
        $val = $CurrentForm->hasValue("Telefono") ? $CurrentForm->getValue("Telefono") : $CurrentForm->getValue("x_Telefono");
        if (!$this->Telefono->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Telefono->Visible = false; // Disable update for API request
            } else {
                $this->Telefono->setFormValue($val);
            }
        }

        // Check field name 'Telefono2' first before field var 'x_Telefono2'
        $val = $CurrentForm->hasValue("Telefono2") ? $CurrentForm->getValue("Telefono2") : $CurrentForm->getValue("x_Telefono2");
        if (!$this->Telefono2->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Telefono2->Visible = false; // Disable update for API request
            } else {
                $this->Telefono2->setFormValue($val);
            }
        }

        // Check field name 'Peso_Inicial_Kilos' first before field var 'x_Peso_Inicial_Kilos'
        $val = $CurrentForm->hasValue("Peso_Inicial_Kilos") ? $CurrentForm->getValue("Peso_Inicial_Kilos") : $CurrentForm->getValue("x_Peso_Inicial_Kilos");
        if (!$this->Peso_Inicial_Kilos->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Peso_Inicial_Kilos->Visible = false; // Disable update for API request
            } else {
                $this->Peso_Inicial_Kilos->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'Plan_Inicial' first before field var 'x_Plan_Inicial'
        $val = $CurrentForm->hasValue("Plan_Inicial") ? $CurrentForm->getValue("Plan_Inicial") : $CurrentForm->getValue("x_Plan_Inicial");
        if (!$this->Plan_Inicial->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Plan_Inicial->Visible = false; // Disable update for API request
            } else {
                $this->Plan_Inicial->setFormValue($val);
            }
        }

        // Check field name 'Fecha_Inscripcion' first before field var 'x_Fecha_Inscripcion'
        $val = $CurrentForm->hasValue("Fecha_Inscripcion") ? $CurrentForm->getValue("Fecha_Inscripcion") : $CurrentForm->getValue("x_Fecha_Inscripcion");
        if (!$this->Fecha_Inscripcion->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Fecha_Inscripcion->Visible = false; // Disable update for API request
            } else {
                $this->Fecha_Inscripcion->setFormValue($val, true, $validate);
            }
            $this->Fecha_Inscripcion->CurrentValue = UnFormatDateTime($this->Fecha_Inscripcion->CurrentValue, $this->Fecha_Inscripcion->formatPattern());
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

        // Check field name 'Activo' first before field var 'x_Activo'
        $val = $CurrentForm->hasValue("Activo") ? $CurrentForm->getValue("Activo") : $CurrentForm->getValue("x_Activo");
        if (!$this->Activo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Activo->Visible = false; // Disable update for API request
            } else {
                $this->Activo->setFormValue($val);
            }
        }

        // Check field name 'Row_ID' first before field var 'x_Row_ID'
        $val = $CurrentForm->hasValue("Row_ID") ? $CurrentForm->getValue("Row_ID") : $CurrentForm->getValue("x_Row_ID");
        if (!$this->Row_ID->IsDetailKey) {
            $this->Row_ID->setFormValue($val);
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Row_ID->CurrentValue = $this->Row_ID->FormValue;
        $this->Cedula->CurrentValue = $this->Cedula->FormValue;
        $this->Nacionalidad->CurrentValue = $this->Nacionalidad->FormValue;
        $this->Pais_Origen->CurrentValue = $this->Pais_Origen->FormValue;
        $this->Fecha_Nacimiento->CurrentValue = $this->Fecha_Nacimiento->FormValue;
        $this->Fecha_Nacimiento->CurrentValue = UnFormatDateTime($this->Fecha_Nacimiento->CurrentValue, $this->Fecha_Nacimiento->formatPattern());
        $this->Sexo->CurrentValue = $this->Sexo->FormValue;
        $this->Nombre->CurrentValue = $this->Nombre->FormValue;
        $this->Apellido->CurrentValue = $this->Apellido->FormValue;
        $this->Direccion_Hab->CurrentValue = $this->Direccion_Hab->FormValue;
        $this->Telefono->CurrentValue = $this->Telefono->FormValue;
        $this->Telefono2->CurrentValue = $this->Telefono2->FormValue;
        $this->Peso_Inicial_Kilos->CurrentValue = $this->Peso_Inicial_Kilos->FormValue;
        $this->Plan_Inicial->CurrentValue = $this->Plan_Inicial->FormValue;
        $this->Fecha_Inscripcion->CurrentValue = $this->Fecha_Inscripcion->FormValue;
        $this->Fecha_Inscripcion->CurrentValue = UnFormatDateTime($this->Fecha_Inscripcion->CurrentValue, $this->Fecha_Inscripcion->formatPattern());
        $this->Objetivo->CurrentValue = $this->Objetivo->FormValue;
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
        $this->Cedula->setDbValue($row['Cedula']);
        $this->Nacionalidad->setDbValue($row['Nacionalidad']);
        $this->Pais_Origen->setDbValue($row['Pais_Origen']);
        $this->Fecha_Nacimiento->setDbValue($row['Fecha_Nacimiento']);
        $this->Sexo->setDbValue($row['Sexo']);
        $this->Nombre->setDbValue($row['Nombre']);
        $this->Apellido->setDbValue($row['Apellido']);
        $this->Direccion_Hab->setDbValue($row['Direccion_Hab']);
        $this->Telefono->setDbValue($row['Telefono']);
        $this->Telefono2->setDbValue($row['Telefono2']);
        $this->Peso_Inicial_Kilos->setDbValue($row['Peso_Inicial_Kilos']);
        $this->Plan_Inicial->setDbValue($row['Plan_Inicial']);
        $this->Fecha_Inscripcion->setDbValue($row['Fecha_Inscripcion']);
        $this->Fecha_Creacion->setDbValue($row['Fecha_Creacion']);
        $this->Objetivo->setDbValue($row['Objetivo']);
        $this->Activo->setDbValue($row['Activo']);
        $this->Row_ID->setDbValue($row['Row_ID']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Cedula'] = $this->Cedula->DefaultValue;
        $row['Nacionalidad'] = $this->Nacionalidad->DefaultValue;
        $row['Pais_Origen'] = $this->Pais_Origen->DefaultValue;
        $row['Fecha_Nacimiento'] = $this->Fecha_Nacimiento->DefaultValue;
        $row['Sexo'] = $this->Sexo->DefaultValue;
        $row['Nombre'] = $this->Nombre->DefaultValue;
        $row['Apellido'] = $this->Apellido->DefaultValue;
        $row['Direccion_Hab'] = $this->Direccion_Hab->DefaultValue;
        $row['Telefono'] = $this->Telefono->DefaultValue;
        $row['Telefono2'] = $this->Telefono2->DefaultValue;
        $row['Peso_Inicial_Kilos'] = $this->Peso_Inicial_Kilos->DefaultValue;
        $row['Plan_Inicial'] = $this->Plan_Inicial->DefaultValue;
        $row['Fecha_Inscripcion'] = $this->Fecha_Inscripcion->DefaultValue;
        $row['Fecha_Creacion'] = $this->Fecha_Creacion->DefaultValue;
        $row['Objetivo'] = $this->Objetivo->DefaultValue;
        $row['Activo'] = $this->Activo->DefaultValue;
        $row['Row_ID'] = $this->Row_ID->DefaultValue;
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

        // Cedula
        $this->Cedula->RowCssClass = "row";

        // Nacionalidad
        $this->Nacionalidad->RowCssClass = "row";

        // Pais_Origen
        $this->Pais_Origen->RowCssClass = "row";

        // Fecha_Nacimiento
        $this->Fecha_Nacimiento->RowCssClass = "row";

        // Sexo
        $this->Sexo->RowCssClass = "row";

        // Nombre
        $this->Nombre->RowCssClass = "row";

        // Apellido
        $this->Apellido->RowCssClass = "row";

        // Direccion_Hab
        $this->Direccion_Hab->RowCssClass = "row";

        // Telefono
        $this->Telefono->RowCssClass = "row";

        // Telefono2
        $this->Telefono2->RowCssClass = "row";

        // Peso_Inicial_Kilos
        $this->Peso_Inicial_Kilos->RowCssClass = "row";

        // Plan_Inicial
        $this->Plan_Inicial->RowCssClass = "row";

        // Fecha_Inscripcion
        $this->Fecha_Inscripcion->RowCssClass = "row";

        // Fecha_Creacion
        $this->Fecha_Creacion->RowCssClass = "row";

        // Objetivo
        $this->Objetivo->RowCssClass = "row";

        // Activo
        $this->Activo->RowCssClass = "row";

        // Row_ID
        $this->Row_ID->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
            // Cedula
            $this->Cedula->ViewValue = $this->Cedula->CurrentValue;

            // Nacionalidad
            if (strval($this->Nacionalidad->CurrentValue) != "") {
                $this->Nacionalidad->ViewValue = $this->Nacionalidad->optionCaption($this->Nacionalidad->CurrentValue);
            } else {
                $this->Nacionalidad->ViewValue = null;
            }

            // Pais_Origen
            $curVal = strval($this->Pais_Origen->CurrentValue);
            if ($curVal != "") {
                $this->Pais_Origen->ViewValue = $this->Pais_Origen->lookupCacheOption($curVal);
                if ($this->Pais_Origen->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Pais_Origen->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Pais_Origen->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                    $sqlWrk = $this->Pais_Origen->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Pais_Origen->Lookup->renderViewRow($rswrk[0]);
                        $this->Pais_Origen->ViewValue = $this->Pais_Origen->displayValue($arwrk);
                    } else {
                        $this->Pais_Origen->ViewValue = FormatNumber($this->Pais_Origen->CurrentValue, $this->Pais_Origen->formatPattern());
                    }
                }
            } else {
                $this->Pais_Origen->ViewValue = null;
            }

            // Fecha_Nacimiento
            $this->Fecha_Nacimiento->ViewValue = $this->Fecha_Nacimiento->CurrentValue;
            $this->Fecha_Nacimiento->ViewValue = FormatDateTime($this->Fecha_Nacimiento->ViewValue, $this->Fecha_Nacimiento->formatPattern());

            // Sexo
            if (strval($this->Sexo->CurrentValue) != "") {
                $this->Sexo->ViewValue = $this->Sexo->optionCaption($this->Sexo->CurrentValue);
            } else {
                $this->Sexo->ViewValue = null;
            }

            // Nombre
            $this->Nombre->ViewValue = $this->Nombre->CurrentValue;

            // Apellido
            $this->Apellido->ViewValue = $this->Apellido->CurrentValue;

            // Direccion_Hab
            $this->Direccion_Hab->ViewValue = $this->Direccion_Hab->CurrentValue;

            // Telefono
            $this->Telefono->ViewValue = $this->Telefono->CurrentValue;

            // Telefono2
            $this->Telefono2->ViewValue = $this->Telefono2->CurrentValue;

            // Peso_Inicial_Kilos
            $this->Peso_Inicial_Kilos->ViewValue = $this->Peso_Inicial_Kilos->CurrentValue;
            $this->Peso_Inicial_Kilos->ViewValue = FormatNumber($this->Peso_Inicial_Kilos->ViewValue, $this->Peso_Inicial_Kilos->formatPattern());

            // Plan_Inicial
            $curVal = strval($this->Plan_Inicial->CurrentValue);
            if ($curVal != "") {
                $this->Plan_Inicial->ViewValue = $this->Plan_Inicial->lookupCacheOption($curVal);
                if ($this->Plan_Inicial->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Plan_Inicial->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $curVal, $this->Plan_Inicial->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                    $sqlWrk = $this->Plan_Inicial->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCache($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->Plan_Inicial->Lookup->renderViewRow($rswrk[0]);
                        $this->Plan_Inicial->ViewValue = $this->Plan_Inicial->displayValue($arwrk);
                    } else {
                        $this->Plan_Inicial->ViewValue = FormatNumber($this->Plan_Inicial->CurrentValue, $this->Plan_Inicial->formatPattern());
                    }
                }
            } else {
                $this->Plan_Inicial->ViewValue = null;
            }

            // Fecha_Inscripcion
            $this->Fecha_Inscripcion->ViewValue = $this->Fecha_Inscripcion->CurrentValue;
            $this->Fecha_Inscripcion->ViewValue = FormatDateTime($this->Fecha_Inscripcion->ViewValue, $this->Fecha_Inscripcion->formatPattern());

            // Fecha_Creacion
            $this->Fecha_Creacion->ViewValue = $this->Fecha_Creacion->CurrentValue;
            $this->Fecha_Creacion->ViewValue = FormatDateTime($this->Fecha_Creacion->ViewValue, $this->Fecha_Creacion->formatPattern());

            // Objetivo
            $this->Objetivo->ViewValue = $this->Objetivo->CurrentValue;

            // Activo
            if (ConvertToBool($this->Activo->CurrentValue)) {
                $this->Activo->ViewValue = $this->Activo->tagCaption(1) != "" ? $this->Activo->tagCaption(1) : "SI";
            } else {
                $this->Activo->ViewValue = $this->Activo->tagCaption(2) != "" ? $this->Activo->tagCaption(2) : "NO";
            }

            // Row_ID
            $this->Row_ID->ViewValue = $this->Row_ID->CurrentValue;

            // Cedula
            $this->Cedula->HrefValue = "";

            // Nacionalidad
            $this->Nacionalidad->HrefValue = "";

            // Pais_Origen
            $this->Pais_Origen->HrefValue = "";

            // Fecha_Nacimiento
            $this->Fecha_Nacimiento->HrefValue = "";

            // Sexo
            $this->Sexo->HrefValue = "";

            // Nombre
            $this->Nombre->HrefValue = "";

            // Apellido
            $this->Apellido->HrefValue = "";

            // Direccion_Hab
            $this->Direccion_Hab->HrefValue = "";

            // Telefono
            $this->Telefono->HrefValue = "";

            // Telefono2
            $this->Telefono2->HrefValue = "";

            // Peso_Inicial_Kilos
            $this->Peso_Inicial_Kilos->HrefValue = "";

            // Plan_Inicial
            $this->Plan_Inicial->HrefValue = "";

            // Fecha_Inscripcion
            $this->Fecha_Inscripcion->HrefValue = "";

            // Objetivo
            $this->Objetivo->HrefValue = "";

            // Activo
            $this->Activo->HrefValue = "";
        } elseif ($this->RowType == RowType::EDIT) {
            // Cedula
            $this->Cedula->setupEditAttributes();
            $this->Cedula->EditValue = $this->Cedula->CurrentValue;
            $this->Cedula->PlaceHolder = RemoveHtml($this->Cedula->caption());
            if (strval($this->Cedula->EditValue) != "" && is_numeric($this->Cedula->EditValue)) {
                $this->Cedula->EditValue = FormatNumber($this->Cedula->EditValue, null);
            }

            // Nacionalidad
            $this->Nacionalidad->setupEditAttributes();
            $this->Nacionalidad->EditValue = $this->Nacionalidad->options(true);
            $this->Nacionalidad->PlaceHolder = RemoveHtml($this->Nacionalidad->caption());

            // Pais_Origen
            $curVal = trim(strval($this->Pais_Origen->CurrentValue));
            if ($curVal != "") {
                $this->Pais_Origen->ViewValue = $this->Pais_Origen->lookupCacheOption($curVal);
            } else {
                $this->Pais_Origen->ViewValue = $this->Pais_Origen->Lookup !== null && is_array($this->Pais_Origen->lookupOptions()) && count($this->Pais_Origen->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Pais_Origen->ViewValue !== null) { // Load from cache
                $this->Pais_Origen->EditValue = array_values($this->Pais_Origen->lookupOptions());
                if ($this->Pais_Origen->ViewValue == "") {
                    $this->Pais_Origen->ViewValue = $Language->phrase("PleaseSelect");
                }
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Pais_Origen->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $this->Pais_Origen->CurrentValue, $this->Pais_Origen->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                }
                $sqlWrk = $this->Pais_Origen->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Pais_Origen->Lookup->renderViewRow($rswrk[0]);
                    $this->Pais_Origen->ViewValue = $this->Pais_Origen->displayValue($arwrk);
                } else {
                    $this->Pais_Origen->ViewValue = $Language->phrase("PleaseSelect");
                }
                $arwrk = $rswrk;
                $this->Pais_Origen->EditValue = $arwrk;
            }
            $this->Pais_Origen->PlaceHolder = RemoveHtml($this->Pais_Origen->caption());

            // Fecha_Nacimiento
            $this->Fecha_Nacimiento->setupEditAttributes();
            $this->Fecha_Nacimiento->EditValue = HtmlEncode(FormatDateTime($this->Fecha_Nacimiento->CurrentValue, $this->Fecha_Nacimiento->formatPattern()));
            $this->Fecha_Nacimiento->PlaceHolder = RemoveHtml($this->Fecha_Nacimiento->caption());

            // Sexo
            $this->Sexo->EditValue = $this->Sexo->options(false);
            $this->Sexo->PlaceHolder = RemoveHtml($this->Sexo->caption());

            // Nombre
            $this->Nombre->setupEditAttributes();
            if (!$this->Nombre->Raw) {
                $this->Nombre->CurrentValue = HtmlDecode($this->Nombre->CurrentValue);
            }
            $this->Nombre->EditValue = HtmlEncode($this->Nombre->CurrentValue);
            $this->Nombre->PlaceHolder = RemoveHtml($this->Nombre->caption());

            // Apellido
            $this->Apellido->setupEditAttributes();
            if (!$this->Apellido->Raw) {
                $this->Apellido->CurrentValue = HtmlDecode($this->Apellido->CurrentValue);
            }
            $this->Apellido->EditValue = HtmlEncode($this->Apellido->CurrentValue);
            $this->Apellido->PlaceHolder = RemoveHtml($this->Apellido->caption());

            // Direccion_Hab
            $this->Direccion_Hab->setupEditAttributes();
            $this->Direccion_Hab->EditValue = HtmlEncode($this->Direccion_Hab->CurrentValue);
            $this->Direccion_Hab->PlaceHolder = RemoveHtml($this->Direccion_Hab->caption());

            // Telefono
            $this->Telefono->setupEditAttributes();
            if (!$this->Telefono->Raw) {
                $this->Telefono->CurrentValue = HtmlDecode($this->Telefono->CurrentValue);
            }
            $this->Telefono->EditValue = HtmlEncode($this->Telefono->CurrentValue);
            $this->Telefono->PlaceHolder = RemoveHtml($this->Telefono->caption());

            // Telefono2
            $this->Telefono2->setupEditAttributes();
            if (!$this->Telefono2->Raw) {
                $this->Telefono2->CurrentValue = HtmlDecode($this->Telefono2->CurrentValue);
            }
            $this->Telefono2->EditValue = HtmlEncode($this->Telefono2->CurrentValue);
            $this->Telefono2->PlaceHolder = RemoveHtml($this->Telefono2->caption());

            // Peso_Inicial_Kilos
            $this->Peso_Inicial_Kilos->setupEditAttributes();
            $this->Peso_Inicial_Kilos->EditValue = $this->Peso_Inicial_Kilos->CurrentValue;
            $this->Peso_Inicial_Kilos->PlaceHolder = RemoveHtml($this->Peso_Inicial_Kilos->caption());
            if (strval($this->Peso_Inicial_Kilos->EditValue) != "" && is_numeric($this->Peso_Inicial_Kilos->EditValue)) {
                $this->Peso_Inicial_Kilos->EditValue = FormatNumber($this->Peso_Inicial_Kilos->EditValue, null);
            }

            // Plan_Inicial
            $curVal = trim(strval($this->Plan_Inicial->CurrentValue));
            if ($curVal != "") {
                $this->Plan_Inicial->ViewValue = $this->Plan_Inicial->lookupCacheOption($curVal);
            } else {
                $this->Plan_Inicial->ViewValue = $this->Plan_Inicial->Lookup !== null && is_array($this->Plan_Inicial->lookupOptions()) && count($this->Plan_Inicial->lookupOptions()) > 0 ? $curVal : null;
            }
            if ($this->Plan_Inicial->ViewValue !== null) { // Load from cache
                $this->Plan_Inicial->EditValue = array_values($this->Plan_Inicial->lookupOptions());
                if ($this->Plan_Inicial->ViewValue == "") {
                    $this->Plan_Inicial->ViewValue = $Language->phrase("PleaseSelect");
                }
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = SearchFilter($this->Plan_Inicial->Lookup->getTable()->Fields["Codigo"]->searchExpression(), "=", $this->Plan_Inicial->CurrentValue, $this->Plan_Inicial->Lookup->getTable()->Fields["Codigo"]->searchDataType(), "");
                }
                $sqlWrk = $this->Plan_Inicial->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCache($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->Plan_Inicial->Lookup->renderViewRow($rswrk[0]);
                    $this->Plan_Inicial->ViewValue = $this->Plan_Inicial->displayValue($arwrk);
                } else {
                    $this->Plan_Inicial->ViewValue = $Language->phrase("PleaseSelect");
                }
                $arwrk = $rswrk;
                $this->Plan_Inicial->EditValue = $arwrk;
            }
            $this->Plan_Inicial->PlaceHolder = RemoveHtml($this->Plan_Inicial->caption());

            // Fecha_Inscripcion
            $this->Fecha_Inscripcion->setupEditAttributes();
            $this->Fecha_Inscripcion->EditValue = HtmlEncode(FormatDateTime($this->Fecha_Inscripcion->CurrentValue, $this->Fecha_Inscripcion->formatPattern()));
            $this->Fecha_Inscripcion->PlaceHolder = RemoveHtml($this->Fecha_Inscripcion->caption());

            // Objetivo
            $this->Objetivo->setupEditAttributes();
            $this->Objetivo->EditValue = HtmlEncode($this->Objetivo->CurrentValue);
            $this->Objetivo->PlaceHolder = RemoveHtml($this->Objetivo->caption());

            // Activo
            $this->Activo->EditValue = $this->Activo->options(false);
            $this->Activo->PlaceHolder = RemoveHtml($this->Activo->caption());

            // Edit refer script

            // Cedula
            $this->Cedula->HrefValue = "";

            // Nacionalidad
            $this->Nacionalidad->HrefValue = "";

            // Pais_Origen
            $this->Pais_Origen->HrefValue = "";

            // Fecha_Nacimiento
            $this->Fecha_Nacimiento->HrefValue = "";

            // Sexo
            $this->Sexo->HrefValue = "";

            // Nombre
            $this->Nombre->HrefValue = "";

            // Apellido
            $this->Apellido->HrefValue = "";

            // Direccion_Hab
            $this->Direccion_Hab->HrefValue = "";

            // Telefono
            $this->Telefono->HrefValue = "";

            // Telefono2
            $this->Telefono2->HrefValue = "";

            // Peso_Inicial_Kilos
            $this->Peso_Inicial_Kilos->HrefValue = "";

            // Plan_Inicial
            $this->Plan_Inicial->HrefValue = "";

            // Fecha_Inscripcion
            $this->Fecha_Inscripcion->HrefValue = "";

            // Objetivo
            $this->Objetivo->HrefValue = "";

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
            if ($this->Cedula->Visible && $this->Cedula->Required) {
                if (!$this->Cedula->IsDetailKey && EmptyValue($this->Cedula->FormValue)) {
                    $this->Cedula->addErrorMessage(str_replace("%s", $this->Cedula->caption(), $this->Cedula->RequiredErrorMessage));
                }
            }
            if ($this->Nacionalidad->Visible && $this->Nacionalidad->Required) {
                if (!$this->Nacionalidad->IsDetailKey && EmptyValue($this->Nacionalidad->FormValue)) {
                    $this->Nacionalidad->addErrorMessage(str_replace("%s", $this->Nacionalidad->caption(), $this->Nacionalidad->RequiredErrorMessage));
                }
            }
            if ($this->Pais_Origen->Visible && $this->Pais_Origen->Required) {
                if (!$this->Pais_Origen->IsDetailKey && EmptyValue($this->Pais_Origen->FormValue)) {
                    $this->Pais_Origen->addErrorMessage(str_replace("%s", $this->Pais_Origen->caption(), $this->Pais_Origen->RequiredErrorMessage));
                }
            }
            if ($this->Fecha_Nacimiento->Visible && $this->Fecha_Nacimiento->Required) {
                if (!$this->Fecha_Nacimiento->IsDetailKey && EmptyValue($this->Fecha_Nacimiento->FormValue)) {
                    $this->Fecha_Nacimiento->addErrorMessage(str_replace("%s", $this->Fecha_Nacimiento->caption(), $this->Fecha_Nacimiento->RequiredErrorMessage));
                }
            }
            if (!CheckDate($this->Fecha_Nacimiento->FormValue, $this->Fecha_Nacimiento->formatPattern())) {
                $this->Fecha_Nacimiento->addErrorMessage($this->Fecha_Nacimiento->getErrorMessage(false));
            }
            if ($this->Sexo->Visible && $this->Sexo->Required) {
                if ($this->Sexo->FormValue == "") {
                    $this->Sexo->addErrorMessage(str_replace("%s", $this->Sexo->caption(), $this->Sexo->RequiredErrorMessage));
                }
            }
            if ($this->Nombre->Visible && $this->Nombre->Required) {
                if (!$this->Nombre->IsDetailKey && EmptyValue($this->Nombre->FormValue)) {
                    $this->Nombre->addErrorMessage(str_replace("%s", $this->Nombre->caption(), $this->Nombre->RequiredErrorMessage));
                }
            }
            if ($this->Apellido->Visible && $this->Apellido->Required) {
                if (!$this->Apellido->IsDetailKey && EmptyValue($this->Apellido->FormValue)) {
                    $this->Apellido->addErrorMessage(str_replace("%s", $this->Apellido->caption(), $this->Apellido->RequiredErrorMessage));
                }
            }
            if ($this->Direccion_Hab->Visible && $this->Direccion_Hab->Required) {
                if (!$this->Direccion_Hab->IsDetailKey && EmptyValue($this->Direccion_Hab->FormValue)) {
                    $this->Direccion_Hab->addErrorMessage(str_replace("%s", $this->Direccion_Hab->caption(), $this->Direccion_Hab->RequiredErrorMessage));
                }
            }
            if ($this->Telefono->Visible && $this->Telefono->Required) {
                if (!$this->Telefono->IsDetailKey && EmptyValue($this->Telefono->FormValue)) {
                    $this->Telefono->addErrorMessage(str_replace("%s", $this->Telefono->caption(), $this->Telefono->RequiredErrorMessage));
                }
            }
            if ($this->Telefono2->Visible && $this->Telefono2->Required) {
                if (!$this->Telefono2->IsDetailKey && EmptyValue($this->Telefono2->FormValue)) {
                    $this->Telefono2->addErrorMessage(str_replace("%s", $this->Telefono2->caption(), $this->Telefono2->RequiredErrorMessage));
                }
            }
            if ($this->Peso_Inicial_Kilos->Visible && $this->Peso_Inicial_Kilos->Required) {
                if (!$this->Peso_Inicial_Kilos->IsDetailKey && EmptyValue($this->Peso_Inicial_Kilos->FormValue)) {
                    $this->Peso_Inicial_Kilos->addErrorMessage(str_replace("%s", $this->Peso_Inicial_Kilos->caption(), $this->Peso_Inicial_Kilos->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Peso_Inicial_Kilos->FormValue)) {
                $this->Peso_Inicial_Kilos->addErrorMessage($this->Peso_Inicial_Kilos->getErrorMessage(false));
            }
            if ($this->Plan_Inicial->Visible && $this->Plan_Inicial->Required) {
                if (!$this->Plan_Inicial->IsDetailKey && EmptyValue($this->Plan_Inicial->FormValue)) {
                    $this->Plan_Inicial->addErrorMessage(str_replace("%s", $this->Plan_Inicial->caption(), $this->Plan_Inicial->RequiredErrorMessage));
                }
            }
            if ($this->Fecha_Inscripcion->Visible && $this->Fecha_Inscripcion->Required) {
                if (!$this->Fecha_Inscripcion->IsDetailKey && EmptyValue($this->Fecha_Inscripcion->FormValue)) {
                    $this->Fecha_Inscripcion->addErrorMessage(str_replace("%s", $this->Fecha_Inscripcion->caption(), $this->Fecha_Inscripcion->RequiredErrorMessage));
                }
            }
            if (!CheckDate($this->Fecha_Inscripcion->FormValue, $this->Fecha_Inscripcion->formatPattern())) {
                $this->Fecha_Inscripcion->addErrorMessage($this->Fecha_Inscripcion->getErrorMessage(false));
            }
            if ($this->Objetivo->Visible && $this->Objetivo->Required) {
                if (!$this->Objetivo->IsDetailKey && EmptyValue($this->Objetivo->FormValue)) {
                    $this->Objetivo->addErrorMessage(str_replace("%s", $this->Objetivo->caption(), $this->Objetivo->RequiredErrorMessage));
                }
            }
            if ($this->Activo->Visible && $this->Activo->Required) {
                if ($this->Activo->FormValue == "") {
                    $this->Activo->addErrorMessage(str_replace("%s", $this->Activo->caption(), $this->Activo->RequiredErrorMessage));
                }
            }

        // Validate detail grid
        $detailTblVar = explode(",", $this->getCurrentDetailTable());
        $detailPage = Container("DocumentosGrid");
        if (in_array("Documentos", $detailTblVar) && $detailPage->DetailEdit) {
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
            $detailPage = Container("DocumentosGrid");
            if (in_array("Documentos", $detailTblVar) && $detailPage->DetailEdit && $editRow) {
                $Security->loadCurrentUserLevel($this->ProjectID . "Documentos"); // Load user level of detail table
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

        // Cedula
        $this->Cedula->setDbValueDef($rsnew, $this->Cedula->CurrentValue, $this->Cedula->ReadOnly);

        // Nacionalidad
        $this->Nacionalidad->setDbValueDef($rsnew, $this->Nacionalidad->CurrentValue, $this->Nacionalidad->ReadOnly);

        // Pais_Origen
        $this->Pais_Origen->setDbValueDef($rsnew, $this->Pais_Origen->CurrentValue, $this->Pais_Origen->ReadOnly);

        // Fecha_Nacimiento
        $this->Fecha_Nacimiento->setDbValueDef($rsnew, UnFormatDateTime($this->Fecha_Nacimiento->CurrentValue, $this->Fecha_Nacimiento->formatPattern()), $this->Fecha_Nacimiento->ReadOnly);

        // Sexo
        $this->Sexo->setDbValueDef($rsnew, $this->Sexo->CurrentValue, $this->Sexo->ReadOnly);

        // Nombre
        $this->Nombre->setDbValueDef($rsnew, $this->Nombre->CurrentValue, $this->Nombre->ReadOnly);

        // Apellido
        $this->Apellido->setDbValueDef($rsnew, $this->Apellido->CurrentValue, $this->Apellido->ReadOnly);

        // Direccion_Hab
        $this->Direccion_Hab->setDbValueDef($rsnew, $this->Direccion_Hab->CurrentValue, $this->Direccion_Hab->ReadOnly);

        // Telefono
        $this->Telefono->setDbValueDef($rsnew, $this->Telefono->CurrentValue, $this->Telefono->ReadOnly);

        // Telefono2
        $this->Telefono2->setDbValueDef($rsnew, $this->Telefono2->CurrentValue, $this->Telefono2->ReadOnly);

        // Peso_Inicial_Kilos
        $this->Peso_Inicial_Kilos->setDbValueDef($rsnew, $this->Peso_Inicial_Kilos->CurrentValue, $this->Peso_Inicial_Kilos->ReadOnly);

        // Plan_Inicial
        $this->Plan_Inicial->setDbValueDef($rsnew, $this->Plan_Inicial->CurrentValue, $this->Plan_Inicial->ReadOnly);

        // Fecha_Inscripcion
        $this->Fecha_Inscripcion->setDbValueDef($rsnew, UnFormatDateTime($this->Fecha_Inscripcion->CurrentValue, $this->Fecha_Inscripcion->formatPattern()), $this->Fecha_Inscripcion->ReadOnly);

        // Objetivo
        $this->Objetivo->setDbValueDef($rsnew, $this->Objetivo->CurrentValue, $this->Objetivo->ReadOnly);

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
        if (isset($row['Cedula'])) { // Cedula
            $this->Cedula->CurrentValue = $row['Cedula'];
        }
        if (isset($row['Nacionalidad'])) { // Nacionalidad
            $this->Nacionalidad->CurrentValue = $row['Nacionalidad'];
        }
        if (isset($row['Pais_Origen'])) { // Pais_Origen
            $this->Pais_Origen->CurrentValue = $row['Pais_Origen'];
        }
        if (isset($row['Fecha_Nacimiento'])) { // Fecha_Nacimiento
            $this->Fecha_Nacimiento->CurrentValue = $row['Fecha_Nacimiento'];
        }
        if (isset($row['Sexo'])) { // Sexo
            $this->Sexo->CurrentValue = $row['Sexo'];
        }
        if (isset($row['Nombre'])) { // Nombre
            $this->Nombre->CurrentValue = $row['Nombre'];
        }
        if (isset($row['Apellido'])) { // Apellido
            $this->Apellido->CurrentValue = $row['Apellido'];
        }
        if (isset($row['Direccion_Hab'])) { // Direccion_Hab
            $this->Direccion_Hab->CurrentValue = $row['Direccion_Hab'];
        }
        if (isset($row['Telefono'])) { // Telefono
            $this->Telefono->CurrentValue = $row['Telefono'];
        }
        if (isset($row['Telefono2'])) { // Telefono2
            $this->Telefono2->CurrentValue = $row['Telefono2'];
        }
        if (isset($row['Peso_Inicial_Kilos'])) { // Peso_Inicial_Kilos
            $this->Peso_Inicial_Kilos->CurrentValue = $row['Peso_Inicial_Kilos'];
        }
        if (isset($row['Plan_Inicial'])) { // Plan_Inicial
            $this->Plan_Inicial->CurrentValue = $row['Plan_Inicial'];
        }
        if (isset($row['Fecha_Inscripcion'])) { // Fecha_Inscripcion
            $this->Fecha_Inscripcion->CurrentValue = $row['Fecha_Inscripcion'];
        }
        if (isset($row['Objetivo'])) { // Objetivo
            $this->Objetivo->CurrentValue = $row['Objetivo'];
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
            if (in_array("Documentos", $detailTblVar)) {
                $detailPageObj = Container("DocumentosGrid");
                if ($detailPageObj->DetailEdit) {
                    $detailPageObj->EventCancelled = $this->EventCancelled;
                    $detailPageObj->CurrentMode = "edit";
                    $detailPageObj->CurrentAction = "gridedit";

                    // Save current master table to detail table
                    $detailPageObj->setCurrentMasterTable($this->TableVar);
                    $detailPageObj->setStartRecordNumber(1);
                    $detailPageObj->Cliente->IsDetailKey = true;
                    $detailPageObj->Cliente->CurrentValue = $this->Row_ID->CurrentValue;
                    $detailPageObj->Cliente->setSessionValue($detailPageObj->Cliente->CurrentValue);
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
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ClienteList"), "", $this->TableVar, true);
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
                case "x_Nacionalidad":
                    break;
                case "x_Pais_Origen":
                    break;
                case "x_Sexo":
                    break;
                case "x_Plan_Inicial":
                    break;
                case "x_Activo":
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
