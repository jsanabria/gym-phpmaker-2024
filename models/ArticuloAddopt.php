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
class ArticuloAddopt extends Articulo
{
    use MessagesTrait;

    // Page ID
    public $PageID = "addopt";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "ArticuloAddopt";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "ArticuloAddopt";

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
        $this->Codigo_de_Barra->setVisibility();
        $this->Nombre->setVisibility();
        $this->Categoria->setVisibility();
        $this->De_Inventario->setVisibility();
        $this->Cantidad_en_Mano->Visible = false;
        $this->Costo->Visible = false;
        $this->Precio->Visible = false;
        $this->Alicuota->Visible = false;
        $this->Activo->setVisibility();
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Articulo';
        $this->TableName = 'Articulo';

        // Table CSS class
        $this->TableClass = "table table-striped table-bordered table-hover table-sm ew-view-table";

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("app.language");

        // Table object (Articulo)
        if (!isset($GLOBALS["Articulo"]) || $GLOBALS["Articulo"]::class == PROJECT_NAMESPACE . "Articulo") {
            $GLOBALS["Articulo"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'Articulo');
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
    public $IsModal = false;
    public $IsMobileOrModal = true; // Add option page is always modal

    /**
     * Page run
     *
     * @return void
     */
    public function run()
    {
        global $ExportType, $Language, $Security, $CurrentForm;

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
        $this->setupLookupOptions($this->De_Inventario);
        $this->setupLookupOptions($this->Activo);

        // Load default values for add
        $this->loadDefaultValues();

        // Set up Breadcrumb
        // $this->setupBreadcrumb(); // Not used
        $this->loadRowValues(); // Load default values

        // Render row
        $this->RowType = RowType::ADD; // Render add type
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

    // Load default values
    protected function loadDefaultValues()
    {
        $this->De_Inventario->DefaultValue = $this->De_Inventario->getDefault(); // PHP
        $this->De_Inventario->OldValue = $this->De_Inventario->DefaultValue;
        $this->Cantidad_en_Mano->DefaultValue = $this->Cantidad_en_Mano->getDefault(); // PHP
        $this->Cantidad_en_Mano->OldValue = $this->Cantidad_en_Mano->DefaultValue;
        $this->Costo->DefaultValue = $this->Costo->getDefault(); // PHP
        $this->Costo->OldValue = $this->Costo->DefaultValue;
        $this->Precio->DefaultValue = $this->Precio->getDefault(); // PHP
        $this->Precio->OldValue = $this->Precio->DefaultValue;
        $this->Alicuota->DefaultValue = $this->Alicuota->getDefault(); // PHP
        $this->Alicuota->OldValue = $this->Alicuota->DefaultValue;
        $this->Activo->DefaultValue = $this->Activo->getDefault(); // PHP
        $this->Activo->OldValue = $this->Activo->DefaultValue;
    }

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'Codigo_de_Barra' first before field var 'x_Codigo_de_Barra'
        $val = $CurrentForm->hasValue("Codigo_de_Barra") ? $CurrentForm->getValue("Codigo_de_Barra") : $CurrentForm->getValue("x_Codigo_de_Barra");
        if (!$this->Codigo_de_Barra->IsDetailKey) {
            $this->Codigo_de_Barra->setFormValue($val);
        }

        // Check field name 'Nombre' first before field var 'x_Nombre'
        $val = $CurrentForm->hasValue("Nombre") ? $CurrentForm->getValue("Nombre") : $CurrentForm->getValue("x_Nombre");
        if (!$this->Nombre->IsDetailKey) {
            $this->Nombre->setFormValue($val);
        }

        // Check field name 'Categoria' first before field var 'x_Categoria'
        $val = $CurrentForm->hasValue("Categoria") ? $CurrentForm->getValue("Categoria") : $CurrentForm->getValue("x_Categoria");
        if (!$this->Categoria->IsDetailKey) {
            $this->Categoria->setFormValue($val);
        }

        // Check field name 'De_Inventario' first before field var 'x_De_Inventario'
        $val = $CurrentForm->hasValue("De_Inventario") ? $CurrentForm->getValue("De_Inventario") : $CurrentForm->getValue("x_De_Inventario");
        if (!$this->De_Inventario->IsDetailKey) {
            $this->De_Inventario->setFormValue($val);
        }

        // Check field name 'Activo' first before field var 'x_Activo'
        $val = $CurrentForm->hasValue("Activo") ? $CurrentForm->getValue("Activo") : $CurrentForm->getValue("x_Activo");
        if (!$this->Activo->IsDetailKey) {
            $this->Activo->setFormValue($val);
        }

        // Check field name 'Id' first before field var 'x_Id'
        $val = $CurrentForm->hasValue("Id") ? $CurrentForm->getValue("Id") : $CurrentForm->getValue("x_Id");
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->Codigo_de_Barra->CurrentValue = ConvertToUtf8($this->Codigo_de_Barra->FormValue);
        $this->Nombre->CurrentValue = ConvertToUtf8($this->Nombre->FormValue);
        $this->Categoria->CurrentValue = ConvertToUtf8($this->Categoria->FormValue);
        $this->De_Inventario->CurrentValue = ConvertToUtf8($this->De_Inventario->FormValue);
        $this->Activo->CurrentValue = ConvertToUtf8($this->Activo->FormValue);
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
        $this->Codigo_de_Barra->setDbValue($row['Codigo_de_Barra']);
        $this->Nombre->setDbValue($row['Nombre']);
        $this->Categoria->setDbValue($row['Categoria']);
        $this->De_Inventario->setDbValue($row['De_Inventario']);
        $this->Cantidad_en_Mano->setDbValue($row['Cantidad_en_Mano']);
        $this->Costo->setDbValue($row['Costo']);
        $this->Precio->setDbValue($row['Precio']);
        $this->Alicuota->setDbValue($row['Alicuota']);
        $this->Activo->setDbValue($row['Activo']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['Id'] = $this->Id->DefaultValue;
        $row['Codigo_de_Barra'] = $this->Codigo_de_Barra->DefaultValue;
        $row['Nombre'] = $this->Nombre->DefaultValue;
        $row['Categoria'] = $this->Categoria->DefaultValue;
        $row['De_Inventario'] = $this->De_Inventario->DefaultValue;
        $row['Cantidad_en_Mano'] = $this->Cantidad_en_Mano->DefaultValue;
        $row['Costo'] = $this->Costo->DefaultValue;
        $row['Precio'] = $this->Precio->DefaultValue;
        $row['Alicuota'] = $this->Alicuota->DefaultValue;
        $row['Activo'] = $this->Activo->DefaultValue;
        return $row;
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

        // Codigo_de_Barra
        $this->Codigo_de_Barra->RowCssClass = "row";

        // Nombre
        $this->Nombre->RowCssClass = "row";

        // Categoria
        $this->Categoria->RowCssClass = "row";

        // De_Inventario
        $this->De_Inventario->RowCssClass = "row";

        // Cantidad_en_Mano
        $this->Cantidad_en_Mano->RowCssClass = "row";

        // Costo
        $this->Costo->RowCssClass = "row";

        // Precio
        $this->Precio->RowCssClass = "row";

        // Alicuota
        $this->Alicuota->RowCssClass = "row";

        // Activo
        $this->Activo->RowCssClass = "row";

        // View row
        if ($this->RowType == RowType::VIEW) {
            // Id
            $this->Id->ViewValue = $this->Id->CurrentValue;

            // Codigo_de_Barra
            $this->Codigo_de_Barra->ViewValue = $this->Codigo_de_Barra->CurrentValue;

            // Nombre
            $this->Nombre->ViewValue = $this->Nombre->CurrentValue;

            // Categoria
            $this->Categoria->ViewValue = $this->Categoria->CurrentValue;

            // De_Inventario
            if (ConvertToBool($this->De_Inventario->CurrentValue)) {
                $this->De_Inventario->ViewValue = $this->De_Inventario->tagCaption(1) != "" ? $this->De_Inventario->tagCaption(1) : "Yes";
            } else {
                $this->De_Inventario->ViewValue = $this->De_Inventario->tagCaption(2) != "" ? $this->De_Inventario->tagCaption(2) : "No";
            }

            // Cantidad_en_Mano
            $this->Cantidad_en_Mano->ViewValue = $this->Cantidad_en_Mano->CurrentValue;
            $this->Cantidad_en_Mano->ViewValue = FormatNumber($this->Cantidad_en_Mano->ViewValue, $this->Cantidad_en_Mano->formatPattern());

            // Costo
            $this->Costo->ViewValue = $this->Costo->CurrentValue;
            $this->Costo->ViewValue = FormatNumber($this->Costo->ViewValue, $this->Costo->formatPattern());

            // Precio
            $this->Precio->ViewValue = $this->Precio->CurrentValue;
            $this->Precio->ViewValue = FormatNumber($this->Precio->ViewValue, $this->Precio->formatPattern());

            // Alicuota
            $this->Alicuota->ViewValue = $this->Alicuota->CurrentValue;
            $this->Alicuota->ViewValue = FormatNumber($this->Alicuota->ViewValue, $this->Alicuota->formatPattern());

            // Activo
            if (ConvertToBool($this->Activo->CurrentValue)) {
                $this->Activo->ViewValue = $this->Activo->tagCaption(1) != "" ? $this->Activo->tagCaption(1) : "Yes";
            } else {
                $this->Activo->ViewValue = $this->Activo->tagCaption(2) != "" ? $this->Activo->tagCaption(2) : "No";
            }

            // Codigo_de_Barra
            $this->Codigo_de_Barra->HrefValue = "";
            $this->Codigo_de_Barra->TooltipValue = "";

            // Nombre
            $this->Nombre->HrefValue = "";
            $this->Nombre->TooltipValue = "";

            // Categoria
            $this->Categoria->HrefValue = "";
            $this->Categoria->TooltipValue = "";

            // De_Inventario
            $this->De_Inventario->HrefValue = "";
            $this->De_Inventario->TooltipValue = "";

            // Activo
            $this->Activo->HrefValue = "";
            $this->Activo->TooltipValue = "";
        } elseif ($this->RowType == RowType::ADD) {
            // Codigo_de_Barra
            $this->Codigo_de_Barra->setupEditAttributes();
            if (!$this->Codigo_de_Barra->Raw) {
                $this->Codigo_de_Barra->CurrentValue = HtmlDecode($this->Codigo_de_Barra->CurrentValue);
            }
            $this->Codigo_de_Barra->EditValue = HtmlEncode($this->Codigo_de_Barra->CurrentValue);
            $this->Codigo_de_Barra->PlaceHolder = RemoveHtml($this->Codigo_de_Barra->caption());

            // Nombre
            $this->Nombre->setupEditAttributes();
            if (!$this->Nombre->Raw) {
                $this->Nombre->CurrentValue = HtmlDecode($this->Nombre->CurrentValue);
            }
            $this->Nombre->EditValue = HtmlEncode($this->Nombre->CurrentValue);
            $this->Nombre->PlaceHolder = RemoveHtml($this->Nombre->caption());

            // Categoria
            $this->Categoria->setupEditAttributes();
            if (!$this->Categoria->Raw) {
                $this->Categoria->CurrentValue = HtmlDecode($this->Categoria->CurrentValue);
            }
            $this->Categoria->EditValue = HtmlEncode($this->Categoria->CurrentValue);
            $arwrk = [];
            $arwrk["lf"] = $this->Categoria->CurrentValue;
            $arwrk["df"] = $this->Categoria->CurrentValue;
            $arwrk = $this->Categoria->Lookup->renderViewRow($arwrk, $this);
            $dispVal = $this->Categoria->displayValue($arwrk);
            if ($dispVal != "") {
                $this->Categoria->EditValue = $dispVal;
            }
            $this->Categoria->PlaceHolder = RemoveHtml($this->Categoria->caption());

            // De_Inventario
            $this->De_Inventario->EditValue = $this->De_Inventario->options(false);
            $this->De_Inventario->PlaceHolder = RemoveHtml($this->De_Inventario->caption());

            // Activo
            $this->Activo->EditValue = $this->Activo->options(false);
            $this->Activo->PlaceHolder = RemoveHtml($this->Activo->caption());

            // Add refer script

            // Codigo_de_Barra
            $this->Codigo_de_Barra->HrefValue = "";

            // Nombre
            $this->Nombre->HrefValue = "";

            // Categoria
            $this->Categoria->HrefValue = "";

            // De_Inventario
            $this->De_Inventario->HrefValue = "";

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
            if ($this->Codigo_de_Barra->Visible && $this->Codigo_de_Barra->Required) {
                if (!$this->Codigo_de_Barra->IsDetailKey && EmptyValue($this->Codigo_de_Barra->FormValue)) {
                    $this->Codigo_de_Barra->addErrorMessage(str_replace("%s", $this->Codigo_de_Barra->caption(), $this->Codigo_de_Barra->RequiredErrorMessage));
                }
            }
            if ($this->Nombre->Visible && $this->Nombre->Required) {
                if (!$this->Nombre->IsDetailKey && EmptyValue($this->Nombre->FormValue)) {
                    $this->Nombre->addErrorMessage(str_replace("%s", $this->Nombre->caption(), $this->Nombre->RequiredErrorMessage));
                }
            }
            if ($this->Categoria->Visible && $this->Categoria->Required) {
                if (!$this->Categoria->IsDetailKey && EmptyValue($this->Categoria->FormValue)) {
                    $this->Categoria->addErrorMessage(str_replace("%s", $this->Categoria->caption(), $this->Categoria->RequiredErrorMessage));
                }
            }
            if ($this->De_Inventario->Visible && $this->De_Inventario->Required) {
                if ($this->De_Inventario->FormValue == "") {
                    $this->De_Inventario->addErrorMessage(str_replace("%s", $this->De_Inventario->caption(), $this->De_Inventario->RequiredErrorMessage));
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

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ArticuloList"), "", $this->TableVar, true);
        $pageId = "addopt";
        $Breadcrumb->add("addopt", $pageId, $url);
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
                case "x_Categoria":
                    break;
                case "x_De_Inventario":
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
}
