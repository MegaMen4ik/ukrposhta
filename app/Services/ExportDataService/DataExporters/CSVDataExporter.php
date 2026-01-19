<?php

namespace App\Services\ExportDataService\DataExporters;

use App\Services\ExportDataService\Contracts\DataExporterInterface;

class CSVDataExporter implements DataExporterInterface
{
    private array $data = [];

    public function setData(array $data): DataExporterInterface
    {
        $this->data = $data;

        return $this;
    }

    public function export(): null
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="export.csv"');

        $output = fopen('php://output', 'w');

        if (! empty($this->data)) {
            // Write the header
            fputcsv($output, array_keys($this->data[0]));

            // Write the data
            foreach ($this->data as $row) {
                fputcsv($output, $row);
            }
        }

        fclose($output);

        return null;
    }
}
