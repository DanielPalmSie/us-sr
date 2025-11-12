<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class TournamentHowitworksType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'TournamentHowitworks',
        'description' => 'Data needed for the tournament How it works page'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'main_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for the popup'
            ],
            'jackpot_image' => [
                'type'        => Type::string(),
                'description' => 'The image url for the jackpot games'
            ],
            'jackpot_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for the jackpot games'
            ],
            'jackpot_text' => [
                'type'        => Type::string(),
                'description' => 'The text for the jackpot games'
            ],
            'jackpot_button' => [
                'type'        => Type::string(),
                'description' => 'The button for the jackpot games'
            ],
            'sng_image' => [
                'type'        => Type::string(),
                'description' => 'The image url for the Sit n Go games'
            ],
            'sng_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for the Sit n Go games'
            ],
            'sng_text' => [
                'type'        => Type::string(),
                'description' => 'The text for the Sit n Go games'
            ],
            'sng_button' => [
                'type'        => Type::string(),
                'description' => 'The button for the Sit n Go games'
            ],
            'freerolls_image' => [
                'type'        => Type::string(),
                'description' => 'The image url for the Freerolls games'
            ],
            'freerolls_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for the Freerolls games'
            ],
            'freerolls_text' => [
                'type'        => Type::string(),
                'description' => 'The text for the Freerolls games'
            ],
            'freerolls_button' => [
                'type'        => Type::string(),
                'description' => 'The button for the Freerolls games'
            ],
            'results_image' => [
                'type'        => Type::string(),
                'description' => 'The image url for the Freerolls games'
            ],
            'results_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for the Freerolls games'
            ],
            'results_text' => [
                'type'        => Type::string(),
                'description' => 'The text for the Freerolls games'
            ],
            'results_button' => [
                'type'        => Type::string(),
                'description' => 'The button for the Freerolls games'
            ],
            'change_coin_image' => [
                'type'        => Type::string(),
                'description' => 'The image url for Change Coin'
            ],
            'change_coin_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for Change Coin'
            ],
            'change_coin_text' => [
                'type'        => Type::string(),
                'description' => 'The text for Change Coin'
            ],
            'check_time_left_image' => [
                'type'        => Type::string(),
                'description' => 'The image url for Check Time Left'
            ],
            'check_time_left_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for Check Time Left'
            ],
            'check_time_left_text' => [
                'type'        => Type::string(),
                'description' => 'The text for Check Time Left'
            ],
            'check_spins_left_image' => [
                'type'        => Type::string(),
                'description' => 'The image url for Check Spins Left'
            ],
            'check_spins_left_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for Check Spins Left'
            ],
            'check_spins_left_text' => [
                'type'        => Type::string(),
                'description' => 'The text for Check Spins Left'
            ],
            'prize_pool_image' => [
                'type'        => Type::string(),
                'description' => 'The image url for Prize Pool'
            ],
            'prize_pool_headline' => [
                'type'        => Type::string(),
                'description' => 'The headline for Prize Pool'
            ],
            'prize_pool_left_text' => [
                'type'        => Type::string(),
                'description' => 'The text for Prize Pool'
            ],
            'continue_button' => [
                'type'        => Type::string(),
                'description' => 'The text for the continue button'
            ],
            'dont_show_again' => [
                'type'        => Type::string(),
                'description' => 'The text for the don\'t show it again checkbox'
            ],
            'success' => [
                'type'        => Type::boolean(),
                'description' => 'The result for the mutation'
            ]
        ];
    }
}
