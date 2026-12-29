<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\ProductDomain;
use PHPUnit\Framework\TestCase;

final class ProductDomainTest extends TestCase
{
    private ProductDomain $domain;


    protected function setUp(): void
    {
        $this->domain = new ProductDomain();
    }

    public function testSanitizeName(): void
    {
        self::assertSame('teste', $this->domain->sanitizeName("teste"));
    }
}
