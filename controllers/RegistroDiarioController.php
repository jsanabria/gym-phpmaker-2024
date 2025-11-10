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

class RegistroDiarioController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/RegistroDiarioList[/{Numero_Registro}]", [PermissionMiddleware::class], "list.Registro_Diario")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "RegistroDiarioList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/RegistroDiarioAdd[/{Numero_Registro}]", [PermissionMiddleware::class], "add.Registro_Diario")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "RegistroDiarioAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/RegistroDiarioView[/{Numero_Registro}]", [PermissionMiddleware::class], "view.Registro_Diario")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "RegistroDiarioView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/RegistroDiarioEdit[/{Numero_Registro}]", [PermissionMiddleware::class], "edit.Registro_Diario")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "RegistroDiarioEdit");
    }
}
