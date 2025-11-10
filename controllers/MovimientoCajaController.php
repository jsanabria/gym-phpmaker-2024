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

class MovimientoCajaController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/MovimientoCajaList[/{Numero_Movimiento}]", [PermissionMiddleware::class], "list.Movimiento_Caja")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MovimientoCajaList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/MovimientoCajaAdd[/{Numero_Movimiento}]", [PermissionMiddleware::class], "add.Movimiento_Caja")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MovimientoCajaAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/MovimientoCajaView[/{Numero_Movimiento}]", [PermissionMiddleware::class], "view.Movimiento_Caja")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MovimientoCajaView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/MovimientoCajaEdit[/{Numero_Movimiento}]", [PermissionMiddleware::class], "edit.Movimiento_Caja")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MovimientoCajaEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/MovimientoCajaDelete[/{Numero_Movimiento}]", [PermissionMiddleware::class], "delete.Movimiento_Caja")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MovimientoCajaDelete");
    }
}
