<?php

declare(strict_types = 1);

return [
  'route' => [
      // The prefix for routes; do NOT use a leading slash!
      'prefix' => 'graphql',

      // The controller/method to use in GraphQL request.
      // Also supported array syntax: `[\Rebing\GraphQL\GraphQLController::class, 'query']`
      'controller' => \Rebing\GraphQL\GraphQLController::class . '@query',

      // Any middleware for the graphql route group
      // This middleware will apply to all schemas
      'middleware' => [],

      // Additional route group attributes
      //
      // Example:
      //
      // 'group_attributes' => ['guard' => 'api']
      //
      'group_attributes' => [],
  ],

  // The name of the default schema
  // Used when the route group is directly accessed
  'default_schema' => 'default',

  'batching' => [
      // Whether to support GraphQL batching or not.
      // See e.g. https://www.apollographql.com/blog/batching-client-graphql-queries-a685f5bcd41b/
      // for pro and con
      'enable' => true,
  ],

  // The schemas for query and/or mutation. It expects an array of schemas to provide
  // both the 'query' fields and the 'mutation' fields.
  //
  // You can also provide a middleware that will only apply to the given schema
  //
  // Example:
  //
  //  'schemas' => [
  //      'default' => [
  //          'controller' => MyController::class . '@method',
  //          'query' => [
  //              App\GraphQL\Queries\UsersQuery::class,
  //          ],
  //          'mutation' => [
  //
  //          ]
  //      ],
  //      'user' => [
  //          'query' => [
  //              App\GraphQL\Queries\ProfileQuery::class,
  //          ],
  //          'mutation' => [
  //
  //          ],
  //          'middleware' => ['auth'],
  //      ],
  //      'user/me' => [
  //          'query' => [
  //              App\GraphQL\Queries\MyProfileQuery::class,
  //          ],
  //          'mutation' => [
  //
  //          ],
  //          'middleware' => ['auth'],
  //      ],
  //  ]
  //
  'schemas' => [
      // Default to be used in the front end code, does not require an API token but often
      // a valid session, ie user needs to be logged in.
      'default' => [
        'query' => [
          'user'                       => 'App\GraphQL\Query\UserQuery',
          //                'login'                      => 'App\GraphQL\Query\LoginQuery',
          'logout'                     => 'App\GraphQL\Query\LogoutQuery',
          'userssettings'              => 'App\GraphQL\Query\UsersSettingsQuery',
          'tournament'                 => 'App\GraphQL\Query\TournamentQuery',
          'tournaments'                => 'App\GraphQL\Query\TournamentsQuery',
          'tournamententries'          => 'App\GraphQL\Query\TournamentEntriesQuery',
          'localizer'                  => 'App\GraphQL\Query\LocalizerQuery',
          //                'registrationdata'           => 'App\GraphQL\Query\RegistrationDataQuery',
          //                'microgames'                 => 'App\GraphQL\Query\MicroGamesQuery',
          'tournamentsfilter'          => 'App\GraphQL\Query\TournamentsFilterQuery',
          //                'trophy'                     => 'App\GraphQL\Query\TrophyQuery',
          //                'experience'                 => 'App\GraphQL\Query\ExperienceQuery',
          //                'history'                    => 'App\GraphQL\Query\HistoryQuery',
          //                'rtp'                        => 'App\GraphQL\Query\RtpQuery',
          //                'bonusentry'                 => 'App\GraphQL\Query\BonusEntryQuery',
          'bonustype'                  => 'App\GraphQL\Query\BonusTypeQuery',
          //                'achievements'               => 'App\GraphQL\Query\AchievementsQuery',
          //                'rewards'                    => 'App\GraphQL\Query\RewardsQuery',
          'country'                    => 'App\GraphQL\Query\CountryQuery',
          //                'translate'                  => 'App\GraphQL\Query\TranslateQuery',
          //                'game'                       => 'App\GraphQL\Query\GameQuery',
          'games'                      => 'App\GraphQL\Query\GamesQuery',
          'gameurl'                    => 'App\GraphQL\Query\GameUrlQuery',
          'pageurl'                    => 'App\GraphQL\Query\PageUrlQuery',
          'tournamenthowitworks'       => 'App\GraphQL\Query\TournamentHowitworksQuery',
          'mobilebosheader'            => 'App\GraphQL\Query\MobileBosHeaderQuery',
          'tournamentthumbnailpattern' => 'App\GraphQL\Query\TournamentThumbnailPatternQuery',
          'tournamentchat'             => 'App\GraphQL\Query\TournamentChatQuery',
          'tournamentscanregister'     => 'App\GraphQL\Query\TournamentsCanRegisterQuery',
          'languages'                  => 'App\GraphQL\Query\LanguageQuery',
          'config'                     => 'App\GraphQL\Query\ConfigQuery',
          'geoiplanguage'              => 'App\GraphQL\Query\GeoIPLanguageQuery',
          'checkbattleticket'          => 'App\GraphQL\Query\CheckBattleTicketQuery',
          'servertimezone'             => 'App\GraphQL\Query\ServerTimeZoneQuery',
          'currencies'                 => 'App\GraphQL\Query\CurrencyQuery',
          'realitycheckpopup'          => 'App\GraphQL\Query\RealityCheckPopupQuery',
          'realitychecksetup'          => 'App\GraphQL\Query\RealityCheckSetupQuery',
          'realitycheck'               => 'App\GraphQL\Query\RealityCheckQuery',
          'battlereminderstrip'        => 'App\GraphQL\Query\BattleReminderStripQuery',
          'global'                     => 'App\GraphQL\Query\GlobalQuery',
          'pager'                      => 'App\GraphQL\Query\PagerQuery',
          'licensecommonparameters'    => 'App\GraphQL\Query\LicenseCommonParametersQuery',
          'licensingstrip'             => 'App\GraphQL\Query\LicensingStripQuery'
        ],
        'mutation' => [
            //                  'userregistration'   => 'App\GraphQL\Mutation\UserRegistrationMutation',
            //                  'favorite'           => 'App\GraphQL\Mutation\FavoriteMutation',
            'tournament'                    => 'App\GraphQL\Mutation\TournamentMutation',
            'tournamenthowitworksmutation'  => 'App\GraphQL\Mutation\TournamentHowitworksMutation',
            //                'user'                          => 'App\GraphQL\Mutation\UserMutation',
            'tournamentchatmutation'        => 'App\GraphQL\Mutation\TournamenChatMessageMutation',
            'adduntranslatedstringmutation' => 'App\GraphQL\Mutation\AddUntranslatedStringMutation',
            'setbattlealiasmutation'        => 'App\GraphQL\Mutation\SetBattleAliasMutation',
            'setrealitycheck'               => 'App\GraphQL\Mutation\SetRealityCheckMutation',
            'locklimit'                     => 'App\GraphQL\Mutation\LockLimitMutation',
        ],
          // Laravel HTTP middleware
          'middleware' => ['graphql.web']
      ],
      // Needs an API token.
      //*
      'api'     => [
        'query'    => [
            //                'users' => 'App\GraphQL\Query\UsersQuery'
        ],
        'mutation' => [
            //'updateUserEmail' => 'App\GraphQL\Query\UpdateUserEmailMutation'
        ]
      ]
      //*/
  ],

  // The global types available to all schemas.
  // You can then access it from the facade like this: GraphQL::type('user')
  //
  // Example:
  //
  // 'types' => [
  //     App\GraphQL\Types\UserType::class
  // ]
  //
  'types' => array(
    'CommonResultSuccess'        => 'App\GraphQL\Type\CommonResultSuccessType',
    'User'                       => 'App\GraphQL\Type\UserType',
    //        'LoginQuery'                 => 'App\GraphQL\Type\LoginQueryType',
    'UsersSettings'              => 'App\GraphQL\Type\UsersSettingsType',
    //        'Trophy'                     => 'App\GraphQL\Type\TrophyType',
    //        'Response'                   => 'App\GraphQL\Type\ResponseType',
    'Tournament'                 => 'App\GraphQL\Type\TournamentType',
    'TournamentsWithMeta'        => 'App\GraphQL\Type\TournamentsWithMetaType',
    'TournamentEntry'            => 'App\GraphQL\Type\TournamentEntryType',
    'LocalizedString'            => 'App\GraphQL\Type\LocalizedStringType',
    'LocalizedStringsConnection' => 'App\GraphQL\Type\LocalizedStringsConnectionType',
    //        'RegistrationData'           => 'App\GraphQL\Type\RegistrationDataType',
    //        'MicroGames'                 => 'App\GraphQL\Type\MicroGamesType',
    'TournamentsFilter'          => 'App\GraphQL\Type\TournamentsFilterType',
    //        'Experience'                 => 'App\GraphQL\Type\ExperienceType',
    'BonusEntry'                 => 'App\GraphQL\Type\BonusEntryType',
    'BonusType'                  => 'App\GraphQL\Type\BonusTypeType',
    //        'History'                    => 'App\GraphQL\Type\HistoryType',
    //        'Rtp'                        => 'App\GraphQL\Type\RtpType',
    //        'Achievements'               => 'App\GraphQL\Type\AchievementsType',
    //        'Rewards'                    => 'App\GraphQL\Type\RewardsType',
    //        'UserActions'                => 'App\GraphQL\Type\UserActionsType',
    'Country'                    => 'App\GraphQL\Type\CountryType',
    'Translate'                  => 'App\GraphQL\Type\TranslateType',
    //        'Favorite'                   => 'App\GraphQL\Type\FavoriteType',
    'Game'                       => 'App\GraphQL\Type\GameType',
    'GameUrl'                    => 'App\GraphQL\Type\GameUrlType',
    'PageUrl'                    => 'App\GraphQL\Type\PageUrlType',
    'TournamentHowitworks'       => 'App\GraphQL\Type\TournamentHowitworksType',
    'MobileBosHeader'            => 'App\GraphQL\Type\MobileBosHeaderType',
    'TournamentThumbnailPattern' => 'App\GraphQL\Type\TournamentThumbnailPatternType',
    'TournamentChatMessage'      => 'App\GraphQL\Type\TournamentChatMessageType',
    //        'UserRegistration'           => 'App\GraphQL\Type\UserRegistrationType',
    'TournamentsCanRegister'     => 'App\GraphQL\Type\TournamentsCanRegisterType',
    'Language'                   => 'App\GraphQL\Type\LanguageType',
    'Config'                     => 'App\GraphQL\Type\ConfigType',
    'Currency'                   => 'App\GraphQL\Type\CurrencyType',
    'RealityCheck'               => 'App\GraphQL\Type\RealityCheckType',
    'RealityCheckButton'         => 'App\GraphQL\Type\RealityCheckButtonType',
    'RealityCheckMessageData'    => 'App\GraphQL\Type\RealityCheckMessageDataType',
    'RealityCheckPopup'          => 'App\GraphQL\Type\RealityCheckPopupType',
    'RealityCheckSetup'          => 'App\GraphQL\Type\RealityCheckSetupType',
    'CheckBattleTicket'          => 'App\GraphQL\Type\CheckBattleTicketType',
    'Global'                     => 'App\GraphQL\Type\GlobalType',
    'Pager'                      => 'App\GraphQL\Type\PagerType',
    'PagerTitles'                => 'App\GraphQL\Type\PagerTitlesType',
    'LicenseCommonParameters'    => 'App\GraphQL\Type\LicenseCommonParametersType',
    'LicensingStrip'             => 'App\GraphQL\Type\LicensingStripType',
    'LicensingStripRgButton'     => 'App\GraphQL\Type\LicensingStripRgButtonType',
    'LimitResult'                => 'App\GraphQL\Type\LimitResultType',
  ),

  // The types will be loaded on demand. Default is to load all types on each request
  // Can increase performance on schemes with many types
  // Presupposes the config type key to match the type class name property
  'lazyload_types' => false,

  // This callable will be passed the Error object for each errors GraphQL catch.
  // The method should return an array representing the error.
  // Typically:
  // [
  //     'message' => '',
  //     'locations' => []
  // ]
  'error_formatter' => [\Rebing\GraphQL\GraphQL::class, 'formatError'],

  /*
   * Custom Error Handling
   *
   * Expected handler signature is: function (array $errors, callable $formatter): array
   *
   * The default handler will pass exceptions to laravel Error Handling mechanism
   */
  'errors_handler' => [\Rebing\GraphQL\GraphQL::class, 'handleErrors'],

  /*
   * Options to limit the query complexity and depth. See the doc
   * @ https://webonyx.github.io/graphql-php/security
   * for details. Disabled by default.
   */
  'security' => [
    'query_max_complexity' => null,
    'query_max_depth' => null,
    'disable_introspection' => env('DISABLE_INTROSPECTION', true),
  ],

  /*
   * You can define your own pagination type.
   * Reference \Rebing\GraphQL\Support\PaginationType::class
   */
  'pagination_type' => \Rebing\GraphQL\Support\PaginationType::class,

  /*
   * You can define your own simple pagination type.
   * Reference \Rebing\GraphQL\Support\SimplePaginationType::class
   */
  'simple_pagination_type' => \Rebing\GraphQL\Support\SimplePaginationType::class,

  /*
   * Config for GraphiQL (see (https://github.com/graphql/graphiql).
   */
  'graphiql' => [
    'prefix' => 'graphiql', // Do NOT use a leading slash
    'controller' => \Rebing\GraphQL\GraphQLController::class . '@graphiql',
    'middleware' => [],
    'view' => 'graphql::graphiql',
    'display' => env('ENABLE_GRAPHIQL', false),
  ],

  /*
   * Overrides the default field resolver
   * See http://webonyx.github.io/graphql-php/data-fetching/#default-field-resolver
   *
   * Example:
   *
   * ```php
   * 'defaultFieldResolver' => function ($root, $args, $context, $info) {
   * },
   * ```
   * or
   * ```php
   * 'defaultFieldResolver' => [SomeKlass::class, 'someMethod'],
   * ```
   */
  'defaultFieldResolver' => null,

  /*
   * Any headers that will be added to the response returned by the default controller
   */
  'headers' => [],

  /*
   * Any JSON encoding options when returning a response from the default controller
   * See http://php.net/manual/function.json-encode.php for the full list of options
   */
  'json_encoding_options' => 0,

  /*
   * Automatic Persisted Queries (APQ)
   * See https://www.apollographql.com/docs/apollo-server/performance/apq/
   *
   * Note 1: this requires the `AutomaticPersistedQueriesMiddleware` being enabled
   *
   * Note 2: even if APQ is disabled per configuration and, according to the "APQ specs" (see above),
   *         to return a correct response in case it's not enabled, the middleware needs to be active.
   *         Of course if you know you do not have a need for APQ, feel free to remove the middleware completely.
   */
  'apq' => [
      // Enable/Disable APQ - See https://www.apollographql.com/docs/apollo-server/performance/apq/#disabling-apq
      'enable' => env('GRAPHQL_APQ_ENABLE', false),

      // The cache driver used for APQ
      'cache_driver' => env('GRAPHQL_APQ_CACHE_DRIVER', config('cache.default')),

      // The cache prefix
      'cache_prefix' => config('cache.prefix') . ':graphql.apq',

      // The cache ttl in seconds - See https://www.apollographql.com/docs/apollo-server/performance/apq/#adjusting-cache-time-to-live-ttl
      'cache_ttl' => 300,
  ],

  /*
   * Execution middlewares
   */
  'execution_middleware' => [
    \Rebing\GraphQL\Support\ExecutionMiddleware\ValidateOperationParamsMiddleware::class,
    // AutomaticPersistedQueriesMiddleware listed even if APQ is disabled, see the docs for the `'apq'` configuration
    \Rebing\GraphQL\Support\ExecutionMiddleware\AutomaticPersistedQueriesMiddleware::class,
    \Rebing\GraphQL\Support\ExecutionMiddleware\AddAuthUserContextValueMiddleware::class,
    // \Rebing\GraphQL\Support\ExecutionMiddleware\UnusedVariablesMiddleware::class,
  ],
  'cached_operations' => [
  ],
];
