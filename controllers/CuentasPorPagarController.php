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

class CuentasPorPagarController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/CuentasPorPagarList[/{Numero_CxP}]", [PermissionMiddleware::class], "list.Cuentas_Por_Pagar")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CuentasPorPagarList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/CuentasPorPagarAdd[/{Numero_CxP}]", [PermissionMiddleware::class], "add.Cuentas_Por_Pagar")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CuentasPorPagarAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/CuentasPorPagarView[/{Numero_CxP}]", [PermissionMiddleware::class], "view.Cuentas_Por_Pagar")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CuentasPorPagarView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/CuentasPorPagarEdit[/{Numero_CxP}]", [PermissionMiddleware::class], "edit.Cuentas_Por_Pagar")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CuentasPorPagarEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/CuentasPorPagarDelete[/{Numero_CxP}]", [PermissionMiddleware::class], "delete.Cuentas_Por_Pagar")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "CuentasPorPagarDelete");
    }
}
