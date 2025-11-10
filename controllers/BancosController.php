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

class BancosController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/BancosList[/{Codigo:.*}]", [PermissionMiddleware::class], "list.Bancos")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "BancosList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/BancosAdd[/{Codigo:.*}]", [PermissionMiddleware::class], "add.Bancos")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "BancosAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/BancosView[/{Codigo:.*}]", [PermissionMiddleware::class], "view.Bancos")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "BancosView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/BancosEdit[/{Codigo:.*}]", [PermissionMiddleware::class], "edit.Bancos")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "BancosEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/BancosDelete[/{Codigo:.*}]", [PermissionMiddleware::class], "delete.Bancos")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "BancosDelete");
    }
}
