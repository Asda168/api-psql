<?php

namespace App\Http\Traits;

use Carbon\Carbon;

trait WhenTrait
{
    public function scopeWhenWhere($q, $key, $comparison, $value = null)
    {
        $arr = func_get_args();

        if(count($arr) == 3) {
            $value = $comparison;
            $comparison = '=';
        }

        if(!isset($value)) {
            return;
        }

        $q->where($key, $comparison, $value);
    }

    public function scopeWhenWhereNo($q, $key, $value)
    {
        if(!isset($value)) {
            return;
        }

        if($value == 'no') {
            $value = null;
        }

        $q->where($key, $value);
    }

    public function scopeWhereNo($q, $key, $value)
    {
        if($value == 'no') {
            $value = null;
        }

        $q->where($key, $value);
    }

    public function scopeWhenWhereOrArray($q, $key, $value)
    {
        if(!isset($value)) {
            return;
        }

        if(is_array($value)) {
            return $q->whereIn($key, $value);
        }

        $q->where($key, $value);
    }

    public function scopeWhenWhereDate($q, $key, $comparison, $value)
    {
        if(!isset($value)) {
            return;
        }
        
        $q->whereDate($key, $comparison, $value);
    }

    public function scopeWhenWhereDateV2($q, $key, $comparison, $date = -1)
    {
        if(!isset($date)) {
            return;
        }

        return $q->whereDateV2($key, $comparison, $date);
    }

    // Using For check column datetime
    public function scopeWhereDateV2($q, $key, $comparison, $date = -1)
    {
        if(is_int($date) && $date == -1) {
            $date = $comparison;
            $comparison = '=';
        }

        switch($comparison) {
            case '=':
                $q->where($key, '>=', Carbon::parse($date)->startOfDay());
                $q->where($key, '<=', Carbon::parse($date)->endOfDay());
                break;
            case '>=':
                $q->where($key, '>=', Carbon::parse($date)->startOfDay());
                break;
            case '>':
                $q->where($key, '>', Carbon::parse($date)->endOfDay());
                break;
            case '<':
                $q->where($key, '<', Carbon::parse($date)->startOfDay());
                break;
            case '<=':
                $q->where($key, '<=', Carbon::parse($date)->endOfDay());
                break;
            default:
               $q->whereDate($key, $comparison, $date);
        }
    }

    public function scopeWhenWhereIn($q, $when, $key, $values = [])
    {
        if(!$when) {
            return;
        }

        $q->whereIn($key, $values);
    }

    public function scopeWhenWhereNullOrNot($q, $key, $value)
    {
        if(!isset($value)) {
            return;
        }

        if($value) {
            $q->where($key, '<>', null);
        } else {
            $q->whereNull($key);
        }
    }
}
