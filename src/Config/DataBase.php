<?php

namespace App\Config;

use PDO;
use PDOException;

final class DataBase
{
    private readonly string $database;
    private readonly string $host;
    private readonly string $user;
    private readonly string $pass;
    private ?PDO $instace = null;
    private const OPTIONS = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];

    public function __construct()
    {
        $this->host = "db";
        $this->database = getenv("MYSQL_DATABASE") ?? "";
        $this->user = getenv("MYSQL_USER") ?? "";
        $this->pass = getenv("MYSQL_PASSWORD") ?? "";
    }

    public function getDatabase(): string
    {
        return $this->database;
    }

    public function setDatabase(string $database): void
    {
        $this->database = $database;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function setHost(string $host): void
    {
        $this->host = $host;
    }

    public function getUser(): string
    {
        return $this->user;
    }

    public function setUser(string $user): void
    {
        $this->user = $user;
    }

    public function getPass(): string
    {
        return $this->pass;
    }

    public function setPass(string $pass): void
    {
        $this->pass = $pass;
    }

    public function connect(): PDO
    {
        $dns = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";
        $this->instace = new PDO($dns, $this->user, $this->pass, self::OPTIONS);
        return $this->instace;
    }

    public function getInstace(): ?PDO
    {
        return $this->instace;
    }

    public function selectData(string $sql, array $params = []): array | PDOException
    {
        try {
            $instace = $this->getInstace();

            if (!($instace instanceof PDO)) {
                throw new PDOException("Não existe uma conexão ativo no banco...", 500);
            }

            $stmt = $instace->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return $e;
        }
    }

    public function query(string $sql, array $params = []): int | PDOException
    {
        try {
            $instance = $this->getInstace();

            if (!($instance instanceof PDO)) {
                throw new PDOException("Não existe uma conexão ativa no banco...", 500);
            }

            $stmt = $instance->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            return $e;
        }
    }
}
