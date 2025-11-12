<?php
namespace App\GraphQL\Type;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Type as GraphQLType;

class AchievementsType extends GraphQLType
{
    protected $attributes = [
        'name' => 'Achievements',
        'description' => "User's achievements"
    ];

    /*
    * Uncomment following line to make the type input object.
    * http://graphql.org/learn/schema/#input-types
    */
    // protected $inputObject = true;

    public function fields(): array
    {
        return [
            'id' => ['type' => Type::int(), 'description' => 'Trophy Id'],
            'type' => ['type' => Type::string(), 'description' => 'Trophy Type'],
            'alias' => ['type' => Type::string(), 'description' => 'Trophy Alias'],
            'threshold' => ['type' => Type::string(), 'description' => 'Threshold'],
            'game_ref' => ['type' => Type::string(), 'description' => 'Game Ref'],
            'award_id' => ['type' => Type::string(), 'description' => 'Award Id'],
            'award_id_alt' => ['type' => Type::string(), 'description' => 'Award Id Alt'],
            'valid_from' => ['type' => Type::string(), 'description' => 'Valid from'],
            'valid_to' => ['type' => Type::string(), 'description' => 'Valid to'],
            'event_id' => ['type' => Type::string(), 'description' => 'Event Id'],
            'finished' => ['type' => Type::string(), 'description' => 'Finished'],
            'headline' => ['type' => Type::string(), 'description' => 'Headline'],
            'image' => ['type' => Type::string(), 'description' => 'Uri'],
            'subtype' => ['type' => Type::string(), 'description' => 'Subtype'],
            'time_period' => ['type' => Type::string(), 'description' => 'Time period'],
            'time_span' => ['type' => Type::string(), 'description' => 'Time span'],
            'in_row' => ['type' => Type::string(), 'description' => 'In row'],
            'category' => ['type' => Type::string(), 'description' => 'Category'],
            'sub_category' => ['type' => Type::string(), 'description' => 'Sub Category'],
            'hidden' => ['type' => Type::string(), 'description' => 'Hidden'],
            'amount' => ['type' => Type::string(), 'description' => 'Amount'],
            'trademark' => ['type' => Type::string(), 'description' => 'Trademark'],
            'repeatable' => ['type' => Type::string(), 'description' => 'Repeatable'],
            'completed_ids' => ['type' => Type::string(), 'description' => 'Completed Ids'],
            'cnt' => ['type' => Type::string(), 'description' => 'Cnt'],
            'user_id' => ['type' => Type::string(), 'description' => 'User id'],
            'progr' => ['type' => Type::string(), 'description' => 'Progr'],
            'evthold' => ['type' => Type::string(), 'description' => 'Evthold'],
            'blocked_countries' => ['type' => Type::string(), 'description' => 'Blocked Countries'],
            'included_countries' => ['type' => Type::string(), 'description' => 'Included Countries']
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
