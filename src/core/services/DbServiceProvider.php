<?php

declare(strict_types=1);

namespace MyApp\Core\services;

use MyApp\Core\services\interfaces\ServiceProviderInterface;
use MyApp\Db\DbConnector;
use MyApp\Db\PdoDsnBuilder;

use function MyApp\Config\getDbConfig;

class DbServiceProvider implements ServiceProviderInterface
{
    public static function register()
    {
        $dsnBuilder = new PdoDsnBuilder();
        $dsn = $dsnBuilder
        ->setDriver(getDbConfig()['driver'])
        ->setHost(getDbConfig()['host'])
        ->setPort(getDbConfig()['port'])
        ->setDbName(getDbConfig()['dbname'])
        ->setSslMode(getDbConfig()['sslmode'])
        ->buildDsn();
        return DbConnector::init($dsn, getDbConfig()['username'], getDbConfig()['password'], getDbConfig()['options'])::getConnection();
    }
}