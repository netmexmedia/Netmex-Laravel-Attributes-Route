<?php

namespace Netmex\Laravel\Registrar;

use Illuminate\Support\Facades\Route as LaravelRoute;
use Netmex\Laravel\Metadata\RouteMetadata;

final class ModelBinder
{
    public function bindFrom(RouteMetadata $meta): void
    {
        foreach ($meta->parameters as $paramName => $type) {
            if (!$type) {
                continue;
            }

            if (!class_exists($type)) {
                continue;
            }

            LaravelRoute::model($paramName, $type);
        }
    }
}

