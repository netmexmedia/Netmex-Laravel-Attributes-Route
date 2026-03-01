<?php

namespace Netmex\Laravel\Console;

use Illuminate\Console\Command;
use Netmex\Laravel\Cache\RouteMetadataCache;

final class AttributesRouteClearCommand extends Command
{
    protected $signature = 'attributes-route:clear';

    protected $description = 'Clear the attributes-route metadata cache';

    public function handle(RouteMetadataCache $cache): int
    {
        $cache->clear();

        $this->info('attributes-route metadata cache cleared.');

        return self::SUCCESS;
    }
}

