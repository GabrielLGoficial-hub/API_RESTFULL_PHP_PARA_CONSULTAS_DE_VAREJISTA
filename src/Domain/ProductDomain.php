<?php
namespace App\Domain;

final class ProductDomain
{
    private function filterString(string $str): ?string
    {
        $filteredStr = filter_input(INPUT_GET, $str, FILTER_SANITIZE_SPECIAL_CHARS | FILTER_SANITIZE_ADD_SLASHES | FILTER_SANITIZE_ENCODED);

        return $filteredStr ? $filteredStr : null;
    }

    public function sanitizeName(string $name): ?string
    {
        return $this->filterString($name);
    }

    public function sanitizeSku(string $sku): ?string
    {
        return $this->filterString($sku);
    }

    public function sanitezeCategory(string $category): ?string
    {
        return $this->filterString($category);
    }

    public function sanitizeBrand(string $brand): ?string
    {
        return $this->filterString($brand);
    }

    public function sanitizePrice(float $price): ?float
    {
        $filterPrice = filter_input(INPUT_GET, $price, FILTER_VALIDATE_FLOAT);

        if ($filterPrice && $filterPrice !== null) {
            return number_format($filterPrice, 2, ".", "");
        }
        return null;
    }

    public function sanitizePage(mixed $page): ?int
    {
        $filteredPage = filter_input(INPUT_GET, $page, FILTER_VALIDATE_INT);

        if ($filteredPage && $filteredPage !== null) {
            return (int) $filteredPage;
        }
        return null;
    }
}
