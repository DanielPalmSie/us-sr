<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;


class TournamentChatMessageType extends GraphQLType
{
    protected $attributes = [
        'name'        => 'TournamentChatMessage',
        'description' => 'The chat for the tournament'
    ];

    /*
     * Uncomment following line to make the type input object.
     * http://graphql.org/learn/schema/#input-types
     */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'id' => [
                'type'        => Type::string(),
                'description' => 'The unique id of the message' // this is used to remove the messages
            ],
            'user_id' => [
                'type'        => Type::string(),
                'description' => 'The id of the user who posted the message'
            ],
            'firstname' => [
                'type'        => Type::string(),
                'description' => 'The first name of the user who posted the message'
            ],
            'message' => [
                'type'        => Type::string(),
                'description' => 'The chat message'
            ],
            'time' => [
                'type'        => Type::string(),
                'description' => 'The time when the message was posted, in format h:i'
            ],
            'tournament_id' => [
                'type'        => Type::string(),
                'description' => 'The id of the tournamnet this chat belongs to'
            ],
            'wstag' => [
                'type'        => Type::string(),
                'description' => 'The websocket tag'
            ],
            'entry_id' => [
                'type'        => Type::string(),
                'description' => 'The tournamnt entry id'
            ],
            'created_at' => [
                'type'        => Type::string(),
                'description' => 'The timestamp when the message was posted'
            ],
            'only' => [
                'type'        => Type::string(),
                'description' => 'The only user_id for which the message need to be displayed'
            ],
            'success' => [
                'type'        => Type::boolean(),
                'description' => 'The result for the mutation'
            ]
        ];
    }

    public function resolveFirstnameField($root, $args)
    {
        $firstname = $root['firstname'];
        if(is_array($firstname)) {
            $firstname = json_encode($firstname);
        }

        return $firstname;
    }

    public function resolveMessageField($root, $args)
    {
        $message = $root['msg'];
        if(is_array($message)) {
            $message = json_encode($message);
        }
        
        return $message;
    }

    public function resolveTournamentIdField($root, $args)
    {
        return $root['tid'];
    }

    public function resolveTimeField($root, $args)
    {
        return $root['hi'];
    }
}
