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
class ClienteList extends Cliente
{
    use MessagesTrait;

    // Page ID
    public $PageID = "list";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "ClienteList";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Grid form hidden field names
    public $FormName = "fClientelist";
    public $FormActionName = "";
    public $FormBlankRowName = "";
    public $FormKeyCountName = "";

    // CSS class/style
    public $CurrentPageName = "ClienteList";

    // Page URLs
    public $AddUrl;
    public $EditUrl;
    public $DeleteUrl;
    public $ViewUrl;
    public $CopyUrl;
    public $ListUrl;

    // Update URLs
    public $InlineAddUrl;
    public $InlineCopyUrl;
    public $InlineEditUrl;
    public $GridAddUrl;
    public $GridEditUrl;
    public $MultiEditUrl;
    public $MultiDeleteUrl;
    public $MultiUpdateUrl;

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
        $this->Fecha_Nacimiento->Visible = false;
        $this->Sexo->setVisibility();
        $this->Nombre->setVisibility();
        $this->Apellido->setVisibility();
        $this->Direccion_Hab->Visible = false;
        $this->Telefono->setVisibility();
        $this->Telefono2->Visible = false;
        $this->Peso_Inicial_Kilos->Visible = false;
        $this->Plan_Inicial->setVisibility();
        $this->Fecha_Inscripcion->Visible = false;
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
        $this->FormActionName = Config("FORM_ROW_ACTION_NAME");
        $this->FormBlankRowName = Config("FORM_BLANK_ROW_NAME");
        $this->FormKeyCountName = Config("FORM_KEY_COUNT_NAME");
        $this->TableVar = 'Cliente';
        $this->TableName = 'Cliente';

        // Table CSS class
        $this->TableClass = "table table-bordered table-hover table-sm ew-table";

        // CSS class name as context
        $this->ContextClass = CheckClassName($this->TableVar);
        AppendClass($this->TableGridClass, $this->ContextClass);

