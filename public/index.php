<?php
declare(strict_types=1);
require_once __DIR__."/../vendor/autoload.php";

use App\Domain\ProductDomain;

$domain = new ProductDomain();

$domain->validatePrice(10.01);