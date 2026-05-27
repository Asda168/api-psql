<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\ListingTrait;
use App\Http\Traits\WhenTrait;

class Category extends Model
{
    use ListingTrait;
    use WhenTrait;

    protected $fillable = [
        'name',
        'media_id',
        'page_type_id',
    ];

    public function media()
    {
        return $this->belongsTo(Media::class);
    }

    public function pageType()
    {
        return $this->belongsTo(PageType::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
