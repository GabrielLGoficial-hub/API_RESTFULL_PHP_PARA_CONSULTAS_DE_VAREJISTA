<?php

namespace Tests;

use App\Service\ProductService;
use PHPUnit\Framework\TestCase;

final class ProductServiceTest extends TestCase
{
    private ProductService $service;


    protected function setUp(): void
    {
        $this->service = new ProductService();
    }

    public function testListaByName(): void 
    {
        
    }
}
