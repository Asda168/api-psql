<?php

namespace App\Actions\Product;

use App\Models\Product;
use App\Helpers\MediaHelper;
use Illuminate\Support\Facades\DB; 

class HandleProductCreatedAction
{
    public function execute($request, $user)
    {
        DB::beginTransaction();
        try {
            
            $item = Product::create($this->prepareData($request, $user));

            DB::commit();

            return;
        
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function prepareData($request, $user)
    {
        return [
            'name' => $request->name,
            'description' => $request->description,
            'unit_price' => $request->unit_price,
            'is_active' => $request->is_active ?? true,
            'category_id' => $request->category_id,
            'user_id' => $user,
        ];
    }
}