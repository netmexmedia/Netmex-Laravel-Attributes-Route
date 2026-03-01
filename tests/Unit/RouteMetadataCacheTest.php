<?php

namespace Netmex\Attributes\Route\Tests\Unit;

use Netmex\Laravel\Cache\RouteMetadataCache;
use Netmex\Laravel\Metadata\RouteMetadata;
use PHPUnit\Framework\TestCase;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

class RouteMetadataCacheTest extends TestCase
{
    public function test_remember_stores_and_returns(): void
    {
        $cacheMock = $this->createMock(CacheRepository::class);

        $cacheMock->expects($this->once())
            ->method('remember')
            ->with($this->callback(fn($k) => is_string($k) && str_starts_with($k, 'attributes_route_metadata')), 3600, $this->isType('callable'))
            ->willReturnCallback(function ($key, $ttl, $callback) {
                return $callback();
            });

        $cache = new RouteMetadataCache($cacheMock, __DIR__ . '/../Fixtures', 'attributes_route_metadata', 3600, true);

        $result = $cache->remember(function () {
            return [new RouteMetadata('C', 'a', ['GET'], '/a', 'a', [], [], [])];
        });

        $this->assertIsArray($result);
        $this->assertSame('/a', $result[0]->path);
    }
}
