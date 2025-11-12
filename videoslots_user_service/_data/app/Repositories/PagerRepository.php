<?php

namespace App\Repositories;


class PagerRepository extends WebPhiveRepository
{
    private $pager;

    private $page;
    private $page_settings;
    private $all_pages;

    public function __construct($path = null) {
        parent::__construct();

        $this->pager = phive('Pager');

        // when coming from graphql the path will be passed, when going directly into laravel we shuold get it from the request.
        $path = $path ?? request()->getPathInfo(); // full path - TODO Can we use this directly and match on "cached_path" ???

        $pathAsArray = $this->setLanguageOnLocalizer($path);

        $page_id = $this->pager->getPageFromDir($pathAsArray);
        $this->arguments = $this->pager->arguments;
        $this->page = $this->pager->getEntry($page_id);
        $this->page_settings = collect($this->pager->getSettings($page_id));

        $this->all_pages = collect($this->pager->getHierarchy());
    }

    private function getSetting($key) {
        return $this->page_settings->where('name',$key)->first();
    }

    /**
     * Meta - <title>My awesome title</title>
     * Return the title set for the page - htmlspecialchars of getPotentialString of the string
     * @return mixed|string
     */
    public function getTitle()
    {
        $title = $this->getSetting('title');
        $title = $title ? htmlspecialchars( $this->localizer->getPotentialString( $title['value'] ) ) : phive()->getSetting('domain');
//        return "<title>$title</title>";
        return $title;
    }

    /**
     * Meta - <meta name="description" content="my beatiful description" />
     * Return the description set for the page - htmlspecialchars of getPotentialString of the string
     * @return mixed|string
     */
    public function getDescription()
    {
        $description = $this->getSetting('description');
        $description = $description ? htmlspecialchars( $this->localizer->getPotentialString( $description['value'] ) ) : '';
//        return "<meta name='description' content='$description' />";
        return $description;
    }

    /**
     * Meta - <meta name="keywords" content="my, special, keywords, are the best" />
     * Return the keywords sets for the page
     * @return mixed|string
     */
    public function getKeywords()
    {
        $keywords = $this->getSetting('keywords');
//        return "<meta name='keywords' content='$keywords' />";
        return $keywords['value'];
    }

    /**
     * This return a list of all the titles that needs to be displayed when changing page on client side
     * using this on vue router level.
     * ['path'=>'title', ....]
     * @return static
     */
    public function getTitles() {
        // special fix for having the proper cached_path on the root element "/" instead of "/."
        $this->all_pages->transform(function($page) {
            if($page['alias'] === '.') {
                $page['cached_path'] = '/';
            }
            return $page;
        });


        // TODO filter only the usefull routes (Ex. remove all the admin ones, like in the saveSitemap method)
        $filteredPages = $this->all_pages->filter(function($page){
            return strpos($page['cached_path'], 'admin') === false;
        })->values();

        // cannot return something like $path=>$title cause graphQL doesn't support dynamic keys, so i'm returning an array with 2 values
//        return $this->all_pages->map(function($item) {
        return $filteredPages->map(function($item) {
            $title = $item['title'] ? htmlspecialchars( $this->localizer->getPotentialString( $item['title']) ) : phive()->getSetting('domain');
            return [
                'title'=>$title,
                'path'=>$item['cached_path']
            ];
        });
    }

    public function getAllMeta() {
        return [
            'title' => $this->getTitle(),
            'description' => $this->getDescription(),
            'keywords' => $this->getKeywords(),
            'titles' => $this->getTitles(),
        ];
    }
}