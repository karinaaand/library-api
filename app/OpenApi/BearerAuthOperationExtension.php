<?php

namespace App\OpenApi;

use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\SecurityRequirement;
use Dedoc\Scramble\Support\RouteInfo;

class BearerAuthOperationExtension extends OperationExtension
{
    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        $middlewares = $routeInfo->route->gatherMiddleware();

        if (in_array('jwt', $middlewares, true)) {
            $operation->security = [
                new SecurityRequirement(['bearerAuth' => []]),
            ];

            return;
        }

        $operation->security = [
            new SecurityRequirement([]),
        ];
    }
}
