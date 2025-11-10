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

class AbonosController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/AbonosList[/{Id}]", [PermissionMiddleware::class], "list.Abonos")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AbonosList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/AbonosAdd[/{Id}]", [PermissionMiddleware::class], "add.Abonos")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AbonosAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/AbonosView[/{Id}]", [PermissionMiddleware::class], "view.Abonos")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AbonosView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/AbonosEdit[/{Id}]", [PermissionMiddleware::class], "edit.Abonos")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AbonosEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/AbonosDelete[/{Id}]", [PermissionMiddleware::class], "delete.Abonos")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AbonosDelete");
    }
}
