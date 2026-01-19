<?php

namespace App\Services\ExportDataService\DataExporters;

use App\Services\ExportDataService\Contracts\DataExporterInterface;

class JSONDataExporter implements DataExporterInterface
{
    private array $data = [];

    public function setData(array $data): DataExporterInterface
    {
        $this->data = $data;

        return $this;
    }

    public function export(): string|false
    {
        header('Content-Type: application/json');

        return json_encode($this->data, JSON_PRETTY_PRINT);
    }
}
