<?php

namespace Netmex\Laravel\Discovery;

use Symfony\Component\Finder\Finder;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

class ControllerDiscovery
{
    protected string $path;
    protected string $baseNamespace;
    protected CacheRepository $cache;
    protected int $ttl;

    public function __construct(string $path, string $baseNamespace, CacheRepository $cache, int $ttl = 60)
    {
        $this->path = $path;
        $this->baseNamespace = rtrim($baseNamespace, '\\') . '\\';
        $this->cache = $cache;
        $this->ttl = $ttl;
    }

    public function classes(): array
    {
        $cacheKey = $this->cacheKey();

        return $this->cache->remember($cacheKey, $this->ttl, function () {
            return $this->scan();
        });
    }

    protected function cacheKey(): string
    {
        return 'attributes_route_controller_classes:' . md5($this->path);
    }

    protected function scan(): array
    {
        $classes = [];

        $finder = new Finder();
        $finder->files()->in($this->path)->name('*.php');

        foreach ($finder as $file) {
            $relativePath = $file->getRelativePathname();

            $class = $this->baseNamespace . str_replace(
                ['/', '.php'],
                ['\\', ''],
                $relativePath
            );

            if (class_exists($class)) {
                $classes[] = $class;
            }
        }

        return $classes;
    }

    public function clearCache(): void
    {
        $this->cache->forget($this->cacheKey());
    }
}

