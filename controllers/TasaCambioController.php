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

class TasaCambioController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/TasaCambioList[/{Codigo}]", [PermissionMiddleware::class], "list.Tasa_Cambio")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TasaCambioList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/TasaCambioAdd[/{Codigo}]", [PermissionMiddleware::class], "add.Tasa_Cambio")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TasaCambioAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/TasaCambioView[/{Codigo}]", [PermissionMiddleware::class], "view.Tasa_Cambio")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TasaCambioView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/TasaCambioEdit[/{Codigo}]", [PermissionMiddleware::class], "edit.Tasa_Cambio")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TasaCambioEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/TasaCambioDelete[/{Codigo}]", [PermissionMiddleware::class], "delete.Tasa_Cambio")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "TasaCambioDelete");
    }
}
