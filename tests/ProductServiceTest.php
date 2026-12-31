<?php

namespace Tests;

use App\Service\ProductService;
use PHPUnit\Framework\TestCase;

final class ProductServiceTest extends TestCase
{
    private ProductService $service;
    private const PARAMS = [
        'nome' => 'Arroz branco tipo 1 5 kg',
        'sku' => 'ALI-001',
        'categoria' => 'Alimentos',
        'marca' => 'Campo Bom',
        'preco_min' => 28.90,
        'preco_max' => 749.90,
        'por_pagina' => 2,
        'pagina' => 1,
    ];
    private const DUMMY_ARRAY = [
        0 => [
            "id" => 1,
            "sku" => 'ALI-001',
            "nome" => 'Arroz branco tipo 1 5 kg',
            "descricao" => 'Arroz branco tipo 1 5 kg, item fictício para testes.',
            "marca" => 'Campo Bom',
            "categoria" => 'Alimentos',
            "preco" => 28.90,
            "quantidade_estoque" => 42
        ]
    ];
    private const DUMMY_ARRAY_2 = [
        0 => [
            "id" => 1,
            "sku" => 'ALI-001',
            "nome" => 'Arroz branco tipo 1 5 kg',
            "descricao" => 'Arroz branco tipo 1 5 kg, item fictício para testes.',
            "marca" => 'Campo Bom',
            "categoria" => 'Alimentos',
            "preco" => 28.90,
            "quantidade_estoque" => 42
        ],
        1 => [
            "id" => 2,
            "sku" => 'ALI-002',
            "nome" => 'Feijão carioca 1 kg',
            "descricao" => 'Feijão carioca 1 kg, item fictício para testes.',
            "marca" => 'Campo Bom',
            "categoria" => 'Alimentos',
            "preco" => 8.49,
            "quantidade_estoque" => 79
        ]
    ];

    protected function setUp(): void
    {
        $this->service = new ProductService();
    }

    public function testListByName(): void
    {
        self::assertEquals(
            self::DUMMY_ARRAY,
            $this->service->listProductDataByName(self::PARAMS)
        );
    }

    public function testListTotalOfRows(): void
    {
        self::assertSame(92, $this->service->listTotalOfRows());
    }

    public function testListBySku(): void
    {
        self::assertEquals(self::DUMMY_ARRAY, $this->service->listProductDataBySku(self::PARAMS));
    }

    public function testListByCategory(): void
    {
        self::assertEquals(self::DUMMY_ARRAY_2, $this->service->listProductByCategory(self::PARAMS));
    }

    public function testListByBrand(): void
    {
        self::assertEquals(self::DUMMY_ARRAY_2, $this->service->listProductByBrand(self::PARAMS));
    }

    public function testListByPriceRange(): void
    {

        self::assertEquals([
            0 => [
                "id" => 1,
                "sku" => 'ALI-001',
                "nome" => 'Arroz branco tipo 1 5 kg',
                "descricao" => 'Arroz branco tipo 1 5 kg, item fictício para testes.',
                "marca" => 'Campo Bom',
                "categoria" => 'Alimentos',
                "preco" => 28.90,
                "quantidade_estoque" => 42
            ],
            1 => [
                "id" => 49,
                "sku" => 'HIG-009',
                "nome" => 'Protetor solar FPS 50 200 ml',
                "descricao" => null,
                "marca" => 'Pele Suave',
                "categoria" => 'Higiene',
                "preco" => 49.90,
                "quantidade_estoque" => 138
            ]
        ], $this->service->listProductByPrice(self::PARAMS));
    }
}
