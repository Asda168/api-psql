<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Http\Traits\ListingTrait;
use App\Http\Traits\WhenTrait;

class Product extends Model
{
    use SoftDeletes;
    use ListingTrait;
    use WhenTrait;

    protected $fillable = [
        'user_id',
        'media_id',
        'name',
        'description',
        'unit_price',
        'is_active',
        'category_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function media()
    {
        return $this->belongsTo(Media::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeWhenSearch($q, $search)
    {
        if (!$search) {
            return $q;
        }

        $q->where('name', 'like', "%$search%")
            ->orWhereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
    }

    public static function scopeWhereActive($q)
    {
        return $q->where('is_active', true)
            ->whereNull('deleted_at');
    }
}