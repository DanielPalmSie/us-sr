<?php
namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;
use App\GraphQL\Middleware\Authenticate;


class TournamentsFilterQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'tournamentsfilter'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('TournamentsFilter');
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
        $start_formats          = config('api.tournament_start_format');
        $categories             = config('api.tournament_categories');
        $statuses               = config('api.tournament_statuses');
        $register_button_states = config('api.tournament_register_button_states');

        if(!ud()){
            $exArray =  array('mp.mymps');
            foreach($start_formats as $x=>$st){
                if(in_array($st,$exArray)){
                    unset($start_formats[$x]);
                }
            }
        }

        $tournament_filter = [
            'tournament_start_format'           => $start_formats,
            'tournament_categories'             => $categories,
            'tournament_statuses'               => $statuses,
            'tournament_register_button_states' => $register_button_states,
        ];

        return $tournament_filter;
    }

}
