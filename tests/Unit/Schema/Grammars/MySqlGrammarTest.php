<?php

use Grimzy\LaravelMysqlSpatial\MysqlConnection;
use Grimzy\LaravelMysqlSpatial\Schema\Blueprint;
use Grimzy\LaravelMysqlSpatial\Schema\Grammars\MySqlGrammar;
use Illuminate\Database\Connection;
use Stubs\PDOStub;

class MySqlGrammarTest extends BaseTestCase
{
    /** @var MysqlConnection */
    private $connection;

    /** @var MySqlGrammar */
    private $grammar;

    public function setUp(): void
    {
        parent::setUp();

        $mysqlConfig = ['driver' => 'mysql', 'prefix' => '', 'database' => 'test', 'name' => 'test'];
        $this->connection = new MysqlConnection(new PDOStub(), 'test', '', $mysqlConfig);
        // Initializes the schema grammar via getDefaultSchemaGrammar()
        $this->connection->getSchemaBuilder();
        $this->grammar = $this->connection->getSchemaGrammar();
    }

    public function testAddingGeometry()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->geometry('foo');
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` GEOMETRY not null', $statements[0]);
    }

    public function testAddingPoint()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->point('foo');
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` POINT not null', $statements[0]);
    }

    public function testAddingLinestring()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->linestring('foo');
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` LINESTRING not null', $statements[0]);
    }

    public function testAddingPolygon()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->polygon('foo');
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` POLYGON not null', $statements[0]);
    }

    public function testAddingMultipoint()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->multipoint('foo');
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTIPOINT not null', $statements[0]);
    }

    public function testAddingMultiLinestring()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->multilinestring('foo');
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTILINESTRING not null', $statements[0]);
    }

    public function testAddingMultiPolygon()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->multipolygon('foo');
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTIPOLYGON not null', $statements[0]);
    }

    public function testAddingGeometryCollection()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->geometrycollection('foo');
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` GEOMETRYCOLLECTION not null', $statements[0]);
    }

    public function testAddingGeometryWithSrid()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->geometry('foo', 4326);
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` GEOMETRY not null srid 4326', $statements[0]);
    }

    public function testAddingPointWithSrid()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->point('foo', 4326);
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` POINT not null srid 4326', $statements[0]);
    }

    public function testAddingLinestringWithSrid()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->linestring('foo', 4326);
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` LINESTRING not null srid 4326', $statements[0]);
    }

    public function testAddingPolygonWithSrid()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->polygon('foo', 4326);
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` POLYGON not null srid 4326', $statements[0]);
    }

    public function testAddingMultipointWithSrid()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->multipoint('foo', 4326);
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTIPOINT not null srid 4326', $statements[0]);
    }

    public function testAddingMultiLinestringWithSrid()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->multilinestring('foo', 4326);
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTILINESTRING not null srid 4326', $statements[0]);
    }

    public function testAddingMultiPolygonWithSrid()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->multipolygon('foo', 4326);
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` MULTIPOLYGON not null srid 4326', $statements[0]);
    }

    public function testAddingGeometryCollectionWithSrid()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->geometrycollection('foo', 4326);
        $statements = $this->compileSql($blueprint);

        $this->assertEquals(1, count($statements));
        $this->assertEquals('alter table `test` add `foo` GEOMETRYCOLLECTION not null srid 4326', $statements[0]);
    }

    public function testAddRemoveSpatialIndex()
    {
        $blueprint = $this->createBlueprint('test');
        $blueprint->point('foo');
        $blueprint->spatialIndex('foo');
        $addStatements = $this->compileSql($blueprint);

        $this->assertContains(
            'alter table `test` add spatial `test_foo_spatial`(`foo`)',
            $addStatements
        );

        // Use a fresh blueprint: Laravel 9–10 mutate implied commands on compile,
        // so re-compiling the same instance is not stable across versions.
        $dropBlueprint = $this->createBlueprint('test');
        $dropBlueprint->dropSpatialIndex(['foo']);
        $dropBlueprint->dropSpatialIndex('test_foo_spatial');
        $dropStatements = $this->compileSql($dropBlueprint);

        $expectedSql = 'alter table `test` drop index `test_foo_spatial`';
        $this->assertContains($expectedSql, $dropStatements);
        $this->assertEquals(
            2,
            count(array_filter($dropStatements, function ($sql) use ($expectedSql) {
                return $sql === $expectedSql;
            }))
        );
    }

    /**
     * Create a Blueprint instance compatible with Laravel 9 through 13.
     */
    protected function createBlueprint(string $table): Blueprint
    {
        $reflector = new ReflectionClass(\Illuminate\Database\Schema\Blueprint::class);
        $firstParam = $reflector->getConstructor()?->getParameters()[0] ?? null;

        if ($firstParam && $firstParam->getType() && str_contains((string) $firstParam->getType(), 'Connection')) {
            return new Blueprint($this->connection, $table);
        }

        return new Blueprint($table);
    }

    /**
     * Compile blueprint SQL for Laravel 9-12 (toSql($connection, $grammar))
     * and Laravel 13+ (toSql() uses the connection injected in the constructor).
     */
    protected function compileSql(Blueprint $blueprint): array
    {
        $method = new ReflectionMethod($blueprint, 'toSql');

        if ($method->getNumberOfParameters() === 0) {
            return $blueprint->toSql();
        }

        return $blueprint->toSql($this->connection, $this->grammar);
    }
}
