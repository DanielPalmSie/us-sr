<?php


namespace App\Repositories;


class RgLimitRepository extends WebPhiveRepository
{
    public function __construct()
    {
        $this->rg_actions = phive('DBUserHandler/RgLimitsActions');
    }

    /**
     * Port of DBUserHandler/actions.php "lock" action
     * Will lock the player for XX days / hours or indefinitely.
     *
     * We are passing $args on "execute" params, as differently from phive we don't have part of the data JSON encoded
     *
     * @param $args
     * @return array
     */
    public function lock($args)
    {
        list($success, $msg) = $this->rg_actions->execute('lock', $args, $args);

        return [
            'success' => $success,
            'msg' => !empty($success) ? $msg : '',
            'error' => empty($success) ? $msg : ''
        ];
    }
}