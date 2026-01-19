<?php

namespace App\Services\ExportDataService\Contracts;

interface DataExporterInterface
{
    public function setData(array $data): DataExporterInterface;
    public function export(): mixed;
}
