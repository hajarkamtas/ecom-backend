<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        $typeMap = [
            'U' => 'Unit',
            'W' => 'Weight',
        ];

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'pdDate' => $this->pdDate,
            'type' => $typeMap[$this->type] ?? $this->type,
            'price' => $this->price,
            'picture' => $this->picture
            ? asset('pictures/' . $this->picture)
            : null,
            'category' => $this->category ? $this->category->name : null,
            'CatID' => $this->CatID,
        ];

    }
}
