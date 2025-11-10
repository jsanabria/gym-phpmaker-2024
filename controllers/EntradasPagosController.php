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

class EntradasPagosController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/EntradasPagosList[/{Id}]", [PermissionMiddleware::class], "list.Entradas_Pagos")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasPagosList");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/EntradasPagosView[/{Id}]", [PermissionMiddleware::class], "view.Entradas_Pagos")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasPagosView");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/EntradasPagosDelete[/{Id}]", [PermissionMiddleware::class], "delete.Entradas_Pagos")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasPagosDelete");
    }

    // preview
    #[Map(["GET","OPTIONS"], "/EntradasPagosPreview", [PermissionMiddleware::class], "preview.Entradas_Pagos")]
    public function preview(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasPagosPreview", null, false);
    }
}
