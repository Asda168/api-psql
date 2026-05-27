<?php

namespace App\Http\Requests\Product;

use App\Http\Requests\DefaultFormRequest;

class ProductUpdateRequest extends DefaultFormRequest
{
    public function rules()
    {
        return [
            'name' => 'required',
            'unit_price' => 'required',
        ];
    }
}
