<?php

namespace App\Actions\Category;

use App\Models\Category; 
use App\Http\Resources\Category\CategoryListingResources;

class HandleCategoryListingAction
{
    public function execute($params)
    {
        $item = $this->getCategories($params);

        return [
            "list" => $item["list"],
            "total" => $item["total"],
        ];
    }

    private function getCategories($params)
    {
        $categories = Category::query()
        ->select("id", "name", "page_type_id")
        ->with('pageType:id,name')
        ->sortLimitTotal($params);

        return [
            'list' => CategoryListingResources::collection($categories['list']),
            'total' => $categories['total']
        ];
    }
}