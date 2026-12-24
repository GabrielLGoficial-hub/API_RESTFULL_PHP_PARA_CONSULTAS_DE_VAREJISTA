<?php

namespace App\Config;

use PDO;
use PDOException;
use PDOStatement;

final class DataBase
{
    private readonly string $database;
    private readonly string $host;
    private readonly string $user;
    private readonly string $pass;
    private readonly string $port;
    private ?PDO $instace = null;
    private const OPTIONS = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];

    public function __construct(string $host, string $database, string $user, string $pass, string $port)
    {
        $this->host = $host;
        $this->database = $database;
        $this->user = $user;
        $this->pass = $pass;
        $this->port = $port;
    }

    public function connect(): PDO
    {
        $dns = "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4";
        $this->instace = new PDO($dns, $this->user, $this->pass, self::OPTIONS);
        return $this->instace;
    }
}
