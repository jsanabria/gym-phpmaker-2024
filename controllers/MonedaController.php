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

class MonedaController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/MonedaList[/{Codigo}]", [PermissionMiddleware::class], "list.Moneda")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MonedaList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/MonedaAdd[/{Codigo}]", [PermissionMiddleware::class], "add.Moneda")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MonedaAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/MonedaView[/{Codigo}]", [PermissionMiddleware::class], "view.Moneda")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MonedaView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/MonedaEdit[/{Codigo}]", [PermissionMiddleware::class], "edit.Moneda")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MonedaEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/MonedaDelete[/{Codigo}]", [PermissionMiddleware::class], "delete.Moneda")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "MonedaDelete");
    }
}
