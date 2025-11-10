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

class FuncionesController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/FuncionesList[/{id}]", [PermissionMiddleware::class], "list.Funciones")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/FuncionesAdd[/{id}]", [PermissionMiddleware::class], "add.Funciones")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/FuncionesView[/{id}]", [PermissionMiddleware::class], "view.Funciones")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/FuncionesEdit[/{id}]", [PermissionMiddleware::class], "edit.Funciones")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/FuncionesDelete[/{id}]", [PermissionMiddleware::class], "delete.Funciones")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesDelete");
    }
}
