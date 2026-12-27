<?php

use Grimzy\LaravelMysqlSpatial\Connectors\ConnectionFactory;
use Grimzy\LaravelMysqlSpatial\MysqlConnection;
use Illuminate\Container\Container;
use Stubs\PDOStub;

class ConnectionFactoryTest extends BaseTestCase
{
    public function testMakeCallsCreateConnection()
    {
        $pdo = new PDOStub();

        $factory = Mockery::mock(ConnectionFactory::class, [new Container()])->makePartial();
        $factory->shouldAllowMockingProtectedMethods();
        $conn = $factory->createConnection('mysql', $pdo, 'database');

        $this->assertInstanceOf(MysqlConnection::class, $conn);
    }

    public function testCreateConnectionDoesNotRequireMysqlConfig()
    {
        $pdo = new PDOStub();

        $factory = Mockery::mock(ConnectionFactory::class, [new Container()])->makePartial();
        $factory->shouldAllowMockingProtectedMethods();
        $conn = $factory->createConnection('mysql', $pdo, 'legacy', 'prefix', [
            'driver' => 'mysql',
            'name' => 'legacy',
        ]);

        $this->assertInstanceOf(MysqlConnection::class, $conn);
        $this->assertSame('legacy', $conn->getDatabaseName());
        $this->assertSame('prefix', $conn->getTablePrefix());
    }

    public function testCreateConnectionUsesMariaDbDriver()
    {
        $pdo = new PDOStub();

        $factory = Mockery::mock(ConnectionFactory::class, [new Container()])->makePartial();
        $factory->shouldAllowMockingProtectedMethods();
        $conn = $factory->createConnection('mariadb', $pdo, 'database', '', [
            'driver' => 'mariadb',
            'name' => 'mariadb',
        ]);

        $this->assertInstanceOf(MysqlConnection::class, $conn);
    }

    public function testCreateConnectionHonorsContainerBinding()
    {
        $pdo = new PDOStub();
        $container = new Container();
        $container->bind('db.connection.mysql', function ($app, array $parameters = []) {
            return new MysqlConnection(
                $parameters['connection'] ?? $parameters[0] ?? null,
                $parameters['database'] ?? $parameters[1] ?? '',
                $parameters['prefix'] ?? $parameters[2] ?? '',
                $parameters['config'] ?? $parameters[3] ?? []
            );
        });

        $factory = Mockery::mock(ConnectionFactory::class, [$container])->makePartial();
        $factory->shouldAllowMockingProtectedMethods();
        $conn = $factory->createConnection('mysql', $pdo, 'from-container', 'prefix', ['driver' => 'mysql']);

        $this->assertInstanceOf(MysqlConnection::class, $conn);
        $this->assertSame('from-container', $conn->getDatabaseName());
        $this->assertSame('prefix', $conn->getTablePrefix());
    }

    public function testCreateConnectionDifferentDriver()
    {
        $pdo = new PDOStub();

        $factory = Mockery::mock(ConnectionFactory::class, [new Container()])->makePartial();
        $factory->shouldAllowMockingProtectedMethods();
        $conn = $factory->createConnection('pgsql', $pdo, 'database');

        $this->assertInstanceOf(\Illuminate\Database\PostgresConnection::class, $conn);
    }
}
