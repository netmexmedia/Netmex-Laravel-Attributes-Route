<?php

namespace Netmex\Attributes\Route\Tests\Fixtures;

use Netmex\Laravel\Attributes\Route;

class TestController
{
    #[Route(path: '/test', name: 'test.index', methods: ['GET'], middleware: ['auth'])]
    public function index(): string
    {
        return 'index';
    }

    #[Route(path: '/test/{id}', name: 'test.show', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function show($id): string
    {
        return 'show:' . $id;
    }

    protected function helper(): void
    {
        // not a route
    }
}
