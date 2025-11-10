<?php

namespace PHPMaker2024\Gym;

use Slim\Views\PhpRenderer;
use Slim\Csrf\Guard;
use Slim\HttpCache\CacheProvider;
use Slim\Flash\Messages;
use Psr\Container\ContainerInterface;
use Monolog\Logger;
use Monolog\Handler\RotatingFileHandler;
use Doctrine\DBAL\Logging\LoggerChain;
use Doctrine\DBAL\Logging\DebugStack;
use Doctrine\DBAL\Platforms;
use Doctrine\Common\Cache\Psr6\DoctrineProvider;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Tools\Setup;
use Doctrine\ORM\Events;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Component\Mime\MimeTypes;
use FastRoute\RouteParser\Std;
use Illuminate\Encryption\Encrypter;
use HTMLPurifier_Config;
use HTMLPurifier;

// Connections and entity managers
$definitions = [];
$dbids = array_keys(Config("Databases"));
foreach ($dbids as $dbid) {
    $definitions["connection." . $dbid] = \DI\factory(function (string $dbid) {
        return ConnectDb(Db($dbid));
    })->parameter("dbid", $dbid);
    $definitions["entitymanager." . $dbid] = \DI\factory(function (ContainerInterface $c, string $dbid) {
        $cache = IsDevelopment()
            ? DoctrineProvider::wrap(new ArrayAdapter())
            : DoctrineProvider::wrap(new FilesystemAdapter(directory: Config("DOCTRINE.CACHE_DIR")));
        $config = Setup::createAttributeMetadataConfiguration(
            Config("DOCTRINE.METADATA_DIRS"),
            IsDevelopment(),
            null,
            $cache
        );
        $conn = $c->get("connection." . $dbid);
        return new EntityManager($conn, $config);
    })->parameter("dbid", $dbid);
}

return [
    "app.cache" => \DI\create(CacheProvider::class),
    "app.flash" => fn(ContainerInterface $c) => new Messages(),
    "app.view" => fn(ContainerInterface $c) => new PhpRenderer($GLOBALS["RELATIVE_PATH"] . "views/"),
    "email.view" => fn(ContainerInterface $c) => new PhpRenderer($GLOBALS["RELATIVE_PATH"] . "lang/"),
    "sms.view" => fn(ContainerInterface $c) => new PhpRenderer($GLOBALS["RELATIVE_PATH"] . "lang/"),
    "app.audit" => fn(ContainerInterface $c) => (new Logger("audit"))->pushHandler(new AuditTrailHandler($GLOBALS["RELATIVE_PATH"] . "log/audit.log")), // For audit trail
    "app.logger" => fn(ContainerInterface $c) => (new Logger("log"))->pushHandler(new RotatingFileHandler($GLOBALS["RELATIVE_PATH"] . "log/log.log")),
    "sql.logger" => function (ContainerInterface $c) {
        $loggers = [];
        if (Config("DEBUG")) {
            $loggers[] = $c->get("debug.stack");
        }
        return (count($loggers) > 0) ? new LoggerChain($loggers) : null;
    },
    "app.csrf" => fn(ContainerInterface $c) => new Guard($GLOBALS["ResponseFactory"], Config("CSRF_PREFIX")),
    "html.purifier.config" => fn(ContainerInterface $c) => HTMLPurifier_Config::createDefault(),
    "html.purifier" => fn(ContainerInterface $c) => new HTMLPurifier($c->get("html.purifier.config")),
    "debug.stack" => \DI\create(DebugStack::class),
    "debug.sql.logger" => \DI\create(DebugSqlLogger::class),
    "debug.timer" => \DI\create(Timer::class),
    "app.security" => \DI\create(AdvancedSecurity::class),
    "user.profile" => \DI\create(UserProfile::class),
    "app.session" => \DI\create(HttpSession::class),
    "mime.types" => \DI\create(MimeTypes::class),
    "app.language" => \DI\create(Language::class),
    PermissionMiddleware::class => \DI\create(PermissionMiddleware::class),
    ApiPermissionMiddleware::class => \DI\create(ApiPermissionMiddleware::class),
    JwtMiddleware::class => \DI\create(JwtMiddleware::class),
    Std::class => \DI\create(Std::class),
    Encrypter::class => fn(ContainerInterface $c) => new Encrypter(AesEncryptionKey(base64_decode(Config("AES_ENCRYPTION_KEY"))), Config("AES_ENCRYPTION_CIPHER")),

    // Tables
    "Abonos" => \DI\create(Abonos::class),
    "Articulo" => \DI\create(Articulo::class),
    "AuditTrail" => \DI\create(AuditTrail::class),
    "Bancos" => \DI\create(Bancos::class),
    "Cliente" => \DI\create(Cliente::class),
    "Contrato_Cliente" => \DI\create(ContratoCliente::class),
    "contrato_pago_rg" => \DI\create(ContratoPagoRg::class),
    "Contrato_Pagos" => \DI\create(ContratoPagos::class),
    "Cuentas_Por_Cobrar" => \DI\create(CuentasPorCobrar::class),
    "Documentos" => \DI\create(Documentos::class),
    "Entradas" => \DI\create(Entradas::class),
    "Entradas_Salidas" => \DI\create(EntradasSalidas::class),
    "Funciones" => \DI\create(Funciones::class),
    "Funciones_Grupo" => \DI\create(FuncionesGrupo::class),
    "home" => \DI\create(Home::class),
    "Metodo_Pago" => \DI\create(MetodoPago::class),
    "Moneda" => \DI\create(Moneda::class),
    "Movimiento_Caja" => \DI\create(MovimientoCaja::class),
    "Pais_Origen" => \DI\create(PaisOrigen::class),
    "Plan_Entrenamiento" => \DI\create(PlanEntrenamiento::class),
    "Plan_Pago" => \DI\create(PlanPago::class),
    "Proveedor" => \DI\create(Proveedor::class),
    "Registro_Diario" => \DI\create(RegistroDiario::class),
    "registro_diario_rg" => \DI\create(RegistroDiarioRg::class),
    "Salidas" => \DI\create(Salidas::class),
    "Salidas_Pagos" => \DI\create(SalidasPagos::class),
    "Tasa_Cambio" => \DI\create(TasaCambio::class),
    "UserLevelPermissions" => \DI\create(UserLevelPermissions::class),
    "UserLevels" => \DI\create(UserLevels::class),
    "Usuario" => \DI\create(Usuario::class),
    "Cuentas_Por_Pagar" => \DI\create(CuentasPorPagar::class),
    "salidas_pago_rg" => \DI\create(SalidasPagoRg::class),
    "Entradas_Pagos" => \DI\create(EntradasPagos::class),
    "entradas_pago_rg" => \DI\create(EntradasPagoRg::class),
    "Objetivo" => \DI\create(Objetivo::class),
    "vista_cuadrecaja" => \DI\create(VistaCuadrecaja::class),
    "cuadre_de_caja" => \DI\create(CuadreDeCaja::class),
    "Parametros" => \DI\create(Parametros::class),
    "vista_alerta_vencimiento" => \DI\create(VistaAlertaVencimiento::class),

    // User table
    "usertable" => \DI\get("Usuario"),
] + $definitions;
