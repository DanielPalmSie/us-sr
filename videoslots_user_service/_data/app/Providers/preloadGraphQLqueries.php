<?php

/**
 * This file needs to be kept in sync with the one inside Vue when we change one of those queries
 * in this way the preloaded data will be exactly the same that we expect in Vue when not using the preload approach.
 * This needs to be done until we completely switch to the preload approach, after that the Vue part can be removed.
 */

return [
    'userQuery' => '
        query FetchUser {
        user:user (
            action:"get_current"
        ){
            id
            username
            alias
            firstname
            email
            currency
            balance
            bos_balance
            bonus_code   
            bonus_balance
            ws_session_id
            country
            preferred_lang
            winloss
            users_settings {
                setting
                value
            }
        }
        bonuses: bonustype {
            id
            bonus_name
            bonus_code
            bonus_type
            expire_time
            deposit_limit
            reward
        }   
    }
    ',

    'localizationSettings' => 'query FetchLocalizationSettings {
        languages: languages {
            language
            light
            selectable
        }   
        currencies: currencies {
            code
            multiplier
            symbol
            countries
            mod
            legacy
        },
        countries: country {
            language
            country
            name
            subdomain
            setlocale
            currency
            langtag
        },
        geoiplanguage: geoiplanguage {
            country
            language
            redirect
        },
        global: global {
            domain
            full_domain
            default_language
            localized_strings_connection_tags {
                tag
            }
        }
        licensecommonparameters: licensecommonparameters {
            jurisdiction
            display_rg_buttons
        }
    }',

    'localizerQuery' => "query FetchLocalizer(
        \$lang: String!
        \$tags: [String]
        \$skeletonTag: [String]
        \$skeletonAliases: [String]
    ) {
        localizer: localizer(
            tags: \$tags,
            lang: \$lang
        ) {
            alias
            value 
        },
        skeletonLocalizer: localizer(
          tags:\$skeletonTag,
          lang: \$lang,
          aliases: \$skeletonAliases
        ){
          alias
          value	
        }
    }"

];
