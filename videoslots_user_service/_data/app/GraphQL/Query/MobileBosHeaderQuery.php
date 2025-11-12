<?php

namespace App\GraphQL\Query;

use GraphQL\Type\Definition\Type;
use App\GraphQL\WebPhiveQuery;
use App\Repositories\HelperRepository;
use Rebing\GraphQL\Support\Facades\GraphQL;


class MobileBosHeaderQuery extends WebPhiveQuery
{
    protected $attributes = [
        'name' => 'mobilebosheader'
    ];

    public function type(): Type
    {
        return GraphQL::type('MobileBosHeader');
    }

    public function args(): array
    {
        return [
            'lang'        => [
                'name' => 'lang',
                'type' => Type::nonNull(Type::string())
            ]
        ];
    }

    /**
     * Resolves the MobileBosHeaderQuery.
     * 
     * @param type $root
     * @param type $args
     * @return array
     */
    public function resolve($root, $args)
    {
        $base_url = phive()->getSetting('full_domain');
        $folder   = phive('Filer')->getSetting('UPLOAD_PATH_URI');
        // The Vue site want this without the slash at the beginning, but the old site still relies on it.
        $folder = ltrim($folder, '/');
        
        $chat_link = (new HelperRepository)->getBetween(phive()->getSetting('kayako_url'), "window.open('", "', 'livechatwin', 'toolbar=0,location=0,directories=0,status=1,menubar=0,scrollbars=0,resizable=1,width=600,height=680');");

        // For now use a hardcoded filename
        $link_to_logo = $folder . '/vs-battleofslots-logo.png';
        $cancel_link  = phive()->getSetting('full_domain');  // For now, this goes back to the homepage.

        return [
            'chat_link'    => $chat_link,
            'link_to_logo' => $link_to_logo,
            'cancel_link'  => $cancel_link,
        ];
    }



}
