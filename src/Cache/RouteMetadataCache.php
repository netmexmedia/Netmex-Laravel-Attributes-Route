<?php

namespace Netmex\Laravel\Cache;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Symfony\Component\Finder\Finder;
use Netmex\Laravel\Metadata\RouteMetadata;

final class RouteMetadataCache
{
    public function __construct(
        protected CacheRepository $cache,
        protected string $path,
        protected string $cacheKeyPrefix = 'attributes_route_metadata',
        protected ?int $ttl = 3600,
        protected bool $autoInvalidate = true
    ) {
    }

    public function remember(callable $generator): array
    {
        if (!$this->shouldUseCache()) {
            return $generator();
        }

        $key = $this->key();

        if ($this->ttl === null) {
            $value = $this->cache->rememberForever($key, function () use ($generator) {
                $metas = $generator();

                return array_map(static fn (RouteMetadata $m) => $m->toArray(), $metas);
            });
        } else {
            $value = $this->cache->remember($key, $this->ttl, function () use ($generator) {
                $metas = $generator();

                return array_map(fn (RouteMetadata $m) => $m->toArray(), $metas);
            });
        }

        $value = is_array($value) ? $value : (array) $value;

        if (empty($value)) {
            return [];
        }

        $first = $value[0] ?? null;

        if (is_object($first) && (get_class($first) === '__PHP_Incomplete_Class')) {
            $this->cache->forget($key);

            $metas = $generator();
            $stored = array_map(fn (RouteMetadata $m) => $m->toArray(), $metas);

            if ($this->ttl === null) {
                $this->cache->forever($key, $stored);
            } else {
                $this->cache->put($key, $stored, $this->ttl);
            }

            return $metas;
        }

        if (is_array($first)) {
            return array_map(static fn (array $data) => RouteMetadata::fromArray($data), $value);
        }

        if (is_object($first) && $first instanceof RouteMetadata) {
            return $value;
        }

        $this->cache->forget($key);

        return $generator();
    }

    public function clear(): void
    {
        $this->cache->forget($this->key());
    }

    protected function key(): string
    {
        if (!$this->autoInvalidate) {
            return $this->cacheKeyPrefix;
        }

        $hash = $this->controllersMtimeHash();

        return $this->cacheKeyPrefix . ':' . $hash;
    }

    protected function shouldUseCache(): bool
    {
        return true;
    }

    protected function controllersMtimeHash(): string
    {
        $finder = new Finder();
        $finder->files()->in($this->path)->name('*.php');

        $sum = '';

        foreach ($finder as $file) {
            $sum .= $file->getRealPath() . '|' . $file->getMTime();
        }

        return md5($sum);
    }
}
