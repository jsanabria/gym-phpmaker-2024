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

class ContratoClienteController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/ContratoClienteList[/{Contrato}]", [PermissionMiddleware::class], "list.Contrato_Cliente")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoClienteList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/ContratoClienteAdd[/{Contrato}]", [PermissionMiddleware::class], "add.Contrato_Cliente")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoClienteAdd");
    }

    // addopt
    #[Map(["GET","POST","OPTIONS"], "/ContratoClienteAddopt", [PermissionMiddleware::class], "addopt.Contrato_Cliente")]
    public function addopt(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoClienteAddopt", null, false);
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/ContratoClienteView[/{Contrato}]", [PermissionMiddleware::class], "view.Contrato_Cliente")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoClienteView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/ContratoClienteEdit[/{Contrato}]", [PermissionMiddleware::class], "edit.Contrato_Cliente")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoClienteEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/ContratoClienteDelete[/{Contrato}]", [PermissionMiddleware::class], "delete.Contrato_Cliente")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ContratoClienteDelete");
    }
}
