<?php

namespace App\Services\ExportDataService\Contracts;

interface DataProviderInterface
{
    public function getData(): array;
}
