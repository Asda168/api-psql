<?php
namespace App\Helpers;

use App\Exceptions\Media\MediaException;
use App\Models\Media;
use App\Models\MediaAudio;
use function storeFile;   
use function storeFileInPublic;

class MediaHelper
{
    public static function checkByUrl($url)
    {
        $parse_url = parse_url($url);

        $path = $parse_url['path'];
        if(str_contains($url, config('filesystems.disks.sabay_s3.url'))) {
            $prefix = '/checkinme';
            if(in_array(strtolower(app()->environment()), ['development', 'local'])) {
                $prefix = '/checkinme-dev';
            }
            $path = removeStartWithIfMatch($path, $prefix);
        }

        $media = Media::where('url', $path)->first();

        if(!$media) {
            return null;
        }

        return $media;
    }

    // files store in this folder will be removed after sometime
    public static function storeContentInTempPublicFolder($data, $ext, $file_name)
    {
        if(!$ext) {
            $arr = explode('.', $file_name);
            if(count($arr) == 1) {
                throw new MediaException('File extension is incorrect');
            }
            $ext = $arr[count($arr) - 1];
        }

        $name = uniqid(rand()).time() . '.' . $ext;

        $folder = app()->environment() === 'production' ? 'images' : 'reports';

        storeFileInPublic($name, $folder, $data);

        return config('app.api_url') . "uploads/{$folder}/". $name;
    }

    public static function store($data, $ext, $file_name, $folder, $is_store_in_public = false)
    {
        if(!strpos($data, 'base64')) {
            $media = self::checkByUrl($data);

            return $media ? $media->id : null;
        }

        if(!$ext) {
            $arr = explode('.', $file_name);
            if(count($arr) == 1) {
                throw new MediaException('File extension is incorrect');
            }
            $ext = $arr[count($arr) - 1];
        }

        if($file_name && str_ends_with($file_name, '.' . $ext)) {
            $file_name = substr($file_name, 0, strlen($file_name) - strlen($ext) - 1);
        }

        $name = uniqid(rand()).time() . '.' . $ext;

        $imagesize = getimagesize($data);
        if(config('media.maximum_width_height') && $imagesize && $imagesize[0] + $imagesize[1] > config('media.maximum_width_height')) {
            try {
                $content = resize_image($data, $imagesize[0] / 2, $imagesize[1] / 2);
            } catch(\Exception $e) {
                throw new MediaException('File size is bigger than limit size. please resize the file to smaller');
            }
        } else {
            $content = base64_decode(explode(',', $data)[1] ?? '');
        }

        $media = Media::store($name, $folder, $file_name);

        $sotre_file_res = storeFile($media->name, $folder, $content);

        if($sotre_file_res && $sotre_file_res['is_fail_store_sabay_s3'] && $media->sabay_storage) {
            $media->sabay_storage->delete();
        }

        if($is_store_in_public && app()->environment() == 'production') {
            storeFileInPublic($media->name, $folder, $content);
        }

        return $media->id;
    }

    public static function storeImage($data, $ext = 'png', $name = null, $folder = 'images', $is_store_in_public = false)
    {
        return self::store($data, $ext, $name, $folder, $is_store_in_public);
    }

    public static function storeFile($data, $ext, $name = null, $folder = 'files')
    {
        return self::store($data, $ext, $name, $folder);
    }

    public static function storeAudioMedia($data, $ext = 'mp3', $name = null, $folder = 'files', $duration = null)
    {
        $media = self::storeAudioAndGet($data, $ext, $name, $folder, $duration);

        return $media->id;
    }

    public static function storeAudioAndGet($data, $ext = 'mp3', $name = null, $folder = 'files', $duration = null)
    {
        $media = self::storeAndGet($data, $ext, $name, $folder);

        MediaAudio::create([
            'media_id' => $media->id,
            'duration' => $duration
        ]);

        return $media;
    }

    public static function storeAndGet($data, $ext, $file_name, $folder, $is_store_in_public = false)
    {
        if(!strpos($data, 'base64')) {
            return self::checkByUrl($data);
        }

        if($ext) {
            $name = uniqid(rand()).time() . '.' . $ext;
        } else {
            $name = uniqid(rand()).time() . $file_name;

            $arr = explode('.', $file_name);
            unset($arr[count($arr) - 1]);
            $file_name = implode('.', $arr);
        }

        $imagesize = getimagesize($data);
        if($imagesize && $imagesize[0] + $imagesize[1] > config('media.maximum_width_height')) {
            try {
                $content = resize_image($data, $imagesize[0] / 2, $imagesize[1] / 2);
            } catch(\Exception $e) {
                abort(fail('File size is bigger than limit size. please resize the file to smaller'));
            }
        } else {
            $content = base64_decode(explode(',', $data)[1] ?? '');
        }

        $media = Media::store($name, $folder, $file_name);

        $sotre_file_res = storeFile($media->name, $folder, $content);

        if($sotre_file_res && $sotre_file_res['is_fail_store_sabay_s3'] && $media->sabay_storage) {
            $media->sabay_storage->delete();
        }

        if($is_store_in_public && app()->environment() == 'production') {
            storeFileInPublic($media->name, $folder, $content);
        }

        return $media;
    }

    public static function storeImageAndGet($data, $ext = 'png', $name = null, $folder = 'images', $is_store_in_public = false)
    {
        return self::storeAndGet($data, $ext, $name, $folder, $is_store_in_public);
    }

    public static function storeFileAndGet($data, $ext, $name = null, $folder = 'files')
    {
        return self::storeAndGet($data, $ext, $name, $folder);
    }

    public static function storeContentAndGet($data, $ext, $file_name, $folder)
    {
        if($ext) {
            $name = uniqid(rand()).time() . '.' . $ext;
        } else {
            $name = uniqid(rand()).time() . $file_name;

            $arr = explode('.', $file_name);
            unset($arr[count($arr) - 1]);
            $file_name = implode('.', $arr);
        }

        $media = Media::store($name, $folder, $file_name);

        $sotre_file_res = storeFile($media->name, $folder, $data);

        if($sotre_file_res && $sotre_file_res['is_fail_store_sabay_s3'] && $media->sabay_storage) {
            $media->sabay_storage->delete();
        }

        return $media;
    }

    public static function storeContent($data, $ext, $name, $folder)
    {
        $media = self::storeContentAndGet($data, $ext, $name, $folder);

        return $media->id;
    }
}
