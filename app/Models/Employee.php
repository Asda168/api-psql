<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'client_id',
        'name',
        'phone',
        'gender',
        'address',
        'birthday',
        'join_date',
        'leave_date',
        'media_id',
        'is_active',
        'token'
    ];


    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}
