<?php

namespace App\Http\Controllers;

use App\Actions\Product\HandleProductListingAction;
use App\Actions\Product\HandleProductCreatedAction;
use App\Actions\Product\HandleProductUpdatedAction;
use App\Actions\Product\HandleProductDeleteAction;
use App\Http\Requests\Product\ProductStoreRequest;
use App\Http\Requests\Product\ProductUpdateRequest;

class ProductController extends Controller
{
    public function __construct(
        private HandleProductListingAction $listingAction,
        private HandleProductCreatedAction $createdAction,
        private HandleProductUpdatedAction $updatedAction,
        private HandleProductDeleteAction $deleteAction,
    ) {}
    
    public function list()
    {
        return success($this->listingAction->execute(listParams()));
    }

    public function create(ProductStoreRequest $request)
    {
        $user = auth()->user()->id;
        return success($this->createdAction->execute($request, $user));
    }

    public function update(ProductUpdateRequest $request, $id)
    {
        $user_id = auth()->user()->id;
        return success($this->updatedAction->execute($request, $user_id, $id));
    }

    public function delete(int $id)
    {
        $user_id = auth()->user()->id;
        return success($this->deleteAction->execute($user_id, $id));
    }
}
