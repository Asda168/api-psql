<?php

namespace App\Http\Traits;

trait ListingTrait
{
    public function scopeSortList($q, $params)
    {
        $q->orderBy($params['order'], $params['sort']);

        if($params['order'] != 'id' && $params['order'] != $this->getTable() . '.id') {
            $q->orderBy($this->getTable() . '.id', $params['sort']);
        }
    }

    public function scopeLimitList($q, $params)
    {
        if(!isset($params['export']) || !$params['export']) {
            $q->offset($params['offset'])->limit($params['limit']);
        }

        return $q->get();
    }

    public function scopeSortLimit($q, $params)
    {
        return $q->sortList($params)->limitList($params);
    }

    public function scopeLimitTotal($q, $params)
    {
        $total = $q->count();

        if($total == 0) {
            return ['list' => collect([]), 'total' => 0];
        }

        $list = $q->limitList($params);

        return compact('list', 'total');
    }

    /**
     * @param mixed $q
     * @param array $params
     * @return array
     */
    public function scopeSortLimitTotal($q, $params)
    {
        $total = $q->count();

        if($total == 0) {
            return ['list' => collect([]), 'total' => 0];
        }

        $list = $q->sortLimit($params);

        return compact('list', 'total');
    }
}
