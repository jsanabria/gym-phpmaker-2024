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

class SalidasPagosController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/SalidasPagosList[/{Id}]", [PermissionMiddleware::class], "list.Salidas_Pagos")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasPagosList");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/SalidasPagosView[/{Id}]", [PermissionMiddleware::class], "view.Salidas_Pagos")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasPagosView");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/SalidasPagosDelete[/{Id}]", [PermissionMiddleware::class], "delete.Salidas_Pagos")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasPagosDelete");
    }

    // preview
    #[Map(["GET","OPTIONS"], "/SalidasPagosPreview", [PermissionMiddleware::class], "preview.Salidas_Pagos")]
    public function preview(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasPagosPreview", null, false);
    }
}
