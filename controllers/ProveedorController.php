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

class ProveedorController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/ProveedorList[/{Row_ID}]", [PermissionMiddleware::class], "list.Proveedor")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ProveedorList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/ProveedorAdd[/{Row_ID}]", [PermissionMiddleware::class], "add.Proveedor")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ProveedorAdd");
    }

    // addopt
    #[Map(["GET","POST","OPTIONS"], "/ProveedorAddopt", [PermissionMiddleware::class], "addopt.Proveedor")]
    public function addopt(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ProveedorAddopt", null, false);
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/ProveedorView[/{Row_ID}]", [PermissionMiddleware::class], "view.Proveedor")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ProveedorView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/ProveedorEdit[/{Row_ID}]", [PermissionMiddleware::class], "edit.Proveedor")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ProveedorEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/ProveedorDelete[/{Row_ID}]", [PermissionMiddleware::class], "delete.Proveedor")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ProveedorDelete");
    }
}
