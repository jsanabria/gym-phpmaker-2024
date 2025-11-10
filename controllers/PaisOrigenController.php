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

class PaisOrigenController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/PaisOrigenList[/{Codigo}]", [PermissionMiddleware::class], "list.Pais_Origen")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PaisOrigenList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/PaisOrigenAdd[/{Codigo}]", [PermissionMiddleware::class], "add.Pais_Origen")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PaisOrigenAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/PaisOrigenView[/{Codigo}]", [PermissionMiddleware::class], "view.Pais_Origen")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PaisOrigenView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/PaisOrigenEdit[/{Codigo}]", [PermissionMiddleware::class], "edit.Pais_Origen")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PaisOrigenEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/PaisOrigenDelete[/{Codigo}]", [PermissionMiddleware::class], "delete.Pais_Origen")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "PaisOrigenDelete");
    }
}
