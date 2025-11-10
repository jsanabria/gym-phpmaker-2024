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

class ObjetivoController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/ObjetivoList[/{Codigo}]", [PermissionMiddleware::class], "list.Objetivo")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ObjetivoList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/ObjetivoAdd[/{Codigo}]", [PermissionMiddleware::class], "add.Objetivo")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ObjetivoAdd");
    }

    // addopt
    #[Map(["GET","POST","OPTIONS"], "/ObjetivoAddopt", [PermissionMiddleware::class], "addopt.Objetivo")]
    public function addopt(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ObjetivoAddopt", null, false);
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/ObjetivoView[/{Codigo}]", [PermissionMiddleware::class], "view.Objetivo")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ObjetivoView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/ObjetivoEdit[/{Codigo}]", [PermissionMiddleware::class], "edit.Objetivo")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ObjetivoEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/ObjetivoDelete[/{Codigo}]", [PermissionMiddleware::class], "delete.Objetivo")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "ObjetivoDelete");
    }
}
