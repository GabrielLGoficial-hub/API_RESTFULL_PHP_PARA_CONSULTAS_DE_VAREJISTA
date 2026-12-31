<?php

namespace Tests;

use App\Repository\ProductRepository;
use PDOException;
use PHPUnit\Framework\TestCase;

final class ProductRepositoryTest extends TestCase
{
    private ProductRepository $repository;

    protected function setUp(): void
    {
        $this->repository = new ProductRepository;
    }

    public function testFindProductData(): void
    {
        self::assertSame([0 => ['nome' => 'Arroz branco tipo 1 5 kg']], $this->repository->findProductData("SELECT nome FROM produtos WHERE nome = ?", ['Arroz branco tipo 1 5 kg']));
    }

    public function testExceptionFindProductData(): void
    {

        self::assertSame(
            [
                'error' => "Ocorreu um erro ao realizar uma operação no banco de dados. A exceção lançada é: SQLSTATE[42S22]: Column not found: 1054 Unknown column 'teste' in 'field list'",
                'code' => 500
            ],
            $this->repository->findProductData("SELECT teste FROM produtos WHERE teste = ?", ['Arroz branco tipo 1 5 kg'])

        );
    }
}
