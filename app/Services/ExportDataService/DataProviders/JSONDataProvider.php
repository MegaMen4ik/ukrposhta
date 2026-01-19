<?php

namespace App\Services\ExportDataService\DataProviders;

use App\Services\ExportDataService\Contracts\DataProviderInterface;
use Illuminate\Support\Facades\Http;

class JSONDataProvider implements DataProviderInterface
{
    public function __construct(private string $URL) {}

    public function getData(): array
    {
        return Http::get($this->URL)->json();
    }
}
