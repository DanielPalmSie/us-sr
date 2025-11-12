<?php

namespace App\Models;


class LocalizedStringsConnection extends \Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['target_alias', 'bonus_code', 'tag'];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
    
    
    public function localized_strings()
    {
        return $this->hasOne('App\Models\LocalizedString', 'alias', 'target_alias');
    }

}
