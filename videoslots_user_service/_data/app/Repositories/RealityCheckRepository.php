<?php

namespace App\Repositories;


class RealityCheckRepository extends WebPhiveRepository
{
    private $user;

    public function __construct()
    {
        parent::__construct();

        $this->user = cu();
//        var_dump($this->getRealityCheckParameters());
//        var_dump($this->getRealityCheckSetupParameters());
    }

    /**
     * This will return the parameters to setup the RC popup logic on FE
     * must be called from Vue only when the user is logged in.
     *
     * Cause on Vue we are using the SPA approach this need to be called/checked in 2 places:
     * - on the initial page load (AppWrapper) for Ex. in SE where the RC is on a global level
     * - on the game mode (BattleOfSlotsGameMode) for any country where RC is needed (this needs to override the global settings, if exist, if the GP provide his own RC implementation)
     *
     * The possible values for $rc_popup_type are:
     * - none (County doesn't have RC)
     * - global (The RC needs to be displayed on any page, SE only for now)
     * - ingame (SE: we need to disable while in game mode our popup; Others: nothing is needed, GP will take care of RC)
     * - videoslots (Our default popup)
     * - redirect (when the time is reached we need to trigger a mutation to store in memory that we need to display the popup and force a page reload after which we will display the popup)
     *
     * @param $gameNetwork TODO probably is better to pass the game and retrieve the network from the game...
     * @param $platform - current detection method on FE is more reliable than the one from phive so we should pass it from there, otherwise it will fallback to phive implementation inside getRcSetting
     * @return array
     */
    public function getRealityCheckParameters($ext_game_name = null, $platform = null)
    {
        if(empty($this->user)) {
            return false;
        }

        $casino = phive('Casino');

        $interval = $casino->startAndGetRealityInterval();
        $player_has_rc_limit = !empty(rgLimits()->getRcLimit($this->user));
        $player_deposit_limit_link = $this->redirectUrlBeforeGamePlay();
        $elapsed_time = lic('rcElapsedTime',[$this->user],$this->user);
        $rc_popup_type = 'none';
        $display_after_redirect = false;

        // interval === false means the country don't have reality check.
        if(phive()->getSetting('ukgc_lga_reality') === true && $interval !== false) {
            // logic from topcommon.php - this work only for SE, for the other countries $elapsed_time is set to 0
            if($elapsed_time > 0) {
                $rc_popup_type = 'global';
            }

            // Need to retrieve the GameNetwork to choose which RC we should use when in game mode
            if(!empty($ext_game_name)) {
                $currentGp = $casino->getGpFromGref($ext_game_name); // Gref (game_ref) refers to "ext_game_name" column
                // TODO add a check if $currentGP is empty... this should never happend in theory...

                $rc_popup_type = $currentGp->getRcPopup($platform, $this->user);

                // check if we need to forcefully display the popup after redirect
                if ($rc_popup_type === 'redirect'){
                    $uid = $this->user->getId();
                    $key =  $uid. 'lic_rc_popup_default' . $_REQUEST['network'];

                    // TODO double check with Antonio if i've extracted/simplified the logic from phive properly /Paolo
                    if(phMgetShard($key, $uid)) {
                        phMdelShard($key, $uid);
                        $display_after_redirect = true;
                    }

                    // Probably we need to set this variable on an extra call when the timer on FE reach the limit before doing the refresh.
                    phMsetShard($key, true, $uid);
                }
            }
        }

        return [
            // user / network related info
            'initialize_rc_popup' => $player_has_rc_limit && $interval !== false, // TODO check if this can be removed and we just use "rc_popup_type", this query is not triggered if the setup query block the user before...
            'check_interval' => $interval, // false = no need for reality check, any other value means it's mandatory to have it. so if !$player_has_rc_limit we need to trigger the setup popup.
            'elapsed_time' => $elapsed_time,
            'rc_popup_type' => $rc_popup_type, // none | global | ingame | redirect | videoslots
            'display_after_redirect' => $display_after_redirect,
            'authorized' => 1,
            'player_deposit_limit_link'=> $player_deposit_limit_link,
        ];

        // TODO winloss need to be fetched when the limit is reached "GetRealityCheckDialogue", not on init... double check if we need to keep it here too in case of redirect logic...
        // TODO this needs to be refactored to use data coming from lic('getRcPopupMessageString', ...) after those changes are merged into phive /Paolo
//        'winloss' => $this->user->mGet('winloss'), // this need to display "win xxx" if > 0 else "lost xxx" + formatted "nfCents" on FE
    }


