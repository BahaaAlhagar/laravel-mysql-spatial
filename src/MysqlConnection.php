<?php

namespace Grimzy\LaravelMysqlSpatial;

use Doctrine\DBAL\Types\Type as DoctrineType;
use Grimzy\LaravelMysqlSpatial\Schema\Builder;
use Grimzy\LaravelMysqlSpatial\Schema\Grammars\MySqlGrammar;
use Illuminate\Database\MySqlConnection as IlluminateMySqlConnection;

class MysqlConnection extends IlluminateMySqlConnection
{
    public function __construct($pdo, $database = '', $tablePrefix = '', array $config = [])
    {
        parent::__construct($pdo, $database, $tablePrefix, $config);

        // Doctrine DBAL was removed from Laravel 11+; only register type mappings when a
        // live schema manager is available (unit tests use a PDO stub with no connection).
        if (class_exists(DoctrineType::class) && method_exists($this, 'getDoctrineSchemaManager')) {
            try {
                $geometries = [
                    'geometry',
                    'point',
                    'linestring',
                    'polygon',
                    'multipoint',
                    'multilinestring',
                    'multipolygon',
                    'geometrycollection',
                    'geomcollection',
                ];
                $dbPlatform = $this->getDoctrineSchemaManager()->getDatabasePlatform();
                foreach ($geometries as $type) {
                    $dbPlatform->registerDoctrineTypeMapping($type, 'string');
                }
            } catch (\Throwable $e) {
                // Optional mapping for doctrine/dbal column changes only.
            }
        }
    }

    /**
     * Get the default schema grammar instance.
     *
     * @return \Illuminate\Database\Grammar
     */
    protected function getDefaultSchemaGrammar()
    {
        // Laravel 12 removed withTablePrefix(); Grammar now receives the Connection in its constructor
        if (method_exists($this, 'withTablePrefix')) {
            return $this->withTablePrefix(new MySqlGrammar());
        }

        return new MySqlGrammar($this);
    }

    /**
     * Get a schema builder instance for the connection.
     *
     * @return \Illuminate\Database\Schema\MySqlBuilder
     */
    public function getSchemaBuilder()
    {
        if (is_null($this->schemaGrammar)) {
            $this->useDefaultSchemaGrammar();
        }

        return new Builder($this);
    }
}
