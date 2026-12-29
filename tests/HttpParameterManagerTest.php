<?php
declare(strict_types=1);

namespace Tests;

use App\Http\HttpException;
use PHPUnit\Framework\TestCase;
use App\Http\HttpParameterManager;

final class HttpParameterManagerTest extends TestCase
{
    private HttpParameterManager $httpManage;

    protected function setUp(): void
    {
        $this->httpManage = new HttpParameterManager();
    }

    public function testJsonParameterDecodification(): void
    {
        $isArray = is_array($this->httpManage->decodeJsonParameter());
        self::assertSame(false, $isArray);
    }

    public function testAllParameters(): void
    {
        $_GET = ['nome' => 0];
        self::assertSame(['nome' => 0], $this->httpManage->getHttpParameters());
    }


    public function testGETparameterDecode(): void
    {
        $_GET = ['nome' => 0];
        self::assertSame(['nome' => 0], $this->httpManage->getNomalizedParameter());
    }

    public function testGETparameterDecodeError(): void
    {
        $_GET = ['teste' => 0];
        $this->expectException(HttpException::class);
        $this->expectExceptionCode(415);
        $this->httpManage->getHttpParameters();
    }
}
