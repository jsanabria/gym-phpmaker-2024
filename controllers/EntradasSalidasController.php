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

class EntradasSalidasController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/EntradasSalidasList[/{Id}]", [PermissionMiddleware::class], "list.Entradas_Salidas")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasSalidasList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/EntradasSalidasAdd[/{Id}]", [PermissionMiddleware::class], "add.Entradas_Salidas")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasSalidasAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/EntradasSalidasView[/{Id}]", [PermissionMiddleware::class], "view.Entradas_Salidas")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasSalidasView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/EntradasSalidasEdit[/{Id}]", [PermissionMiddleware::class], "edit.Entradas_Salidas")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasSalidasEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/EntradasSalidasDelete[/{Id}]", [PermissionMiddleware::class], "delete.Entradas_Salidas")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasSalidasDelete");
    }

    // preview
    #[Map(["GET","OPTIONS"], "/EntradasSalidasPreview", [PermissionMiddleware::class], "preview.Entradas_Salidas")]
    public function preview(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "EntradasSalidasPreview", null, false);
    }
}
