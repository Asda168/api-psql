<?php

namespace App\Actions\Product;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class HandleProductUpdatedAction
{
    public function execute($request, int $user_id, int $id)
    {
        DB::beginTransaction();
        try {
            $product = Product::where('id', $id)
                ->where('user_id', $user_id)
                ->firstOrFail();

            $product->update($this->prepareData($request));

            DB::commit();

            return;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function prepareData($request): array
    {
        return [
            'name'        => $request->name,
            'description' => $request->description,
            'unit_price'  => $request->unit_price,
            'is_active'   => $request->is_active ?? true,
            'category_id' => $request->category_id,
        ];
    }
}