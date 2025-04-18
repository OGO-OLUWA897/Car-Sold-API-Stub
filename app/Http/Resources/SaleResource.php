<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'manufacturer' => $this->manufacturer,
            'country' => $this->country,
            'introduced' => $this->introduced,
            'quantity' => $this->quantity,
        ];
    }
}
