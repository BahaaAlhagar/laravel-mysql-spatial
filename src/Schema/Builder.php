<?php

namespace Grimzy\LaravelMysqlSpatial\Schema;

use Closure;
use Illuminate\Database\Schema\MySqlBuilder;

class Builder extends MySqlBuilder
{
    /**
     * Create a new command set with a Closure.
     *
     * Supports both Laravel <= 11 (table, callback) and Laravel 12
     * (connection, table, callback) Blueprint constructor signatures.
     *
     * @param string       $table
     * @param Closure|null $callback
     *
     * @return Blueprint
     */
    protected function createBlueprint($table, Closure $callback = null)
    {
        if (isset($this->resolver)) {
            return call_user_func($this->resolver, $this->connection, $table, $callback);
        }

        $reflector = new \ReflectionClass(Blueprint::class);
        $firstParam = $reflector->getConstructor()?->getParameters()[0] ?? null;

        if ($firstParam && $firstParam->getName() === 'connection') {
            return new Blueprint($this->connection, $table, $callback);
        }

        return new Blueprint($table, $callback);
    }
}
