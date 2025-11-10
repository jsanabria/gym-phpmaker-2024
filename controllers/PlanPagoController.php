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

class PlanPagoController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/PlanPagoList[/{Codigo}]", [PermissionMiddleware::class], "list.Plan_Pago")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanPagoList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/PlanPagoAdd[/{Codigo}]", [PermissionMiddleware::class], "add.Plan_Pago")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanPagoAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/PlanPagoView[/{Codigo}]", [PermissionMiddleware::class], "view.Plan_Pago")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanPagoView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/PlanPagoEdit[/{Codigo}]", [PermissionMiddleware::class], "edit.Plan_Pago")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanPagoEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/PlanPagoDelete[/{Codigo}]", [PermissionMiddleware::class], "delete.Plan_Pago")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PlanPagoDelete");
    }
}
