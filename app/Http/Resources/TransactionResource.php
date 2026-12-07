<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'category_id' => $this->category_id,
            'category_name' => $this->category?->name,
            'description' => $this->description,
            'type' => $this->type,
            'amount' => (float) $this->amount,
            'date' => $this->date,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}