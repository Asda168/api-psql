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


function resize_image($file, $w, $h, $crop = FALSE)
{
    list($width, $height) = getimagesize($file);
    $r = $width / $height;
    if ($crop) {
        if ($width > $height) {
            $width = ceil($width - ($width * abs($r - $w / $h)));
        } else {
            $height = ceil($height - ($height * abs($r - $w / $h)));
        }
        $newwidth = $w;
        $newheight = $h;
    } else {
        if ($w / $h > $r) {
            $newwidth = $h * $r;
            $newheight = $h;
        } else {
            $newheight = $w / $r;
            $newwidth = $w;
        }
    }

    $src = imagecreatefromjpeg($file);
    $dst = imagecreatetruecolor($newwidth, $newheight);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);

    ob_start();
    imagejpeg($dst);

    $img = ob_get_clean();

    return $img;
}


function storeFile($name, $folder, $content)
{
    $dir = public_path("uploads/{$folder}");

    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }

    file_put_contents($dir . '/' . $name, $content);

    return ['is_fail_store_sabay_s3' => false];
}

function storeFileInPublic($name, $folder, $content)
{
    $dir = public_path("uploads/{$folder}");

    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }

    file_put_contents($dir . '/' . $name, $content);
}

function formatCurrency($number)
{
    return number_format($number, 2, '.', ',');
}