        // Fixed header table
        if (!$this->UseCustomTemplate) {
            $this->setFixedHeaderTable(Config("USE_FIXED_HEADER_TABLE"), Config("FIXED_HEADER_TABLE_HEIGHT"));
        }

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Cliente)
        if (!isset($GLOBALS["Cliente"]) || $GLOBALS["Cliente"]::class == PROJECT_NAMESPACE . "Cliente") {
            $GLOBALS["Cliente"] = &$this;
        }

        // Page URL
        $pageUrl = $this->pageUrl(false);

        // Initialize URLs
        $this->AddUrl = "ClienteAdd?" . Config("TABLE_SHOW_DETAIL") . "=";
        $this->InlineAddUrl = $pageUrl . "action=add";
        $this->GridAddUrl = $pageUrl . "action=gridadd";
        $this->GridEditUrl = $pageUrl . "action=gridedit";
        $this->MultiEditUrl = $pageUrl . "action=multiedit";
        $this->MultiDeleteUrl = "ClienteDelete";
        $this->MultiUpdateUrl = "ClienteUpdate";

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

        // List options
        $this->ListOptions = new ListOptions(Tag: "td", TableVar: $this->TableVar);

        // Export options
        $this->ExportOptions = new ListOptions(TagClassName: "ew-export-option");

        // Import options
        $this->ImportOptions = new ListOptions(TagClassName: "ew-import-option");

        // Other options
        $this->OtherOptions = new ListOptionsArray();

        // Grid-Add/Edit
        $this->OtherOptions["addedit"] = new ListOptions(
            TagClassName: "ew-add-edit-option",
            UseDropDownButton: false,
            DropDownButtonPhrase: $Language->phrase("ButtonAddEdit"),
            UseButtonGroup: true
        );

        // Detail tables
        $this->OtherOptions["detail"] = new ListOptions(TagClassName: "ew-detail-option");
        // Actions
        $this->OtherOptions["action"] = new ListOptions(TagClassName: "ew-action-option");

        // Column visibility
        $this->OtherOptions["column"] = new ListOptions(
            TableVar: $this->TableVar,
            TagClassName: "ew-column-option",
            ButtonGroupClass: "ew-column-dropdown",
            UseDropDownButton: true,
            DropDownButtonPhrase: $Language->phrase("Columns"),
            DropDownAutoClose: "outside",
            UseButtonGroup: false
        );

        // Filter options
        $this->FilterOptions = new ListOptions(TagClassName: "ew-filter-option");

        // List actions
        $this->ListActions = new ListActions();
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
                if (!SameString($pageName, GetPageName($this->getListUrl()))) { // Not List page
                    $result["caption"] = $this->getModalCaption($pageName);
                    $result["view"] = SameString($pageName, "ClienteView"); // If View page, no primary button
                } else { // List page
                    $result["error"] = $this->getFailureMessage(); // List page should not be shown as modal => error
                    $this->clearFailureMessage();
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
                        if ($fld->DataType == DataType::MEMO && $fld->MemoMaxLength > 0) {
                            $val = TruncateMemo($val, $fld->MemoMaxLength, $fld->TruncateMemoRemoveHtml);
                        }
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

    // Class variables
    public $ListOptions; // List options
    public $ExportOptions; // Export options
    public $SearchOptions; // Search options
    public $OtherOptions; // Other options
    public $HeaderOptions; // Header options
    public $FooterOptions; // Footer options
    public $FilterOptions; // Filter options
    public $ImportOptions; // Import options
    public $ListActions; // List actions
    public $SelectedCount = 0;
    public $SelectedIndex = 0;
    public $DisplayRecords = 20;
    public $StartRecord;
    public $StopRecord;
    public $TotalRecords = 0;
    public $RecordRange = 10;
    public $PageSizes = "10,20,50,-1"; // Page sizes (comma separated)
    public $DefaultSearchWhere = ""; // Default search WHERE clause
    public $SearchWhere = ""; // Search WHERE clause
    public $SearchPanelClass = "ew-search-panel collapse"; // Search Panel class
    public $SearchColumnCount = 0; // For extended search
    public $SearchFieldsPerRow = 1; // For extended search
    public $RecordCount = 0; // Record count
    public $InlineRowCount = 0;
    public $StartRowCount = 1;
    public $Attrs = []; // Row attributes and cell attributes
    public $RowIndex = 0; // Row index
    public $KeyCount = 0; // Key count
    public $MultiColumnGridClass = "row-cols-md";
    public $MultiColumnEditClass = "col-12 w-100";
    public $MultiColumnCardClass = "card h-100 ew-card";
    public $MultiColumnListOptionsPosition = "bottom-start";
    public $DbMasterFilter = ""; // Master filter
    public $DbDetailFilter = ""; // Detail filter
    public $MasterRecordExists;
    public $MultiSelectKey;
    public $Command;
    public $UserAction; // User action
    public $RestoreSearch = false;
    public $HashValue; // Hash value
    public $DetailPages;
    public $TopContentClass = "ew-top";
    public $MiddleContentClass = "ew-middle";
    public $BottomContentClass = "ew-bottom";
    public $PageAction;
    public $RecKeys = [];
    public $IsModal = false;
    protected $FilterForModalActions = "";
    private $UseInfiniteScroll = false;

    /**
     * Load result set from filter
     *
     * @return void
     */
    public function loadRecordsetFromFilter($filter)
    {
        // Set up list options
        $this->setupListOptions();

        // Search options
        $this->setupSearchOptions();

        // Other options
        $this->setupOtherOptions();

        // Set visibility
        $this->setVisibility();

        // Load result set
        $this->TotalRecords = $this->loadRecordCount($filter);
        $this->StartRecord = 1;
        $this->StopRecord = $this->DisplayRecords;
        $this->CurrentFilter = $filter;
        $this->Recordset = $this->loadRecordset();

        // Set up pager
        $this->Pager = new PrevNextPager($this, $this->StartRecord, $this->DisplayRecords, $this->TotalRecords, $this->PageSizes, $this->RecordRange, $this->AutoHidePager, $this->AutoHidePageSizeSelector);
    }

    /**
     * Page run
     *
     * @return void
     */
    public function run()
    {
        global $ExportType, $Language, $Security, $CurrentForm, $DashboardReport;

        // Multi column button position
        $this->MultiColumnListOptionsPosition = Config("MULTI_COLUMN_LIST_OPTIONS_POSITION");
        $DashboardReport ??= Param(Config("PAGE_DASHBOARD"));

        // Is modal
        $this->IsModal = ConvertToBool(Param("modal"));

        // Use layout
        $this->UseLayout = $this->UseLayout && ConvertToBool(Param(Config("PAGE_LAYOUT"), true));

        // View
        $this->View = Get(Config("VIEW"));

        // Load user profile
        if (IsLoggedIn()) {
            Profile()->setUserName(CurrentUserName())->loadFromStorage();
        }

        // Get export parameters
        $custom = "";
        if (Param("export") !== null) {
            $this->Export = Param("export");
            $custom = Param("custom", "");
        } else {
            $this->setExportReturnUrl(CurrentUrl());
        }
        $ExportType = $this->Export; // Get export parameter, used in header
        if ($ExportType != "") {
            global $SkipHeaderFooter;
            $SkipHeaderFooter = true;
        }
        $this->CurrentAction = Param("action"); // Set up current action

        // Get grid add count
        $gridaddcnt = Get(Config("TABLE_GRID_ADD_ROW_COUNT"), "");
        if (is_numeric($gridaddcnt) && $gridaddcnt > 0) {
            $this->GridAddRowCount = $gridaddcnt;
        }

        // Set up list options
        $this->setupListOptions();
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

        // Setup other options
        $this->setupOtherOptions();

        // Set up lookup cache
        $this->setupLookupOptions($this->Nacionalidad);
        $this->setupLookupOptions($this->Pais_Origen);
        $this->setupLookupOptions($this->Sexo);
        $this->setupLookupOptions($this->Plan_Inicial);
        $this->setupLookupOptions($this->Activo);

        // Update form name to avoid conflict
        if ($this->IsModal) {
            $this->FormName = "fClientegrid";
        }

        // Set up page action
        $this->PageAction = CurrentPageUrl(false);

        // Set up infinite scroll
        $this->UseInfiniteScroll = ConvertToBool(Param("infinitescroll"));

        // Search filters
        $srchAdvanced = ""; // Advanced search filter
        $srchBasic = ""; // Basic search filter
        $query = ""; // Query builder

        // Set up Dashboard Filter
        if ($DashboardReport) {
            AddFilter($this->Filter, $this->getDashboardFilter($DashboardReport, $this->TableVar));
        }

        // Get command
        $this->Command = strtolower(Get("cmd", ""));

        // Process list action first
        if ($this->processListAction()) { // Ajax request
            $this->terminate();
            return;
        }

        // Set up records per page
        $this->setupDisplayRecords();

        // Handle reset command
        $this->resetCmd();

        // Set up Breadcrumb
        if (!$this->isExport()) {
            $this->setupBreadcrumb();
        }

        // Hide list options
        if ($this->isExport()) {
            $this->ListOptions->hideAllOptions(["sequence"]);
            $this->ListOptions->UseDropDownButton = false; // Disable drop down button
            $this->ListOptions->UseButtonGroup = false; // Disable button group
        } elseif ($this->isGridAdd() || $this->isGridEdit() || $this->isMultiEdit() || $this->isConfirm()) {
            $this->ListOptions->hideAllOptions();
            $this->ListOptions->UseDropDownButton = false; // Disable drop down button
            $this->ListOptions->UseButtonGroup = false; // Disable button group
        }

        // Hide options
        if ($this->isExport() || !(EmptyValue($this->CurrentAction) || $this->isSearch())) {
            $this->ExportOptions->hideAllOptions();
            $this->FilterOptions->hideAllOptions();
            $this->ImportOptions->hideAllOptions();
        }

        // Hide other options
        if ($this->isExport()) {
            $this->OtherOptions->hideAllOptions();
        }

        // Get default search criteria
        AddFilter($this->DefaultSearchWhere, $this->basicSearchWhere(true));
        AddFilter($this->DefaultSearchWhere, $this->advancedSearchWhere(true));

        // Get basic search values
        $this->loadBasicSearchValues();

        // Get and validate search values for advanced search
        if (EmptyValue($this->UserAction)) { // Skip if user action
            $this->loadSearchValues();
        }

        // Process filter list
        if ($this->processFilterList()) {
            $this->terminate();
            return;
        }
        if (!$this->validateSearch()) {
            // Nothing to do
        }

        // Restore search parms from Session if not searching / reset / export
        if (($this->isExport() || $this->Command != "search" && $this->Command != "reset" && $this->Command != "resetall") && $this->Command != "json" && $this->checkSearchParms()) {
            $this->restoreSearchParms();
        }

        // Call Recordset SearchValidated event
        $this->recordsetSearchValidated();

        // Set up sorting order
        $this->setupSortOrder();

        // Get basic search criteria
        if (!$this->hasInvalidFields()) {
            $srchBasic = $this->basicSearchWhere();
        }

        // Get advanced search criteria
        if (!$this->hasInvalidFields()) {
            $srchAdvanced = $this->advancedSearchWhere();
        }

        // Get query builder criteria
        $query = $DashboardReport ? "" : $this->queryBuilderWhere();

        // Restore display records
        if ($this->Command != "json" && $this->getRecordsPerPage() != "") {
            $this->DisplayRecords = $this->getRecordsPerPage(); // Restore from Session
        } else {
            $this->DisplayRecords = 20; // Load default
            $this->setRecordsPerPage($this->DisplayRecords); // Save default to Session
        }

        // Load search default if no existing search criteria
        if (!$this->checkSearchParms() && !$query) {
            // Load basic search from default
            $this->BasicSearch->loadDefault();
            if ($this->BasicSearch->Keyword != "") {
                $srchBasic = $this->basicSearchWhere(); // Save to session
            }

            // Load advanced search from default
            if ($this->loadAdvancedSearchDefault()) {
                $srchAdvanced = $this->advancedSearchWhere(); // Save to session
            }
        }

        // Restore search settings from Session
        if (!$this->hasInvalidFields()) {
            $this->loadAdvancedSearch();
        }

        // Build search criteria
        if ($query) {
            AddFilter($this->SearchWhere, $query);
        } else {
            AddFilter($this->SearchWhere, $srchAdvanced);
            AddFilter($this->SearchWhere, $srchBasic);
        }

        // Call Recordset_Searching event
        $this->recordsetSearching($this->SearchWhere);

        // Save search criteria
        if ($this->Command == "search" && !$this->RestoreSearch) {
            $this->setSearchWhere($this->SearchWhere); // Save to Session
            $this->StartRecord = 1; // Reset start record counter
            $this->setStartRecordNumber($this->StartRecord);
        } elseif ($this->Command != "json" && !$query) {
            $this->SearchWhere = $this->getSearchWhere();
        }

        // Build filter
        if (!$Security->canList()) {
            $this->Filter = "(0=1)"; // Filter all records
        }
        AddFilter($this->Filter, $this->DbDetailFilter);
        AddFilter($this->Filter, $this->SearchWhere);

        // Set up filter
        if ($this->Command == "json") {
            $this->UseSessionForListSql = false; // Do not use session for ListSQL
            $this->CurrentFilter = $this->Filter;
        } else {
            $this->setSessionWhere($this->Filter);
            $this->CurrentFilter = "";
        }
        $this->Filter = $this->applyUserIDFilters($this->Filter);
        if ($this->isGridAdd()) {
            $this->CurrentFilter = "0=1";
            $this->StartRecord = 1;
            $this->DisplayRecords = $this->GridAddRowCount;
            $this->TotalRecords = $this->DisplayRecords;
            $this->StopRecord = $this->DisplayRecords;
        } elseif (($this->isEdit() || $this->isCopy() || $this->isInlineInserted() || $this->isInlineUpdated()) && $this->UseInfiniteScroll) { // Get current record only
            $this->CurrentFilter = $this->isInlineUpdated() ? $this->getRecordFilter() : $this->getFilterFromRecordKeys();
            $this->TotalRecords = $this->listRecordCount();
            $this->StartRecord = 1;
            $this->StopRecord = $this->DisplayRecords;
            $this->Recordset = $this->loadRecordset();
        } elseif (
            $this->UseInfiniteScroll && $this->isGridInserted() ||
            $this->UseInfiniteScroll && ($this->isGridEdit() || $this->isGridUpdated()) ||
            $this->isMultiEdit() ||
            $this->UseInfiniteScroll && $this->isMultiUpdated()
        ) { // Get current records only
            $this->CurrentFilter = $this->FilterForModalActions; // Restore filter
            $this->TotalRecords = $this->listRecordCount();
            $this->StartRecord = 1;
            $this->StopRecord = $this->DisplayRecords;
            $this->Recordset = $this->loadRecordset();
        } else {
            $this->TotalRecords = $this->listRecordCount();
            $this->StartRecord = 1;
            if ($this->DisplayRecords <= 0 || ($this->isExport() && $this->ExportAll)) { // Display all records
                $this->DisplayRecords = $this->TotalRecords;
            }
            if (!($this->isExport() && $this->ExportAll)) { // Set up start record position
                $this->setupStartRecord();
            }
            $this->Recordset = $this->loadRecordset($this->StartRecord - 1, $this->DisplayRecords);

            // Set no record found message
            if ((EmptyValue($this->CurrentAction) || $this->isSearch()) && $this->TotalRecords == 0) {
                if (!$Security->canList()) {
                    $this->setWarningMessage(DeniedMessage());
                }
                if ($this->SearchWhere == "0=101") {
                    $this->setWarningMessage($Language->phrase("EnterSearchCriteria"));
                } else {
                    $this->setWarningMessage($Language->phrase("NoRecord"));
                }
            }

            // Audit trail on search
            if ($this->AuditTrailOnSearch && $this->Command == "search" && !$this->RestoreSearch) {
                $searchParm = ServerVar("QUERY_STRING");
                $searchSql = $this->getSessionWhere();
                $this->writeAuditTrailOnSearch($searchParm, $searchSql);
            }
        }

        // Set up list action columns
        foreach ($this->ListActions as $listAction) {
            if ($listAction->Allowed) {
                if ($listAction->Select == ACTION_MULTIPLE) { // Show checkbox column if multiple action
                    $this->ListOptions["checkbox"]->Visible = true;
                } elseif ($listAction->Select == ACTION_SINGLE) { // Show list action column
                        $this->ListOptions["listactions"]->Visible = true; // Set visible if any list action is allowed
                }
            }
        }

        // Search options
        $this->setupSearchOptions();

        // Set up search panel class
        if ($this->SearchWhere != "") {
            if ($query) { // Hide search panel if using QueryBuilder
                RemoveClass($this->SearchPanelClass, "show");
            } else {
                AppendClass($this->SearchPanelClass, "show");
            }
        }

        // API list action
        if (IsApi()) {
            if (Route(0) == Config("API_LIST_ACTION")) {
                if (!$this->isExport()) {
                    $rows = $this->getRecordsFromRecordset($this->Recordset);
                    $this->Recordset?->free();
                    WriteJson([
                        "success" => true,
                        "action" => Config("API_LIST_ACTION"),
                        $this->TableVar => $rows,
                        "totalRecordCount" => $this->TotalRecords
                    ]);
                    $this->terminate(true);
                }
                return;
            } elseif ($this->getFailureMessage() != "") {
                WriteJson(["error" => $this->getFailureMessage()]);
                $this->clearFailureMessage();
                $this->terminate(true);
                return;
            }
        }

        // Render other options
        $this->renderOtherOptions();

        // Set up pager
        $this->Pager = new PrevNextPager($this, $this->StartRecord, $this->DisplayRecords, $this->TotalRecords, $this->PageSizes, $this->RecordRange, $this->AutoHidePager, $this->AutoHidePageSizeSelector);

        // Set ReturnUrl in header if necessary
        if ($returnUrl = Container("app.flash")->getFirstMessage("Return-Url")) {
            AddHeader("Return-Url", GetUrl($returnUrl));
        }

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

    // Get page number
    public function getPageNumber()
    {
        return ($this->DisplayRecords > 0 && $this->StartRecord > 0) ? ceil($this->StartRecord / $this->DisplayRecords) : 1;
    }

    // Set up number of records displayed per page
    protected function setupDisplayRecords()
    {
        $wrk = Get(Config("TABLE_REC_PER_PAGE"), "");
        if ($wrk != "") {
            if (is_numeric($wrk)) {
                $this->DisplayRecords = (int)$wrk;
            } else {
                if (SameText($wrk, "all")) { // Display all records
                    $this->DisplayRecords = -1;
                } else {
                    $this->DisplayRecords = 20; // Non-numeric, load default
                }
            }
            $this->setRecordsPerPage($this->DisplayRecords); // Save to Session
            // Reset start position
            $this->StartRecord = 1;
            $this->setStartRecordNumber($this->StartRecord);
        }
    }

    // Build filter for all keys
    protected function buildKeyFilter()
    {
        global $CurrentForm;
        $wrkFilter = "";

        // Update row index and get row key
        $rowindex = 1;
        $CurrentForm->Index = $rowindex;
        $thisKey = strval($CurrentForm->getValue($this->OldKeyName));
        while ($thisKey != "") {
            $this->setKey($thisKey);
            if ($this->OldKey != "") {
                $filter = $this->getRecordFilter();
                if ($wrkFilter != "") {
                    $wrkFilter .= " OR ";
                }
                $wrkFilter .= $filter;
            } else {
                $wrkFilter = "0=1";
                break;
            }

            // Update row index and get row key
            $rowindex++; // Next row
            $CurrentForm->Index = $rowindex;
            $thisKey = strval($CurrentForm->getValue($this->OldKeyName));
        }
        return $wrkFilter;
    }

    // Get list of filters
    public function getFilterList()
    {
        // Initialize
        $filterList = "";
        $savedFilterList = "";
        $filterList = Concat($filterList, $this->Cedula->AdvancedSearch->toJson(), ","); // Field Cedula
        $filterList = Concat($filterList, $this->Nacionalidad->AdvancedSearch->toJson(), ","); // Field Nacionalidad
        $filterList = Concat($filterList, $this->Pais_Origen->AdvancedSearch->toJson(), ","); // Field Pais_Origen
        $filterList = Concat($filterList, $this->Fecha_Nacimiento->AdvancedSearch->toJson(), ","); // Field Fecha_Nacimiento
        $filterList = Concat($filterList, $this->Sexo->AdvancedSearch->toJson(), ","); // Field Sexo
        $filterList = Concat($filterList, $this->Nombre->AdvancedSearch->toJson(), ","); // Field Nombre
        $filterList = Concat($filterList, $this->Apellido->AdvancedSearch->toJson(), ","); // Field Apellido
        $filterList = Concat($filterList, $this->Direccion_Hab->AdvancedSearch->toJson(), ","); // Field Direccion_Hab
        $filterList = Concat($filterList, $this->Telefono->AdvancedSearch->toJson(), ","); // Field Telefono
        $filterList = Concat($filterList, $this->Telefono2->AdvancedSearch->toJson(), ","); // Field Telefono2
        $filterList = Concat($filterList, $this->Peso_Inicial_Kilos->AdvancedSearch->toJson(), ","); // Field Peso_Inicial_Kilos
        $filterList = Concat($filterList, $this->Plan_Inicial->AdvancedSearch->toJson(), ","); // Field Plan_Inicial
        $filterList = Concat($filterList, $this->Fecha_Inscripcion->AdvancedSearch->toJson(), ","); // Field Fecha_Inscripcion
        $filterList = Concat($filterList, $this->Fecha_Creacion->AdvancedSearch->toJson(), ","); // Field Fecha_Creacion
        $filterList = Concat($filterList, $this->Objetivo->AdvancedSearch->toJson(), ","); // Field Objetivo
        $filterList = Concat($filterList, $this->Activo->AdvancedSearch->toJson(), ","); // Field Activo
        $filterList = Concat($filterList, $this->Row_ID->AdvancedSearch->toJson(), ","); // Field Row_ID
        if ($this->BasicSearch->Keyword != "") {
            $wrk = "\"" . Config("TABLE_BASIC_SEARCH") . "\":\"" . JsEncode($this->BasicSearch->Keyword) . "\",\"" . Config("TABLE_BASIC_SEARCH_TYPE") . "\":\"" . JsEncode($this->BasicSearch->Type) . "\"";
            $filterList = Concat($filterList, $wrk, ",");
        }

        // Return filter list in JSON
        if ($filterList != "") {
            $filterList = "\"data\":{" . $filterList . "}";
        }
        if ($savedFilterList != "") {
            $filterList = Concat($filterList, "\"filters\":" . $savedFilterList, ",");
        }
        return ($filterList != "") ? "{" . $filterList . "}" : "null";
    }

    // Process filter list
    protected function processFilterList()
    {
        if (Post("ajax") == "savefilters") { // Save filter request (Ajax)
            $filters = Post("filters");
            Profile()->setSearchFilters("fClientesrch", $filters);
            WriteJson([["success" => true]]); // Success
            return true;
        } elseif (Post("cmd") == "resetfilter") {
            $this->restoreFilterList();
        }
        return false;
    }

    // Restore list of filters
    protected function restoreFilterList()
    {
        // Return if not reset filter
        if (Post("cmd") !== "resetfilter") {
            return false;
        }
        $filter = json_decode(Post("filter"), true);
        $this->Command = "search";

        // Field Cedula
        $this->Cedula->AdvancedSearch->SearchValue = @$filter["x_Cedula"];
        $this->Cedula->AdvancedSearch->SearchOperator = @$filter["z_Cedula"];
        $this->Cedula->AdvancedSearch->SearchCondition = @$filter["v_Cedula"];
        $this->Cedula->AdvancedSearch->SearchValue2 = @$filter["y_Cedula"];
        $this->Cedula->AdvancedSearch->SearchOperator2 = @$filter["w_Cedula"];
        $this->Cedula->AdvancedSearch->save();

        // Field Nacionalidad
        $this->Nacionalidad->AdvancedSearch->SearchValue = @$filter["x_Nacionalidad"];
        $this->Nacionalidad->AdvancedSearch->SearchOperator = @$filter["z_Nacionalidad"];
        $this->Nacionalidad->AdvancedSearch->SearchCondition = @$filter["v_Nacionalidad"];
        $this->Nacionalidad->AdvancedSearch->SearchValue2 = @$filter["y_Nacionalidad"];
        $this->Nacionalidad->AdvancedSearch->SearchOperator2 = @$filter["w_Nacionalidad"];
        $this->Nacionalidad->AdvancedSearch->save();

        // Field Pais_Origen
        $this->Pais_Origen->AdvancedSearch->SearchValue = @$filter["x_Pais_Origen"];
        $this->Pais_Origen->AdvancedSearch->SearchOperator = @$filter["z_Pais_Origen"];
        $this->Pais_Origen->AdvancedSearch->SearchCondition = @$filter["v_Pais_Origen"];
        $this->Pais_Origen->AdvancedSearch->SearchValue2 = @$filter["y_Pais_Origen"];
        $this->Pais_Origen->AdvancedSearch->SearchOperator2 = @$filter["w_Pais_Origen"];
        $this->Pais_Origen->AdvancedSearch->save();

        // Field Fecha_Nacimiento
        $this->Fecha_Nacimiento->AdvancedSearch->SearchValue = @$filter["x_Fecha_Nacimiento"];
        $this->Fecha_Nacimiento->AdvancedSearch->SearchOperator = @$filter["z_Fecha_Nacimiento"];
        $this->Fecha_Nacimiento->AdvancedSearch->SearchCondition = @$filter["v_Fecha_Nacimiento"];
        $this->Fecha_Nacimiento->AdvancedSearch->SearchValue2 = @$filter["y_Fecha_Nacimiento"];
        $this->Fecha_Nacimiento->AdvancedSearch->SearchOperator2 = @$filter["w_Fecha_Nacimiento"];
        $this->Fecha_Nacimiento->AdvancedSearch->save();

        // Field Sexo
        $this->Sexo->AdvancedSearch->SearchValue = @$filter["x_Sexo"];
        $this->Sexo->AdvancedSearch->SearchOperator = @$filter["z_Sexo"];
        $this->Sexo->AdvancedSearch->SearchCondition = @$filter["v_Sexo"];
        $this->Sexo->AdvancedSearch->SearchValue2 = @$filter["y_Sexo"];
        $this->Sexo->AdvancedSearch->SearchOperator2 = @$filter["w_Sexo"];
        $this->Sexo->AdvancedSearch->save();

        // Field Nombre
        $this->Nombre->AdvancedSearch->SearchValue = @$filter["x_Nombre"];
        $this->Nombre->AdvancedSearch->SearchOperator = @$filter["z_Nombre"];
        $this->Nombre->AdvancedSearch->SearchCondition = @$filter["v_Nombre"];
        $this->Nombre->AdvancedSearch->SearchValue2 = @$filter["y_Nombre"];
        $this->Nombre->AdvancedSearch->SearchOperator2 = @$filter["w_Nombre"];
        $this->Nombre->AdvancedSearch->save();

        // Field Apellido
        $this->Apellido->AdvancedSearch->SearchValue = @$filter["x_Apellido"];
        $this->Apellido->AdvancedSearch->SearchOperator = @$filter["z_Apellido"];
        $this->Apellido->AdvancedSearch->SearchCondition = @$filter["v_Apellido"];
        $this->Apellido->AdvancedSearch->SearchValue2 = @$filter["y_Apellido"];
        $this->Apellido->AdvancedSearch->SearchOperator2 = @$filter["w_Apellido"];
        $this->Apellido->AdvancedSearch->save();

        // Field Direccion_Hab
        $this->Direccion_Hab->AdvancedSearch->SearchValue = @$filter["x_Direccion_Hab"];
        $this->Direccion_Hab->AdvancedSearch->SearchOperator = @$filter["z_Direccion_Hab"];
        $this->Direccion_Hab->AdvancedSearch->SearchCondition = @$filter["v_Direccion_Hab"];
        $this->Direccion_Hab->AdvancedSearch->SearchValue2 = @$filter["y_Direccion_Hab"];
        $this->Direccion_Hab->AdvancedSearch->SearchOperator2 = @$filter["w_Direccion_Hab"];
        $this->Direccion_Hab->AdvancedSearch->save();

        // Field Telefono
        $this->Telefono->AdvancedSearch->SearchValue = @$filter["x_Telefono"];
        $this->Telefono->AdvancedSearch->SearchOperator = @$filter["z_Telefono"];
        $this->Telefono->AdvancedSearch->SearchCondition = @$filter["v_Telefono"];
        $this->Telefono->AdvancedSearch->SearchValue2 = @$filter["y_Telefono"];
        $this->Telefono->AdvancedSearch->SearchOperator2 = @$filter["w_Telefono"];
        $this->Telefono->AdvancedSearch->save();

        // Field Telefono2
        $this->Telefono2->AdvancedSearch->SearchValue = @$filter["x_Telefono2"];
        $this->Telefono2->AdvancedSearch->SearchOperator = @$filter["z_Telefono2"];
        $this->Telefono2->AdvancedSearch->SearchCondition = @$filter["v_Telefono2"];
        $this->Telefono2->AdvancedSearch->SearchValue2 = @$filter["y_Telefono2"];
        $this->Telefono2->AdvancedSearch->SearchOperator2 = @$filter["w_Telefono2"];
        $this->Telefono2->AdvancedSearch->save();

        // Field Peso_Inicial_Kilos
        $this->Peso_Inicial_Kilos->AdvancedSearch->SearchValue = @$filter["x_Peso_Inicial_Kilos"];
        $this->Peso_Inicial_Kilos->AdvancedSearch->SearchOperator = @$filter["z_Peso_Inicial_Kilos"];
        $this->Peso_Inicial_Kilos->AdvancedSearch->SearchCondition = @$filter["v_Peso_Inicial_Kilos"];
        $this->Peso_Inicial_Kilos->AdvancedSearch->SearchValue2 = @$filter["y_Peso_Inicial_Kilos"];
        $this->Peso_Inicial_Kilos->AdvancedSearch->SearchOperator2 = @$filter["w_Peso_Inicial_Kilos"];
        $this->Peso_Inicial_Kilos->AdvancedSearch->save();

        // Field Plan_Inicial
        $this->Plan_Inicial->AdvancedSearch->SearchValue = @$filter["x_Plan_Inicial"];
        $this->Plan_Inicial->AdvancedSearch->SearchOperator = @$filter["z_Plan_Inicial"];
        $this->Plan_Inicial->AdvancedSearch->SearchCondition = @$filter["v_Plan_Inicial"];
        $this->Plan_Inicial->AdvancedSearch->SearchValue2 = @$filter["y_Plan_Inicial"];
        $this->Plan_Inicial->AdvancedSearch->SearchOperator2 = @$filter["w_Plan_Inicial"];
        $this->Plan_Inicial->AdvancedSearch->save();

        // Field Fecha_Inscripcion
        $this->Fecha_Inscripcion->AdvancedSearch->SearchValue = @$filter["x_Fecha_Inscripcion"];
        $this->Fecha_Inscripcion->AdvancedSearch->SearchOperator = @$filter["z_Fecha_Inscripcion"];
        $this->Fecha_Inscripcion->AdvancedSearch->SearchCondition = @$filter["v_Fecha_Inscripcion"];
        $this->Fecha_Inscripcion->AdvancedSearch->SearchValue2 = @$filter["y_Fecha_Inscripcion"];
        $this->Fecha_Inscripcion->AdvancedSearch->SearchOperator2 = @$filter["w_Fecha_Inscripcion"];
        $this->Fecha_Inscripcion->AdvancedSearch->save();

        // Field Fecha_Creacion
        $this->Fecha_Creacion->AdvancedSearch->SearchValue = @$filter["x_Fecha_Creacion"];
        $this->Fecha_Creacion->AdvancedSearch->SearchOperator = @$filter["z_Fecha_Creacion"];
        $this->Fecha_Creacion->AdvancedSearch->SearchCondition = @$filter["v_Fecha_Creacion"];
        $this->Fecha_Creacion->AdvancedSearch->SearchValue2 = @$filter["y_Fecha_Creacion"];
        $this->Fecha_Creacion->AdvancedSearch->SearchOperator2 = @$filter["w_Fecha_Creacion"];
        $this->Fecha_Creacion->AdvancedSearch->save();

        // Field Objetivo
        $this->Objetivo->AdvancedSearch->SearchValue = @$filter["x_Objetivo"];
        $this->Objetivo->AdvancedSearch->SearchOperator = @$filter["z_Objetivo"];
        $this->Objetivo->AdvancedSearch->SearchCondition = @$filter["v_Objetivo"];
        $this->Objetivo->AdvancedSearch->SearchValue2 = @$filter["y_Objetivo"];
        $this->Objetivo->AdvancedSearch->SearchOperator2 = @$filter["w_Objetivo"];
        $this->Objetivo->AdvancedSearch->save();

        // Field Activo
        $this->Activo->AdvancedSearch->SearchValue = @$filter["x_Activo"];
        $this->Activo->AdvancedSearch->SearchOperator = @$filter["z_Activo"];
        $this->Activo->AdvancedSearch->SearchCondition = @$filter["v_Activo"];
        $this->Activo->AdvancedSearch->SearchValue2 = @$filter["y_Activo"];
        $this->Activo->AdvancedSearch->SearchOperator2 = @$filter["w_Activo"];
        $this->Activo->AdvancedSearch->save();

        // Field Row_ID
        $this->Row_ID->AdvancedSearch->SearchValue = @$filter["x_Row_ID"];
        $this->Row_ID->AdvancedSearch->SearchOperator = @$filter["z_Row_ID"];
        $this->Row_ID->AdvancedSearch->SearchCondition = @$filter["v_Row_ID"];
        $this->Row_ID->AdvancedSearch->SearchValue2 = @$filter["y_Row_ID"];
        $this->Row_ID->AdvancedSearch->SearchOperator2 = @$filter["w_Row_ID"];
        $this->Row_ID->AdvancedSearch->save();
        $this->BasicSearch->setKeyword(@$filter[Config("TABLE_BASIC_SEARCH")]);
        $this->BasicSearch->setType(@$filter[Config("TABLE_BASIC_SEARCH_TYPE")]);
    }

    // Advanced search WHERE clause based on QueryString
    public function advancedSearchWhere($default = false)
    {
        global $Security;
        $where = "";
        if (!$Security->canSearch()) {
            return "";
        }
        $this->buildSearchSql($where, $this->Cedula, $default, false); // Cedula
        $this->buildSearchSql($where, $this->Nacionalidad, $default, false); // Nacionalidad
        $this->buildSearchSql($where, $this->Pais_Origen, $default, false); // Pais_Origen
        $this->buildSearchSql($where, $this->Fecha_Nacimiento, $default, false); // Fecha_Nacimiento
        $this->buildSearchSql($where, $this->Sexo, $default, false); // Sexo
        $this->buildSearchSql($where, $this->Nombre, $default, false); // Nombre
        $this->buildSearchSql($where, $this->Apellido, $default, false); // Apellido
        $this->buildSearchSql($where, $this->Direccion_Hab, $default, false); // Direccion_Hab
        $this->buildSearchSql($where, $this->Telefono, $default, false); // Telefono
        $this->buildSearchSql($where, $this->Telefono2, $default, false); // Telefono2
        $this->buildSearchSql($where, $this->Peso_Inicial_Kilos, $default, false); // Peso_Inicial_Kilos
        $this->buildSearchSql($where, $this->Plan_Inicial, $default, false); // Plan_Inicial
        $this->buildSearchSql($where, $this->Fecha_Inscripcion, $default, false); // Fecha_Inscripcion
        $this->buildSearchSql($where, $this->Fecha_Creacion, $default, false); // Fecha_Creacion
        $this->buildSearchSql($where, $this->Objetivo, $default, false); // Objetivo
        $this->buildSearchSql($where, $this->Activo, $default, false); // Activo
        $this->buildSearchSql($where, $this->Row_ID, $default, false); // Row_ID

        // Set up search command
        if (!$default && $where != "" && in_array($this->Command, ["", "reset", "resetall"])) {
            $this->Command = "search";
        }
        if (!$default && $this->Command == "search") {
            $this->Cedula->AdvancedSearch->save(); // Cedula
            $this->Nacionalidad->AdvancedSearch->save(); // Nacionalidad
            $this->Pais_Origen->AdvancedSearch->save(); // Pais_Origen
            $this->Fecha_Nacimiento->AdvancedSearch->save(); // Fecha_Nacimiento
            $this->Sexo->AdvancedSearch->save(); // Sexo
            $this->Nombre->AdvancedSearch->save(); // Nombre
            $this->Apellido->AdvancedSearch->save(); // Apellido
            $this->Direccion_Hab->AdvancedSearch->save(); // Direccion_Hab
            $this->Telefono->AdvancedSearch->save(); // Telefono
            $this->Telefono2->AdvancedSearch->save(); // Telefono2
            $this->Peso_Inicial_Kilos->AdvancedSearch->save(); // Peso_Inicial_Kilos
            $this->Plan_Inicial->AdvancedSearch->save(); // Plan_Inicial
            $this->Fecha_Inscripcion->AdvancedSearch->save(); // Fecha_Inscripcion
            $this->Fecha_Creacion->AdvancedSearch->save(); // Fecha_Creacion
            $this->Objetivo->AdvancedSearch->save(); // Objetivo
            $this->Activo->AdvancedSearch->save(); // Activo
            $this->Row_ID->AdvancedSearch->save(); // Row_ID

            // Clear rules for QueryBuilder
            $this->setSessionRules("");
        }
        return $where;
    }

    // Query builder rules
    public function queryBuilderRules()
    {
        return Post("rules") ?? $this->getSessionRules();
    }

    // Quey builder WHERE clause
    public function queryBuilderWhere($fieldName = "")
    {
        global $Security;
        if (!$Security->canSearch()) {
            return "";
        }

        // Get rules by query builder
        $rules = $this->queryBuilderRules();

        // Decode and parse rules
        $where = $rules ? $this->parseRules(json_decode($rules, true), $fieldName) : "";

        // Clear other search and save rules to session
        if ($where && $fieldName == "") { // Skip if get query for specific field
            $this->resetSearchParms();
            $this->Cedula->AdvancedSearch->save(); // Cedula
            $this->Nacionalidad->AdvancedSearch->save(); // Nacionalidad
            $this->Pais_Origen->AdvancedSearch->save(); // Pais_Origen
            $this->Fecha_Nacimiento->AdvancedSearch->save(); // Fecha_Nacimiento
            $this->Sexo->AdvancedSearch->save(); // Sexo
            $this->Nombre->AdvancedSearch->save(); // Nombre
            $this->Apellido->AdvancedSearch->save(); // Apellido
            $this->Direccion_Hab->AdvancedSearch->save(); // Direccion_Hab
            $this->Telefono->AdvancedSearch->save(); // Telefono
            $this->Telefono2->AdvancedSearch->save(); // Telefono2
            $this->Peso_Inicial_Kilos->AdvancedSearch->save(); // Peso_Inicial_Kilos
            $this->Plan_Inicial->AdvancedSearch->save(); // Plan_Inicial
            $this->Fecha_Inscripcion->AdvancedSearch->save(); // Fecha_Inscripcion
            $this->Fecha_Creacion->AdvancedSearch->save(); // Fecha_Creacion
            $this->Objetivo->AdvancedSearch->save(); // Objetivo
            $this->Activo->AdvancedSearch->save(); // Activo
            $this->Row_ID->AdvancedSearch->save(); // Row_ID
            $this->setSessionRules($rules);
        }

        // Return query
        return $where;
    }

    // Build search SQL
    protected function buildSearchSql(&$where, $fld, $default, $multiValue)
    {
        $fldParm = $fld->Param;
        $fldVal = $default ? $fld->AdvancedSearch->SearchValueDefault : $fld->AdvancedSearch->SearchValue;
        $fldOpr = $default ? $fld->AdvancedSearch->SearchOperatorDefault : $fld->AdvancedSearch->SearchOperator;
        $fldCond = $default ? $fld->AdvancedSearch->SearchConditionDefault : $fld->AdvancedSearch->SearchCondition;
        $fldVal2 = $default ? $fld->AdvancedSearch->SearchValue2Default : $fld->AdvancedSearch->SearchValue2;
        $fldOpr2 = $default ? $fld->AdvancedSearch->SearchOperator2Default : $fld->AdvancedSearch->SearchOperator2;
        $fldVal = ConvertSearchValue($fldVal, $fldOpr, $fld);
        $fldVal2 = ConvertSearchValue($fldVal2, $fldOpr2, $fld);
        $fldOpr = ConvertSearchOperator($fldOpr, $fld, $fldVal);
        $fldOpr2 = ConvertSearchOperator($fldOpr2, $fld, $fldVal2);
        $wrk = "";
        $sep = $fld->UseFilter ? Config("FILTER_OPTION_SEPARATOR") : Config("MULTIPLE_OPTION_SEPARATOR");
        if (is_array($fldVal)) {
            $fldVal = implode($sep, $fldVal);
        }
        if (is_array($fldVal2)) {
            $fldVal2 = implode($sep, $fldVal2);
        }
        if (Config("SEARCH_MULTI_VALUE_OPTION") == 1 && !$fld->UseFilter || !IsMultiSearchOperator($fldOpr)) {
            $multiValue = false;
        }
        if ($multiValue) {
            $wrk = $fldVal != "" ? GetMultiSearchSql($fld, $fldOpr, $fldVal, $this->Dbid) : ""; // Field value 1
            $wrk2 = $fldVal2 != "" ? GetMultiSearchSql($fld, $fldOpr2, $fldVal2, $this->Dbid) : ""; // Field value 2
            AddFilter($wrk, $wrk2, $fldCond);
        } else {
            $wrk = GetSearchSql($fld, $fldVal, $fldOpr, $fldCond, $fldVal2, $fldOpr2, $this->Dbid);
        }
        if ($this->SearchOption == "AUTO" && in_array($this->BasicSearch->getType(), ["AND", "OR"])) {
            $cond = $this->BasicSearch->getType();
        } else {
            $cond = SameText($this->SearchOption, "OR") ? "OR" : "AND";
        }
        AddFilter($where, $wrk, $cond);
    }

    // Show list of filters
    public function showFilterList()
    {
        global $Language;

        // Initialize
        $filterList = "";
        $captionClass = $this->isExport("email") ? "ew-filter-caption-email" : "ew-filter-caption";
        $captionSuffix = $this->isExport("email") ? ": " : "";

        // Field Cedula
        $filter = $this->queryBuilderWhere("Cedula");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Cedula, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Cedula->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Nacionalidad
        $filter = $this->queryBuilderWhere("Nacionalidad");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Nacionalidad, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Nacionalidad->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Pais_Origen
        $filter = $this->queryBuilderWhere("Pais_Origen");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Pais_Origen, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Pais_Origen->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Sexo
        $filter = $this->queryBuilderWhere("Sexo");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Sexo, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Sexo->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Nombre
        $filter = $this->queryBuilderWhere("Nombre");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Nombre, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Nombre->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Apellido
        $filter = $this->queryBuilderWhere("Apellido");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Apellido, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Apellido->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Telefono
        $filter = $this->queryBuilderWhere("Telefono");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Telefono, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Telefono->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Plan_Inicial
        $filter = $this->queryBuilderWhere("Plan_Inicial");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Plan_Inicial, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Plan_Inicial->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Objetivo
        $filter = $this->queryBuilderWhere("Objetivo");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Objetivo, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Objetivo->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }

        // Field Activo
        $filter = $this->queryBuilderWhere("Activo");
        if (!$filter) {
            $this->buildSearchSql($filter, $this->Activo, false, false);
        }
        if ($filter != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $this->Activo->caption() . "</span>" . $captionSuffix . $filter . "</div>";
        }
        if ($this->BasicSearch->Keyword != "") {
            $filterList .= "<div><span class=\"" . $captionClass . "\">" . $Language->phrase("BasicSearchKeyword") . "</span>" . $captionSuffix . $this->BasicSearch->Keyword . "</div>";
        }

        // Show Filters
        if ($filterList != "") {
            $message = "<div id=\"ew-filter-list\" class=\"callout callout-info d-table\"><div id=\"ew-current-filters\">" .
                $Language->phrase("CurrentFilters") . "</div>" . $filterList . "</div>";
            $this->messageShowing($message, "");
            Write($message);
        } else { // Output empty tag
            Write("<div id=\"ew-filter-list\"></div>");
        }
    }

    // Return basic search WHERE clause based on search keyword and type
    public function basicSearchWhere($default = false)
    {
        global $Security;
        $searchStr = "";
        if (!$Security->canSearch()) {
            return "";
        }

        // Fields to search
        $searchFlds = [];
        $searchFlds[] = &$this->Cedula;
        $searchFlds[] = &$this->Nacionalidad;
        $searchFlds[] = &$this->Sexo;
        $searchFlds[] = &$this->Nombre;
        $searchFlds[] = &$this->Apellido;
        $searchFlds[] = &$this->Direccion_Hab;
        $searchFlds[] = &$this->Telefono;
        $searchFlds[] = &$this->Telefono2;
        $searchFlds[] = &$this->Objetivo;
        $searchKeyword = $default ? $this->BasicSearch->KeywordDefault : $this->BasicSearch->Keyword;
        $searchType = $default ? $this->BasicSearch->TypeDefault : $this->BasicSearch->Type;

        // Get search SQL
        if ($searchKeyword != "") {
            $ar = $this->BasicSearch->keywordList($default);
            $searchStr = GetQuickSearchFilter($searchFlds, $ar, $searchType, Config("BASIC_SEARCH_ANY_FIELDS"), $this->Dbid);
            if (!$default && in_array($this->Command, ["", "reset", "resetall"])) {
                $this->Command = "search";
            }
        }
        if (!$default && $this->Command == "search") {
            $this->BasicSearch->setKeyword($searchKeyword);
            $this->BasicSearch->setType($searchType);

            // Clear rules for QueryBuilder
            $this->setSessionRules("");
        }
        return $searchStr;
    }

    // Check if search parm exists
    protected function checkSearchParms()
    {
        // Check basic search
        if ($this->BasicSearch->issetSession()) {
            return true;
        }
        if ($this->Cedula->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Nacionalidad->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Pais_Origen->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Fecha_Nacimiento->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Sexo->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Nombre->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Apellido->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Direccion_Hab->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Telefono->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Telefono2->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Peso_Inicial_Kilos->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Plan_Inicial->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Fecha_Inscripcion->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Fecha_Creacion->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Objetivo->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Activo->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Row_ID->AdvancedSearch->issetSession()) {
            return true;
        }
        return false;
    }

    // Clear all search parameters
    protected function resetSearchParms()
    {
        // Clear search WHERE clause
        $this->SearchWhere = "";
        $this->setSearchWhere($this->SearchWhere);

        // Clear basic search parameters
        $this->resetBasicSearchParms();

        // Clear advanced search parameters
        $this->resetAdvancedSearchParms();

        // Clear queryBuilder
        $this->setSessionRules("");
    }

    // Load advanced search default values
    protected function loadAdvancedSearchDefault()
    {
        return false;
    }

    // Clear all basic search parameters
    protected function resetBasicSearchParms()
    {
        $this->BasicSearch->unsetSession();
    }

    // Clear all advanced search parameters
    protected function resetAdvancedSearchParms()
    {
        $this->Cedula->AdvancedSearch->unsetSession();
        $this->Nacionalidad->AdvancedSearch->unsetSession();
        $this->Pais_Origen->AdvancedSearch->unsetSession();
        $this->Fecha_Nacimiento->AdvancedSearch->unsetSession();
        $this->Sexo->AdvancedSearch->unsetSession();
        $this->Nombre->AdvancedSearch->unsetSession();
        $this->Apellido->AdvancedSearch->unsetSession();
        $this->Direccion_Hab->AdvancedSearch->unsetSession();
        $this->Telefono->AdvancedSearch->unsetSession();
        $this->Telefono2->AdvancedSearch->unsetSession();
        $this->Peso_Inicial_Kilos->AdvancedSearch->unsetSession();
        $this->Plan_Inicial->AdvancedSearch->unsetSession();
        $this->Fecha_Inscripcion->AdvancedSearch->unsetSession();
        $this->Fecha_Creacion->AdvancedSearch->unsetSession();
        $this->Objetivo->AdvancedSearch->unsetSession();
        $this->Activo->AdvancedSearch->unsetSession();
        $this->Row_ID->AdvancedSearch->unsetSession();
    }

    // Restore all search parameters
    protected function restoreSearchParms()
    {
        $this->RestoreSearch = true;

        // Restore basic search values
        $this->BasicSearch->load();

        // Restore advanced search values
        $this->Cedula->AdvancedSearch->load();
        $this->Nacionalidad->AdvancedSearch->load();
        $this->Pais_Origen->AdvancedSearch->load();
        $this->Fecha_Nacimiento->AdvancedSearch->load();
        $this->Sexo->AdvancedSearch->load();
        $this->Nombre->AdvancedSearch->load();
        $this->Apellido->AdvancedSearch->load();
        $this->Direccion_Hab->AdvancedSearch->load();
        $this->Telefono->AdvancedSearch->load();
        $this->Telefono2->AdvancedSearch->load();
        $this->Peso_Inicial_Kilos->AdvancedSearch->load();
        $this->Plan_Inicial->AdvancedSearch->load();
        $this->Fecha_Inscripcion->AdvancedSearch->load();
        $this->Fecha_Creacion->AdvancedSearch->load();
        $this->Objetivo->AdvancedSearch->load();
        $this->Activo->AdvancedSearch->load();
        $this->Row_ID->AdvancedSearch->load();
    }

    // Set up sort parameters
    protected function setupSortOrder()
    {
        // Load default Sorting Order
        if ($this->Command != "json") {
            $defaultSort = $this->Row_ID->Expression . " DESC"; // Set up default sort
            if ($this->getSessionOrderBy() == "" && $defaultSort != "") {
                $this->setSessionOrderBy($defaultSort);
            }
        }

        // Check for "order" parameter
        if (Get("order") !== null) {
            $this->CurrentOrder = Get("order");
            $this->CurrentOrderType = Get("ordertype", "");
            $this->updateSort($this->Cedula); // Cedula
            $this->updateSort($this->Nacionalidad); // Nacionalidad
            $this->updateSort($this->Pais_Origen); // Pais_Origen
            $this->updateSort($this->Sexo); // Sexo
            $this->updateSort($this->Nombre); // Nombre
            $this->updateSort($this->Apellido); // Apellido
            $this->updateSort($this->Telefono); // Telefono
            $this->updateSort($this->Plan_Inicial); // Plan_Inicial
            $this->updateSort($this->Objetivo); // Objetivo
            $this->updateSort($this->Activo); // Activo
            $this->setStartRecordNumber(1); // Reset start position
        }

        // Update field sort
        $this->updateFieldSort();
    }

    // Reset command
    // - cmd=reset (Reset search parameters)
    // - cmd=resetall (Reset search and master/detail parameters)
    // - cmd=resetsort (Reset sort parameters)
    protected function resetCmd()
    {
        // Check if reset command
        if (StartsString("reset", $this->Command)) {
            // Reset search criteria
            if ($this->Command == "reset" || $this->Command == "resetall") {
                $this->resetSearchParms();
            }

            // Reset (clear) sorting order
            if ($this->Command == "resetsort") {
                $orderBy = "";
                $this->setSessionOrderBy($orderBy);
                $this->Cedula->setSort("");
                $this->Nacionalidad->setSort("");
                $this->Pais_Origen->setSort("");
                $this->Fecha_Nacimiento->setSort("");
                $this->Sexo->setSort("");
                $this->Nombre->setSort("");
                $this->Apellido->setSort("");
                $this->Direccion_Hab->setSort("");
                $this->Telefono->setSort("");
                $this->Telefono2->setSort("");
                $this->Peso_Inicial_Kilos->setSort("");
                $this->Plan_Inicial->setSort("");
                $this->Fecha_Inscripcion->setSort("");
                $this->Fecha_Creacion->setSort("");
                $this->Objetivo->setSort("");
                $this->Activo->setSort("");
                $this->Row_ID->setSort("");
            }

            // Reset start position
            $this->StartRecord = 1;
            $this->setStartRecordNumber($this->StartRecord);
        }
    }

    // Set up list options
    protected function setupListOptions()
    {
        global $Security, $Language;

        // Add group option item ("button")
        $item = &$this->ListOptions->addGroupOption();
        $item->Body = "";
        $item->OnLeft = true;
        $item->Visible = false;

        // "view"
        $item = &$this->ListOptions->add("view");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canView();
        $item->OnLeft = true;

        // "edit"
        $item = &$this->ListOptions->add("edit");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canEdit();
        $item->OnLeft = true;

        // "delete"
        $item = &$this->ListOptions->add("delete");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canDelete();
        $item->OnLeft = true;

        // "detail_Documentos"
        $item = &$this->ListOptions->add("detail_Documentos");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->allowList(CurrentProjectID() . 'Documentos');
        $item->OnLeft = true;
        $item->ShowInButtonGroup = false;

        // Multiple details
        if ($this->ShowMultipleDetails) {
            $item = &$this->ListOptions->add("details");
            $item->CssClass = "text-nowrap";
            $item->Visible = $this->ShowMultipleDetails && $this->ListOptions->detailVisible();
            $item->OnLeft = true;
            $item->ShowInButtonGroup = false;
            $this->ListOptions->hideDetailItems();
        }

        // Set up detail pages
        $pages = new SubPages();
        $pages->add("Documentos");
        $this->DetailPages = $pages;

        // List actions
        $item = &$this->ListOptions->add("listactions");
        $item->CssClass = "text-nowrap";
        $item->OnLeft = true;
        $item->Visible = false;
        $item->ShowInButtonGroup = false;
        $item->ShowInDropDown = false;

        // "checkbox"
        $item = &$this->ListOptions->add("checkbox");
        $item->Visible = false;
        $item->OnLeft = true;
        $item->Header = "<div class=\"form-check\"><input type=\"checkbox\" name=\"key\" id=\"key\" class=\"form-check-input\" data-ew-action=\"select-all-keys\"></div>";
        if ($item->OnLeft) {
            $item->moveTo(0);
        }
        $item->ShowInDropDown = false;
        $item->ShowInButtonGroup = false;

        // Drop down button for ListOptions
        $this->ListOptions->UseDropDownButton = false;
        $this->ListOptions->DropDownButtonPhrase = $Language->phrase("ButtonListOptions");
        $this->ListOptions->UseButtonGroup = true;
        if ($this->ListOptions->UseButtonGroup && IsMobile()) {
            $this->ListOptions->UseDropDownButton = true;
        }

        //$this->ListOptions->ButtonClass = ""; // Class for button group

        // Call ListOptions_Load event
        $this->listOptionsLoad();
        $this->setupListOptionsExt();
        $item = $this->ListOptions[$this->ListOptions->GroupOptionName];
        $item->Visible = $this->ListOptions->groupOptionVisible();
    }

    // Set up list options (extensions)
    protected function setupListOptionsExt()
    {
        // Preview extension
        $this->ListOptions->hideDetailItemsForDropDown(); // Hide detail items for dropdown if necessary
    }

    // Add "hash" parameter to URL
    public function urlAddHash($url, $hash)
    {
        return $this->UseAjaxActions ? $url : UrlAddQuery($url, "hash=" . $hash);
    }

    // Render list options
    public function renderListOptions()
    {
        global $Security, $Language, $CurrentForm;
        $this->ListOptions->loadDefault();

        // Call ListOptions_Rendering event
        $this->listOptionsRendering();
        $pageUrl = $this->pageUrl(false);
        if ($this->CurrentMode == "view") {
            // "view"
            $opt = $this->ListOptions["view"];
            $viewcaption = HtmlTitle($Language->phrase("ViewLink"));
            if ($Security->canView()) {
                if ($this->ModalView && !IsMobile()) {
                    $opt->Body = "<a class=\"ew-row-link ew-view\" title=\"" . $viewcaption . "\" data-table=\"Cliente\" data-caption=\"" . $viewcaption . "\" data-ew-action=\"modal\" data-action=\"view\" data-ajax=\"" . ($this->UseAjaxActions ? "true" : "false") . "\" data-url=\"" . HtmlEncode(GetUrl($this->ViewUrl)) . "\" data-btn=\"null\">" . $Language->phrase("ViewLink") . "</a>";
                } else {
                    $opt->Body = "<a class=\"ew-row-link ew-view\" title=\"" . $viewcaption . "\" data-caption=\"" . $viewcaption . "\" href=\"" . HtmlEncode(GetUrl($this->ViewUrl)) . "\">" . $Language->phrase("ViewLink") . "</a>";
                }
            } else {
                $opt->Body = "";
            }

            // "edit"
            $opt = $this->ListOptions["edit"];
            $editcaption = HtmlTitle($Language->phrase("EditLink"));
            if ($Security->canEdit()) {
                if ($this->ModalEdit && !IsMobile()) {
                    $opt->Body = "<a class=\"ew-row-link ew-edit\" title=\"" . $editcaption . "\" data-table=\"Cliente\" data-caption=\"" . $editcaption . "\" data-ew-action=\"modal\" data-action=\"edit\" data-ajax=\"" . ($this->UseAjaxActions ? "true" : "false") . "\" data-url=\"" . HtmlEncode(GetUrl($this->EditUrl)) . "\" data-btn=\"SaveBtn\">" . $Language->phrase("EditLink") . "</a>";
                } else {
                    $opt->Body = "<a class=\"ew-row-link ew-edit\" title=\"" . $editcaption . "\" data-caption=\"" . $editcaption . "\" href=\"" . HtmlEncode(GetUrl($this->EditUrl)) . "\">" . $Language->phrase("EditLink") . "</a>";
                }
            } else {
                $opt->Body = "";
            }

            // "delete"
            $opt = $this->ListOptions["delete"];
            if ($Security->canDelete()) {
                $deleteCaption = $Language->phrase("DeleteLink");
                $deleteTitle = HtmlTitle($deleteCaption);
                if ($this->UseAjaxActions) {
                    $opt->Body = "<a class=\"ew-row-link ew-delete\" data-ew-action=\"inline\" data-action=\"delete\" title=\"" . $deleteTitle . "\" data-caption=\"" . $deleteTitle . "\" data-key= \"" . HtmlEncode($this->getKey(true)) . "\" data-url=\"" . HtmlEncode(GetUrl($this->DeleteUrl)) . "\">" . $deleteCaption . "</a>";
                } else {
                    $opt->Body = "<a class=\"ew-row-link ew-delete\"" .
                        ($this->InlineDelete ? " data-ew-action=\"inline-delete\"" : "") .
                        " title=\"" . $deleteTitle . "\" data-caption=\"" . $deleteTitle . "\" href=\"" . HtmlEncode(GetUrl($this->DeleteUrl)) . "\">" . $deleteCaption . "</a>";
                }
            } else {
                $opt->Body = "";
            }
        } // End View mode

        // Set up list action buttons
        $opt = $this->ListOptions["listactions"];
        if ($opt && !$this->isExport() && !$this->CurrentAction) {
            $body = "";
            $links = [];
            foreach ($this->ListActions as $listAction) {
                $action = $listAction->Action;
                $allowed = $listAction->Allowed;
                $disabled = false;
                if ($listAction->Select == ACTION_SINGLE && $allowed) {
                    $caption = $listAction->Caption;
                    $title = HtmlTitle($caption);
                    if ($action != "") {
                        $icon = ($listAction->Icon != "") ? "<i class=\"" . HtmlEncode(str_replace(" ew-icon", "", $listAction->Icon)) . "\" data-caption=\"" . $title . "\"></i> " : "";
                        $link = $disabled
                            ? "<li><div class=\"alert alert-light\">" . $icon . " " . $caption . "</div></li>"
                            : "<li><button type=\"button\" class=\"dropdown-item ew-action ew-list-action\" data-caption=\"" . $title . "\" data-ew-action=\"submit\" form=\"fClientelist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listAction->toDataAttributes() . ">" . $icon . " " . $caption . "</button></li>";
                        $links[] = $link;
                        if ($body == "") { // Setup first button
                            $body = $disabled
                            ? "<div class=\"alert alert-light\">" . $icon . " " . $caption . "</div>"
                            : "<button type=\"button\" class=\"btn btn-default ew-action ew-list-action\" title=\"" . $title . "\" data-caption=\"" . $title . "\" data-ew-action=\"submit\" form=\"fClientelist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listAction->toDataAttributes() . ">" . $icon . " " . $caption . "</button>";
                        }
                    }
                }
            }
            if (count($links) > 1) { // More than one buttons, use dropdown
                $body = "<button type=\"button\" class=\"dropdown-toggle btn btn-default ew-actions\" title=\"" . HtmlTitle($Language->phrase("ListActionButton")) . "\" data-bs-toggle=\"dropdown\">" . $Language->phrase("ListActionButton") . "</button>";
                $content = implode(array_map(fn($link) => "<li>" . $link . "</li>", $links));
                $body .= "<ul class=\"dropdown-menu" . ($opt->OnLeft ? "" : " dropdown-menu-right") . "\">" . $content . "</ul>";
                $body = "<div class=\"btn-group btn-group-sm\">" . $body . "</div>";
            }
            if (count($links) > 0) {
                $opt->Body = $body;
            }
        }
        $detailViewTblVar = "";
        $detailCopyTblVar = "";
        $detailEditTblVar = "";

        // "detail_Documentos"
        $opt = $this->ListOptions["detail_Documentos"];
        if ($Security->allowList(CurrentProjectID() . 'Documentos')) {
            $body = $Language->phrase("DetailLink") . $Language->tablePhrase("Documentos", "TblCaption");
            $body = "<a class=\"btn btn-default ew-row-link ew-detail" . ($this->ListOptions->UseDropDownButton ? " dropdown-toggle" : "") . "\" data-action=\"list\" href=\"" . HtmlEncode("DocumentosList?" . Config("TABLE_SHOW_MASTER") . "=Cliente&" . GetForeignKeyUrl("fk_Row_ID", $this->Row_ID->CurrentValue) . "") . "\">" . $body . "</a>";
            $links = "";
            $detailPage = Container("DocumentosGrid");
            if ($detailPage->DetailView && $Security->canView() && $Security->allowView(CurrentProjectID() . 'Cliente')) {
                $caption = $Language->phrase("MasterDetailViewLink", null);
                $url = $this->getViewUrl(Config("TABLE_SHOW_DETAIL") . "=Documentos");
                $links .= "<li><a class=\"dropdown-item ew-row-link ew-detail-view\" data-action=\"view\" data-caption=\"" . HtmlTitle($caption) . "\" href=\"" . HtmlEncode($url) . "\">" . $caption . "</a></li>";
                if ($detailViewTblVar != "") {
                    $detailViewTblVar .= ",";
                }
                $detailViewTblVar .= "Documentos";
            }
            if ($detailPage->DetailEdit && $Security->canEdit() && $Security->allowEdit(CurrentProjectID() . 'Cliente')) {
                $caption = $Language->phrase("MasterDetailEditLink", null);
                $url = $this->getEditUrl(Config("TABLE_SHOW_DETAIL") . "=Documentos");
                $links .= "<li><a class=\"dropdown-item ew-row-link ew-detail-edit\" data-action=\"edit\" data-caption=\"" . HtmlTitle($caption) . "\" href=\"" . HtmlEncode($url) . "\">" . $caption . "</a></li>";
                if ($detailEditTblVar != "") {
                    $detailEditTblVar .= ",";
                }
                $detailEditTblVar .= "Documentos";
            }
            if ($links != "") {
                $body .= "<button type=\"button\" class=\"dropdown-toggle btn btn-default ew-detail\" data-bs-toggle=\"dropdown\"></button>";
                $body .= "<ul class=\"dropdown-menu\">" . $links . "</ul>";
            } else {
                $body = preg_replace('/\b\s+dropdown-toggle\b/', "", $body);
            }
            $body = "<div class=\"btn-group btn-group-sm ew-btn-group\">" . $body . "</div>";
            $opt->Body = $body;
            if ($this->ShowMultipleDetails) {
                $opt->Visible = false;
            }
        }
        if ($this->ShowMultipleDetails) {
            $body = "<div class=\"btn-group btn-group-sm ew-btn-group\">";
            $links = "";
            if ($detailViewTblVar != "") {
                $links .= "<li><a class=\"dropdown-item ew-row-link ew-detail-view\" data-action=\"view\" data-caption=\"" . HtmlEncode($Language->phrase("MasterDetailViewLink", true)) . "\" href=\"" . HtmlEncode($this->getViewUrl(Config("TABLE_SHOW_DETAIL") . "=" . $detailViewTblVar)) . "\">" . $Language->phrase("MasterDetailViewLink", null) . "</a></li>";
            }
            if ($detailEditTblVar != "") {
                $links .= "<li><a class=\"dropdown-item ew-row-link ew-detail-edit\" data-action=\"edit\" data-caption=\"" . HtmlEncode($Language->phrase("MasterDetailEditLink", true)) . "\" href=\"" . HtmlEncode($this->getEditUrl(Config("TABLE_SHOW_DETAIL") . "=" . $detailEditTblVar)) . "\">" . $Language->phrase("MasterDetailEditLink", null) . "</a></li>";
            }
            if ($detailCopyTblVar != "") {
                $links .= "<li><a class=\"dropdown-item ew-row-link ew-detail-copy\" data-action=\"add\" data-caption=\"" . HtmlEncode($Language->phrase("MasterDetailCopyLink", true)) . "\" href=\"" . HtmlEncode($this->getCopyUrl(Config("TABLE_SHOW_DETAIL") . "=" . $detailCopyTblVar)) . "\">" . $Language->phrase("MasterDetailCopyLink", null) . "</a></li>";
            }
            if ($links != "") {
                $body .= "<button type=\"button\" class=\"dropdown-toggle btn btn-default ew-master-detail\" title=\"" . HtmlEncode($Language->phrase("MultipleMasterDetails", true)) . "\" data-bs-toggle=\"dropdown\">" . $Language->phrase("MultipleMasterDetails") . "</button>";
                $body .= "<ul class=\"dropdown-menu ew-dropdown-menu\">" . $links . "</ul>";
            }
            $body .= "</div>";
            // Multiple details
            $opt = $this->ListOptions["details"];
            $opt->Body = $body;
        }

        // "checkbox"
        $opt = $this->ListOptions["checkbox"];
        $opt->Body = "<div class=\"form-check\"><input type=\"checkbox\" id=\"key_m_" . $this->RowCount . "\" name=\"key_m[]\" class=\"form-check-input ew-multi-select\" value=\"" . HtmlEncode($this->Row_ID->CurrentValue) . "\" data-ew-action=\"select-key\"></div>";
        $this->renderListOptionsExt();

        // Call ListOptions_Rendered event
        $this->listOptionsRendered();
    }

    // Render list options (extensions)
    protected function renderListOptionsExt()
    {
        // Render list options (to be implemented by extensions)
        global $Security, $Language;

        // Preview extension
        $links = "";
        $detailFilters = [];
        $masterKeys = []; // Reset
        $masterKeys["Row_ID"] = strval($this->Row_ID->DbValue);

        // Column "detail_Documentos"
        if ($this->DetailPages?->getItem("Documentos")?->Visible && $Security->allowList(CurrentProjectID() . 'Documentos')) {
            $link = "";
            $option = $this->ListOptions["detail_Documentos"];
            $detailTbl = Container("Documentos");
            $detailFilter = $detailTbl->getDetailFilter($this);
            $detailTbl->setCurrentMasterTable($this->TableVar);
            $detailFilter = $detailTbl->applyUserIDFilters($detailFilter);
            $url = "DocumentosPreview?t=Cliente&f=" . Encrypt($detailFilter . "|" . implode("|", array_values($masterKeys)));
            $btngrp = "<div data-table=\"Documentos\" data-url=\"" . $url . "\" class=\"ew-detail-btn-group btn-group btn-group-sm d-none\">";
            if ($Security->allowList(CurrentProjectID() . 'Cliente')) {
                $label = $Language->tablePhrase("Documentos", "TblCaption");
                $link = "<button class=\"nav-link\" data-bs-toggle=\"tab\" data-table=\"Documentos\" data-url=\"" . $url . "\" type=\"button\" role=\"tab\" aria-selected=\"false\">" . $label . "</button>";
                $detaillnk = GetUrl("DocumentosList?" . Config("TABLE_SHOW_MASTER") . "=Cliente");
                foreach ($masterKeys as $key => $value) {
                    $detaillnk .= "&" . GetForeignKeyUrl("fk_$key", $value);
                }
                $title = $Language->tablePhrase("Documentos", "TblCaption");
                $caption = $Language->phrase("MasterDetailListLink");
                $btngrp .= "<button type=\"button\" class=\"btn btn-default\" title=\"" . $title . "\" data-ew-action=\"redirect\" data-url=\"" . HtmlEncode($detaillnk) . "\">" . $caption . "</button>";
            }
            $detailPageObj = Container("DocumentosGrid");
            if ($detailPageObj->DetailView && $Security->canView() && $Security->allowView(CurrentProjectID() . 'Cliente')) {
                $caption = $Language->phrase("MasterDetailViewLink");
                $viewurl = GetUrl($this->getViewUrl(Config("TABLE_SHOW_DETAIL") . "=Documentos"));
                $btngrp .= "<button type=\"button\" class=\"btn btn-default\" title=\"" . HtmlTitle($caption) . "\" data-ew-action=\"redirect\" data-url=\"" . HtmlEncode($viewurl) . "\">" . $caption . "</button>";
            }
            if ($detailPageObj->DetailEdit && $Security->canEdit() && $Security->allowEdit(CurrentProjectID() . 'Cliente')) {
                $caption = $Language->phrase("MasterDetailEditLink");
                $editurl = GetUrl($this->getEditUrl(Config("TABLE_SHOW_DETAIL") . "=Documentos"));
                $btngrp .= "<button type=\"button\" class=\"btn btn-default\" title=\"" . HtmlTitle($caption) . "\" data-ew-action=\"redirect\" data-url=\"" . HtmlEncode($editurl) . "\">" . $caption . "</button>";
            }
            $btngrp .= "</div>";
            if ($link != "") {
                $link = "<li class=\"nav-item\">" . $btngrp . $link . "</li>";  // Note: Place $btngrp before $link
                $links .= $link;
                $option->Body .= "<div class=\"ew-preview d-none\">" . $link . "</div>";
            }
        }

        // Add row attributes for expandable row
        if ($this->RowType == RowType::VIEW) {
            $this->RowAttrs["data-widget"] = "expandable-table";
            $this->RowAttrs["aria-expanded"] = "false";
        }

        // Column "preview"
        $option = $this->ListOptions["preview"];
        if (!$option) { // Add preview column
            $option = &$this->ListOptions->add("preview");
            $option->OnLeft = true;
            $checkboxPos = $this->ListOptions->itemPos("checkbox");
            $pos = $checkboxPos === false
                ? ($option->OnLeft ? 0 : -1)
                : ($option->OnLeft ? $checkboxPos + 1 : $checkboxPos);
            $option->moveTo($pos);
            $option->Visible = !($this->isExport() || $this->isGridAdd() || $this->isGridEdit() || $this->isMultiEdit());
            $option->ShowInDropDown = false;
            $option->ShowInButtonGroup = false;
        }
        if ($option) {
            $icon = "fa-solid fa-caret-right"; // Right
            if (property_exists($this, "MultiColumnLayout") && $this->MultiColumnLayout == "table") {
                $option->CssStyle = "width: 1%;";
                if (!$option->OnLeft) {
                    $icon = preg_replace('/\\bright\\b/', "left", $icon);
                }
            }
            if (IsRTL()) { // Reverse
                if (preg_match('/\\bleft\\b/', $icon)) {
                    $icon = preg_replace('/\\bleft\\b/', "right", $icon);
                } elseif (preg_match('/\\bright\\b/', $icon)) {
                    $icon = preg_replace('/\\bright\\b/', "left", $icon);
                }
            }
            $option->Body = "<i role=\"button\" class=\"ew-preview-btn expandable-table-caret ew-icon " . $icon . "\"></i>" .
                "<div class=\"ew-preview d-none\">" . $links . "</div>";
            if ($option->Visible) {
                $option->Visible = $links != "";
            }
        }

        // Column "details" (Multiple details)
        $option = $this->ListOptions["details"];
        if ($option) {
            $option->Body .= "<div class=\"ew-preview d-none\">" . $links . "</div>";
            if ($option->Visible) {
                $option->Visible = $links != "";
            }
        }
    }

    // Set up other options
    protected function setupOtherOptions()
    {
        global $Language, $Security;
        $options = &$this->OtherOptions;
        $option = $options["addedit"];

        // Add
        $item = &$option->add("add");
        $addcaption = HtmlTitle($Language->phrase("AddLink"));
        if ($this->ModalAdd && !IsMobile()) {
            $item->Body = "<a class=\"ew-add-edit ew-add\" title=\"" . $addcaption . "\" data-table=\"Cliente\" data-caption=\"" . $addcaption . "\" data-ew-action=\"modal\" data-action=\"add\" data-ajax=\"" . ($this->UseAjaxActions ? "true" : "false") . "\" data-url=\"" . HtmlEncode(GetUrl($this->AddUrl)) . "\" data-btn=\"AddBtn\">" . $Language->phrase("AddLink") . "</a>";
        } else {
            $item->Body = "<a class=\"ew-add-edit ew-add\" title=\"" . $addcaption . "\" data-caption=\"" . $addcaption . "\" href=\"" . HtmlEncode(GetUrl($this->AddUrl)) . "\">" . $Language->phrase("AddLink") . "</a>";
        }
        $item->Visible = $this->AddUrl != "" && $Security->canAdd();
        $option = $options["detail"];
        $detailTableLink = "";
        $item = &$option->add("detailadd_Documentos");
        $url = $this->getAddUrl(Config("TABLE_SHOW_DETAIL") . "=Documentos");
        $detailPage = Container("DocumentosGrid");
        $caption = $Language->phrase("Add") . "&nbsp;" . $this->tableCaption() . "/" . $detailPage->tableCaption();
        $item->Body = "<a class=\"ew-detail-add-group ew-detail-add\" title=\"" . HtmlTitle($caption) . "\" data-caption=\"" . HtmlTitle($caption) . "\" href=\"" . HtmlEncode(GetUrl($url)) . "\">" . $caption . "</a>";
        $item->Visible = ($detailPage->DetailAdd && $Security->allowAdd(CurrentProjectID() . 'Cliente') && $Security->canAdd());
        if ($item->Visible) {
            if ($detailTableLink != "") {
                $detailTableLink .= ",";
            }
            $detailTableLink .= "Documentos";
        }

        // Add multiple details
        if ($this->ShowMultipleDetails) {
            $item = &$option->add("detailsadd");
            $url = $this->getAddUrl(Config("TABLE_SHOW_DETAIL") . "=" . $detailTableLink);
            $caption = $Language->phrase("AddMasterDetailLink");
            $item->Body = "<a class=\"ew-detail-add-group ew-detail-add\" title=\"" . HtmlTitle($caption) . "\" data-caption=\"" . HtmlTitle($caption) . "\" href=\"" . HtmlEncode(GetUrl($url)) . "\">" . $caption . "</a>";
            $item->Visible = $detailTableLink != "" && $Security->canAdd();
            // Hide single master/detail items
            $ar = explode(",", $detailTableLink);
            $cnt = count($ar);
            for ($i = 0; $i < $cnt; $i++) {
                if ($item = $option["detailadd_" . $ar[$i]]) {
                    $item->Visible = false;
                }
            }
        }
        $option = $options["action"];

        // Show column list for column visibility
        if ($this->UseColumnVisibility) {
            $option = $this->OtherOptions["column"];
            $item = &$option->addGroupOption();
            $item->Body = "";
            $item->Visible = $this->UseColumnVisibility;
            $this->createColumnOption($option, "Cedula");
            $this->createColumnOption($option, "Nacionalidad");
            $this->createColumnOption($option, "Pais_Origen");
            $this->createColumnOption($option, "Sexo");
            $this->createColumnOption($option, "Nombre");
            $this->createColumnOption($option, "Apellido");
            $this->createColumnOption($option, "Telefono");
            $this->createColumnOption($option, "Plan_Inicial");
            $this->createColumnOption($option, "Objetivo");
            $this->createColumnOption($option, "Activo");
        }

        // Set up custom actions
        foreach ($this->CustomActions as $name => $action) {
            $this->ListActions[$name] = $action;
        }

        // Set up options default
        foreach ($options as $name => $option) {
            if ($name != "column") { // Always use dropdown for column
                $option->UseDropDownButton = false;
                $option->UseButtonGroup = true;
            }
            //$option->ButtonClass = ""; // Class for button group
            $item = &$option->addGroupOption();
            $item->Body = "";
            $item->Visible = false;
        }
        $options["addedit"]->DropDownButtonPhrase = $Language->phrase("ButtonAddEdit");
        $options["detail"]->DropDownButtonPhrase = $Language->phrase("ButtonDetails");
        $options["action"]->DropDownButtonPhrase = $Language->phrase("ButtonActions");

        // Filter button
        $item = &$this->FilterOptions->add("savecurrentfilter");
        $item->Body = "<a class=\"ew-save-filter\" data-form=\"fClientesrch\" data-ew-action=\"none\">" . $Language->phrase("SaveCurrentFilter") . "</a>";
        $item->Visible = true;
        $item = &$this->FilterOptions->add("deletefilter");
        $item->Body = "<a class=\"ew-delete-filter\" data-form=\"fClientesrch\" data-ew-action=\"none\">" . $Language->phrase("DeleteFilter") . "</a>";
        $item->Visible = true;
        $this->FilterOptions->UseDropDownButton = true;
        $this->FilterOptions->UseButtonGroup = !$this->FilterOptions->UseDropDownButton;
        $this->FilterOptions->DropDownButtonPhrase = $Language->phrase("Filters");

        // Add group option item
        $item = &$this->FilterOptions->addGroupOption();
        $item->Body = "";
        $item->Visible = false;

        // Page header/footer options
        $this->HeaderOptions = new ListOptions(TagClassName: "ew-header-option", UseDropDownButton: false, UseButtonGroup: false);
        $item = &$this->HeaderOptions->addGroupOption();
        $item->Body = "";
        $item->Visible = false;
        $this->FooterOptions = new ListOptions(TagClassName: "ew-footer-option", UseDropDownButton: false, UseButtonGroup: false);
        $item = &$this->FooterOptions->addGroupOption();
        $item->Body = "";
        $item->Visible = false;

        // Show active user count from SQL
    }

    // Active user filter
    // - Get active users by SQL (SELECT COUNT(*) FROM UserTable WHERE ProfileField LIKE '%"SessionID":%')
    protected function activeUserFilter()
    {
        if (UserProfile::$FORCE_LOGOUT_USER) {
            $userProfileField = $this->Fields[Config("USER_PROFILE_FIELD_NAME")];
            return $userProfileField->Expression . " LIKE '%\"" . UserProfile::$SESSION_ID . "\":%'";
        }
        return "0=1"; // No active users
    }

    // Create new column option
    protected function createColumnOption($option, $name)
    {
        $field = $this->Fields[$name] ?? null;
        if ($field?->Visible) {
            $item = $option->add($field->Name);
            $item->Body = '<button class="dropdown-item">' .
                '<div class="form-check ew-dropdown-checkbox">' .
                '<div class="form-check-input ew-dropdown-check-input" data-field="' . $field->Param . '"></div>' .
                '<label class="form-check-label ew-dropdown-check-label">' . $field->caption() . '</label></div></button>';
        }
    }

    // Render other options
    public function renderOtherOptions()
    {
        global $Language, $Security;
        $options = &$this->OtherOptions;
        $option = $options["action"];
        // Set up list action buttons
        foreach ($this->ListActions as $listAction) {
            if ($listAction->Select == ACTION_MULTIPLE) {
                $item = &$option->add("custom_" . $listAction->Action);
                $caption = $listAction->Caption;
                $icon = ($listAction->Icon != "") ? '<i class="' . HtmlEncode($listAction->Icon) . '" data-caption="' . HtmlEncode($caption) . '"></i>' . $caption : $caption;
                $item->Body = '<button type="button" class="btn btn-default ew-action ew-list-action" title="' . HtmlEncode($caption) . '" data-caption="' . HtmlEncode($caption) . '" data-ew-action="submit" form="fClientelist"' . $listAction->toDataAttributes() . '>' . $icon . '</button>';
                $item->Visible = $listAction->Allowed;
            }
        }

        // Hide multi edit, grid edit and other options
        if ($this->TotalRecords <= 0) {
            $option = $options["addedit"];
            $item = $option["gridedit"];
            if ($item) {
                $item->Visible = false;
            }
            $option = $options["action"];
            $option->hideAllOptions();
        }
    }

    // Process list action
    protected function processListAction()
    {
        global $Language, $Security, $Response;
        $users = [];
        $user = "";
        $filter = $this->getFilterFromRecordKeys();
        $userAction = Post("action", "");
        if ($filter != "" && $userAction != "") {
            $conn = $this->getConnection();
            // Clear current action
            $this->CurrentAction = "";
            // Check permission first
            $actionCaption = $userAction;
            $listAction = $this->ListActions[$userAction] ?? null;
            if ($listAction) {
                $this->UserAction = $userAction;
                $actionCaption = $listAction->Caption ?: $listAction->Action;
                if (!$listAction->Allowed) {
                    $errmsg = str_replace('%s', $actionCaption, $Language->phrase("CustomActionNotAllowed"));
                    if (Post("ajax") == $userAction) { // Ajax
                        echo "<p class=\"text-danger\">" . $errmsg . "</p>";
                        return true;
                    } else {
                        $this->setFailureMessage($errmsg);
                        return false;
                    }
                }
            } else {
                // Skip checking, handle by Row_CustomAction
            }
            $rows = $this->loadRs($filter)->fetchAllAssociative();
            $this->SelectedCount = count($rows);
            $this->ActionValue = Post("actionvalue");

            // Call row action event
            if ($this->SelectedCount > 0) {
                if ($this->UseTransaction) {
                    $conn->beginTransaction();
                }
                $this->SelectedIndex = 0;
                foreach ($rows as $row) {
                    $this->SelectedIndex++;
                    if ($listAction) {
                        $processed = $listAction->handle($row, $this);
                        if (!$processed) {
                            break;
                        }
                    }
                    $processed = $this->rowCustomAction($userAction, $row);
                    if (!$processed) {
                        break;
                    }
                }
                if ($processed) {
                    if ($this->UseTransaction) { // Commit transaction
                        if ($conn->isTransactionActive()) {
                            $conn->commit();
                        }
                    }
                    if ($this->getSuccessMessage() == "") {
                        $this->setSuccessMessage($listAction->SuccessMessage);
                    }
                    if ($this->getSuccessMessage() == "") {
                        $this->setSuccessMessage(str_replace("%s", $actionCaption, $Language->phrase("CustomActionCompleted"))); // Set up success message
                    }
                } else {
                    if ($this->UseTransaction) { // Rollback transaction
                        if ($conn->isTransactionActive()) {
                            $conn->rollback();
                        }
                    }
                    if ($this->getFailureMessage() == "") {
                        $this->setFailureMessage($listAction->FailureMessage);
                    }

                    // Set up error message
                    if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                        // Use the message, do nothing
                    } elseif ($this->CancelMessage != "") {
                        $this->setFailureMessage($this->CancelMessage);
                        $this->CancelMessage = "";
                    } else {
                        $this->setFailureMessage(str_replace('%s', $actionCaption, $Language->phrase("CustomActionFailed")));
                    }
                }
            }
            if (Post("ajax") == $userAction) { // Ajax
                if (WithJsonResponse()) { // List action returns JSON
                    $this->clearSuccessMessage(); // Clear success message
                    $this->clearFailureMessage(); // Clear failure message
                } else {
                    if ($this->getSuccessMessage() != "") {
                        echo "<p class=\"text-success\">" . $this->getSuccessMessage() . "</p>";
                        $this->clearSuccessMessage(); // Clear success message
                    }
                    if ($this->getFailureMessage() != "") {
                        echo "<p class=\"text-danger\">" . $this->getFailureMessage() . "</p>";
                        $this->clearFailureMessage(); // Clear failure message
                    }
                }
                return true;
            }
        }
        return false; // Not ajax request
    }

    // Set up Grid
    public function setupGrid()
    {
        global $CurrentForm;
        if ($this->ExportAll && $this->isExport()) {
            $this->StopRecord = $this->TotalRecords;
        } else {
            // Set the last record to display
            if ($this->TotalRecords > $this->StartRecord + $this->DisplayRecords - 1) {
                $this->StopRecord = $this->StartRecord + $this->DisplayRecords - 1;
            } else {
                $this->StopRecord = $this->TotalRecords;
            }
        }
        $this->RecordCount = $this->StartRecord - 1;
        if ($this->CurrentRow !== false) {
            // Nothing to do
        } elseif ($this->isGridAdd() && !$this->AllowAddDeleteRow && $this->StopRecord == 0) { // Grid-Add with no records
            $this->StopRecord = $this->GridAddRowCount;
        } elseif ($this->isAdd() && $this->TotalRecords == 0) { // Inline-Add with no records
            $this->StopRecord = 1;
        }

        // Initialize aggregate
        $this->RowType = RowType::AGGREGATEINIT;
        $this->resetAttributes();
        $this->renderRow();
        if (($this->isGridAdd() || $this->isGridEdit())) { // Render template row first
            $this->RowIndex = '$rowindex$';
        }
    }

    // Set up Row
    public function setupRow()
    {
        global $CurrentForm;
        if ($this->isGridAdd() || $this->isGridEdit()) {
            if ($this->RowIndex === '$rowindex$') { // Render template row first
                $this->loadRowValues();

                // Set row properties
                $this->resetAttributes();
                $this->RowAttrs->merge(["data-rowindex" => $this->RowIndex, "id" => "r0_Cliente", "data-rowtype" => RowType::ADD]);
                $this->RowAttrs->appendClass("ew-template");
                // Render row
                $this->RowType = RowType::ADD;
                $this->renderRow();

                // Render list options
                $this->renderListOptions();

                // Reset record count for template row
                $this->RecordCount--;
                return;
            }
        }

        // Set up key count
        $this->KeyCount = $this->RowIndex;

        // Init row class and style
        $this->resetAttributes();
        $this->CssClass = "";
        if ($this->isCopy() && $this->InlineRowCount == 0 && !$this->loadRow()) { // Inline copy
            $this->CurrentAction = "add";
        }
        if ($this->isAdd() && $this->InlineRowCount == 0 || $this->isGridAdd()) {
            $this->loadRowValues(); // Load default values
            $this->OldKey = "";
            $this->setKey($this->OldKey);
        } elseif ($this->isInlineInserted() && $this->UseInfiniteScroll) {
            // Nothing to do, just use current values
        } elseif (!($this->isCopy() && $this->InlineRowCount == 0)) {
            $this->loadRowValues($this->CurrentRow); // Load row values
            if ($this->isGridEdit() || $this->isMultiEdit()) {
                $this->OldKey = $this->getKey(true); // Get from CurrentValue
                $this->setKey($this->OldKey);
            }
        }
        $this->RowType = RowType::VIEW; // Render view
        if (($this->isAdd() || $this->isCopy()) && $this->InlineRowCount == 0 || $this->isGridAdd()) { // Add
            $this->RowType = RowType::ADD; // Render add
        }

        // Inline Add/Copy row (row 0)
        if ($this->RowType == RowType::ADD && ($this->isAdd() || $this->isCopy())) {
            $this->InlineRowCount++;
            $this->RecordCount--; // Reset record count for inline add/copy row
            if ($this->TotalRecords == 0) { // Reset stop record if no records
                $this->StopRecord = 0;
            }
        } else {
            // Inline Edit row
            if ($this->RowType == RowType::EDIT && $this->isEdit()) {
                $this->InlineRowCount++;
            }
            $this->RowCount++; // Increment row count
        }

        // Set up row attributes
        $this->RowAttrs->merge([
            "data-rowindex" => $this->RowCount,
            "data-key" => $this->getKey(true),
            "id" => "r" . $this->RowCount . "_Cliente",
            "data-rowtype" => $this->RowType,
            "data-inline" => ($this->isAdd() || $this->isCopy() || $this->isEdit()) ? "true" : "false", // Inline-Add/Copy/Edit
            "class" => ($this->RowCount % 2 != 1) ? "ew-table-alt-row" : "",
        ]);
        if ($this->isAdd() && $this->RowType == RowType::ADD || $this->isEdit() && $this->RowType == RowType::EDIT) { // Inline-Add/Edit row
            $this->RowAttrs->appendClass("table-active");
        }

        // Render row
        $this->renderRow();

        // Render list options
        $this->renderListOptions();
    }

    // Load basic search values
    protected function loadBasicSearchValues()
    {
        $this->BasicSearch->setKeyword(Get(Config("TABLE_BASIC_SEARCH"), ""), false);
        if ($this->BasicSearch->Keyword != "" && $this->Command == "") {
            $this->Command = "search";
        }
        $this->BasicSearch->setType(Get(Config("TABLE_BASIC_SEARCH_TYPE"), ""), false);
    }

    // Load search values for validation
    protected function loadSearchValues()
    {
        // Load search values
        $hasValue = false;

        // Load query builder rules
        $rules = Post("rules");
        if ($rules && $this->Command == "") {
            $this->QueryRules = $rules;
            $this->Command = "search";
        }

        // Cedula
        if ($this->Cedula->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Cedula->AdvancedSearch->SearchValue != "" || $this->Cedula->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Nacionalidad
        if ($this->Nacionalidad->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Nacionalidad->AdvancedSearch->SearchValue != "" || $this->Nacionalidad->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Pais_Origen
        if ($this->Pais_Origen->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Pais_Origen->AdvancedSearch->SearchValue != "" || $this->Pais_Origen->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Fecha_Nacimiento
        if ($this->Fecha_Nacimiento->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Fecha_Nacimiento->AdvancedSearch->SearchValue != "" || $this->Fecha_Nacimiento->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Sexo
        if ($this->Sexo->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Sexo->AdvancedSearch->SearchValue != "" || $this->Sexo->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Nombre
        if ($this->Nombre->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Nombre->AdvancedSearch->SearchValue != "" || $this->Nombre->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Apellido
        if ($this->Apellido->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Apellido->AdvancedSearch->SearchValue != "" || $this->Apellido->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Direccion_Hab
        if ($this->Direccion_Hab->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Direccion_Hab->AdvancedSearch->SearchValue != "" || $this->Direccion_Hab->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Telefono
        if ($this->Telefono->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Telefono->AdvancedSearch->SearchValue != "" || $this->Telefono->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Telefono2
        if ($this->Telefono2->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Telefono2->AdvancedSearch->SearchValue != "" || $this->Telefono2->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Peso_Inicial_Kilos
        if ($this->Peso_Inicial_Kilos->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Peso_Inicial_Kilos->AdvancedSearch->SearchValue != "" || $this->Peso_Inicial_Kilos->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Plan_Inicial
        if ($this->Plan_Inicial->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Plan_Inicial->AdvancedSearch->SearchValue != "" || $this->Plan_Inicial->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Fecha_Inscripcion
        if ($this->Fecha_Inscripcion->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Fecha_Inscripcion->AdvancedSearch->SearchValue != "" || $this->Fecha_Inscripcion->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Fecha_Creacion
        if ($this->Fecha_Creacion->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Fecha_Creacion->AdvancedSearch->SearchValue != "" || $this->Fecha_Creacion->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Objetivo
        if ($this->Objetivo->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Objetivo->AdvancedSearch->SearchValue != "" || $this->Objetivo->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Activo
        if ($this->Activo->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Activo->AdvancedSearch->SearchValue != "" || $this->Activo->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }
        if (is_array($this->Activo->AdvancedSearch->SearchValue)) {
            $this->Activo->AdvancedSearch->SearchValue = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $this->Activo->AdvancedSearch->SearchValue);
        }
        if (is_array($this->Activo->AdvancedSearch->SearchValue2)) {
            $this->Activo->AdvancedSearch->SearchValue2 = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $this->Activo->AdvancedSearch->SearchValue2);
        }

        // Row_ID
        if ($this->Row_ID->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Row_ID->AdvancedSearch->SearchValue != "" || $this->Row_ID->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }
        return $hasValue;
    }

    /**
     * Load result set
     *
     * @param int $offset Offset
     * @param int $rowcnt Maximum number of rows
     * @return Doctrine\DBAL\Result Result
     */
    public function loadRecordset($offset = -1, $rowcnt = -1)
    {
        // Load List page SQL (QueryBuilder)
        $sql = $this->getListSql();

        // Load result set
        if ($offset > -1) {
            $sql->setFirstResult($offset);
        }
        if ($rowcnt > 0) {
            $sql->setMaxResults($rowcnt);
        }
        $result = $sql->executeQuery();
        if (property_exists($this, "TotalRecords") && $rowcnt < 0) {
            $this->TotalRecords = $result->rowCount();
            if ($this->TotalRecords <= 0) { // Handle database drivers that does not return rowCount()
                $this->TotalRecords = $this->getRecordCount($this->getListSql());
            }
        }

        // Call Recordset Selected event
        $this->recordsetSelected($result);
        return $result;
    }

    /**
     * Load records as associative array
     *
     * @param int $offset Offset
     * @param int $rowcnt Maximum number of rows
     * @return void
     */
    public function loadRows($offset = -1, $rowcnt = -1)
    {
        // Load List page SQL (QueryBuilder)
        $sql = $this->getListSql();

        // Load result set
        if ($offset > -1) {
            $sql->setFirstResult($offset);
        }
        if ($rowcnt > 0) {
            $sql->setMaxResults($rowcnt);
        }
        $result = $sql->executeQuery();
        return $result->fetchAllAssociative();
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
        $this->ViewUrl = $this->getViewUrl();
        $this->EditUrl = $this->getEditUrl();
        $this->InlineEditUrl = $this->getInlineEditUrl();
        $this->CopyUrl = $this->getCopyUrl();
        $this->InlineCopyUrl = $this->getInlineCopyUrl();
        $this->DeleteUrl = $this->getDeleteUrl();

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // Cedula

        // Nacionalidad

        // Pais_Origen

        // Fecha_Nacimiento

        // Sexo

        // Nombre

        // Apellido

        // Direccion_Hab

        // Telefono

        // Telefono2

        // Peso_Inicial_Kilos

        // Plan_Inicial

        // Fecha_Inscripcion

        // Fecha_Creacion

        // Objetivo

        // Activo

        // Row_ID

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
            $this->Cedula->TooltipValue = "";

            // Nacionalidad
            $this->Nacionalidad->HrefValue = "";
            $this->Nacionalidad->TooltipValue = "";

            // Pais_Origen
            $this->Pais_Origen->HrefValue = "";
            $this->Pais_Origen->TooltipValue = "";

            // Sexo
            $this->Sexo->HrefValue = "";
            $this->Sexo->TooltipValue = "";

            // Nombre
            $this->Nombre->HrefValue = "";
            $this->Nombre->TooltipValue = "";

            // Apellido
            $this->Apellido->HrefValue = "";
            $this->Apellido->TooltipValue = "";

            // Telefono
            $this->Telefono->HrefValue = "";
            $this->Telefono->TooltipValue = "";

            // Plan_Inicial
            $this->Plan_Inicial->HrefValue = "";
            $this->Plan_Inicial->TooltipValue = "";

            // Objetivo
            $this->Objetivo->HrefValue = "";
            $this->Objetivo->TooltipValue = "";

            // Activo
            $this->Activo->HrefValue = "";
            $this->Activo->TooltipValue = "";
        } elseif ($this->RowType == RowType::SEARCH) {
            // Cedula
            $this->Cedula->setupEditAttributes();
            $this->Cedula->EditValue = $this->Cedula->AdvancedSearch->SearchValue;
            $this->Cedula->PlaceHolder = RemoveHtml($this->Cedula->caption());

            // Nacionalidad
            $this->Nacionalidad->setupEditAttributes();
            $this->Nacionalidad->EditValue = $this->Nacionalidad->options(true);
            $this->Nacionalidad->PlaceHolder = RemoveHtml($this->Nacionalidad->caption());

            // Pais_Origen
            $this->Pais_Origen->setupEditAttributes();
            $this->Pais_Origen->PlaceHolder = RemoveHtml($this->Pais_Origen->caption());

            // Sexo
            $this->Sexo->EditValue = $this->Sexo->options(false);
            $this->Sexo->PlaceHolder = RemoveHtml($this->Sexo->caption());

            // Nombre
            $this->Nombre->setupEditAttributes();
            if (!$this->Nombre->Raw) {
                $this->Nombre->AdvancedSearch->SearchValue = HtmlDecode($this->Nombre->AdvancedSearch->SearchValue);
            }
            $this->Nombre->EditValue = HtmlEncode($this->Nombre->AdvancedSearch->SearchValue);
            $this->Nombre->PlaceHolder = RemoveHtml($this->Nombre->caption());

            // Apellido
            $this->Apellido->setupEditAttributes();
            if (!$this->Apellido->Raw) {
                $this->Apellido->AdvancedSearch->SearchValue = HtmlDecode($this->Apellido->AdvancedSearch->SearchValue);
            }
            $this->Apellido->EditValue = HtmlEncode($this->Apellido->AdvancedSearch->SearchValue);
            $this->Apellido->PlaceHolder = RemoveHtml($this->Apellido->caption());

            // Telefono
            $this->Telefono->setupEditAttributes();
            if (!$this->Telefono->Raw) {
                $this->Telefono->AdvancedSearch->SearchValue = HtmlDecode($this->Telefono->AdvancedSearch->SearchValue);
            }
            $this->Telefono->EditValue = HtmlEncode($this->Telefono->AdvancedSearch->SearchValue);
            $this->Telefono->PlaceHolder = RemoveHtml($this->Telefono->caption());

            // Plan_Inicial
            $this->Plan_Inicial->setupEditAttributes();
            $this->Plan_Inicial->PlaceHolder = RemoveHtml($this->Plan_Inicial->caption());

            // Objetivo
            $this->Objetivo->setupEditAttributes();
            $this->Objetivo->EditValue = HtmlEncode($this->Objetivo->AdvancedSearch->SearchValue);
            $this->Objetivo->PlaceHolder = RemoveHtml($this->Objetivo->caption());

            // Activo
            $this->Activo->EditValue = $this->Activo->options(false);
            $this->Activo->PlaceHolder = RemoveHtml($this->Activo->caption());
        }
        if ($this->RowType == RowType::ADD || $this->RowType == RowType::EDIT || $this->RowType == RowType::SEARCH) { // Add/Edit/Search row
            $this->setupFieldTitles();
        }

        // Call Row Rendered event
        if ($this->RowType != RowType::AGGREGATEINIT) {
            $this->rowRendered();
        }
    }

    // Validate search
    protected function validateSearch()
    {
        // Check if validation required
        if (!Config("SERVER_VALIDATE")) {
            return true;
        }

        // Return validate result
        $validateSearch = !$this->hasInvalidFields();

        // Call Form_CustomValidate event
        $formCustomError = "";
        $validateSearch = $validateSearch && $this->formCustomValidate($formCustomError);
        if ($formCustomError != "") {
            $this->setFailureMessage($formCustomError);
        }
        return $validateSearch;
    }

    // Load advanced search
    public function loadAdvancedSearch()
    {
        $this->Cedula->AdvancedSearch->load();
        $this->Nacionalidad->AdvancedSearch->load();
        $this->Pais_Origen->AdvancedSearch->load();
        $this->Fecha_Nacimiento->AdvancedSearch->load();
        $this->Sexo->AdvancedSearch->load();
        $this->Nombre->AdvancedSearch->load();
        $this->Apellido->AdvancedSearch->load();
        $this->Direccion_Hab->AdvancedSearch->load();
        $this->Telefono->AdvancedSearch->load();
        $this->Telefono2->AdvancedSearch->load();
        $this->Peso_Inicial_Kilos->AdvancedSearch->load();
        $this->Plan_Inicial->AdvancedSearch->load();
        $this->Fecha_Inscripcion->AdvancedSearch->load();
        $this->Fecha_Creacion->AdvancedSearch->load();
        $this->Objetivo->AdvancedSearch->load();
        $this->Activo->AdvancedSearch->load();
        $this->Row_ID->AdvancedSearch->load();
    }

    // Set up search options
    protected function setupSearchOptions()
    {
        global $Language, $Security;
        $pageUrl = $this->pageUrl(false);
        $this->SearchOptions = new ListOptions(TagClassName: "ew-search-option");

        // Search button
        $item = &$this->SearchOptions->add("searchtoggle");
        $searchToggleClass = ($this->SearchWhere != "") ? " active" : "";
        $item->Body = "<a class=\"btn btn-default ew-search-toggle" . $searchToggleClass . "\" role=\"button\" title=\"" . $Language->phrase("SearchPanel") . "\" data-caption=\"" . $Language->phrase("SearchPanel") . "\" data-ew-action=\"search-toggle\" data-form=\"fClientesrch\" aria-pressed=\"" . ($searchToggleClass == " active" ? "true" : "false") . "\">" . $Language->phrase("SearchLink") . "</a>";
        $item->Visible = true;

        // Show all button
        $item = &$this->SearchOptions->add("showall");
        if ($this->UseCustomTemplate || !$this->UseAjaxActions) {
            $item->Body = "<a class=\"btn btn-default ew-show-all\" role=\"button\" title=\"" . $Language->phrase("ShowAll") . "\" data-caption=\"" . $Language->phrase("ShowAll") . "\" href=\"" . $pageUrl . "cmd=reset\">" . $Language->phrase("ShowAllBtn") . "</a>";
        } else {
            $item->Body = "<a class=\"btn btn-default ew-show-all\" role=\"button\" title=\"" . $Language->phrase("ShowAll") . "\" data-caption=\"" . $Language->phrase("ShowAll") . "\" data-ew-action=\"refresh\" data-url=\"" . $pageUrl . "cmd=reset\">" . $Language->phrase("ShowAllBtn") . "</a>";
        }
        $item->Visible = ($this->SearchWhere != $this->DefaultSearchWhere && $this->SearchWhere != "0=101");

        // Button group for search
        $this->SearchOptions->UseDropDownButton = false;
        $this->SearchOptions->UseButtonGroup = true;
        $this->SearchOptions->DropDownButtonPhrase = $Language->phrase("ButtonSearch");

        // Add group option item
        $item = &$this->SearchOptions->addGroupOption();
        $item->Body = "";
        $item->Visible = false;

        // Hide search options
        if ($this->isExport() || $this->CurrentAction && $this->CurrentAction != "search") {
            $this->SearchOptions->hideAllOptions();
        }
        if (!$Security->canSearch()) {
            $this->SearchOptions->hideAllOptions();
            $this->FilterOptions->hideAllOptions();
        }
    }

    // Check if any search fields
    public function hasSearchFields()
    {
        return true;
    }

    // Render search options
    protected function renderSearchOptions()
    {
        if (!$this->hasSearchFields() && $this->SearchOptions["searchtoggle"]) {
            $this->SearchOptions["searchtoggle"]->Visible = false;
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $url = preg_replace('/\?cmd=reset(all){0,1}$/i', '', $url); // Remove cmd=reset(all)
        $Breadcrumb->add("list", $this->TableVar, $url, "", $this->TableVar, true);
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
        $infiniteScroll = ConvertToBool(Param("infinitescroll"));
        if ($pageNo !== null) { // Check for "pageno" parameter first
            $pageNo = ParseInteger($pageNo);
            if (is_numeric($pageNo)) {
                $this->StartRecord = ($pageNo - 1) * $this->DisplayRecords + 1;
                if ($this->StartRecord <= 0) {
                    $this->StartRecord = 1;
                } elseif ($this->StartRecord >= (int)(($this->TotalRecords - 1) / $this->DisplayRecords) * $this->DisplayRecords + 1) {
                    $this->StartRecord = (int)(($this->TotalRecords - 1) / $this->DisplayRecords) * $this->DisplayRecords + 1;
                }
            }
        } elseif ($startRec !== null && is_numeric($startRec)) { // Check for "start" parameter
            $this->StartRecord = $startRec;
        } elseif (!$infiniteScroll) {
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

    // Parse query builder rule
    protected function parseRules($group, $fieldName = "", $itemName = "") {
        $group["condition"] ??= "AND";
        if (!in_array($group["condition"], ["AND", "OR"])) {
            throw new \Exception("Unable to build SQL query with condition '" . $group["condition"] . "'");
        }
        if (!is_array($group["rules"] ?? null)) {
            return "";
        }
        $parts = [];
        foreach ($group["rules"] as $rule) {
            if (is_array($rule["rules"] ?? null) && count($rule["rules"]) > 0) {
                $part = $this->parseRules($rule, $fieldName, $itemName);
                if ($part) {
                    $parts[] = "(" . " " . $part . " " . ")" . " ";
                }
            } else {
                $field = $rule["field"];
                $fld = $this->fieldByParam($field);
                $dbid = $this->Dbid;
                if ($fld instanceof ReportField && is_array($fld->DashboardSearchSourceFields)) {
                    $item = $fld->DashboardSearchSourceFields[$itemName] ?? null;
                    if ($item) {
                        $tbl = Container($item["table"]);
                        $dbid = $tbl->Dbid;
                        $fld = $tbl->Fields[$item["field"]];
                    } else {
                        $fld = null;
                    }
                }
                if ($fld && ($fieldName == "" || $fld->Name == $fieldName)) { // Field name not specified or matched field name
                    $fldOpr = array_search($rule["operator"], Config("CLIENT_SEARCH_OPERATORS"));
                    $ope = Config("QUERY_BUILDER_OPERATORS")[$rule["operator"]] ?? null;
                    if (!$ope || !$fldOpr) {
                        throw new \Exception("Unknown SQL operation for operator '" . $rule["operator"] . "'");
                    }
                    if ($ope["nb_inputs"] > 0 && isset($rule["value"]) && !EmptyValue($rule["value"]) || IsNullOrEmptyOperator($fldOpr)) {
                        $fldVal = $rule["value"];
                        if (is_array($fldVal)) {
                            $fldVal = $fld->isMultiSelect() ? implode(Config("MULTIPLE_OPTION_SEPARATOR"), $fldVal) : $fldVal[0];
                        }
                        $useFilter = $fld->UseFilter; // Query builder does not use filter
                        try {
                            if ($fld instanceof ReportField) { // Search report fields
                                if ($fld->SearchType == "dropdown") {
                                    if (is_array($fldVal)) {
                                        $sql = "";
                                        foreach ($fldVal as $val) {
                                            AddFilter($sql, DropDownFilter($fld, $val, $fldOpr, $dbid), "OR");
                                        }
                                        $parts[] = $sql;
                                    } else {
                                        $parts[] = DropDownFilter($fld, $fldVal, $fldOpr, $dbid);
                                    }
                                } else {
                                    $fld->AdvancedSearch->SearchOperator = $fldOpr;
                                    $fld->AdvancedSearch->SearchValue = $fldVal;
                                    $parts[] = GetReportFilter($fld, false, $dbid);
                                }
                            } else { // Search normal fields
                                if ($fld->isMultiSelect()) {
                                    $parts[] = $fldVal != "" ? GetMultiSearchSql($fld, $fldOpr, ConvertSearchValue($fldVal, $fldOpr, $fld), $this->Dbid) : "";
                                } else {
                                    $fldVal2 = ContainsString($fldOpr, "BETWEEN") ? $rule["value"][1] : ""; // BETWEEN
                                    if (is_array($fldVal2)) {
                                        $fldVal2 = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $fldVal2);
                                    }
                                    $fld->AdvancedSearch->SearchValue = ConvertSearchValue($fldVal, $fldOpr, $fld);
                                    $fld->AdvancedSearch->SearchValue2 = ConvertSearchValue($fldVal2, $fldOpr, $fld);
                                    $parts[] = GetSearchSql(
                                        $fld,
                                        $fld->AdvancedSearch->SearchValue, // SearchValue
                                        $fldOpr,
                                        "", // $fldCond not used
                                        $fld->AdvancedSearch->SearchValue2, // SearchValue2
                                        "", // $fldOpr2 not used
                                        $this->Dbid
                                    );
                                }
                            }
                        } finally {
                            $fld->UseFilter = $useFilter;
                        }
                    }
                }
            }
        }
        $where = "";
        foreach ($parts as $part) {
            AddFilter($where, $part, $group["condition"]);
        }
        if ($where && ($group["not"] ?? false)) {
            $where = "NOT (" . $where . ")";
        }
        return $where;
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

    // ListOptions Load event
    public function listOptionsLoad()
    {
        // Example:
        //$opt = &$this->ListOptions->add("new");
        //$opt->Header = "xxx";
        //$opt->OnLeft = true; // Link on left
        //$opt->moveTo(0); // Move to first column
    }

    // ListOptions Rendering event
    public function listOptionsRendering()
    {
        //Container("DetailTableGrid")->DetailAdd = (...condition...); // Set to true or false conditionally
        //Container("DetailTableGrid")->DetailEdit = (...condition...); // Set to true or false conditionally
        //Container("DetailTableGrid")->DetailView = (...condition...); // Set to true or false conditionally
    }

    // ListOptions Rendered event
    public function listOptionsRendered()
    {
        // Example:
        //$this->ListOptions["new"]->Body = "xxx";
    }

    // Row Custom Action event
    public function rowCustomAction($action, $row)
    {
        // Return false to abort
        return true;
    }

    // Page Exporting event
    // $doc = export object
    public function pageExporting(&$doc)
    {
        //$doc->Text = "my header"; // Export header
        //return false; // Return false to skip default export and use Row_Export event
        return true; // Return true to use default export and skip Row_Export event
    }

    // Row Export event
    // $doc = export document object
    public function rowExport($doc, $rs)
    {
        //$doc->Text .= "my content"; // Build HTML with field value: $rs["MyField"] or $this->MyField->ViewValue
    }

    // Page Exported event
    // $doc = export document object
    public function pageExported($doc)
    {
        //$doc->Text .= "my footer"; // Export footer
        //Log($doc->Text);
    }

    // Page Importing event
    public function pageImporting(&$builder, &$options)
    {
        //var_dump($options); // Show all options for importing
        //$builder = fn($workflow) => $workflow->addStep($myStep);
        //return false; // Return false to skip import
        return true;
    }

    // Row Import event
    public function rowImport(&$row, $cnt)
    {
        //Log($cnt); // Import record count
        //var_dump($row); // Import row
        //return false; // Return false to skip import
        return true;
    }

    // Page Imported event
    public function pageImported($obj, $results)
    {
        //var_dump($obj); // Workflow result object
        //var_dump($results); // Import results
    }
}
