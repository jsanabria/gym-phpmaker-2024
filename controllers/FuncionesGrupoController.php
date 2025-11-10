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

class FuncionesGrupoController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/FuncionesGrupoList[/{id}]", [PermissionMiddleware::class], "list.Funciones_Grupo")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesGrupoList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/FuncionesGrupoAdd[/{id}]", [PermissionMiddleware::class], "add.Funciones_Grupo")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesGrupoAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/FuncionesGrupoView[/{id}]", [PermissionMiddleware::class], "view.Funciones_Grupo")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesGrupoView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/FuncionesGrupoEdit[/{id}]", [PermissionMiddleware::class], "edit.Funciones_Grupo")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesGrupoEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/FuncionesGrupoDelete[/{id}]", [PermissionMiddleware::class], "delete.Funciones_Grupo")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesGrupoDelete");
    }

    // preview
    #[Map(["GET","OPTIONS"], "/FuncionesGrupoPreview", [PermissionMiddleware::class], "preview.Funciones_Grupo")]
    public function preview(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "FuncionesGrupoPreview", null, false);
    }
}
