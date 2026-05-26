<?php

namespace App\Actions\Product;

use App\Models\Product; 

class HandleProductCreatedAction
{
    public function execute($request, $user)
    {
        Product::create($this->prepareData($request, $user));
    }

    private function prepareData($request, $user)
    {
        return [
            'name' => $request->name,
            'description' => $request->description,
            'unit_price' => $request->unit_price,
            'is_active' => $request->is_active ?? true,
            'user_id' => $user,
        ];
    }
}`