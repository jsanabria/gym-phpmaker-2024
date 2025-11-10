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

class EntradasController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/EntradasList[/{Id}]", [PermissionMiddleware::class], "list.Entradas")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/EntradasAdd[/{Id}]", [PermissionMiddleware::class], "add.Entradas")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/EntradasView[/{Id}]", [PermissionMiddleware::class], "view.Entradas")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/EntradasEdit[/{Id}]", [PermissionMiddleware::class], "edit.Entradas")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/EntradasDelete[/{Id}]", [PermissionMiddleware::class], "delete.Entradas")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasDelete");
    }
}
