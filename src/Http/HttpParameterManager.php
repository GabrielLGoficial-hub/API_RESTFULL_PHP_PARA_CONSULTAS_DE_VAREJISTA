<?php

namespace App\Http;

final class HttpParameterManager
{
    public const PARAMS_WHITELIST = [
        'nome',
        'sku',
        'categoria',
        'marca',
        'preco_min',
        'preco_max',
        'pagina',
        'por_pagina'
    ];

    public function decodeJsonParameter(): ?array
    {
        return json_decode(file_get_contents('php://input'), true) ?? null;
    }

    public function getNomalizedParameter(): array
    {
        $validParameters = [];
        foreach ($_GET as $key => $values) {
            if (!in_array($key, self::PARAMS_WHITELIST, true))
                continue;
            $validParameters[$key] = $values;
        }
        return $validParameters;
    }

    public function getHttpParameters(): array|HttpException
    {
        $httpParameters = empty($this->getNomalizedParameter()) ? $this->decodeJsonParameter() : $this->getNomalizedParameter();

        if (empty($httpParameters)) {
            throw new HttpException("O parametro é invalido ou não há valores utilize os seguintes parametros [nome, sku, categoria, marca, preco_min, preco_max, pagina, por_pagina]", 415);
        }

        return $httpParameters;
    }
}
