<?php

namespace App\Http\Requests\Product;

use App\Http\Requests\DefaultFormRequest;

class ProductStoreRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'name' => 'required',
            'unit_price' => 'required',
        ];
    }
}
