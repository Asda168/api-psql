<?php
namespace App\Http\Resources\Product;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductListingResources extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"            => $this->id,
            "name"          => $this->name,
            "description"   => $this->description,
            "unit_price"    => formatCurrency($this->unit_price),
            "is_active"     => $this->is_active,
            "user"          => $this->getUser(),
            "image"         => $this->getImage(),
            "category"      => $this->getCategory(),
            "page_type"     => $this->getPageType(),
            "created_at"    => formatDate($this->created_at),
            "updated_at"    => formatDate($this->updated_at),
        ];
    }

    private function getImage(): ?string
    {
        if(!isset($this->media)) {
            return null;
        }

        return $this->media->url;
    }

    private function getUser(): ?string
    {
        if(!isset($this->user)) {
            return null;
        }

        return $this->user->name;
    }

    private function getCategory(): ?string
    {
        if(!isset($this->category)) {
            return null;
        }

        return $this->category->name;
    }

    private function getPageType(): ?string
    {
        if(!isset($this->category?->pageType)) {
            return null;
        }

        return $this->category?->pageType?->name;
    }
}
