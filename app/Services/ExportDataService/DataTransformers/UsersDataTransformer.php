<?php

namespace App\Services\ExportDataService\DataTransformers;

use App\Services\ExportDataService\Contracts\DataTransformerInterface;

class UsersDataTransformer implements DataTransformerInterface
{
    private array $data = [];

    public function setData(array $data): DataTransformerInterface
    {
        $this->data = $data;

        return $this;
    }

    public function transform(): array
    {
        return array_map(function ($item) {
            return [
                'id' => $item['id'],
                'name' => $item['name'],
                'email' => $item['email'],
                'address' => "{$item['address']['street']}, {$item['address']['city']}, {$item['address']['suite']}, {$item['address']['zipcode']}",
                'company' => "{$item['company']['name']}, {$item['company']['catchPhrase']}, {$item['company']['bs']}",
                'phone' => $item['phone'],
                'website' => $item['website'],
            ];
        }, $this->data);
    }
}
