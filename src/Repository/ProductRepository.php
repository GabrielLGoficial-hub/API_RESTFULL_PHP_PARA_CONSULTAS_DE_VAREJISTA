<?php

namespace App\Repository;

use App\Config\DataBase;
use PDOException;

final class ProductRepository
{
    private DataBase $instace;

    public function __construct()
    {
        $this->instace = new DataBase(
            getenv("MYSQL_HOST"),
            getenv('MYSQL_DATABASE'),
            getenv('MYSQL_USER'),
            getenv('MYSQL_PASSWORD'),
            getenv('MYSQL_PORT')
        );
    }

    public function findProductData(string $sql, array $params = []): array
    {
        $conection = $this->instace->connect();
        $stmt = $conection->prepare($sql, $params);
        return $stmt->fetch();
    }
}
