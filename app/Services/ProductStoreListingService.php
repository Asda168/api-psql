<?php

namespace App\Services;

use App\Actions\Category\HandleCategoryListingAction;
use App\Actions\Product\HandleProductListingAction;
use Illuminate\Http\Request;

class ProductStoreListingService
{
    public function __construct(
        private HandleProductListingAction  $itemAction,
        private HandleCategoryListingAction $categoryAction,
    ) {}

    public function getStore(Request $request, array $params): array
    {
        try {
            $isFilteredCategory = $request->filled('category_id');

            if ($isFilteredCategory) {
                $params['category_id'] = $request->category_id;
            }

            $categoryResponse = $this->categoryAction->execute($params, $request);

            return [
                'sections' => $this->getItem($categoryResponse, $params, $request, $isFilteredCategory),
            ];

        } catch (\Throwable $e) {
            report($e);

            return [
                'sections' => [],
            ];
        }
    }

    private function getItem(
        array $categoryResponse,
        array $params,
        Request $request,
        bool $isFilteredCategory = false,
    ): array {
        $sections = [];

        $items = $this->itemAction->execute($params, $request);

        if (! $isFilteredCategory) {
            $sections[] = [
                'section_type' => 'categories',
                'list'         => $categoryResponse['list'],
                'total'        => $categoryResponse['total'],
            ];
        }

        foreach ($items as $data) {
            if (! is_array($data)) {
                continue;
            }

            $sections[] = [
                'section_type' => $data['section_type'],
                'list'         => $data['list'] ?? [],
                'total'        => $data['total'] ?? 0,
            ];
        }

        return $sections;
    }
}