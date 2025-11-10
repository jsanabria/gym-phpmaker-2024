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
class ContratoPagosGrid extends ContratoPagos
{
    use MessagesTrait;

    // Page ID
    public $PageID = "grid";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "ContratoPagosGrid";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Grid form hidden field names
    public $FormName = "fContrato_Pagosgrid";
    public $FormActionName = "";
    public $FormBlankRowName = "";
    public $FormKeyCountName = "";

    // CSS class/style
    public $CurrentPageName = "ContratoPagosGrid";

    // Page URLs
    public $AddUrl;
    public $EditUrl;
    public $DeleteUrl;
    public $ViewUrl;
    public $CopyUrl;
    public $ListUrl;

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
        $this->Contrato->Visible = false;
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
        $this->FormActionName = Config("FORM_ROW_ACTION_NAME");
        $this->FormBlankRowName = Config("FORM_BLANK_ROW_NAME");
        $this->FormKeyCountName = Config("FORM_KEY_COUNT_NAME");
        $this->TableVar = 'Contrato_Pagos';
        $this->TableName = 'Contrato_Pagos';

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
        $this->FormActionName .= "_" . $this->FormName;
        $this->OldKeyName .= "_" . $this->FormName;
        $this->FormBlankRowName .= "_" . $this->FormName;
        $this->FormKeyCountName .= "_" . $this->FormName;
        $GLOBALS["Grid"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Contrato_Pagos)
        if (!isset($GLOBALS["Contrato_Pagos"]) || $GLOBALS["Contrato_Pagos"]::class == PROJECT_NAMESPACE . "Contrato_Pagos") {
            $GLOBALS["Contrato_Pagos"] = &$this;
        }
        $this->AddUrl = "ContratoPagosAdd";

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

        // List options
        $this->ListOptions = new ListOptions(Tag: "td", TableVar: $this->TableVar);

        // Other options
        $this->OtherOptions = new ListOptionsArray();

        // Grid-Add/Edit
        $this->OtherOptions["addedit"] = new ListOptions(
            TagClassName: "ew-add-edit-option",
            UseDropDownButton: false,
            DropDownButtonPhrase: $Language->phrase("ButtonAddEdit"),
            UseButtonGroup: true
        );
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
        unset($GLOBALS["Grid"]);
        if ($url === "") {
            return;
        }
        if (!IsApi() && method_exists($this, "pageRedirecting")) {
            $this->pageRedirecting($url);
        }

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
            SaveDebugMessage();
            Redirect(GetUrl($url));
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
    public $ShowOtherOptions = false;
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

        // Use layout
        $this->UseLayout = $this->UseLayout && ConvertToBool(Param(Config("PAGE_LAYOUT"), true));

        // View
        $this->View = Get(Config("VIEW"));

        // Load user profile
        if (IsLoggedIn()) {
            Profile()->setUserName(CurrentUserName())->loadFromStorage();
        }
        if (Param("export") !== null) {
            $this->Export = Param("export");
        }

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

        // Set up master detail parameters
        $this->setupMasterParms();

        // Setup other options
        $this->setupOtherOptions();

        // Set up lookup cache
        $this->setupLookupOptions($this->Metodo_Pago);
        $this->setupLookupOptions($this->Moneda);
        $this->setupLookupOptions($this->Banco);

        // Load default values for add
        $this->loadDefaultValues();