    /**
     * This will return if we need to display the "Setup popup" to initialize the limit for the user (only first time)
     *
     * @return array
     */
    public function getRealityCheckSetupParameter() {
        if(empty($this->user)) {
            return false;
        }

        $rcConfigValues = lic('getRcConfigs',[], $this->user);
        $interval = phive('Casino')->startAndGetRealityInterval();
        $player_has_rc_limit = !empty(rgLimits()->getRcLimit($this->user));

        return [
            'trigger_setup_popup' => !$player_has_rc_limit && $interval!==false, // $interval === false only for country where rc doesn't exist.
            // config settings, used for first time setup
            'rc_min_interval' => $rcConfigValues['rc_min_interval'],
            'rc_max_interval' => $rcConfigValues['rc_max_interval'],
            'rc_steps' => $rcConfigValues['rc_steps'],
            'rc_default_interval' => $rcConfigValues['rc_default_interval'],
        ];
    }


    /**
     * Save the value passed from the popup, or return the errors localization strings.
     *
     * @param $interval
     * @return bool
     */
    public function setRealityCheckDuration($interval) {
        $interval = abs((int)$interval);
        $response = lic('isValidRealityCheckDuration', [$interval, $return_non_translated = true], $this->user);

        if($response['valid']) {
            rgLimits()->saveLimit($this->user, 'rc', 'na', $interval);
        }
        return $response;
    }

    /**
     * Return all the info needed to display the RC dialog (Message + buttons).
     *
     * Note on the button actions:
     * the URL is needed on the old website, but on Vue is not requested (via graphQL) cause a specific function (based on the action) will handle the redirect
     * this is done cause cause part of the logic for handling the proper URL is on the frontend (language /xx & goBackUrl to mobile-bos)
     * and we can use the vue-router directly (no reload via window.location needed)
     *
     * - continue -> will just close the popup
     * - gameHistory -> send to the old website game-history via window.location + goBackUrl
     * - responsibleGaming -> (SE only alternative to gameHistory) send to the old website responsible-gambling via window.location + goBackUrl
     * - leaveGame -> send back to the tournament main list / game list ???
     *
     * TODO gameHistory & responsibleGaming needs to be changed in the future (on Vue) when user profile is available on newsite.
     *
     * @return array
     */
    public function getRealityCheckPopup() {
        $popupData = lic('getRealityCheck',[$this->user], $this->user); // this accept the $lang as second param ([$this->user,$lang]), but the urls are configured on FE so no need to pass it
        $popupData['loggedIn'] = (bool)$this->user;
        return $popupData;
    }

    /**
     * Check if the user has deposit limits set in db
     *
     */
    public function hasDepositLimits() {
        $user_limit = rgLimits()->getLimit($this->user, 'deposit', 'week');
        if ($user_limit['type'] == 'deposit') {
            return true;
        }
        return false;
    }


    /**
     * Handle logic for "forced limit" (licSetting) in case of user without a "deposit" limit set (database)
     * Get the URL to redirect the user to deposit limit redirection.
     * !!NOTE: the entire rgLimitRepository setup needs to be configured for the 'bos' when we unify it and call query before going to battle-of-slots-game-mode-game
     * @param string $device_type The type of device, e.g., 'mobile' or 'desktop'.
     *
     * @return mixed|string The redirection URL.
     */
    public function redirectUrlBeforeGamePlay($device_type = 'mobile') {
        if (!$this->hasDepositLimits()) {
            return lic('handleRgLimitPopupRedirection', [$this->user, $device_type, 'deposit'], $this->user);
        }
        return '';

    }

}
