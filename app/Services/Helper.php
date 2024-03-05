<?php

namespace App\Services;

use Carbon;
use File;
use Image;
use Str;
use URL;

class Helper
{
    public static function create_filename($extension, $exclude_extension = false)
    {
        return Str::lower(Str::random(10)).(! $exclude_extension ? ".{$extension}" : null);
    }

    public static function upload_image($file, $image_directory = 'uploads', $resized_size = 1024, $thumbnail_size = 320)
    {
        [$width, $height] = getimagesize($file);

        // $file = $request->file("file");
        $ext = $file->getClientOriginalExtension();
        $thumbnail = ['height' => 250, 'width' => 250];
        $path_directory = $image_directory.'/'.Carbon::now()->format('Ymd');
        $resized_directory = $image_directory.'/'.Carbon::now()->format('Ymd').'/resized';
        $thumb_directory = $image_directory.'/'.Carbon::now()->format('Ymd').'/thumbnails';

        if (! File::exists($path_directory)) {
            File::makeDirectory($path_directory, $mode = 0777, true, true);
        }

        if (! File::exists($resized_directory)) {
            File::makeDirectory($resized_directory, $mode = 0777, true, true);
        }

        if (! File::exists($thumb_directory)) {
            File::makeDirectory($thumb_directory, $mode = 0777, true, true);
        }

        $filename = Helper::create_filename($ext);

        $file->move($path_directory, $filename);
        if ($width >= 1024) {
            //if greater than or equalt to 1024 width
            Image::make("{$path_directory}/{$filename}")->interlace()->widen(1024)->save("{$resized_directory}/{$filename}", 95);
            Image::make("{$path_directory}/{$filename}")->interlace()->widen(320)->save("{$thumb_directory}/{$filename}", 95);
        } else {
            Image::make("{$path_directory}/{$filename}")->interlace()->widen($width)->save("{$resized_directory}/{$filename}", 95);

            if ($width >= 320) {
                //if greater than or equalt to 320 width
                Image::make("{$path_directory}/{$filename}")->interlace()->widen(320)->save("{$thumb_directory}/{$filename}", 95);
            } else {
                Image::make("{$path_directory}/{$filename}")->interlace()->widen($width)->save("{$thumb_directory}/{$filename}", 95);
            }
        }

        return [
            'path' => $image_directory,
            'directory' => URL::to($path_directory),
            'filename' => $filename,
            'width' => $width,
            'height' => $height,
        ];
    }
}
