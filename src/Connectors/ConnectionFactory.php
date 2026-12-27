<?php

namespace Grimzy\LaravelMysqlSpatial\Connectors;

use Grimzy\LaravelMysqlSpatial\MysqlConnection;
use Illuminate\Database\Connectors\ConnectionFactory as IlluminateConnectionFactory;
use PDO;

class ConnectionFactory extends IlluminateConnectionFactory
{
    /**
     * @param string       $driver
     * @param \Closure|PDO $connection
     * @param string       $database
     * @param string       $prefix
     * @param array        $config
     *
     * @return \Illuminate\Database\ConnectionInterface
     */
    protected function createConnection($driver, $connection, $database, $prefix = '', array $config = [])
    {
        if ($this->container->bound($key = "db.connection.{$driver}")) {
            return $this->container->make($key, [
                $connection,
                $database,
                $prefix,
                $config,
                'connection' => $connection,
                'database' => $database,
                'prefix' => $prefix,
                'config' => $config,
            ]);
        }

        if ($this->isSpatialDriver($driver, $config)) {
            return new MysqlConnection($connection, $database, $prefix, $config);
        }

        return parent::createConnection($driver, $connection, $database, $prefix, $config);
    }

    /**
     * Whether this driver should use the spatial MySQL connection.
     *
     * Uses the driver of the connection being opened, not the presence of a
     * `mysql` entry in `config/database.php`.
     *
     * @param  string  $driver
     * @param  array  $config
     * @return bool
     */
    protected function isSpatialDriver($driver, array $config = [])
    {
        $driver = $config['driver'] ?? $driver;

        return in_array($driver, ['mysql', 'mariadb'], true);
    }
}
