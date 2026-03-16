<?php

namespace Schema;

use BaseTestCase;
use Grimzy\LaravelMysqlSpatial\MysqlConnection;
use Grimzy\LaravelMysqlSpatial\Schema\Blueprint;
use Grimzy\LaravelMysqlSpatial\Schema\Builder;
use Mockery;
use ReflectionClass;
use Stubs\PDOStub;

class BuilderTest extends BaseTestCase
{
    public function testReturnsCorrectBlueprint()
    {
        $mysqlConfig = ['driver' => 'mysql', 'prefix' => '', 'database' => 'test', 'name' => 'test'];
        $connection = new MysqlConnection(new PDOStub(), 'test', '', $mysqlConfig);
        $connection->getSchemaBuilder(); // initializes the schema grammar

        $mock = Mockery::mock(Builder::class, [$connection]);
        $mock->makePartial()->shouldAllowMockingProtectedMethods();
        $blueprint = $mock->createBlueprint('test', function () {
        });

        $this->assertInstanceOf(Blueprint::class, $blueprint);
    }
}
