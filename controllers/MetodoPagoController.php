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

class MetodoPagoController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/MetodoPagoList[/{Codigo}]", [PermissionMiddleware::class], "list.Metodo_Pago")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MetodoPagoList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/MetodoPagoAdd[/{Codigo}]", [PermissionMiddleware::class], "add.Metodo_Pago")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MetodoPagoAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/MetodoPagoView[/{Codigo}]", [PermissionMiddleware::class], "view.Metodo_Pago")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MetodoPagoView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/MetodoPagoEdit[/{Codigo}]", [PermissionMiddleware::class], "edit.Metodo_Pago")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MetodoPagoEdit");
    }
}
