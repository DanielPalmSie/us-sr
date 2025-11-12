<?php

namespace App\GraphQL\Mutation;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveMutation;
use App\Models\LocalizedStringsConnection;
use Rebing\GraphQL\Support\Facades\GraphQL;


class AddUntranslatedStringMutation extends WebPhiveMutation
{
    protected $attributes = [
        'name' => 'adduntranslatedstringmutation'
    ];

    public function type(): Type
    {
        return GraphQL::type('LocalizedString');
    }

    public function args(): array
    {
        return [
            'alias'    => [
                'name' => 'alias',
                'type' => Type::nonNull(Type::string()),
            ],
            'language'    => [
                'name' => 'language',
                'type' => Type::nonNull(Type::string()),
            ],
            'tag'    => [
                'name' => 'tag',
                'type' => Type::string(),
            ]
        ];
    }

    /**
     * Adds an untranslated string simply by calling the ttag() function from phive.
     *
     * @param type $root
     * @param type $args
     * @return array
     */
    public function resolve($root, $args)
    {
        $string = ttag($args['alias'], $args['tag'] ,$args['language']);

        // ttag() will only add the tag if the string does not exists at all.
        // If the string has translations, but is not tagged, we need to tag it here.
        $tag = LocalizedStringsConnection::firstOrCreate([
                    'target_alias' => $args['alias'],
                    'tag'          => $args['tag'],
                    'bonus_code'   => 0
        ]);
        
        $res = \DB::table('localized_strings')
                    ->where('localized_strings.language', $args['language'])
                    ->where('localized_strings.alias', $args['alias'])
                    ->select('localized_strings.alias', 'localized_strings.value', 'localized_strings.language')->get()->toArray();
        
        return $res[0];
    }
}




