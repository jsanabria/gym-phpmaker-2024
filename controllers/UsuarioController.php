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

class UsuarioController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/UsuarioList[/{id}]", [PermissionMiddleware::class], "list.Usuario")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "UsuarioList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/UsuarioAdd[/{id}]", [PermissionMiddleware::class], "add.Usuario")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "UsuarioAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/UsuarioView[/{id}]", [PermissionMiddleware::class], "view.Usuario")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "UsuarioView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/UsuarioEdit[/{id}]", [PermissionMiddleware::class], "edit.Usuario")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "UsuarioEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/UsuarioDelete[/{id}]", [PermissionMiddleware::class], "delete.Usuario")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "UsuarioDelete");
    }
}
