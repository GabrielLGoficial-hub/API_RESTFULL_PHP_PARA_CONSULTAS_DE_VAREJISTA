<?php

namespace App\Repository;

use App\Config\DataBase;
use PDO;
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
        try {
            $conection = $this->instace->connect();
            $stmt = $conection->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [
                'error' => "Ocorreu um erro ao realizar uma operação no banco de dados. A exceção lançada é: " . $e->getMessage(),
                'code' => 500
            ];
        }
    }
}
