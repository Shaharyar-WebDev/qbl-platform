<?php

namespace App\Models;

use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'name',
        'file_path',
    ];

    public static function booted()
    {
        static::deleting(function ($video) {
            $client = new Client();
            $libraryId = config('filesystems.disks.bunny_stream.library_id');
            $apiKey = config('filesystems.disks.bunny_stream.api_key');

            $client->delete(
                "https://video.bunnycdn.com/library/{$libraryId}/videos/{$video->file_path}",
                [
                    'headers' => [
                        'AccessKey' => $apiKey,
                    ],
                ]
            );
        });
    }
}
