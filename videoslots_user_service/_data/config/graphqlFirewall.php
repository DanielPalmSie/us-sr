<?php
/**
 * Config
 *  
 * @category Config
 * @package  App\Config
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */

/**
 * Basic firewall for GraphQL routes
 * The purpose of this class is to forbid and allow access
 * to specific routes, for specific users level
 * 
 * In eg: 
 *   1. If user is authenticated, he can not access loginQuery
 *   2. If user not authenticated, he can not request userQuery
 *   etc...
 *
 * All routes are considered accessible by anyone (logged in and not logged in)
 * Unprotected => Routes accessible only by non logged in users
 * Protected => Routes accessible only by logged in users
 */

return [
    "mapping" => [
        "unprotected",
        "protected"
    ],
    "firewall" => [
        "unprotected" => [
            'LoginQuery',
            'UserRegistrationMutation',
        ],
        "protected" => [
//            'UserQuery',
//            'TrophyQuery',
//            'BonusQuery',
//            'AchievementsQuery',
//            'ExperienceQuery',
//            'HistoryQuery',
//            'LogoutQuery',
//            'NotificationQuery',
//            'RewardsQuery',
//            'RtpQuery',
//            'UserSettingsQuery',
//            'UserMutation'
        ]
    ]
];