<?php

namespace Netmex\Laravel\Registrar;

use Netmex\Laravel\Registrar\RouteRegistrar as RouteRegistrarService;
use Netmex\Laravel\Cache\RouteMetadataCache;
use Netmex\Laravel\Discovery\ControllerDiscovery;
use Netmex\Laravel\Parser\AttributeParser;
use Netmex\Laravel\Registrar\ModelBinder as ModelBinderService;

class Registrar
{
    protected ControllerDiscovery $discovery;
    protected AttributeParser $parser;
    protected RouteRegistrarService $routeRegistrar;
    protected ModelBinderService $modelBinder;
    protected RouteMetadataCache $cache;

    public function __construct(
        ControllerDiscovery $discovery,
        AttributeParser $parser,
        RouteRegistrarService $routeRegistrar,
        ModelBinderService $modelBinder,
        RouteMetadataCache $cache
    ) {
        $this->discovery = $discovery;
        $this->parser = $parser;
        $this->routeRegistrar = $routeRegistrar;
        $this->modelBinder = $modelBinder;
        $this->cache = $cache;
    }

    public function register(): void
    {
        $metas = $this->cache->remember(function () {
            $all = [];

            foreach ($this->discovery->classes() as $class) {
                $reflection = new \ReflectionClass($class);

                $parsed = $this->parser->parseClass($reflection);

                foreach ($parsed as $p) {
                    $all[] = $p;
                }
            }

            return $all;
        });

        foreach ($metas as $meta) {
            $this->routeRegistrar->register($meta);
            $this->modelBinder->bindFrom($meta);
        }
    }
}

