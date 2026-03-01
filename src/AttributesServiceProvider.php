<?php

namespace Netmex\Laravel;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Support\ServiceProvider;
use Netmex\Laravel\Console\AttributesRouteClearCommand;
use Netmex\Laravel\Discovery\ControllerDiscovery as DiscoveryControllerDiscovery;
use Netmex\Laravel\Parser\AttributeParser as ParserAttributeParser;
use Netmex\Laravel\Registrar\RouteRegistrar as RegistrarRouteRegistrar;
use Netmex\Laravel\Registrar\ModelBinder as RegistrarModelBinder;
use Netmex\Laravel\Cache\RouteMetadataCache as CacheRouteMetadataCache;
use Netmex\Laravel\Registrar\Registrar as RegistrarService;

final class AttributesServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/attributes-route.php', 'attributes-route');

        $this->app->singleton(DiscoveryControllerDiscovery::class, function ($app) {
            $cache = $app->make(CacheRepository::class);

            $path = app_path('Http/Controllers');
            $rootNamespace = method_exists($app, 'getNamespace') ? $app->getNamespace() : 'App\\';
            $namespace = rtrim($rootNamespace, '\\') . '\\Http\\Controllers\\';

            $ttl = $app->has('config') ? ($app['config']->get('attributes-route.cache_ttl', 3600)) : 3600;

            return new DiscoveryControllerDiscovery($path, $namespace, $cache, $ttl);
        });

        $this->app->singleton(ParserAttributeParser::class);
        $this->app->singleton(RegistrarRouteRegistrar::class);
        $this->app->singleton(RegistrarModelBinder::class);

        $this->app->singleton(CacheRouteMetadataCache::class, function ($app) {
            $config = $app['config']->get('attributes-route');

            return new CacheRouteMetadataCache(
                $app->make(CacheRepository::class),
                app_path('Http/Controllers'),
                $config['cache_key'] ?? 'attributes_route_metadata',
                $config['cache_ttl'] ?? 3600,
                $config['auto_invalidate'] ?? true
            );
        });

        $this->app->singleton(RegistrarService::class);
        $this->app->singleton(AttributesRouteClearCommand::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/attributes-route.php' => config_path('attributes-route.php'),
            ], 'config');

            $this->commands([
                AttributesRouteClearCommand::class,
            ]);
        }

        $this->app->booted(function () {
            app(RegistrarService::class)->register();
        });
    }
}
