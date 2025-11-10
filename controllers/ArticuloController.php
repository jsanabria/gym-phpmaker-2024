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

class ArticuloController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/ArticuloList[/{Id}]", [PermissionMiddleware::class], "list.Articulo")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ArticuloList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/ArticuloAdd[/{Id}]", [PermissionMiddleware::class], "add.Articulo")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ArticuloAdd");
    }

    // addopt
    #[Map(["GET","POST","OPTIONS"], "/ArticuloAddopt", [PermissionMiddleware::class], "addopt.Articulo")]
    public function addopt(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ArticuloAddopt", null, false);
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/ArticuloView[/{Id}]", [PermissionMiddleware::class], "view.Articulo")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ArticuloView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/ArticuloEdit[/{Id}]", [PermissionMiddleware::class], "edit.Articulo")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ArticuloEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/ArticuloDelete[/{Id}]", [PermissionMiddleware::class], "delete.Articulo")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ArticuloDelete");
    }
}
