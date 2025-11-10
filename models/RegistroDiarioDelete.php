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
class RegistroDiarioDelete extends RegistroDiario
{
    use MessagesTrait;

    // Page ID
    public $PageID = "delete";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Page object name
    public $PageObjName = "RegistroDiarioDelete";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS class/style
    public $CurrentPageName = "RegistroDiarioDelete";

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
        $this->Contrato->setVisibility();
        $this->Plan_Entrenamiento->setVisibility();
        $this->Fecha->setVisibility();
        $this->Hora->setVisibility();
        $this->Pago_Vencido->setVisibility();
        $this->Precio_Bs->setVisibility();
        $this->Precio_Divisa->setVisibility();
        $this->Nota->setVisibility();
        $this->Fecha_Creacion->setVisibility();
        $this->Hora_Salida->setVisibility();
        $this->Anulado->setVisibility();
        $this->Numero_Registro->setVisibility();
    }

    // Constructor
    public function __construct()
    {
        parent::__construct();
        global $Language, $DashboardReport, $DebugTimer, $UserTable;
        $this->TableVar = 'Registro_Diario';
        $this->TableName = 'Registro_Diario';

        // Table CSS class
        $this->TableClass = "table table-bordered table-hover table-sm ew-table";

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
        $this->setupLookupOptions($this->Cliente);
        $this->setupLookupOptions($this->Contrato);
        $this->setupLookupOptions($this->Pago_Vencido);

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Load key parameters
        $this->RecKeys = $this->getRecordKeys(); // Load record keys
        $filter = $this->getFilterFromRecordKeys();
        if ($filter == "") {
            $this->terminate("RegistroDiarioList"); // Prevent SQL injection, return to list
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
                $this->terminate("RegistroDiarioList"); // Return to list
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
        $this->Cliente->setDbValue($row['Cliente']);
        $this->Contrato->setDbValue($row['Contrato']);
        $this->Plan_Entrenamiento->setDbValue($row['Plan_Entrenamiento']);
        $this->Fecha->setDbValue($row['Fecha']);
        $this->Hora->setDbValue($row['Hora']);
        $this->Pago_Vencido->setDbValue($row['Pago_Vencido']);
        $this->Precio_Bs->setDbValue($row['Precio_Bs']);
        $this->Precio_Divisa->setDbValue($row['Precio_Divisa']);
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
        $row['Fecha'] = $this->Fecha->DefaultValue;
        $row['Hora'] = $this->Hora->DefaultValue;
        $row['Pago_Vencido'] = $this->Pago_Vencido->DefaultValue;
        $row['Precio_Bs'] = $this->Precio_Bs->DefaultValue;
        $row['Precio_Divisa'] = $this->Precio_Divisa->DefaultValue;
        $row['Nota'] = $this->Nota->DefaultValue;
        $row['Fecha_Creacion'] = $this->Fecha_Creacion->DefaultValue;
        $row['Hora_Salida'] = $this->Hora_Salida->DefaultValue;
        $row['Anulado'] = $this->Anulado->DefaultValue;
        $row['Numero_Registro'] = $this->Numero_Registro->DefaultValue;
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

        // Cliente

        // Contrato

        // Plan_Entrenamiento

        // Fecha

        // Hora

        // Pago_Vencido

        // Precio_Bs

        // Precio_Divisa

        // Nota

        // Fecha_Creacion

        // Hora_Salida

        // Anulado

        // Numero_Registro

        // View row
        if ($this->RowType == RowType::VIEW) {
            // Cliente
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
            $this->Contrato->ViewValue = $this->Contrato->CurrentValue;
            $curVal = strval($this->Contrato->CurrentValue);
            if ($curVal != "") {
                $this->Contrato->ViewValue = $this->Contrato->lookupCacheOption($curVal);
                if ($this->Contrato->ViewValue === null) { // Lookup from database
                    $filterWrk = SearchFilter($this->Contrato->Lookup->getTable()->Fields["Contrato"]->searchExpression(), "=", $curVal, $this->Contrato->Lookup->getTable()->Fields["Contrato"]->searchDataType(), "");
                    $sqlWrk = $this->Contrato->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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
            $this->Plan_Entrenamiento->ViewValue = $this->Plan_Entrenamiento->CurrentValue;
            $this->Plan_Entrenamiento->ViewValue = FormatNumber($this->Plan_Entrenamiento->ViewValue, $this->Plan_Entrenamiento->formatPattern());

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

            // Precio_Bs
            $this->Precio_Bs->ViewValue = $this->Precio_Bs->CurrentValue;
            $this->Precio_Bs->ViewValue = FormatNumber($this->Precio_Bs->ViewValue, $this->Precio_Bs->formatPattern());

            // Precio_Divisa
            $this->Precio_Divisa->ViewValue = $this->Precio_Divisa->CurrentValue;
            $this->Precio_Divisa->ViewValue = FormatNumber($this->Precio_Divisa->ViewValue, $this->Precio_Divisa->formatPattern());

            // Nota
            $this->Nota->ViewValue = $this->Nota->CurrentValue;

            // Fecha_Creacion
            $this->Fecha_Creacion->ViewValue = $this->Fecha_Creacion->CurrentValue;
            $this->Fecha_Creacion->ViewValue = FormatDateTime($this->Fecha_Creacion->ViewValue, $this->Fecha_Creacion->formatPattern());

            // Hora_Salida
            $this->Hora_Salida->ViewValue = $this->Hora_Salida->CurrentValue;
            $this->Hora_Salida->ViewValue = FormatDateTime($this->Hora_Salida->ViewValue, $this->Hora_Salida->formatPattern());

            // Anulado
            $this->Anulado->ViewValue = $this->Anulado->CurrentValue;
            $this->Anulado->ViewValue = FormatNumber($this->Anulado->ViewValue, $this->Anulado->formatPattern());

            // Numero_Registro
            $this->Numero_Registro->ViewValue = $this->Numero_Registro->CurrentValue;

            // Cliente
            $this->Cliente->HrefValue = "";
            $this->Cliente->TooltipValue = "";

            // Contrato
            $this->Contrato->HrefValue = "";
            $this->Contrato->TooltipValue = "";

            // Plan_Entrenamiento
            $this->Plan_Entrenamiento->HrefValue = "";
            $this->Plan_Entrenamiento->TooltipValue = "";

            // Fecha
            $this->Fecha->HrefValue = "";
            $this->Fecha->TooltipValue = "";

            // Hora
            $this->Hora->HrefValue = "";
            $this->Hora->TooltipValue = "";

            // Pago_Vencido
            $this->Pago_Vencido->HrefValue = "";
            $this->Pago_Vencido->TooltipValue = "";

            // Precio_Bs
            $this->Precio_Bs->HrefValue = "";
            $this->Precio_Bs->TooltipValue = "";

            // Precio_Divisa
            $this->Precio_Divisa->HrefValue = "";
            $this->Precio_Divisa->TooltipValue = "";

            // Nota
            $this->Nota->HrefValue = "";
            $this->Nota->TooltipValue = "";

            // Fecha_Creacion
            $this->Fecha_Creacion->HrefValue = "";
            $this->Fecha_Creacion->TooltipValue = "";

            // Hora_Salida
            $this->Hora_Salida->HrefValue = "";
            $this->Hora_Salida->TooltipValue = "";

            // Anulado
            $this->Anulado->HrefValue = "";
            $this->Anulado->TooltipValue = "";

            // Numero_Registro
            $this->Numero_Registro->HrefValue = "";
            $this->Numero_Registro->TooltipValue = "";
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
            $thisKey .= $row['Numero_Registro'];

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
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("RegistroDiarioList"), "", $this->TableVar, true);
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
                case "x_Cliente":
                    break;
                case "x_Contrato":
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
