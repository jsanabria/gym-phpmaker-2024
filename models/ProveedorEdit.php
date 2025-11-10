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
class ProveedorEdit extends Proveedor
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "ProveedorEdit";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "ProveedorEdit";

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
        $this->Tipo->setVisibility();
        $this->Rif->setVisibility();
        $this->Nombre->setVisibility();
        $this->Direccion->setVisibility();
        $this->Telefono->setVisibility();
        $this->Telefono2->setVisibility();
        $this->Fecha_Creacion->Visible = false;
        $this->Activo->setVisibility();
        $this->Row_ID->Visible = false;
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Proveedor';
        $this->TableName = 'Proveedor';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-desktop-table ew-edit-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Proveedor)
        if (!isset($GLOBALS["Proveedor"]) || $GLOBALS["Proveedor"]::class == PROJECT_NAMESPACE . "Proveedor") {
            $GLOBALS["Proveedor"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Proveedor');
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
                        $result["view"] = SameString($pageName, "ProveedorView"); // If View page, no primary button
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
        $this->setupLookupOptions($this->Tipo);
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
                        $this->terminate("ProveedorList"); // No matching record, return to list
                        return;
                    }
                break;
            case "update": // Update
                $returnUrl = $this->getReturnUrl();
                if (GetPageName($returnUrl) == "ProveedorList") {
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
                        if (GetPageName($returnUrl) != "ProveedorList") {
                            Container("app.flash")->addMessage("Return-Url", $returnUrl); // Save return URL
                            $returnUrl = "ProveedorList"; // Return list page content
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

        // Check field name 'Tipo' first before field var 'x_Tipo'
        $val = $CurrentForm->hasValue("Tipo") ? $CurrentForm->getValue("Tipo") : $CurrentForm->getValue("x_Tipo");
        if (!$this->Tipo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Tipo->Visible = false; // Disable update for API request
            } else {
                $this->Tipo->setFormValue($val);
            }
        }

        // Check field name 'Rif' first before field var 'x_Rif'
        $val = $CurrentForm->hasValue("Rif") ? $CurrentForm->getValue("Rif") : $CurrentForm->getValue("x_Rif");
        if (!$this->Rif->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Rif->Visible = false; // Disable update for API request
            } else {
                $this->Rif->setFormValue($val, true, $validate);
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

        // Check field name 'Direccion' first before field var 'x_Direccion'
        $val = $CurrentForm->hasValue("Direccion") ? $CurrentForm->getValue("Direccion") : $CurrentForm->getValue("x_Direccion");
        if (!$this->Direccion->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Direccion->Visible = false; // Disable update for API request
            } else {
                $this->Direccion->setFormValue($val);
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
        $this->Tipo->CurrentValue = $this->Tipo->FormValue;
        $this->Rif->CurrentValue = $this->Rif->FormValue;
        $this->Nombre->CurrentValue = $this->Nombre->FormValue;
        $this->Direccion->CurrentValue = $this->Direccion->FormValue;
        $this->Telefono->CurrentValue = $this->Telefono->FormValue;
        $this->Telefono2->CurrentValue = $this->Telefono2->FormValue;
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
        $this->Tipo->setDbValue($row['Tipo']);
        $this->Rif->setDbValue($row['Rif']);
        $this->Nombre->setDbValue($row['Nombre']);
        $this->Direccion->setDbValue($row['Direccion']);
        $this->Telefono->setDbValue($row['Telefono']);
        $this->Telefono2->setDbValue($row['Telefono2']);
        $this->Fecha_Creacion->setDbValue($row['Fecha_Creacion']);
        $this->Activo->setDbValue($row['Activo']);
        $this->Row_ID->setDbValue($row['Row_ID']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Tipo'] = $this->Tipo->DefaultValue;
        $row['Rif'] = $this->Rif->DefaultValue;
        $row['Nombre'] = $this->Nombre->DefaultValue;
        $row['Direccion'] = $this->Direccion->DefaultValue;
        $row['Telefono'] = $this->Telefono->DefaultValue;
        $row['Telefono2'] = $this->Telefono2->DefaultValue;
        $row['Fecha_Creacion'] = $this->Fecha_Creacion->DefaultValue;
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

        // Tipo
        $this->Tipo->RowCssClass = "row";

        // Rif
        $this->Rif->RowCssClass = "row";

        // Nombre
        $this->Nombre->RowCssClass = "row";

        // Direccion
        $this->Direccion->RowCssClass = "row";

        // Telefono
        $this->Telefono->RowCssClass = "row";

        // Telefono2
        $this->Telefono2->RowCssClass = "row";

        // Fecha_Creacion
        $this->Fecha_Creacion->RowCssClass = "row";

        // Activo
        $this->Activo->RowCssClass = "row";

        // Row_ID
        $this->Row_ID->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
            // Tipo
            if (strval($this->Tipo->CurrentValue) != "") {
                $this->Tipo->ViewValue = $this->Tipo->optionCaption($this->Tipo->CurrentValue);
            } else {
                $this->Tipo->ViewValue = null;
            }

            // Rif
            $this->Rif->ViewValue = $this->Rif->CurrentValue;
            $this->Rif->ViewValue = FormatNumber($this->Rif->ViewValue, $this->Rif->formatPattern());

            // Nombre
            $this->Nombre->ViewValue = $this->Nombre->CurrentValue;

            // Direccion
            $this->Direccion->ViewValue = $this->Direccion->CurrentValue;

            // Telefono
            $this->Telefono->ViewValue = $this->Telefono->CurrentValue;

            // Telefono2
            $this->Telefono2->ViewValue = $this->Telefono2->CurrentValue;

            // Fecha_Creacion
            $this->Fecha_Creacion->ViewValue = $this->Fecha_Creacion->CurrentValue;
            $this->Fecha_Creacion->ViewValue = FormatDateTime($this->Fecha_Creacion->ViewValue, $this->Fecha_Creacion->formatPattern());

            // Activo
            if (ConvertToBool($this->Activo->CurrentValue)) {
                $this->Activo->ViewValue = $this->Activo->tagCaption(1) != "" ? $this->Activo->tagCaption(1) : "SI";
            } else {
                $this->Activo->ViewValue = $this->Activo->tagCaption(2) != "" ? $this->Activo->tagCaption(2) : "No";
            }

            // Row_ID
            $this->Row_ID->ViewValue = $this->Row_ID->CurrentValue;

            // Tipo
            $this->Tipo->HrefValue = "";

            // Rif
            $this->Rif->HrefValue = "";

            // Nombre
            $this->Nombre->HrefValue = "";

            // Direccion
            $this->Direccion->HrefValue = "";

            // Telefono
            $this->Telefono->HrefValue = "";

            // Telefono2
            $this->Telefono2->HrefValue = "";

            // Activo
            $this->Activo->HrefValue = "";
        } elseif ($this->RowType == RowType::EDIT) {
            // Tipo
            $this->Tipo->setupEditAttributes();
            $this->Tipo->EditValue = $this->Tipo->options(true);
            $this->Tipo->PlaceHolder = RemoveHtml($this->Tipo->caption());

            // Rif
            $this->Rif->setupEditAttributes();
            $this->Rif->EditValue = $this->Rif->CurrentValue;
            $this->Rif->PlaceHolder = RemoveHtml($this->Rif->caption());
            if (strval($this->Rif->EditValue) != "" && is_numeric($this->Rif->EditValue)) {
                $this->Rif->EditValue = FormatNumber($this->Rif->EditValue, null);
            }

            // Nombre
            $this->Nombre->setupEditAttributes();
            if (!$this->Nombre->Raw) {
                $this->Nombre->CurrentValue = HtmlDecode($this->Nombre->CurrentValue);
            }
            $this->Nombre->EditValue = HtmlEncode($this->Nombre->CurrentValue);
            $this->Nombre->PlaceHolder = RemoveHtml($this->Nombre->caption());

            // Direccion
            $this->Direccion->setupEditAttributes();
            if (!$this->Direccion->Raw) {
                $this->Direccion->CurrentValue = HtmlDecode($this->Direccion->CurrentValue);
            }
            $this->Direccion->EditValue = HtmlEncode($this->Direccion->CurrentValue);
            $this->Direccion->PlaceHolder = RemoveHtml($this->Direccion->caption());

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

            // Activo
            $this->Activo->EditValue = $this->Activo->options(false);
            $this->Activo->PlaceHolder = RemoveHtml($this->Activo->caption());

            // Edit refer script

            // Tipo
            $this->Tipo->HrefValue = "";

            // Rif
            $this->Rif->HrefValue = "";

            // Nombre
            $this->Nombre->HrefValue = "";

            // Direccion
            $this->Direccion->HrefValue = "";

            // Telefono
            $this->Telefono->HrefValue = "";

            // Telefono2
            $this->Telefono2->HrefValue = "";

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
            if ($this->Tipo->Visible && $this->Tipo->Required) {
                if (!$this->Tipo->IsDetailKey && EmptyValue($this->Tipo->FormValue)) {
                    $this->Tipo->addErrorMessage(str_replace("%s", $this->Tipo->caption(), $this->Tipo->RequiredErrorMessage));
                }
            }
            if ($this->Rif->Visible && $this->Rif->Required) {
                if (!$this->Rif->IsDetailKey && EmptyValue($this->Rif->FormValue)) {
                    $this->Rif->addErrorMessage(str_replace("%s", $this->Rif->caption(), $this->Rif->RequiredErrorMessage));
                }
            }
            if (!CheckNumber($this->Rif->FormValue)) {
                $this->Rif->addErrorMessage($this->Rif->getErrorMessage(false));
            }
            if ($this->Nombre->Visible && $this->Nombre->Required) {
                if (!$this->Nombre->IsDetailKey && EmptyValue($this->Nombre->FormValue)) {
                    $this->Nombre->addErrorMessage(str_replace("%s", $this->Nombre->caption(), $this->Nombre->RequiredErrorMessage));
                }
            }
            if ($this->Direccion->Visible && $this->Direccion->Required) {
                if (!$this->Direccion->IsDetailKey && EmptyValue($this->Direccion->FormValue)) {
                    $this->Direccion->addErrorMessage(str_replace("%s", $this->Direccion->caption(), $this->Direccion->RequiredErrorMessage));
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
            if ($this->Activo->Visible && $this->Activo->Required) {
                if ($this->Activo->FormValue == "") {
                    $this->Activo->addErrorMessage(str_replace("%s", $this->Activo->caption(), $this->Activo->RequiredErrorMessage));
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

        // Tipo
        $this->Tipo->setDbValueDef($rsnew, $this->Tipo->CurrentValue, $this->Tipo->ReadOnly);

        // Rif
        $this->Rif->setDbValueDef($rsnew, $this->Rif->CurrentValue, $this->Rif->ReadOnly);

        // Nombre
        $this->Nombre->setDbValueDef($rsnew, $this->Nombre->CurrentValue, $this->Nombre->ReadOnly);

        // Direccion
        $this->Direccion->setDbValueDef($rsnew, $this->Direccion->CurrentValue, $this->Direccion->ReadOnly);

        // Telefono
        $this->Telefono->setDbValueDef($rsnew, $this->Telefono->CurrentValue, $this->Telefono->ReadOnly);

        // Telefono2
        $this->Telefono2->setDbValueDef($rsnew, $this->Telefono2->CurrentValue, $this->Telefono2->ReadOnly);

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
        if (isset($row['Tipo'])) { // Tipo
            $this->Tipo->CurrentValue = $row['Tipo'];
        }
        if (isset($row['Rif'])) { // Rif
            $this->Rif->CurrentValue = $row['Rif'];
        }
        if (isset($row['Nombre'])) { // Nombre
            $this->Nombre->CurrentValue = $row['Nombre'];
        }
        if (isset($row['Direccion'])) { // Direccion
            $this->Direccion->CurrentValue = $row['Direccion'];
        }
        if (isset($row['Telefono'])) { // Telefono
            $this->Telefono->CurrentValue = $row['Telefono'];
        }
        if (isset($row['Telefono2'])) { // Telefono2
            $this->Telefono2->CurrentValue = $row['Telefono2'];
        }
        if (isset($row['Activo'])) { // Activo
            $this->Activo->CurrentValue = $row['Activo'];
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ProveedorList"), "", $this->TableVar, true);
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
                case "x_Tipo":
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
