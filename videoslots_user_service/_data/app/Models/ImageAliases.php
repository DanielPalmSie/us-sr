<?php

namespace App\Models;


class ImageAliases extends \Model
{
    protected $table = 'image_aliases';

    public function ImageData()
    {
        return $this->belongsTo('App\Models\ImageData', 'image_id', 'id');
    }
}
