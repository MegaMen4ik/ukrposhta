<?php

namespace App\Services\ExportDataService;

use App\Services\ExportDataService\Contracts\DataExporterInterface;
use App\Services\ExportDataService\Contracts\DataProviderInterface;
use App\Services\ExportDataService\Contracts\DataTransformerInterface;
use App\Services\ExportDataService\Contracts\ExportDataServiceInterface;

class ExportDataService implements ExportDataServiceInterface
{
    private DataProviderInterface $provider;
    private DataTransformerInterface $transformer;
    private DataExporterInterface $exporter;

    public function export()
    {
        $data = $this->provider->getData();
        $transformedData = $this->transformer->setData($data)->transform();

        return $this->exporter->setData($transformedData)->export();
    }

    public function setDataProvider(DataProviderInterface $dataProvider): ExportDataServiceInterface
    {
        $this->provider = $dataProvider;

        return $this;
    }

    public function setDataTransformer(DataTransformerInterface $dataTransformer): ExportDataServiceInterface
    {
        $this->transformer = $dataTransformer;

        return $this;
    }

    public function setDataExporter(DataExporterInterface $dataExporter): ExportDataServiceInterface
    {
        $this->exporter = $dataExporter;

        return $this;
    }

    public function getDataProvider(): DataProviderInterface
    {
        return $this->provider;
    }

    public function getDataTransformer(): DataTransformerInterface
    {
        return $this->transformer;
    }

    public function getDataExporter(): DataExporterInterface
    {
        return $this->exporter;
    }
}
