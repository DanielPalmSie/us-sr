<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use GraphQL\Type\Definition\ScalarType;
use Rebing\GraphQL\Support\Type as GraphQLType;

class HistoryType extends GraphQLType
{
    protected $attributes = [
        'name' => 'History',
        'description' => "User's history"
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'id'            => ['type' => Type::int(), 'description' => 'Id'],
            'transactions'  => ['type' => Type::string(), 'description' => 'Transactions'],
            'description'   => ['type' => Type::string(), 'description' => 'History Description'],
            'timestamp'     => ['type' => Type::string(), 'description' => 'Timestamp'],            
            'page'          => ['type' => Type::int(),    'description' => 'Number of the page'],
            'limit'         => ['type' => Type::string(), 'description' => 'Limit query'],
            'withdrawals'   => ['type' => Type::string(), 'description' => 'Withdrawals'],
            'pendings'      => ['type' => Type::string(), 'description' => 'Pendings'],
            'deposits'      => ['type' => Type::string(), 'description' => 'Deposits'],
            'everything'    => ['type' => Type::string(), 'description' => 'Everything'],
            'cols'          => ['type' => Type::string(), 'description' => 'Columns'],
            'cols1'         => ['type' => Type::string(), 'description' => 'Columns 1'],
            'wins'          => ['type' => Type::string(), 'description' => 'Wins'],
            'bets'          => ['type' => Type::string(), 'description' => 'Bets'],
            'offs'          => ['type' => Type::string(), 'description' => 'Offs'],
            'amount'        => ['type' => Type::string(), 'description' => 'Amount'],
            'created_at'    => ['type' => Type::string(), 'description' => 'Created at'],
            'finished_at'   => ['type' => Type::string(), 'description' => 'Finished at'],
            'activated_at'  => ['type' => Type::string(), 'description' => 'Activated at'],
            'expire_at'     => ['type' => Type::string(), 'description' => 'Expire at'],
            'status'        => ['type' => Type::string(), 'description' => 'Status'],
            'reward'        => ['type' => Type::string(), 'description' => 'Reward'],
            'rake_percent'  => ['type' => Type::string(), 'description' => 'Rake percent'],
            'mg_id'         => ['type' => Type::string(), 'description' => 'Mg id'],
            'game_name'     => ['type' => Type::string(), 'description' => 'Game name'],
            'tag'           => ['type' => Type::string(), 'description' => 'Tag'],
            'name'          => ['type' => Type::string(), 'description' => 'Name'],
            'url'           => ['type' => Type::string(), 'description' => 'Url'],
            'currency'      => ['type' => Type::string(), 'description' => 'currency'],
            'img'           => ['type' => Type::string(), 'description' => 'img']
        ];
    }

    // If you want to resolve the field yourself, you can declare a method
    // with the following format resolve[FIELD_NAME]Field()
    /*
    protected function resolveEmailField($root, $args)
    {
        return strtolower($root->email);
    }
    * */
}
