<?php

namespace App\Domain;

final class ProductDomain
{

    private const STRING_ALOWED_SIZES = [
        64,
        150,
        100
    ];
    private const FLOAT_ALOWED_SIZE = 10;

    public function validateString(mixed $str): string|ServiceException
    {
        if (!is_string($str)) {
            throw new ServiceException("O valor $str deve ser um texto", 400);
        }

        $strSize = strlen($str);
        $trustedSizeFlag = false;
        foreach (self::STRING_ALOWED_SIZES as $alowedSizes) {
            if ($strSize > $alowedSizes) {
                continue;
            }
            $trustedSizeFlag = true;
        }

        if (!$trustedSizeFlag) {
            throw new ServiceException("O tamanho do texto deve estar entre " . implode(" ou ", self::STRING_ALOWED_SIZES) . " caracteres...", 400);
        }

        return $str;
    }

    public function validatePrice(mixed $price): float|ServiceException
    {
        if (!filter_var($price, FILTER_VALIDATE_FLOAT)) {
            throw new ServiceException("O valor informado $price precisa ser um decimal", 400);
        }

        $expl = explode(".", $price);
        $decimalsAfter = $expl[0] ?? 0;
        $decimalsBefore = $expl[1] ?? 0;

        if (strlen($decimalsBefore) !== 2 && strlen($decimalsBefore) !== 1 || (strlen($decimalsAfter) + strlen($decimalsBefore)) > self::FLOAT_ALOWED_SIZE) {
            throw new ServiceException("O preço $price precisa estar formatado corretamente com o padrão 0.00", 400);
        }

        return (float)$price;
    }

    public function validatePage(mixed $page): int|ServiceException
    {
        if (!filter_var($page, FILTER_VALIDATE_INT)) {
            throw new ServiceException("O numero informado $page precisa ser inteiro...", 400);
        }

        return (int)$page;
    }
}
