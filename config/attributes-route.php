<?php

return [
    // Whether the package should cache discovered metadata (RouteMetadata objects).
    'cache_metadata' => true,

    // TTL for metadata cache in seconds. If set to null, metadata will be cached indefinitely until cleared.
    'cache_ttl' => 3600,

    // Whether to enable automatic invalidation based on controller file modification times.
    // When true, the cache will be regenerated when any controller file changes.
    'auto_invalidate' => true,

    // Base cache key prefix.
    'cache_key' => 'attributes_route_metadata',
];


