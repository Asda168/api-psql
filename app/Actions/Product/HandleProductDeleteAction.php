<?php

namespace App\Actions\Product;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class HandleProductDeleteAction
{
    public function execute(int $user_id, int $id)
    {
        DB::beginTransaction();
        try {
            $product = Product::where('id', $id)
                ->where('user_id', $user_id)
                ->firstOrFail();

            $product->delete();

            DB::commit();

            return;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}