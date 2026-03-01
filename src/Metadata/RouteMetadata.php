<?php

namespace Netmex\Laravel\Metadata;

final readonly class RouteMetadata
{
    public function __construct(
        public string  $controller,
        public string  $action,
        public array   $methods,
        public string  $path,
        public ?string $name,
        public array   $middleware,
        public array   $requirements,
        public array   $parameters,
    ) {
    }

    public function toArray(): array
    {
        return [
            'controller' => $this->controller,
            'action' => $this->action,
            'methods' => $this->methods,
            'path' => $this->path,
            'name' => $this->name,
            'middleware' => $this->middleware,
            'requirements' => $this->requirements,
            'parameters' => $this->parameters,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['controller'] ?? '',
            $data['action'] ?? '',
            $data['methods'] ?? [],
            $data['path'] ?? '',
            $data['name'] ?? null,
            $data['middleware'] ?? [],
            $data['requirements'] ?? [],
            $data['parameters'] ?? [],
        );
    }
}
