<?php

namespace App\Repositories;

use Log;

class GlobalRepository extends WebPhiveRepository
{
    // common global variable that are needed on Vue
    public function getGlobals() {
        $localizerRepo = new LocalizerRepository();

        return [
            'domain' => phive()->getSetting('domain'),
            'full_domain' => phive()->getSetting('full_domain'),
            'default_language' => phive('Localizer')->getDefaultLanguage(),
            'localized_strings_connection_tags' => $localizerRepo->getAllLocalizationTags(),
        ];
    }
}
