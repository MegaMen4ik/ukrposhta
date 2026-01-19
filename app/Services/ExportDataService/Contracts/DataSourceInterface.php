<?php

namespace App\Services\ExportDataService\Contracts;

interface DataSourceInterface
{
    public function getData(): array;
}
