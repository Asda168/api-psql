<?php

namespace App\Http\Controllers;

use App\Services\ProductStoreListingService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function __construct(
        private ProductStoreListingService $listingService,
    ) {}

    public function list(Request $request)
    {
        $params = listParams();

        return success($this->listingService->getStore($request, $params));
    }
}