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

class SalidasController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/SalidasList[/{Id}]", [PermissionMiddleware::class], "list.Salidas")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/SalidasAdd[/{Id}]", [PermissionMiddleware::class], "add.Salidas")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/SalidasView[/{Id}]", [PermissionMiddleware::class], "view.Salidas")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/SalidasEdit[/{Id}]", [PermissionMiddleware::class], "edit.Salidas")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/SalidasDelete[/{Id}]", [PermissionMiddleware::class], "delete.Salidas")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "SalidasDelete");
    }
}
