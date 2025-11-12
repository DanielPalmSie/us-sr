<?php
/**
 * Type namespace
 *  
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @version  1.0.0
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Type;

use Rebing\GraphQL\Support\Facades\GraphQL;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

/**
 * LicensingStripType
 * 
 * @category Type
 * @package  App\GraphQL\Type
 * @author   Paolo <paolo.zanin@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class LicensingStripType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'LicensingStrip',
        'description' => 'Swedish & Danish strip related content (Ex. rg-buttons link and images, session time, etc..)'
    ];

    /**
     * Fields mappable by GraphQL
     *
     * @return array
     */
    public function fields(): array
    {
        return  [
            'elapsed_session_time'      => ['type' => Type::int(), 'description' => 'Number of seconds passed from the session start'],
            'self_exclusion'            => ['type' => GraphQL::type('LicensingStripRgButton'), 'description' => 'Url + Img for Self Exclusion'],
            'self_assessment'           => ['type' => GraphQL::type('LicensingStripRgButton'), 'description' => 'Url + Img for Self Assessment'],
            'account_limits'            => ['type' => GraphQL::type('LicensingStripRgButton'), 'description' => 'Url + Img for Account Limits'],
            'authority'                 => ['type' => GraphQL::type('LicensingStripRgButton'), 'description' => 'Url + Img for Authority'],
            'show_clock'                => ['type' => Type::boolean(), 'description' => 'If we need to show the timer for logged out players (DK only)'],
            'over_age'                  => ['type' => GraphQL::type('LicensingStripRgButton'), 'description' => 'Url (N/A) + Img for over 18 (DK only)'],
            'panic_button'              => ['type' => GraphQL::type('LicensingStripRgButton'), 'description' => 'Panic button configuration'],
            'game_play_session'         => ['type' => Type::boolean(), 'description' => 'Check whether game play session is enabled']
        ];
    }    
}
