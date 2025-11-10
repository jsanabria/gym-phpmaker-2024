<?php

namespace PHPMaker2024\Gym;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use PHPMaker2024\Gym\Attributes\Delete;
use PHPMaker2024\Gym\Attributes\Get;
use PHPMaker2024\Gym\Attributes\Map;
use PHPMaker2024\Gym\Attributes\Options;
use PHPMaker2024\Gym\Attributes\Patch;
use PHPMaker2024\Gym\Attributes\Post;
use PHPMaker2024\Gym\Attributes\Put;

/**
 * registro_diario_rg controller
 */
class RegistroDiarioRgController extends ControllerBase
{
    // custom
    #[Map(["GET", "POST", "OPTIONS"], "/RegistroDiarioRg[/{params:.*}]", [PermissionMiddleware::class], "custom.registro_diario_rg")]
    public function custom(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "RegistroDiarioRg");
    }
}
