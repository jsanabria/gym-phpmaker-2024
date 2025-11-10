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

class ContratoPagosController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/ContratoPagosList[/{Id}]", [PermissionMiddleware::class], "list.Contrato_Pagos")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoPagosList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/ContratoPagosAdd[/{Id}]", [PermissionMiddleware::class], "add.Contrato_Pagos")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoPagosAdd");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/ContratoPagosDelete[/{Id}]", [PermissionMiddleware::class], "delete.Contrato_Pagos")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoPagosDelete");
    }

    // preview
    #[Map(["GET","OPTIONS"], "/ContratoPagosPreview", [PermissionMiddleware::class], "preview.Contrato_Pagos")]
    public function preview(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoPagosPreview", null, false);
    }
}
