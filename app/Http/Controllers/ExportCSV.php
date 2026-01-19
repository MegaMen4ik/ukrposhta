<?php

namespace App\Http\Controllers;

use App\Services\ExportDataService\DataExporters\CSVDataExporter;
use App\Services\ExportDataService\DataProviders\JSONDataProvider;
use App\Services\ExportDataService\DataTransformers\UsersDataTransformer;

class ExportCSV extends Controller
{
    public function index()
    {
        return view('export-csv');
    }

    public function download()
    {
        $provider = new JSONDataProvider('https://jsonplaceholder.typicode.com/users');
        $transformer = new UsersDataTransformer;
        $exporter = new CSVDataExporter;
        $exportService = app()->make(\App\Services\ExportDataService\Contracts\ExportDataServiceInterface::class)
            ->setDataProvider($provider)
            ->setDataTransformer($transformer)
            ->setDataExporter($exporter);

        return $exportService->export();
    }
}
