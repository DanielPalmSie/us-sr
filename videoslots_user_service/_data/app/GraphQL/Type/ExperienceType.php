<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class ExperienceType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Experience',
        'description' => "User's experience"
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'xp_points'     => ['type' => Type::string(), 'description' => 'Experience points'],
            'xp_prior'      => ['type' => Type::string(), 'description' => 'Experience prior'],
            'xp_next'       => ['type' => Type::string(), 'description' => 'Experience next'],
            'progress'      => ['type' => Type::string(), 'description' => 'Experience progress']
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
