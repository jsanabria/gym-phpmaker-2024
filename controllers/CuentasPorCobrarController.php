<?php

namespace PHPMaker2024\Gym;

use Psr\Container\ContainerInterface;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use PHPMaker2024\Gym\Attributes\Delete;
use PHPMaker2024\Gym\Attributes\Get;
use PHPMaker2024\Gym\Attributes\Map;
use PHPMaker2024\Gym\Attributes\Options;
use PHPMaker2024\Gym\Attributes\Patch;
use PHPMaker2024\Gym\Attributes\Post;
use PHPMaker2024\Gym\Attributes\Put;

class CuentasPorCobrarController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/CuentasPorCobrarList[/{Numero_CxC}]", [PermissionMiddleware::class], "list.Cuentas_Por_Cobrar")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CuentasPorCobrarList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/CuentasPorCobrarAdd[/{Numero_CxC}]", [PermissionMiddleware::class], "add.Cuentas_Por_Cobrar")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CuentasPorCobrarAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/CuentasPorCobrarView[/{Numero_CxC}]", [PermissionMiddleware::class], "view.Cuentas_Por_Cobrar")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CuentasPorCobrarView");
    }
}
