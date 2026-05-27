<?php

namespace App\Actions\Product;

use App\Models\Product;
use App\Http\Resources\Product\ProductListingResources;
use Illuminate\Http\Request;

class HandleProductListingAction
{
    public function execute(array $params, Request $request): array
    {
        $item = $this->getItem($params, $request);

        return [
            'list'  => $item['list'],
            'total' => $item['total'],
        ];
    }

    private function getItem(array $params, Request $request): array
    {
        $query = Product::query()
            ->select($this->getColumns())
            ->with($this->getRelationships())
            ->whereActive();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $item = $query->sortLimitTotal($params);

        return [
            'list'  => ProductListingResources::collection($item['list']),
            'total' => $item['total'],
        ];
    }

    private function getColumns(): array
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
            'category_id',
        ];
    }

    private function getRelationships(): array
    {
        return [
            'user:id,name,email',
            'media:id,url',
            'category:id,page_type_id,name',
            'category.pageType:id,name',
        ];
    }
}