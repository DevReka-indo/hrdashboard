<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'personal' => $this->resource['personal'] ?? [],
            'employment' => $this->resource['employment'] ?? [],
            'access_role' => $this->resource['access_role'] ?? [],
        ];
    }
}
