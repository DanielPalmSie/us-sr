<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;


class TournamentHowitworksQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'tournamenthowitworks'
    ];

    public function type(): Type
    {
        return GraphQL::type('TournamentHowitworks');
    }

    public function args(): array
    {
        return [
            'language'   => [
                'name' => 'language',
                'type' => Type::string()
            ]
        ];
    }

    /**
     * Resolves the TournamentsFilterQuery.
     *
     * @param type $root
     * @param type $args
     * @return type
     */
    public function resolve($root, $args)
    {
        $base_url = phive()->getSetting('full_domain');
        $folder   = phive('Filer')->getSetting('UPLOAD_PATH_URI');
        // The Vue site want this without the slash at the beginning, but the old site still relies on it.
        $folder = ltrim($folder, '/');

        $how_it_works = [
            'main_headline'             => 'mp.hiw.general.headline',
            'continue_button'           => 'continue',
            'dont_show_again'           => 'mp.dont.show.again',
            // These are for the desktop version currently running on live
            'jackpot_image'             => $folder . '/tournaments/mp-hiw-jackpots.jpg',
            'jackpot_headline'          => 'mp.hiw.jackpots.headline',
            'jackpot_text'              => 'mp.hiw.jackpots.html',
            'jackpot_button'            => 'mp.hiw.jackpots.goto',
            'sng_image'                 => $folder . '/tournaments/mp-hiw-sng.jpg',
            'sng_headline'              => 'mp.hiw.sng.headline',
            'sng_text'                  => 'mp.hiw.sng.html',
            'sng_button'                => 'mp.hiw.sng.goto',
            'freerolls_image'           => $folder . '/tournaments/mp-hiw-freerolls.jpg',
            'freerolls_headline'        => 'mp.hiw.freerolls.headline',
            'freerolls_text'            => 'mp.hiw.freerolls.html',
            'freerolls_button'          => 'mp.hiw.freerolls.goto',
            'results_image'             => $folder . '/tournaments/mp-hiw-results.jpg',
            'results_headline'          => 'mp.hiw.results.headline',
            'results_text'              => 'mp.hiw.results.html',
            'results_button'            => 'mp.hiw.results.goto',
            // These are for the mobile version  (Will these have buttons too?)
            'change_coin_image'         => $folder . '/tournaments/mp-hiw-coin-value.jpg',
            'change_coin_headline'      => 'mp.hiw.coin-value.headline',
            'change_coin_text'          => 'mp.hiw.coin-value.html',
            'check_time_left_image'     => $folder . '/tournaments/mp-hiw-time-left.jpg',
            'check_time_left_headline'  => 'mp.hiw.time-left.headline',
            'check_time_left_text'      => 'mp.hiw.time-left.html',
            'check_spins_left_image'    => $folder . '/tournaments/mp-hiw-spins-left.jpg',
            'check_spins_left_headline' => 'mp.hiw.spins-left.headline',
            'check_spins_left_text'     => 'mp.hiw.spins-left.html',
            'prize_pool_image'          => $folder . '/tournaments/mp-hiw-prize-pool.jpg',
            'prize_pool_headline'       => 'mp.hiw.prize-pool.headline',
            'prize_pool_left_text'      => 'mp.hiw.prize-pool.html',
        ];
        
        return $how_it_works;
    }

}


