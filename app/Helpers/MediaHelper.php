<?php

namespace App\Helpers;

use App\Http\Resources\V1\Utils\MediaResource;
use UnitEnum;
use InvalidArgumentException;

class MediaHelper
{
    public function __construct()
    {
    }

    public function groupByCollectionName(array $mediaResourceCollections): array|object
    {
        $res = [];

        foreach ($mediaResourceCollections as $media) {
            $res[$media->collection_name][] = MediaResource::make($media);
        }

        return empty($res) ? (object) [] : $res;
    }
}
