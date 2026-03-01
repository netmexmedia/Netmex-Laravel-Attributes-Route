<?php

namespace Netmex\Attributes\Route\Tests\Unit;

use Netmex\Laravel\Parser\AttributeParser;
use Netmex\Attributes\Route\Tests\Fixtures\TestController;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class AttributeParserTest extends TestCase
{
    public function test_parse_class_returns_metadata_array(): void
    {
        $parser = new AttributeParser();
        $ref = new ReflectionClass(TestController::class);

        $metas = $parser->parseClass($ref);

        $this->assertIsArray($metas);
        $this->assertCount(2, $metas);

        $paths = array_map(fn($m) => $m->path, $metas);
        $this->assertContains('/test', $paths);
        $this->assertContains('/test/{id}', $paths);
    }
}
