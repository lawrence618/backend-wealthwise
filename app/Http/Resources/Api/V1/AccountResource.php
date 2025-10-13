<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'institution' => $this->institution,
            'account_number' => $this->account_number,
            'routing_number' => $this->routing_number,
            'balance' => $this->balance,
            'currency' => $this->currency,
            'is_active' => $this->is_active,
            'last_synced_at' => $this->last_synced_at?->toISOString(),
            'metadata' => $this->metadata,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}






