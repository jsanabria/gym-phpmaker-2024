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

class AuditTrailController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/AuditTrailList[/{Id}]", [PermissionMiddleware::class], "list.AuditTrail")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AuditTrailList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/AuditTrailAdd[/{Id}]", [PermissionMiddleware::class], "add.AuditTrail")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AuditTrailAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/AuditTrailView[/{Id}]", [PermissionMiddleware::class], "view.AuditTrail")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AuditTrailView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/AuditTrailEdit[/{Id}]", [PermissionMiddleware::class], "edit.AuditTrail")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AuditTrailEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/AuditTrailDelete[/{Id}]", [PermissionMiddleware::class], "delete.AuditTrail")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "AuditTrailDelete");
    }
}