        // Update form name to avoid conflict
        if ($this->IsModal) {
            $this->FormName = "fContrato_Pagosgrid";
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

        // Set up records per page
        $this->setupDisplayRecords();

        // Handle reset command
        $this->resetCmd();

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

        // Hide other options
        if ($this->isExport()) {
            $this->OtherOptions->hideAllOptions();
        }

        // Show grid delete link for grid add / grid edit
        if ($this->AllowAddDeleteRow) {
            if ($this->isGridAdd() || $this->isGridEdit()) {
                $item = $this->ListOptions["griddelete"];
                if ($item) {
                    $item->Visible = $Security->allowDelete(CurrentProjectID() . $this->TableName);
                }
            }
        }

        // Set up sorting order
        $this->setupSortOrder();

        // Restore display records
        if ($this->Command != "json" && $this->getRecordsPerPage() != "") {
            $this->DisplayRecords = $this->getRecordsPerPage(); // Restore from Session
        } else {
            $this->DisplayRecords = 20; // Load default
            $this->setRecordsPerPage($this->DisplayRecords); // Save default to Session
        }

        // Build filter
        if (!$Security->canList()) {
            $this->Filter = "(0=1)"; // Filter all records
        }

        // Restore master/detail filter from session
        $this->DbMasterFilter = $this->getMasterFilterFromSession(); // Restore master filter from session
        $this->DbDetailFilter = $this->getDetailFilterFromSession(); // Restore detail filter from session
        AddFilter($this->Filter, $this->DbDetailFilter);
        AddFilter($this->Filter, $this->SearchWhere);

        // Load master record
        if ($this->CurrentMode != "add" && $this->DbMasterFilter != "" && $this->getCurrentMasterTable() == "Contrato_Cliente") {
            $masterTbl = Container("Contrato_Cliente");
            $rsmaster = $masterTbl->loadRs($this->DbMasterFilter)->fetchAssociative();
            $this->MasterRecordExists = $rsmaster !== false;
            if (!$this->MasterRecordExists) {
                $this->setFailureMessage($Language->phrase("NoRecord")); // Set no record found
                $this->terminate("ContratoClienteList"); // Return to master page
                return;
            } else {
                $masterTbl->loadListRowValues($rsmaster);
                $masterTbl->RowType = RowType::MASTER; // Master row
                $masterTbl->renderListRow();
            }
        }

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
            if ($this->CurrentMode == "copy") {
                $this->TotalRecords = $this->listRecordCount();
                $this->StartRecord = 1;
                $this->DisplayRecords = $this->TotalRecords;
                $this->Recordset = $this->loadRecordset($this->StartRecord - 1, $this->DisplayRecords);
            } else {
                $this->CurrentFilter = "0=1";
                $this->StartRecord = 1;
                $this->DisplayRecords = $this->GridAddRowCount;
            }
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
            $this->DisplayRecords = $this->TotalRecords; // Display all records
            $this->Recordset = $this->loadRecordset($this->StartRecord - 1, $this->DisplayRecords);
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

    // Exit inline mode
    protected function clearInlineMode()
    {
        $this->Monto_Moneda->FormValue = ""; // Clear form value
        $this->Tasa_Moneda->FormValue = ""; // Clear form value
        $this->Monto_Bs->FormValue = ""; // Clear form value
        $this->Tasa_USD->FormValue = ""; // Clear form value
        $this->Monto_USD->FormValue = ""; // Clear form value
        $this->LastAction = $this->CurrentAction; // Save last action
        $this->CurrentAction = ""; // Clear action
        $_SESSION[SESSION_INLINE_MODE] = ""; // Clear inline mode
    }

    // Switch to grid add mode
    protected function gridAddMode()
    {
        $this->CurrentAction = "gridadd";
        $_SESSION[SESSION_INLINE_MODE] = "gridadd";
        $this->hideFieldsForAddEdit();
    }

    // Switch to grid edit mode
    protected function gridEditMode()
    {
        $this->CurrentAction = "gridedit";
        $_SESSION[SESSION_INLINE_MODE] = "gridedit";
        $this->hideFieldsForAddEdit();
    }

    // Perform update to grid
    public function gridUpdate()
    {
        global $Language, $CurrentForm;
        $gridUpdate = true;

        // Get old result set
        $this->CurrentFilter = $this->buildKeyFilter();
        if ($this->CurrentFilter == "") {
            $this->CurrentFilter = "0=1";
        }
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        if ($rs = $conn->executeQuery($sql)) {
            $rsold = $rs->fetchAllAssociative();
        }

        // Call Grid Updating event
        if (!$this->gridUpdating($rsold)) {
            if ($this->getFailureMessage() == "") {
                $this->setFailureMessage($Language->phrase("GridEditCancelled")); // Set grid edit cancelled message
            }
            $this->EventCancelled = true;
            return false;
        }
        $this->loadDefaultValues();
        if ($this->AuditTrailOnEdit) {
            $this->writeAuditTrailDummy($Language->phrase("BatchUpdateBegin")); // Batch update begin
        }
        $wrkfilter = "";
        $key = "";

        // Update row index and get row key
        $CurrentForm->resetIndex();
        $rowcnt = strval($CurrentForm->getValue($this->FormKeyCountName));
        if ($rowcnt == "" || !is_numeric($rowcnt)) {
            $rowcnt = 0;
        }

        // Update all rows based on key
        for ($rowindex = 1; $rowindex <= $rowcnt; $rowindex++) {
            $CurrentForm->Index = $rowindex;
            $this->setKey($CurrentForm->getValue($this->OldKeyName));
            $rowaction = strval($CurrentForm->getValue($this->FormActionName));

            // Load all values and keys
            if ($rowaction != "insertdelete" && $rowaction != "hide") { // Skip insert then deleted rows / hidden rows for grid edit
                $this->loadFormValues(); // Get form values
                if ($rowaction == "" || $rowaction == "edit" || $rowaction == "delete") {
                    $gridUpdate = $this->OldKey != ""; // Key must not be empty
                } else {
                    $gridUpdate = true;
                }

                // Skip empty row
                if ($rowaction == "insert" && $this->emptyRow()) {
                // Validate form and insert/update/delete record
                } elseif ($gridUpdate) {
                    if ($rowaction == "delete") {
                        $this->CurrentFilter = $this->getRecordFilter();
                        $gridUpdate = $this->deleteRows(); // Delete this row
                    } else {
                        if ($rowaction == "insert") {
                            $gridUpdate = $this->addRow(); // Insert this row
                        } else {
                            if ($this->OldKey != "") {
                                $this->SendEmail = false; // Do not send email on update success
                                $gridUpdate = $this->editRow(); // Update this row
                            }
                        } // End update
                        if ($gridUpdate) { // Get inserted or updated filter
                            AddFilter($wrkfilter, $this->getRecordFilter(), "OR");
                        }
                    }
                }
                if ($gridUpdate) {
                    if ($key != "") {
                        $key .= ", ";
                    }
                    $key .= $this->OldKey;
                } else {
                    $this->EventCancelled = true;
                    break;
                }
            }
        }
        if ($gridUpdate) {
            $this->FilterForModalActions = $wrkfilter;

            // Get new records
            $rsnew = $conn->fetchAllAssociative($sql);

            // Call Grid_Updated event
            $this->gridUpdated($rsold, $rsnew);
            if ($this->AuditTrailOnEdit) {
                $this->writeAuditTrailDummy($Language->phrase("BatchUpdateSuccess")); // Batch update success
            }
            $this->clearInlineMode(); // Clear inline edit mode
        } else {
            if ($this->AuditTrailOnEdit) {
                $this->writeAuditTrailDummy($Language->phrase("BatchUpdateRollback")); // Batch update rollback
            }
            if ($this->getFailureMessage() == "") {
                $this->setFailureMessage($Language->phrase("UpdateFailed")); // Set update failed message
            }
        }
        return $gridUpdate;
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

    // Perform grid add
    public function gridInsert()
    {
        global $Language, $CurrentForm;
        $rowindex = 1;
        $gridInsert = false;
        $conn = $this->getConnection();

        // Call Grid Inserting event
        if (!$this->gridInserting()) {
            if ($this->getFailureMessage() == "") {
                $this->setFailureMessage($Language->phrase("GridAddCancelled")); // Set grid add cancelled message
            }
            $this->EventCancelled = true;
            return false;
        }
        $this->loadDefaultValues();

        // Init key filter
        $wrkfilter = "";
        $addcnt = 0;
        if ($this->AuditTrailOnAdd) {
            $this->writeAuditTrailDummy($Language->phrase("BatchInsertBegin")); // Batch insert begin
        }
        $key = "";

        // Get row count
        $CurrentForm->resetIndex();
        $rowcnt = strval($CurrentForm->getValue($this->FormKeyCountName));
        if ($rowcnt == "" || !is_numeric($rowcnt)) {
            $rowcnt = 0;
        }

        // Insert all rows
        for ($rowindex = 1; $rowindex <= $rowcnt; $rowindex++) {
            // Load current row values
            $CurrentForm->Index = $rowindex;
            $rowaction = strval($CurrentForm->getValue($this->FormActionName));
            if ($rowaction != "" && $rowaction != "insert") {
                continue; // Skip
            }
            $rsold = null;
            if ($rowaction == "insert") {
                $this->OldKey = strval($CurrentForm->getValue($this->OldKeyName));
                $rsold = $this->loadOldRecord(); // Load old record
            }
            $this->loadFormValues(); // Get form values
            if (!$this->emptyRow()) {
                $addcnt++;
                $this->SendEmail = false; // Do not send email on insert success
                $gridInsert = $this->addRow($rsold); // Insert row (already validated by validateGridForm())
                if ($gridInsert) {
                    if ($key != "") {
                        $key .= Config("COMPOSITE_KEY_SEPARATOR");
                    }
                    $key .= $this->Id->CurrentValue;

                    // Add filter for this record
                    AddFilter($wrkfilter, $this->getRecordFilter(), "OR");
                } else {
                    $this->EventCancelled = true;
                    break;
                }
            }
        }
        if ($addcnt == 0) { // No record inserted
            $this->clearInlineMode(); // Clear grid add mode and return
            return true;
        }
        if ($gridInsert) {
            // Get new records
            $this->CurrentFilter = $wrkfilter;
            $this->FilterForModalActions = $wrkfilter;
            $sql = $this->getCurrentSql();
            $rsnew = $conn->fetchAllAssociative($sql);

            // Call Grid_Inserted event
            $this->gridInserted($rsnew);
            if ($this->AuditTrailOnAdd) {
                $this->writeAuditTrailDummy($Language->phrase("BatchInsertSuccess")); // Batch insert success
            }
            $this->clearInlineMode(); // Clear grid add mode
        } else {
            if ($this->AuditTrailOnAdd) {
                $this->writeAuditTrailDummy($Language->phrase("BatchInsertRollback")); // Batch insert rollback
            }
            if ($this->getFailureMessage() == "") {
                $this->setFailureMessage($Language->phrase("InsertFailed")); // Set insert failed message
            }
        }
        return $gridInsert;
    }

    // Check if empty row
    public function emptyRow()
    {
        global $CurrentForm;
        if (
            $CurrentForm->hasValue("x_Metodo_Pago") &&
            $CurrentForm->hasValue("o_Metodo_Pago") &&
            $this->Metodo_Pago->CurrentValue != $this->Metodo_Pago->DefaultValue &&
            !($this->Metodo_Pago->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Metodo_Pago->CurrentValue == $this->Metodo_Pago->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_Referencia") &&
            $CurrentForm->hasValue("o_Referencia") &&
            $this->Referencia->CurrentValue != $this->Referencia->DefaultValue &&
            !($this->Referencia->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Referencia->CurrentValue == $this->Referencia->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_Monto_Moneda") &&
            $CurrentForm->hasValue("o_Monto_Moneda") &&
            $this->Monto_Moneda->CurrentValue != $this->Monto_Moneda->DefaultValue &&
            !($this->Monto_Moneda->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Monto_Moneda->CurrentValue == $this->Monto_Moneda->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_Moneda") &&
            $CurrentForm->hasValue("o_Moneda") &&
            $this->Moneda->CurrentValue != $this->Moneda->DefaultValue &&
            !($this->Moneda->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Moneda->CurrentValue == $this->Moneda->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_Tasa_Moneda") &&
            $CurrentForm->hasValue("o_Tasa_Moneda") &&
            $this->Tasa_Moneda->CurrentValue != $this->Tasa_Moneda->DefaultValue &&
            !($this->Tasa_Moneda->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Tasa_Moneda->CurrentValue == $this->Tasa_Moneda->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_Monto_Bs") &&
            $CurrentForm->hasValue("o_Monto_Bs") &&
            $this->Monto_Bs->CurrentValue != $this->Monto_Bs->DefaultValue &&
            !($this->Monto_Bs->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Monto_Bs->CurrentValue == $this->Monto_Bs->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_Tasa_USD") &&
            $CurrentForm->hasValue("o_Tasa_USD") &&
            $this->Tasa_USD->CurrentValue != $this->Tasa_USD->DefaultValue &&
            !($this->Tasa_USD->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Tasa_USD->CurrentValue == $this->Tasa_USD->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_Monto_USD") &&
            $CurrentForm->hasValue("o_Monto_USD") &&
            $this->Monto_USD->CurrentValue != $this->Monto_USD->DefaultValue &&
            !($this->Monto_USD->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Monto_USD->CurrentValue == $this->Monto_USD->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_Banco") &&
            $CurrentForm->hasValue("o_Banco") &&
            $this->Banco->CurrentValue != $this->Banco->DefaultValue &&
            !($this->Banco->IsForeignKey && $this->getCurrentMasterTable() != "" && $this->Banco->CurrentValue == $this->Banco->getSessionValue())
        ) {
            return false;
        }
        return true;
    }

    // Validate grid form
    public function validateGridForm()
    {
        global $CurrentForm;

        // Get row count
        $CurrentForm->resetIndex();
        $rowcnt = strval($CurrentForm->getValue($this->FormKeyCountName));
        if ($rowcnt == "" || !is_numeric($rowcnt)) {
            $rowcnt = 0;
        }

        // Load default values for emptyRow checking
        $this->loadDefaultValues();

        // Validate all records
        for ($rowindex = 1; $rowindex <= $rowcnt; $rowindex++) {
            // Load current row values
            $CurrentForm->Index = $rowindex;
            $rowaction = strval($CurrentForm->getValue($this->FormActionName));
            if ($rowaction != "delete" && $rowaction != "insertdelete" && $rowaction != "hide") {
                $this->loadFormValues(); // Get form values
                if ($rowaction == "insert" && $this->emptyRow()) {
                    // Ignore
                } elseif (!$this->validateForm()) {
                    $this->ValidationErrors[$rowindex] = $this->getValidationErrors();
                    $this->EventCancelled = true;
                    return false;
                }
            }
        }
        return true;
    }

    // Get all form values of the grid
    public function getGridFormValues()
    {
        global $CurrentForm;
        // Get row count
        $CurrentForm->resetIndex();
        $rowcnt = strval($CurrentForm->getValue($this->FormKeyCountName));
        if ($rowcnt == "" || !is_numeric($rowcnt)) {
            $rowcnt = 0;
        }
        $rows = [];

        // Loop through all records
        for ($rowindex = 1; $rowindex <= $rowcnt; $rowindex++) {
            // Load current row values
            $CurrentForm->Index = $rowindex;
            $rowaction = strval($CurrentForm->getValue($this->FormActionName));
            if ($rowaction != "delete" && $rowaction != "insertdelete") {
                $this->loadFormValues(); // Get form values
                if ($rowaction == "insert" && $this->emptyRow()) {
                    // Ignore
                } else {
                    $rows[] = $this->getFieldValues("FormValue"); // Return row as array
                }
            }
        }
        return $rows; // Return as array of array
    }

    // Restore form values for current row
    public function restoreCurrentRowFormValues($idx)
    {
        global $CurrentForm;

        // Get row based on current index
        $CurrentForm->Index = $idx;
        $rowaction = strval($CurrentForm->getValue($this->FormActionName));
        $this->loadFormValues(); // Load form values
        // Set up invalid status correctly
        $this->resetFormError();
        if ($rowaction == "insert" && $this->emptyRow()) {
            // Ignore
        } else {
            $this->validateForm();
        }
    }

    // Reset form status
    public function resetFormError()
    {
        foreach ($this->Fields as $field) {
            $field->clearErrorMessage();
        }
    }

    // Set up sort parameters
    protected function setupSortOrder()
    {
        // Load default Sorting Order
        if ($this->Command != "json") {
            $defaultSort = ""; // Set up default sort
            if ($this->getSessionOrderBy() == "" && $defaultSort != "") {
                $this->setSessionOrderBy($defaultSort);
            }
        }

        // Check for "order" parameter
        if (Get("order") !== null) {
            $this->CurrentOrder = Get("order");
            $this->CurrentOrderType = Get("ordertype", "");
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
            // Reset master/detail keys
            if ($this->Command == "resetall") {
                $this->setCurrentMasterTable(""); // Clear master table
                $this->DbMasterFilter = "";
                $this->DbDetailFilter = "";
                        $this->Contrato->setSessionValue("");
            }

            // Reset (clear) sorting order
            if ($this->Command == "resetsort") {
                $orderBy = "";
                $this->setSessionOrderBy($orderBy);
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

        // "griddelete"
        if ($this->AllowAddDeleteRow) {
            $item = &$this->ListOptions->add("griddelete");
            $item->CssClass = "text-nowrap";
            $item->OnLeft = true;
            $item->Visible = false; // Default hidden
        }

        // Add group option item ("button")
        $item = &$this->ListOptions->addGroupOption();
        $item->Body = "";
        $item->OnLeft = true;
        $item->Visible = false;

        // "delete"
        $item = &$this->ListOptions->add("delete");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canDelete();
        $item->OnLeft = true;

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

        // Set up row action and key
        if ($CurrentForm && is_numeric($this->RowIndex) && $this->RowType != "view") {
            $CurrentForm->Index = $this->RowIndex;
            $actionName = str_replace("k_", "k" . $this->RowIndex . "_", $this->FormActionName);
            $oldKeyName = str_replace("k_", "k" . $this->RowIndex . "_", $this->OldKeyName);
            $blankRowName = str_replace("k_", "k" . $this->RowIndex . "_", $this->FormBlankRowName);
            if ($this->RowAction != "") {
                $this->MultiSelectKey .= "<input type=\"hidden\" name=\"" . $actionName . "\" id=\"" . $actionName . "\" value=\"" . $this->RowAction . "\">";
            }
            $oldKey = $this->getKey(false); // Get from OldValue
            if ($oldKeyName != "" && $oldKey != "") {
                $this->MultiSelectKey .= "<input type=\"hidden\" name=\"" . $oldKeyName . "\" id=\"" . $oldKeyName . "\" value=\"" . HtmlEncode($oldKey) . "\">";
            }
            if ($this->RowAction == "insert" && $this->isConfirm() && $this->emptyRow()) {
                $this->MultiSelectKey .= "<input type=\"hidden\" name=\"" . $blankRowName . "\" id=\"" . $blankRowName . "\" value=\"1\">";
            }
        }

        // "delete"
        if ($this->AllowAddDeleteRow) {
            if ($this->CurrentMode == "add" || $this->CurrentMode == "copy" || $this->CurrentMode == "edit") {
                $options = &$this->ListOptions;
                $options->UseButtonGroup = true; // Use button group for grid delete button
                $opt = $options["griddelete"];
                if (!$Security->allowDelete(CurrentProjectID() . $this->TableName) && is_numeric($this->RowIndex) && ($this->RowAction == "" || $this->RowAction == "edit")) { // Do not allow delete existing record
                    $opt->Body = "&nbsp;";
                } else {
                    $opt->Body = "<a class=\"ew-grid-link ew-grid-delete\" title=\"" . HtmlTitle($Language->phrase("DeleteLink")) . "\" data-caption=\"" . HtmlTitle($Language->phrase("DeleteLink")) . "\" data-ew-action=\"delete-grid-row\" data-rowindex=\"" . $this->RowIndex . "\">" . $Language->phrase("DeleteLink") . "</a>";
                }
            }
        }
        if ($this->CurrentMode == "view") {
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
        $this->renderListOptionsExt();

        // Call ListOptions_Rendered event
        $this->listOptionsRendered();
    }

    // Render list options (extensions)
    protected function renderListOptionsExt()
    {
        // Render list options (to be implemented by extensions)
        global $Security, $Language;
    }

    // Set up other options
    protected function setupOtherOptions()
    {
        global $Language, $Security;
        $option = $this->OtherOptions["addedit"];
        $item = &$option->addGroupOption();
        $item->Body = "";
        $item->Visible = false;

        // Add
        if ($this->CurrentMode == "view") { // Check view mode
            $item = &$option->add("add");
            $addcaption = HtmlTitle($Language->phrase("AddLink"));
            $this->AddUrl = $this->getAddUrl();
            if ($this->ModalAdd && !IsMobile()) {
                $item->Body = "<a class=\"ew-add-edit ew-add\" title=\"" . $addcaption . "\" data-table=\"Contrato_Pagos\" data-caption=\"" . $addcaption . "\" data-ew-action=\"modal\" data-action=\"add\" data-ajax=\"" . ($this->UseAjaxActions ? "true" : "false") . "\" data-url=\"" . HtmlEncode(GetUrl($this->AddUrl)) . "\" data-btn=\"AddBtn\">" . $Language->phrase("AddLink") . "</a>";
            } else {
                $item->Body = "<a class=\"ew-add-edit ew-add\" title=\"" . $addcaption . "\" data-caption=\"" . $addcaption . "\" href=\"" . HtmlEncode(GetUrl($this->AddUrl)) . "\">" . $Language->phrase("AddLink") . "</a>";
            }
            $item->Visible = $this->AddUrl != "" && $Security->canAdd();
        }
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
            if (in_array($this->CurrentMode, ["add", "copy", "edit"]) && !$this->isConfirm()) { // Check add/copy/edit mode
                if ($this->AllowAddDeleteRow) {
                    $option = $options["addedit"];
                    $option->UseDropDownButton = false;
                    $item = &$option->add("addblankrow");
                    $item->Body = "<a class=\"ew-add-edit ew-add-blank-row\" title=\"" . HtmlTitle($Language->phrase("AddBlankRow")) . "\" data-caption=\"" . HtmlTitle($Language->phrase("AddBlankRow")) . "\" data-ew-action=\"add-grid-row\">" . $Language->phrase("AddBlankRow") . "</a>";
                    $item->Visible = $Security->canAdd();
                    $this->ShowOtherOptions = $item->Visible;
                }
            }
            if ($this->CurrentMode == "view") { // Check view mode
                $option = $options["addedit"];
                $item = $option["add"];
                $this->ShowOtherOptions = $item?->Visible ?? false;
            }
    }

    // Set up Grid
    public function setupGrid()
    {
        global $CurrentForm;
        $this->StartRecord = 1;
        $this->StopRecord = $this->TotalRecords; // Show all records

        // Restore number of post back records
        if ($CurrentForm && ($this->isConfirm() || $this->EventCancelled)) {
            $CurrentForm->resetIndex();
            if ($CurrentForm->hasValue($this->FormKeyCountName) && ($this->isGridAdd() || $this->isGridEdit() || $this->isConfirm())) {
                $this->KeyCount = $CurrentForm->getValue($this->FormKeyCountName);
                $this->StopRecord = $this->StartRecord + $this->KeyCount - 1;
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
                $this->RowAttrs->merge(["data-rowindex" => $this->RowIndex, "id" => "r0_Contrato_Pagos", "data-rowtype" => RowType::ADD]);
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
        if ($this->isGridAdd() || $this->isGridEdit() || $this->isConfirm() || $this->isMultiEdit()) {
            $this->RowIndex++;
            $CurrentForm->Index = $this->RowIndex;
            if ($CurrentForm->hasValue($this->FormActionName) && ($this->isConfirm() || $this->EventCancelled)) {
                $this->RowAction = strval($CurrentForm->getValue($this->FormActionName));
            } elseif ($this->isGridAdd()) {
                $this->RowAction = "insert";
            } else {
                $this->RowAction = "";
            }
        }

        // Set up key count
        $this->KeyCount = $this->RowIndex;

        // Init row class and style
        $this->resetAttributes();
        $this->CssClass = "";
        if ($this->isGridAdd()) {
            if ($this->CurrentMode == "copy") {
                $this->loadRowValues($this->CurrentRow); // Load row values
                $this->OldKey = $this->getKey(true); // Get from CurrentValue
            } else {
                $this->loadRowValues(); // Load default values
                $this->OldKey = "";
            }
        } else {
            $this->loadRowValues($this->CurrentRow); // Load row values
            $this->OldKey = $this->getKey(true); // Get from CurrentValue
        }
        $this->setKey($this->OldKey);
        $this->RowType = RowType::VIEW; // Render view
        if (($this->isAdd() || $this->isCopy()) && $this->InlineRowCount == 0 || $this->isGridAdd()) { // Add
            $this->RowType = RowType::ADD; // Render add
        }
        if ($this->isGridAdd() && $this->EventCancelled && !$CurrentForm->hasValue($this->FormBlankRowName)) { // Insert failed
            $this->restoreCurrentRowFormValues($this->RowIndex); // Restore form values
        }
        if ($this->isGridEdit()) { // Grid edit
            if ($this->EventCancelled) {
                $this->restoreCurrentRowFormValues($this->RowIndex); // Restore form values
            }
            if ($this->RowAction == "insert") {
                $this->RowType = RowType::ADD; // Render add
            } else {
                $this->RowType = RowType::EDIT; // Render edit
            }
        }
        if ($this->isGridEdit() && ($this->RowType == RowType::EDIT || $this->RowType == RowType::ADD) && $this->EventCancelled) { // Update failed
            $this->restoreCurrentRowFormValues($this->RowIndex); // Restore form values
        }
        if ($this->isConfirm()) { // Confirm row
            $this->restoreCurrentRowFormValues($this->RowIndex); // Restore form values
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
            "id" => "r" . $this->RowCount . "_Contrato_Pagos",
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
        $CurrentForm->FormName = $this->FormName;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'Metodo_Pago' first before field var 'x_Metodo_Pago'
        $val = $CurrentForm->hasValue("Metodo_Pago") ? $CurrentForm->getValue("Metodo_Pago") : $CurrentForm->getValue("x_Metodo_Pago");
        if (!$this->Metodo_Pago->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->Metodo_Pago->Visible = false; // Disable update for API request
            } else {
                $this->Metodo_Pago->setFormValue($val, true, $validate);
            }
        }
        if ($CurrentForm->hasValue("o_Metodo_Pago")) {
            $this->Metodo_Pago->setOldValue($CurrentForm->getValue("o_Metodo_Pago"));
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
        if ($CurrentForm->hasValue("o_Referencia")) {
            $this->Referencia->setOldValue($CurrentForm->getValue("o_Referencia"));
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
        if ($CurrentForm->hasValue("o_Monto_Moneda")) {
            $this->Monto_Moneda->setOldValue($CurrentForm->getValue("o_Monto_Moneda"));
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
        if ($CurrentForm->hasValue("o_Moneda")) {
            $this->Moneda->setOldValue($CurrentForm->getValue("o_Moneda"));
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
        if ($CurrentForm->hasValue("o_Tasa_Moneda")) {
            $this->Tasa_Moneda->setOldValue($CurrentForm->getValue("o_Tasa_Moneda"));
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
        if ($CurrentForm->hasValue("o_Monto_Bs")) {
            $this->Monto_Bs->setOldValue($CurrentForm->getValue("o_Monto_Bs"));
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
        if ($CurrentForm->hasValue("o_Tasa_USD")) {
            $this->Tasa_USD->setOldValue($CurrentForm->getValue("o_Tasa_USD"));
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
        if ($CurrentForm->hasValue("o_Monto_USD")) {
            $this->Monto_USD->setOldValue($CurrentForm->getValue("o_Monto_USD"));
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
        if ($CurrentForm->hasValue("o_Banco")) {
            $this->Banco->setOldValue($CurrentForm->getValue("o_Banco"));
        }

        // Check field name 'Id' first before field var 'x_Id'
        $val = $CurrentForm->hasValue("Id") ? $CurrentForm->getValue("Id") : $CurrentForm->getValue("x_Id");
        if (!$this->Id->IsDetailKey && !$this->isGridAdd() && !$this->isAdd()) {
            $this->Id->setFormValue($val);
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        if (!$this->isGridAdd() && !$this->isAdd()) {
            $this->Id->CurrentValue = $this->Id->FormValue;
        }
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
        $this->ViewUrl = $this->getViewUrl();
        $this->EditUrl = $this->getEditUrl();
        $this->CopyUrl = $this->getCopyUrl();
        $this->DeleteUrl = $this->getDeleteUrl();

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // Id

        // Contrato

        // Metodo_Pago

        // Referencia

        // Monto_Moneda

        // Moneda

        // Tasa_Moneda

        // Monto_Bs

        // Tasa_USD

        // Monto_USD

        // Banco

        // Abono_Link_ID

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

            // Metodo_Pago
            $this->Metodo_Pago->HrefValue = "";
            $this->Metodo_Pago->TooltipValue = "";

            // Referencia
            $this->Referencia->HrefValue = "";
            $this->Referencia->TooltipValue = "";

            // Monto_Moneda
            $this->Monto_Moneda->HrefValue = "";
            $this->Monto_Moneda->TooltipValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";
            $this->Moneda->TooltipValue = "";

            // Tasa_Moneda
            $this->Tasa_Moneda->HrefValue = "";
            $this->Tasa_Moneda->TooltipValue = "";

            // Monto_Bs
            $this->Monto_Bs->HrefValue = "";
            $this->Monto_Bs->TooltipValue = "";

            // Tasa_USD
            $this->Tasa_USD->HrefValue = "";
            $this->Tasa_USD->TooltipValue = "";

            // Monto_USD
            $this->Monto_USD->HrefValue = "";
            $this->Monto_USD->TooltipValue = "";

            // Banco
            $this->Banco->HrefValue = "";
            $this->Banco->TooltipValue = "";
        } elseif ($this->RowType == RowType::ADD) {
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

            // Edit refer script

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

    // Delete records based on current filter
    protected function deleteRows()
    {
        global $Language, $Security;
        if (!$Security->canDelete()) {
            $this->setFailureMessage($Language->phrase("NoDeletePermission")); // No delete permission
            return false;
        }
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        $rows = $conn->fetchAllAssociative($sql);
        if (count($rows) == 0) {
            $this->setFailureMessage($Language->phrase("NoRecord")); // No record found
            return false;
        }
        if ($this->AuditTrailOnDelete) {
            $this->writeAuditTrailDummy($Language->phrase("BatchDeleteBegin")); // Batch delete begin
        }

        // Clone old rows
        $rsold = $rows;
        $successKeys = [];
        $failKeys = [];
        foreach ($rsold as $row) {
            $thisKey = "";
            if ($thisKey != "") {
                $thisKey .= Config("COMPOSITE_KEY_SEPARATOR");
            }
            $thisKey .= $row['Id'];

            // Call row deleting event
            $deleteRow = $this->rowDeleting($row);
            if ($deleteRow) { // Delete
                $deleteRow = $this->delete($row);
                if (!$deleteRow && !EmptyValue($this->DbErrorMessage)) { // Show database error
                    $this->setFailureMessage($this->DbErrorMessage);
                }
            }
            if ($deleteRow === false) {
                if ($this->UseTransaction) {
                    $successKeys = []; // Reset success keys
                    break;
                }
                $failKeys[] = $thisKey;
            } else {
                if (Config("DELETE_UPLOADED_FILES")) { // Delete old files
                    $this->deleteUploadedFiles($row);
                }

                // Call Row Deleted event
                $this->rowDeleted($row);
                $successKeys[] = $thisKey;
            }
        }

        // Any records deleted
        $deleteRows = count($successKeys) > 0;
        if (!$deleteRows) {
            // Set up error message
            if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                // Use the message, do nothing
            } elseif ($this->CancelMessage != "") {
                $this->setFailureMessage($this->CancelMessage);
                $this->CancelMessage = "";
            } else {
                $this->setFailureMessage($Language->phrase("DeleteCancelled"));
            }
        }
        return $deleteRows;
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

    // Add record
    protected function addRow($rsold = null)
    {
        global $Language, $Security;

        // Set up foreign key field value from Session
        if ($this->getCurrentMasterTable() == "Contrato_Cliente") {
            $this->Contrato->Visible = true; // Need to insert foreign key
            $this->Contrato->CurrentValue = $this->Contrato->getSessionValue();
        }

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

        // Contrato
        if ($this->Contrato->getSessionValue() != "") {
            $rsnew['Contrato'] = $this->Contrato->getSessionValue();
        }
        return $rsnew;
    }

    /**
     * Restore add form from row
     * @param array $row Row
     */
    protected function restoreAddFormFromRow($row)
    {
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
        if (isset($row['Contrato'])) { // Contrato
            $this->Contrato->setFormValue($row['Contrato']);
        }
    }

    // Set up master/detail based on QueryString
    protected function setupMasterParms()
    {
        // Hide foreign keys
        $masterTblVar = $this->getCurrentMasterTable();
        if ($masterTblVar == "Contrato_Cliente") {
            $masterTbl = Container("Contrato_Cliente");
            $this->Contrato->Visible = false;
            if ($masterTbl->EventCancelled) {
                $this->EventCancelled = true;
            }
        }
        $this->DbMasterFilter = $this->getMasterFilterFromSession(); // Get master filter from session
        $this->DbDetailFilter = $this->getDetailFilterFromSession(); // Get detail filter from session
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
}
