<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Actions\Category\HandleCategoryListingAction;

class CategoryController extends Controller
{
    public function __construct(
        private HandleCategoryListingAction $listingAction
    ) {}
    
    public function list()
    {
        return success($this->listingAction->execute(listParams()));
    }

}
