<?php

use Carbon\Carbon;

function success($data = null)
{
    return response()->json(["success" => true, "data" => $data]);
}

function fail($message = null, $code = 400, $data = null)
{
    return response()->json(["success" => false, "message" => $message, "data" => $data], $code);
}

function listParams($order = 'created_at', $sort = 'desc', $limit = 10)
{
    $data = [
        'offset' => request('offset') ?? 0,
        'limit' => request('limit', 10),
        'search' => request('search'),
        'order' => request('order') ?? $order,
        'sort' => request('sort') ?? $sort,
        'export' => request('export') ?? false
    ];

    return $data;
}

function formatDate(Carbon $date)
{
    return $date->format("Y F d");
}
