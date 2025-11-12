<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Route;

use Rebing\GraphQL\Support\Facades\GraphQL;

use App\Repositories\LocalizerRepository;
use App\Repositories\PagerRepository;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
        // We inject some variables to the view each time VueApp.index is loaded
        // If you need to add more tags for inserting different dynamic meta tags in the header do it in
        // resources/views/VueApp/headerInjections.php
        view()->composer('VueApp.index', function ($view) {
            $localizerRepository = new LocalizerRepository();
            $path = $this->app->request->getRequestUri(); // To include the requested URI in the response
            $pager = new PagerRepository($path); // Language on phive Localizer will be set inside here
            $queries = require('preloadGraphQLqueries.php');

//            $requestLanguage = $this->getRequestLanguage(); // the requested ISO 639-1 lang code if there's any passed in the URL // TODO remove??
            $tags = $localizerRepository->getAllLocalizationTags()->pluck('tag')->toArray(); // localization tags

            // We reuse the GraphQL queries
            $user = GraphQL::queryAndReturnResult($queries['userQuery'])->data;
            $localizationSettings = GraphQL::queryAndReturnResult($queries['localizationSettings'])->data;
            $localizer = GraphQL::queryAndReturnResult(
                $queries['localizerQuery'],
                [ // variables
//                    'lang' => phive('Localizer')->__setLang($requestLanguage), // TODO remove??
                    'lang' => phive('Localizer')->getLanguage(),
                    'tags' => $tags,
                    'skeletonTag' => '',
                    'skeletonAliases' => '',
                ]
            )->data;
            $pagerInfo = $pager->getAllMeta();
            $localizationSettings['pager'] = $pagerInfo; // i want to keep the same structure that we receive from graphQL in Vue for now...

            $view->with('title', $pager->getTitle());
            $view->with('description', $pager->getDescription());
            $view->with('keywords', $pager->getKeywords());
            $view->with('commonAppData', compact("path", "user", "localizationSettings", "localizer"));
        });
        /**
         * When we have the header we are relying on the access token for fetching the session data
         * rather than the PHP session.
         */
            if (!isCli()) {
                phive()->sessionStart(!request()->header('Apikey', false));
            }
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    // -- HELPERS

    // Gets the request language and removes the final slash
    // TODO remove ?? we keep only 1 source of truth for the language inside Phive for now
//    public function getRequestLanguage()
//    {
//        return \Route::current()->parameters['language'] ?? null;
//
//    }
}
