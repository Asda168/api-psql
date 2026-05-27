<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    
    protected $guarded = ['created_at', 'updated_at'];

    public static function store($name, $folder, $file_name)
    {
        $item = self::create([
            'url'       => $name,
            'file_name' => $file_name ?? $name,
        ]);

        $newName = $item->id . '-' . $name;

        $item->update([
            'url' => "/uploads/{$folder}/" . $newName,
        ]);

        return $item;
    }
}
