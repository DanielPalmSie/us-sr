<?php
namespace App\GraphQL\Mutation;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveMutation;
use Rebing\GraphQL\Support\Facades\GraphQL;

class TournamentMutation extends WebPhiveMutation
{
    protected $attributes = [
        'name' => 'tournament'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('Tournament');
    }

    public function args(): array
    {
        return [
            'action' => ['name' => 'action', 'type' => Type::string()],
            'id'     => ['name' => 'id', 'type' => Type::int()],
            'use_ticket'     => ['name' => 'use_ticket', 'type' => Type::boolean()],
        ];
    }

    /*
       http://us.videoslots.loc/graphql?query=mutation+tournament{tournament(id:1,action:"register"){result}}
       http://us.videoslots.loc/graphql?query=mutation+tournament{tournament(eid:1,action:"rebuy"){result}}
       http://us.videoslots.loc/graphql?query=mutation+tournament{tournament(id:1,action:"unregister"){result}}
     */
    public function resolve($root, $args)
    {
        $th = phive('Tournament');

        if(in_array($args['action'], ['register', 'unregister', 'queue', 'unqueue'])){
            $t = $th->byId((int)$args['id']);
            if(empty($t)){
                return $this->fail('Tournament id missing or no tournament found.');
            }
        }

        $u = cuPl();
        if(empty($u)){
            return $this->fail('User not logged in.');
        }

        $success = false;
        $entry_balance = null;
        
        if(isset($args['action'])){
            switch($args['action']){

                case 'unqueue':
                    phMdelShard('tplqueue'.$t['tpl_id'], $u->getId());
                    $success = true;
                    $res     = 'unqueued';
                    break;
                    
                case 'queue':
                    $res = $th->queueReg($t, $u, $args);
                    if(empty($res)){
                        $res     = 'queuing.failed';
                    } else if($res['status'] != 'queued') {
                        $res     = 'mp.registration.closed';
                        $success = true;
                    } else {
                        $success = true;
                        $t       = array_merge($t, $res);
                        $res     = 'queued';
                    }
                    break;
                    
                case 'register':
                    // Check if request is to apply ticket
                    $is_ticket = $args['use_ticket'] ?? false;
    
                    // Check LGA limits server side
                    $lga_msg     = $th->lgaLimConflict($t, $u, false, $is_ticket);
                    if(is_string($lga_msg)) {
                        $res = $lga_msg;
                        break;
                    }                 

                    // This returns an error string or tournament
                    $res = $th->regRebuyCommon('register', $t, 'reg', $u->getId(), $args);

                    if(in_array($res['status'], ['ok', 'queue_yes_no'])) {
                        $success = true;
                    }

                    if (isset($th->reg_sums)) {
                        $t['wager_sum'] = $th->reg_sums['wager_sum'];
                        $t['dep_sum'] = $th->reg_sums['dep_sum'];
                    }

                    $res = $res['status'] == 'queue_yes_no' ? $res['status'] : $res['msg'];
                    break;
                    
                case 'rebuy':
                    $e = $th->entryByTidUid($args['id'], $u->getId());

                    if(!$e){
                        return $this->fail('Can\'t find tournament entry');
                    }

                    $entry_balance = $e['cash_balance']; //old balance
                    // This returns the New balance, false or error string
                    $res = $th->regRebuyCommon('rebuy', $e['id'], 'rebuy', $u->getId());
                    if($res['status'] == 'ok') {
                        $success = true;
                        $entry_balance = $res['entry_balance']; // new balance
                    } 

                    $res = $res['msg'];
                    break;

                case 'unregister':

                    $e = $th->entryByTidUid($t['id'], $u->getId());
                    $in_progr = $th->inProgress($t);

                    // This returns false or the tournament entry
                    $res = $th->cancelEntry($e, $u, $t, true, $in_progr);
                    
                    if($res === false){
                        $res = 'err.unknown';
                    }else if(is_array($res)){
                        $res = 'mp.unregister.body.success';
                        $success = true;
                    }
                    break;
            }

            $t['result']  = $res;
            $t['success'] = $success;
            $t['entry_balance'] = $entry_balance;
            
            return $t;
        }

        return $this->fail('No action in arguments.');
        
    }
}
