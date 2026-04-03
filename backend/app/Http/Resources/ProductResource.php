<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ProductResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => (int) $this->id,
            'name'        => $this->name,
            'price'       => (float) $this->price,
            'image_url'   => $this->image_url,
            'category'   => $this->category,
        ];
    }
}
