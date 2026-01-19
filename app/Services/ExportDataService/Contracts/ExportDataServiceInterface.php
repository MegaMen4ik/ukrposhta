<?php

namespace App\Services\ExportDataService\Contracts;

interface ExportDataServiceInterface
{
    public function export();
    public function setDataProvider(DataProviderInterface $dataProvider): ExportDataServiceInterface;
    public function setDataTransformer(DataTransformerInterface $dataTransformer): ExportDataServiceInterface;
    public function setDataExporter(DataExporterInterface $dataExporter): ExportDataServiceInterface;
    public function getDataProvider(): DataProviderInterface;
    public function getDataTransformer(): DataTransformerInterface;
    public function getDataExporter(): DataExporterInterface;
}
