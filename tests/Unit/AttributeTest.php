<?php

namespace Netmex\Attributes\Route\Tests\Unit;

use Netmex\Laravel\Attributes\Route as RouteAttribute;
use PHPUnit\Framework\TestCase;

class AttributeTest extends TestCase
{
    public function test_construct_and_properties(): void
    {
        $attr = new RouteAttribute(path: '/foo', name: 'foo', methods: ['POST'], middleware: ['m1'], requirements: ['id' => '\\d+']);

        $this->assertSame('/foo', $attr->path);
        $this->assertSame('foo', $attr->name);
        $this->assertSame(['m1'], $attr->middleware);
        $this->assertSame(['POST'], $attr->methods);
        $this->assertSame(['id' => '\\d+'], $attr->requirements);
    }

    public function test_defaults(): void
    {
        $attr = new RouteAttribute(path: '/bar');

        $this->assertSame('/bar', $attr->path);
        $this->assertNull($attr->name);
        $this->assertSame([], $attr->middleware);
        $this->assertSame(['GET'], $attr->methods);
        $this->assertSame([], $attr->requirements);
    }
}
