<?php

require __DIR__ . '/../vendor/autoload.php';

putenv('APP_ENV=testing');

foreach (glob(__DIR__ . '/Fixtures/*.php') as $fixture) {
    require_once $fixture;
}
