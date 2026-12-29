<?php

namespace App\Service;

use App\Domain\ProductDomain;
use App\Repository\ProductRepository;

final class ProductService
{
    private ProductDomain $domain;
    private ProductRepository $repository;

    public function __construct()
    {
        $this->domain = new ProductDomain();
        $this->repository = new ProductRepository();
    }

    public function listProductDataByName(array $params): array
    {
        $name = $this->domain->validateString($params['name']) ?? "";
        $perPage = $this->domain->validatePage($params['por_pagina']) ?? 20;
        $initialPage = $this->domain->validatePage($params['pagina']) ?? 1;
        $deslocamento = ($initialPage - 1) * $perPage;
        return $this->repository->findProductData("SELECT id,sku,nome,descricao,marca,categoria,preco,quantidade_estoque FROM produtos WHERE nome = ? ORDER BY id ASC LIMIT ? OFFSET ?", [$name, $perPage, $deslocamento]);
    }

    public function listTotalOfRows(): int
    {
        return (int)$this->repository->findProductData("SELECT COUNT(*) AS total FROM produtos WHERE ativo = 1")['total'];
    }

    public function listProductDataBySku(array $params): array
    {
        $sku = $this->domain->validateString($params['sku']) ?? "";
        $perPage = $this->domain->validatePage($params['por_pagina']) ?? 20;
        $initialPage = $this->domain->validatePage($params['pagina']) ?? 1;
        $deslocamento = ($initialPage - 1) * $perPage;

        return $this->repository->findProductData("SELECT id,sku,nome,descricao,marca,categoria,preco,quantidade_estoque FROM produtos WHERE sku = ? ORDER BY id ASC LIMIT ? OFFSET ?", [$sku, $perPage, $deslocamento]);
    }

    public function listProductByCategory(array $params): array
    {
        $category = $this->domain->validateString($params['categoria']) ?? "";
        $perPage = $this->domain->validatePage($params['por_pagina']) ?? 20;
        $initialPage = $this->domain->validatePage($params['pagina']) ?? 1;
        $deslocamento = ($initialPage - 1) * $perPage;

        return $this->repository->findProductData("SELECT id,sku,nome,descricao,marca,categoria,preco,quantidade_estoque FROM produtos WHERE categoria = ? ORDER BY id ASC LIMIT ? OFFSET ?", [$category, $perPage, $deslocamento]);
    }

    public function listProductByBrand(array $params): array
    {
        $brand = $this->domain->validateString($params['marca']) ?? "";
        $perPage = $this->domain->validatePage($params['por_pagina']) ?? 20;
        $initialPage = $this->domain->validatePage($params['pagina']) ?? 1;
        $deslocamento = ($initialPage - 1) * $perPage;

        return $this->repository->findProductData("SELECT id,sku,nome,descricao,marca,categoria,preco,quantidade_estoque FROM produtos WHERE categoria = ? ORDER BY id ASC LIMIT ? OFFSET ?", [$brand, $perPage, $deslocamento]);
    }

    public function listProductByPrice(array $params): array
    {
        $minPrice = $this->domain->validatePrice($params['preco_min']) ?? 0.00;
        $maxPrice = $this->domain->validatePrice($params['preco_max']) ?? 0.00;
        $perPage = $this->domain->validatePage($params['por_pagina']) ?? 20;
        $initialPage = $this->domain->validatePage($params['pagina']) ?? 1;
        $deslocamento = ($initialPage - 1) * $perPage;

        return $this->repository->findProductData("SELECT id,sku,nome,descricao,marca,categoria,preco,quantidade_estoque FROM produtos WHERE preco >= ? and preco <= ? ORDER BY id ASC LIMIT ? OFFSET ?", [$minPrice, $maxPrice, $perPage, $deslocamento]);
    }

    
}
