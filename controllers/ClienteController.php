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

class ClienteController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/ClienteList[/{Row_ID}]", [PermissionMiddleware::class], "list.Cliente")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ClienteList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/ClienteAdd[/{Row_ID}]", [PermissionMiddleware::class], "add.Cliente")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ClienteAdd");
    }

    // addopt
    #[Map(["GET","POST","OPTIONS"], "/ClienteAddopt", [PermissionMiddleware::class], "addopt.Cliente")]
    public function addopt(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ClienteAddopt", null, false);
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/ClienteView[/{Row_ID}]", [PermissionMiddleware::class], "view.Cliente")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ClienteView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/ClienteEdit[/{Row_ID}]", [PermissionMiddleware::class], "edit.Cliente")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ClienteEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/ClienteDelete[/{Row_ID}]", [PermissionMiddleware::class], "delete.Cliente")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ClienteDelete");
    }
}
