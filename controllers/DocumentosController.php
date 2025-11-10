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

class DocumentosController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/DocumentosList[/{id}]", [PermissionMiddleware::class], "list.Documentos")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "DocumentosList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/DocumentosAdd[/{id}]", [PermissionMiddleware::class], "add.Documentos")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "DocumentosAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/DocumentosView[/{id}]", [PermissionMiddleware::class], "view.Documentos")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "DocumentosView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/DocumentosEdit[/{id}]", [PermissionMiddleware::class], "edit.Documentos")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "DocumentosEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/DocumentosDelete[/{id}]", [PermissionMiddleware::class], "delete.Documentos")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "DocumentosDelete");
    }

    // preview
    #[Map(["GET","OPTIONS"], "/DocumentosPreview", [PermissionMiddleware::class], "preview.Documentos")]
    public function preview(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "DocumentosPreview", null, false);
    }
}
