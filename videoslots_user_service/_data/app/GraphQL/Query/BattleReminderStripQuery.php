<?php
namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use App\Repositories\TournamentRepository;
use GraphQL\Type\Definition\ResolveInfo;
use Illuminate\Support\Facades\Auth;
use Rebing\GraphQL\Support\Facades\GraphQL;

class BattleReminderStripQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'battlereminderstrip'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return Type::listOf(GraphQL::type('Tournament'));
    }

    public function args(): array
    {
        return [
            'desktop_or_mobile' => ['type' => Type::string(), 'description' => 'fetch Tournaments by platform, ignore for fetching all'],
        ];
    }

    /*
     * 
     */
    public function resolve($root, $args, $context, ResolveInfo $info)
    {
        if(!Auth::id()){
            return [['authorized'=> 0]];
        }
        
        $th = phive('Tournament');
        $repo = new TournamentRepository();

        // Default these arguments
        $args['action']       = 'get_listing';
        $args['start_format'] = "mymps";
        $args['status']       = "not-finished";
        $args['page_start']   = 0;
        $args['category']     = 'all';
        $args['from_graphql'] = true;

        $requested_fields     = $info->getFieldSelection($depth = 1);
        $args['with_entry'] = false;
        if(in_array('entry', $requested_fields)) {
            $args['with_entry'] = true;
        }
        
        $tournaments = $th->getListingByStatus($args, true, 1000, 0, $requested_fields['entry']);
        $tournaments = $tournaments['tournaments'];
        $tournamentCount = count($tournaments);

        for ($i=0; $i < $tournamentCount; $i++) {
            $tournament = &$tournaments[$i];
            $tournament['authorized'] = 1;
            $repo->resolveTournamentFields($tournament, $args);
            if($tournament['start_format'] == 'sng') {
                // SNG's returned will not have the latest value for registered_players.
                // That value is only updated in real time in the master.
                $tournament['registered_players'] = $th->_getOneWhere(['id' => $tournament['id']])['registered_players'];
            }
        }
        
        return $tournaments;
    }
    
}
