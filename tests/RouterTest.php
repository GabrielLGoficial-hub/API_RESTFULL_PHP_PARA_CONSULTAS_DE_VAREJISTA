<?php

declare(strict_types=1);

namespace Tests;

use App\Http\Router;
use App\Http\HttpException;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        $this->router = new Router();
        $this->router->get(fn(): string => 'lista', '/produtos');
        $this->router->get(fn(string $id): string => "produto {$id}", '/produtos/{id}');
    }

    public function testHandleExecution(): void
    {
        self::assertSame('lista', $this->router->dispatch('GET', '/produtos'));
    }

    public function testeHandleExecutionWithParamns(): void
    {
        self::assertSame("produto 15", $this->router->dispatch("GET", "/produtos/15"));
    }

    public function testHandleExecutionWithUrlQueryString(): void
    {
        self::assertSame('lista', $this->router->dispatch('GET', '/produtos?categoria=teste'));
    }

    public function testThrown404CodeWithUnspectedRoute(): void
    {
        $this->expectException(HttpException::class);
        $this->expectExceptionCode(404);

        $this->router->dispatch('GET', '/test');
    }

    public function testThrown404WithWrongRoute(): void
    {
        $this->expectException(HttpException::class);
        $this->expectExceptionCode(404);

        $this->router->dispatch('GET', '/produtos/15/fotos');
    }

    public function testThrown405WithUnespectedMethod(): void
    {
        $this->expectException(HttpException::class);
        $this->expectExceptionCode(405);

        $this->router->dispatch("POST", '/produtos');
    }
}
