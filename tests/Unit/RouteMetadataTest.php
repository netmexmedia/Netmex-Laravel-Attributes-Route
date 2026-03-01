<?php

namespace Netmex\Attributes\Route\Tests\Unit;

use Netmex\Laravel\Metadata\RouteMetadata;
use PHPUnit\Framework\TestCase;

class RouteMetadataTest extends TestCase
{
    public function test_can_construct_and_serialize(): void
    {
        $meta = new RouteMetadata(
            'App\\Http\\Controllers\\XController',
            'index',
            ['GET'],
            '/x',
            'x.name',
            ['web'],
            ['id' => '\\d+'],
            []
        );

        $this->assertSame('/x', $meta->path);
        $this->assertSame('x.name', $meta->name);
        $this->assertSame(['GET'], $meta->methods);
        $this->assertSame('App\\Http\\Controllers\\XController', $meta->controller);
        $this->assertSame('index', $meta->action);
        $this->assertSame(['web'], $meta->middleware);
        $this->assertSame(['id' => '\\d+'], $meta->requirements);

        $arr = $meta->toArray();
        $this->assertIsArray($arr);
        $this->assertArrayHasKey('path', $arr);
    }
}
