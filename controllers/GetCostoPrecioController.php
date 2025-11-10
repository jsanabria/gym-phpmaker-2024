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
 * GetCostoPrecio controller
 */
class GetCostoPrecioController extends ControllerBase
{
    // custom
    #[Map(["GET", "POST", "OPTIONS"], "/GetCostoPrecio[/{params:.*}]", [PermissionMiddleware::class], "custom.GetCostoPrecio")]
    public function custom(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $args, "GetCostoPrecio");
    }
}
