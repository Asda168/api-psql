<?php

namespace App\Actions\Category;

use App\Models\Category;
use App\Http\Resources\Category\CategoryListingResources;
use Illuminate\Http\Request;

class HandleCategoryListingAction
{
    public function execute(array $params, Request $request): array
    {
        $item = $this->getCategories($params, $request);

        return [
            'list'  => $item['list'],
            'total' => $item['total'],
        ];
    }

    private function getCategories(array $params, Request $request): array
    {
        $query = Category::query()
            ->select('id', 'name', 'page_type_id')
            ->with('pageType:id,name');

        if ($request->filled('page_type_id')) {
            $query->where('page_type_id', $request->page_type_id);
        }

        $categories = $query->sortLimitTotal($params);

        return [
            'list'  => CategoryListingResources::collection($categories['list']),
            'total' => $categories['total'],
        ];
    }
}