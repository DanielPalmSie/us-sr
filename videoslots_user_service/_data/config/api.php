<?php

/**
 * This file contains config information that used to be only hardcoded in Phive
 */
return [
    'tournament_statuses' => [
        'mp.upcoming',
        'mp.in.progress',
        'mp.finished',
    ],
    'tournament_categories' => [
        'mp.normal',
        'mp.added',
        'mp.guaranteed',
        'mp.jackpot',
        'mp.freeroll'
    ],
    // The values are localized_strings aliasses
    'tournament_start_format' => [
        'mp.sng',  // Sit & Go
        'mp.mtt',  // Scheduled Battles
        'mp.mymps'
    ],
    'tournament_register_button_states' => [
        'mp.rebuy',
        'mp.resume',
        'mp.unregister',
        'mp.upcoming.cdown',
        'mp.registration.closed',
        'mp.register'
    ]
];
