<?php
namespace App\Http\Resources\Category;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryListingResources extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"            => $this->id,
            "name"          => $this->name,
            "page_type"     => $this->getPageType(),
        ];
    }

    private function getPageType(): array
    {
        if(!isset($this->pageType)) {
            return [
                "id" => null, 
                "name" => null
            ];
        }

        return [
            "id"   => $this->pageType->id, 
            "name" => $this->pageType->name
        ];
    }
}
