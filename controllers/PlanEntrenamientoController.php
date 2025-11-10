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

class PlanEntrenamientoController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/PlanEntrenamientoList[/{Codigo}]", [PermissionMiddleware::class], "list.Plan_Entrenamiento")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanEntrenamientoList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/PlanEntrenamientoAdd[/{Codigo}]", [PermissionMiddleware::class], "add.Plan_Entrenamiento")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanEntrenamientoAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/PlanEntrenamientoView[/{Codigo}]", [PermissionMiddleware::class], "view.Plan_Entrenamiento")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanEntrenamientoView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/PlanEntrenamientoEdit[/{Codigo}]", [PermissionMiddleware::class], "edit.Plan_Entrenamiento")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanEntrenamientoEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/PlanEntrenamientoDelete[/{Codigo}]", [PermissionMiddleware::class], "delete.Plan_Entrenamiento")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanEntrenamientoDelete");
    }
}
