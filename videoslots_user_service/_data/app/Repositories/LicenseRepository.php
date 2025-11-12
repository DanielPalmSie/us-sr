<?php

namespace App\Repositories;

/**
 * Class LicenseRepository
 *
 * The current Jurisdiction if the user is logged in is always related to the user->country,
 * if logged out we check for the language (if forced in the url), otherwise we will use the country from the user IP.
 *
 * Notes on some Phive methods used in this class:
 * - lic('functionName', [params]) :
 *   will check in the current Jurisdiction file (Ex. SE.php) if a function with that name exist and return the values, else return false
 * - phive('Licensed')->functionName(params)
 *   will call the functions on the generic Licensed class.
 *
 * Particular cases:
 * "getLicSetting" if called from "phive('Licensed')" return common setting, if called from "lic()" will return the value under the "SE" array inside the settings
 *
 * @package App\Repositories
 */
class LicenseRepository extends WebPhiveRepository
{
    private $user;

    public function __construct()
    {
        parent::__construct();

        $this->user = cu();
    }

    public function getLicensingStrip($img_type = 'black')
    {
        return lic('getBaseGameParams', [$this->user, $img_type]);
    }

    public function getCommonParameters()
    {
        return [
            'display_rg_buttons' => lic('showBosLicensingStripInLobby'),
            'display_rg_buttons_in_game' => lic('showBosLicensingStripInGame'),
            'jurisdiction' => licJur($this->user), // logged in -> user country | logged out -> it uses getLicCountry behind the scene to cover for special cases (Ex. lang "/sv" will return SE) /Paolo
        ];
    }
}