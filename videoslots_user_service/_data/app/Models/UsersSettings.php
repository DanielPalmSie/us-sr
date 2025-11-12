<?php

namespace App\Models;


class UsersSettings extends \Model
{
    protected $table = 'users_settings';

    public $whitelist = [
        'bos_mobile_search_filter_selection',
        
        // BoS how it works
        'mp-hiw-types-understood',
        'mp-hiw-general-understood',

        // User Profile Settings
        'newsletter', 
        'sms',
        'calls',
        'show_in_events',
        'show_notifications',
        'realtime_updates',
        'preferred_lang',  
    ];

    
}
