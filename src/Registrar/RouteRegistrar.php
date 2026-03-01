<?php

namespace Netmex\Laravel\Registrar;

use Illuminate\Support\Facades\Route as LaravelRoute;
use Netmex\Laravel\Metadata\RouteMetadata;

final class RouteRegistrar
{
    public function register(RouteMetadata $meta): void
    {
        $route = LaravelRoute::match($meta->methods, $meta->path, [$meta->controller, $meta->action]);
        $route->middleware(array_merge(['web'], $meta->middleware));

        if ($meta->name !== null) {
            $route->name($meta->name);
        }

        if (!empty($meta->requirements)) {
            $route->where($meta->requirements);
        }
    }
}

