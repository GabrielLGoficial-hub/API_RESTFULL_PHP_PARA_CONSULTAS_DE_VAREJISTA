<?php

declare(strict_types=1);

namespace Tests;

use App\Config\DataBase;
use PHPUnit\Framework\TestCase;
use PDO;

final class DataBaseTest extends TestCase
{

    private function setDatabase(): DataBase
    {
        return new DataBase(
            getenv("MYSQL_HOST"),
            getenv('MYSQL_DATABASE'),
            getenv('MYSQL_USER'),
            getenv('MYSQL_PASSWORD'),
            getenv('MYSQL_PORT')
        );
    }

    
    public function testDataBaseConnection(): void
    {
        $instance = $this->setDatabase();
        $connection = $instance->connect();
        self::assertInstanceOf(PDO::class, $connection);
    }

    public function testFetchStatmentResult(): void
    {
        $instance = $this->setDatabase();
        $connection = $instance->connect();
        $result = $connection->query("SELECT 1 as teste");
        self::assertSame(['teste' => 1], $result->fetch());
    }
}
