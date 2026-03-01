<?php

namespace Netmex\Laravel\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Route
{
    public function __construct(
        public string $path,
        public ?string $name = null,
        public array $methods = ['GET'],
        public array $middleware = [],
        public ?string $prefix = null,
        public array $requirements = [],
    ) {}
}