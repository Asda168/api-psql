<?php

namespace App\Actions\Product;

use App\Models\Product; 
use App\Http\Resources\Product\ProductListingResources;

class HandleProductListingAction
{
    public function execute($params)
    {
        $item = $this->getItem($params);

        return [
            "list" => $item["list"],
            "total" => $item["total"],
        ];
    }

    private function getItem($params)
    {
        $item = Product::query()
        ->select($this->getColumn())
        ->with($this->getRelationships())
        ->whereActive()
        ->sortLimitTotal($params);

        return [
            'list' => ProductListingResources::collection($item['list']),
            'total' => $item['total']
        ];
    }

    private function getColumn()
    {
        return [
            'id',
            'user_id',
            'media_id',
            'name',
            'description',
            'unit_price',
            'is_active',
            'created_at',
            'updated_at',
            'category_id'
        ];
    }

    private function getRelationships()
    {
        return [
            'user:id,name,email',
            'media:id,url',
            'category:id,page_type_id,name',
            'category.pageType:id,name'
        ];
    }
}