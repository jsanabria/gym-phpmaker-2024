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
class EntradasDelete extends Entradas
{
    use MessagesTrait;

    // Page ID
    public $PageID = "delete";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "EntradasDelete";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "EntradasDelete";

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
        $this->_Username->setVisibility();
        $this->Fecha->setVisibility();
        $this->Proveedor->setVisibility();
        $this->Nro_Documento->setVisibility();
        $this->Monto_Total->Visible = false;
        $this->Alicuota_IVA->Visible = false;
        $this->IVA->Visible = false;
        $this->Total->setVisibility();
        $this->Moneda->setVisibility();
        $this->Tasa_Divisa->setVisibility();
        $this->Tasa_USD->setVisibility();
        $this->Nota->Visible = false;
        $this->Estatus->Visible = false;
        $this->Pagado->setVisibility();
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Entradas';
        $this->TableName = 'Entradas';

        // Table CSS class
        $this->TableClass = "table table-bordered table-hover table-sm ew-table";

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
    public $DbMasterFilter = "";
    public $DbDetailFilter = "";
    public $StartRecord;
    public $TotalRecords = 0;
    public $RecordCount;
    public $RecKeys = [];
    public $StartRowCount = 1;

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
        $this->setupLookupOptions($this->Tipo_Documento);
        $this->setupLookupOptions($this->_Username);
        $this->setupLookupOptions($this->Proveedor);
        $this->setupLookupOptions($this->Moneda);
        $this->setupLookupOptions($this->Tasa_Divisa);
        $this->setupLookupOptions($this->Tasa_USD);
        $this->setupLookupOptions($this->Estatus);
        $this->setupLookupOptions($this->Pagado);

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Load key parameters
        $this->RecKeys = $this->getRecordKeys(); // Load record keys
        $filter = $this->getFilterFromRecordKeys();
        if ($filter == "") {
            $this->terminate("EntradasList"); // Prevent SQL injection, return to list
            return;
        }

        // Set up filter (WHERE Clause)
        $this->CurrentFilter = $filter;

        // Get action
        if (IsApi()) {
            $this->CurrentAction = "delete"; // Delete record directly
        } elseif (Param("action") !== null) {
            $this->CurrentAction = Param("action") == "delete" ? "delete" : "show";
        } else {
            $this->CurrentAction = $this->InlineDelete ?
                "delete" : // Delete record directly
                "show"; // Display record
        }
        if ($this->isDelete()) {
            $this->SendEmail = true; // Send email on delete success
            if ($this->deleteRows()) { // Delete rows
                if ($this->getSuccessMessage() == "") {
                    $this->setSuccessMessage($Language->phrase("DeleteSuccess")); // Set up success message
                }
                if (IsJsonResponse()) {
                    $this->terminate(true);
                    return;
                } else {
                    $this->terminate($this->getReturnUrl()); // Return to caller
                    return;
                }
            } else { // Delete failed
                if (IsJsonResponse()) {
                    $this->terminate();
                    return;
                }
                // Return JSON error message if UseAjaxActions
                if ($this->UseAjaxActions) {
                    WriteJson(["success" => false, "error" => $this->getFailureMessage()]);
                    $this->clearFailureMessage();
                    $this->terminate();
                    return;
                }
                if ($this->InlineDelete) {
                    $this->terminate($this->getReturnUrl()); // Return to caller
                    return;
                } else {
                    $this->CurrentAction = "show"; // Display record
                }
            }
        }
        if ($this->isShow()) { // Load records for display
            $this->Recordset = $this->loadRecordset();
            if ($this->TotalRecords <= 0) { // No record found, exit
                $this->Recordset?->free();
                $this->terminate("EntradasList"); // Return to list
                return;
            }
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

    // Render row values based on field settings
    public function renderRow()
    {
        global $Security, $Language, $CurrentLanguage;

        // Initialize URLs

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // Id

        // Tipo_Documento

        // Username

        // Fecha

        // Proveedor

        // Nro_Documento

        // Monto_Total

        // Alicuota_IVA

        // IVA

        // Total

        // Moneda

        // Tasa_Divisa

        // Tasa_USD

        // Nota

        // Estatus

        // Pagado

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
            $this->Id->TooltipValue = "";

            // Tipo_Documento
            $this->Tipo_Documento->HrefValue = "";
            $this->Tipo_Documento->TooltipValue = "";

            // Username
            $this->_Username->HrefValue = "";
            $this->_Username->TooltipValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";
            $this->Fecha->TooltipValue = "";

            // Proveedor
            $this->Proveedor->HrefValue = "";
            $this->Proveedor->TooltipValue = "";

            // Nro_Documento
            $this->Nro_Documento->HrefValue = "";
            $this->Nro_Documento->TooltipValue = "";

            // Total
            $this->Total->HrefValue = "";
            $this->Total->TooltipValue = "";

            // Moneda
            $this->Moneda->HrefValue = "";
            $this->Moneda->TooltipValue = "";

            // Tasa_Divisa
            $this->Tasa_Divisa->HrefValue = "";
            $this->Tasa_Divisa->TooltipValue = "";

            // Tasa_USD
            $this->Tasa_USD->HrefValue = "";
            $this->Tasa_USD->TooltipValue = "";

            // Pagado
            $this->Pagado->HrefValue = "";
            $this->Pagado->TooltipValue = "";
        }

        // Call Row Rendered event
        if ($this->RowType != RowType::AGGREGATEINIT) {
            $this->rowRendered();
        }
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
        if ($this->UseTransaction) {
            $conn->beginTransaction();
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
        if ($deleteRows) {
            if ($this->UseTransaction) { // Commit transaction
                if ($conn->isTransactionActive()) {
                    $conn->commit();
                }
            }

            // Set warning message if delete some records failed
            if (count($failKeys) > 0) {
                $this->setWarningMessage(str_replace("%k", explode(", ", $failKeys), $Language->phrase("DeleteRecordsFailed")));
            }
        } else {
            if ($this->UseTransaction) { // Rollback transaction
                if ($conn->isTransactionActive()) {
                    $conn->rollback();
                }
            }
        }

        // Write JSON response
        if ((IsJsonResponse() || ConvertToBool(Param("infinitescroll"))) && $deleteRows) {
            $rows = $this->getRecordsFromRecordset($rsold);
            $table = $this->TableVar;
            if (Param("key_m") === null) { // Single delete
                $rows = $rows[0]; // Return object
            }
            WriteJson(["success" => true, "action" => Config("API_DELETE_ACTION"), $table => $rows]);
        }
        return $deleteRows;
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("Home");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("EntradasList"), "", $this->TableVar, true);
        $pageId = "delete";
        $Breadcrumb->add("delete", $pageId, $url);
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
