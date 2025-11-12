<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use Rebing\GraphQL\Support\Facades\GraphQL;


class PageUrlQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'pageurl'
    ];

    public function type(): Type
    {
        return GraphQL::type('PageUrl');
    }

    public function args(): array
    {
        return [
            'lang'          => [
                'name' => 'lang',
                'type' => Type::nonNull(Type::string())
            ],
            'page_alias'      => [
                'name' => 'page_alias',
                'type' => Type::nonNull(Type::string())
            ],
            'type'          => [
                'name' => 'type',
                'type' => Type::nonNull(Type::string())
            ]
        ];
    }

    /**
     * Resolves the PageUrlQuery.
     *
     * @param type $root
     * @param type $args
     * @return string
     */
    public function resolve($root, $args)
    {
        if(!isset($args['page_alias']) || $args['page_alias'] != 'game-history') {
            $this->fail("Currently only the page 'game-history' is supported");
        }

        $mobile = '';
        if($args['type'] == 'mobile') {
            $mobile = '/mobile';
        }

        $language = '';
        if($args['lang'] != 'en') {
            $language = "/{$args['lang']}";
        }

        $username = cu()->getAttribute('username');

        $url = phive()->getSiteUrl() . $language . $mobile . '/account/' . $username . '/' . $args['page'];

        $result['url'] = $url;

        return $result;
    }

}
