<?php

namespace App\Repositories;

use App\Models\UsersSettings;


class UsersSettingsRepository extends WebPhiveRepository
{

    /**
     *
     * @param int $user_id
     * @return array
     */
    public function getWhitelistedSettings($user_id)
    {
        $whitelist = (new UsersSettings())->whitelist;

        return cu($user_id)->getSettingsIn($whitelist);
    }
}

