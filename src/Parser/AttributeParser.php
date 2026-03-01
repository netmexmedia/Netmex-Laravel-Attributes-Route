<?php

namespace Netmex\Laravel\Parser;

use Netmex\Laravel\Attributes\Route;
use ReflectionClass;
use ReflectionMethod;
use Netmex\Laravel\Metadata\RouteMetadata;

class AttributeParser
{
    public function parseClass(ReflectionClass $class): array
    {
        $classRoutes = $class->getAttributes(Route::class);
        $classRoute = $classRoutes[0] ?? null;
        $group = $classRoute?->newInstance();

        $metas = [];

        foreach ($class->getMethods() as $method) {
            if (!$method->isPublic()) {
                continue;
            }

            foreach ($method->getAttributes(Route::class) as $attribute) {
                $route = $attribute->newInstance();

                $path = $this->mergePath($group?->path, $route->path);

                $name = $this->mergeName($group?->name, $route->name, $method->getName());

                $middleware = array_merge($group?->middleware ?? [], $route->middleware);

                $requirements = $route->requirements;

                $parameters = $this->collectParameters($method);

                $metas[] = new RouteMetadata(
                    controller: $class->getName(),
                    action: $method->getName(),
                    methods: $route->methods,
                    path: $path,
                    name: $name,
                    middleware: $middleware,
                    requirements: $requirements,
                    parameters: $parameters,
                );
            }
        }

        return $metas;
    }

    protected function mergePath(?string $group, string $path): string
    {
        return rtrim($group ?? '', '/') . '/' . ltrim($path, '/');
    }

    protected function mergeName(?string $group, ?string $name, string $method): string
    {
        $final = $name ?? $method;

        return $group ? $group . $final : $final;
    }

    protected function collectParameters(ReflectionMethod $method): array
    {
        $params = [];

        foreach ($method->getParameters() as $parameter) {
            $type = $parameter->getType();

            if (!$type || $type->isBuiltin()) {
                $params[$parameter->getName()] = null;
                continue;
            }

            $params[$parameter->getName()] = $type->getName();
        }

        return $params;
    }
}

