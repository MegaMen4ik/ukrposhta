<?php

namespace App\Services\ExportDataService\Contracts;

interface DataTransformerInterface
{
    public function setData(array $data): DataTransformerInterface;
    public function transform(): array;
}
