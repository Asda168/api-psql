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

        if (! $isFilteredCategory) {
            foreach ($categoryResponse['list'] as $category) {
                $categoryParams              = $params;
                $categoryParams['category_id'] = $category->id;

                $categoryRequest = $this->buildCategoryRequest($request, [
                    'category_id'  => $category->id,
                    'page_type_id' => $request->page_type_id,
                ]);

                $items = $this->itemAction->execute($categoryParams, $categoryRequest);

                if ($items['total'] === 0) {
                    continue;
                }

                $sections[] = [
                    'section_type' => $category->name,
                    'list'         => $items['list'],
                    'total'        => $items['total'],
                ];
            }
        } else {
            $items        = $this->itemAction->execute($params, $request);
            $categoryName = $items['list']->first()?->category?->name ?? 'products';

            $sections[] = [
                'section_type' => $categoryName,
                'list'         => $items['list'],
                'total'        => $items['total'],
            ];
        }

        return $sections;
    }

    private function buildCategoryRequest(Request $request, array $merge): Request
    {
        $newRequest = Request::create(
            $request->getPathInfo(),
            $request->getMethod(),
            array_merge($request->all(), $merge),
        );

        $newRequest->headers->replace($request->headers->all());

        return $newRequest;
    }
}