<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\ProductDomain;
use App\Domain\ServiceException;
use PHPUnit\Framework\TestCase;

final class ProductDomainTest extends TestCase
{
    private ProductDomain $domain;


    protected function setUp(): void
    {
        $this->domain = new ProductDomain();
    }

    public function testValidateName(): void
    {
        self::assertSame('Arroz branco tipo 1 5 kg', $this->domain->validateString("Arroz branco tipo 1 5 kg"));
    }

    public function testValidatePrice(): void
    {
        fwrite(STDERR, (string)$this->domain->validatePrice(10.01));
        self::assertSame(10.01, $this->domain->validatePrice(10.01));
    }

    public function testValidateInt(): void
    {
        self::assertSame(1, $this->domain->validatePage(1));
    }

    public function testStringTypeError(): void
    {
        $this->expectException(ServiceException::class);
        $this->expectExceptionCode(400);

        $this->domain->validateString(0.00);
    }

    public function testStringFormatError(): void
    {
        $this->expectException(ServiceException::class);
        $this->expectExceptionCode(400);

        $stringWithBigSize = str_repeat("a", 1000);
        $this->domain->validateString($stringWithBigSize);
    }

    public function testPriceTypeError(): void
    {
        $this->expectException(ServiceException::class);
        $this->expectExceptionCode(400);

        $this->domain->validatePrice("a");
    }

    public function testPriceFormatError(): void
    {
        $this->expectException(ServiceException::class);
        $this->expectExceptionCode(400);


        $this->domain->validatePrice(0000000000.00);
    }

    public function testPageTypeError(): void
    {
        $this->expectException(ServiceException::class);
        $this->expectExceptionCode(400);

        $this->domain->validatePage('a');
    }
}
