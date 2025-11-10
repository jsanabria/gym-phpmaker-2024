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

class ParametrosController extends ControllerBase
{
    // list
    #[Map(["GET","POST","OPTIONS"], "/ParametrosList[/{keys:.*}]", [PermissionMiddleware::class], "list.Parametros")]
    public function list(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $this->getKeyParams($args), "ParametrosList");
    }

    // add
    #[Map(["GET","POST","OPTIONS"], "/ParametrosAdd[/{keys:.*}]", [PermissionMiddleware::class], "add.Parametros")]
    public function add(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $this->getKeyParams($args), "ParametrosAdd");
    }

    // view
    #[Map(["GET","POST","OPTIONS"], "/ParametrosView[/{keys:.*}]", [PermissionMiddleware::class], "view.Parametros")]
    public function view(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $this->getKeyParams($args), "ParametrosView");
    }

    // edit
    #[Map(["GET","POST","OPTIONS"], "/ParametrosEdit[/{keys:.*}]", [PermissionMiddleware::class], "edit.Parametros")]
    public function edit(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $this->getKeyParams($args), "ParametrosEdit");
    }

    // delete
    #[Map(["GET","POST","OPTIONS"], "/ParametrosDelete[/{keys:.*}]", [PermissionMiddleware::class], "delete.Parametros")]
    public function delete(Request $request, Response $response, array $args): Response
    {
        return $this->runPage($request, $response, $this->getKeyParams($args), "ParametrosDelete");
    }

    // Get keys as associative array
    protected function getKeyParams($args)
    {
        global $RouteValues;
        if (array_key_exists("keys", $args)) {
            $sep = Container("Parametros")->RouteCompositeKeySeparator;
            $keys = explode($sep, $args["keys"]);
            if (count($keys) == 2) {
                $keyArgs = array_combine(["Alerta_Vencimiento_Contrato","Alerta_Vencido_Contrato"], $keys);
                $RouteValues = array_merge(Route(), $keyArgs);
                $args = array_merge($args, $keyArgs);
            }
        }
        return $args;
    }
}
