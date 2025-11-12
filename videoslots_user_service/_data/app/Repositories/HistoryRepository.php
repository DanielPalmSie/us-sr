<?php
/**
 * Repositories namespace
 * 
 * @api 
 * @category Repositories
 * @package  App\Repositories
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use App\Models\GameTagCon;
use App\Models\LocalizedString;
use Carbon\Carbon;

/**
 * HistoryRespository
 * 
 * @api 
 * @category Repositories
 * @package  App\Repositories
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class HistoryRepository extends WebPhiveRepository
{

    /**
     * Get User transactions
     *
     * @param \Cashier $cashier Cashier object
     * @param \DbUser  $user    User Object
     * 
     * @return Array
     */
    public static function getTransactions($cashier, $user) 
    {
        $result  = $cashier->getUserTransactions($user);

        return $result;
    }

    /**
     * Get withdrawals
     *
     * @param \Cashier $cashier   Cashier object
     * @param \DbUser  $user      User Object
     * @param String   $startDate Timestamp
     * 
     * @return Array
     */
    public static function getWithdrawals($cashier, $user, $startDate) 
    {
        $result = $cashier->getWithdrawalsInPeriod($user->userId, $startDate);
 
        return $result;
    }

    /**
     * Get withdrawals
     *
     * @param \Cashier $cashier Cashier object
     * @param \DbUser  $user    User Object
     * @param Int      $page    Number of the page
     * @param Int      $limit   Limit of results
     * 
     * @return Array
     */
    public static function getPendings($cashier, $user, $page, $limit) 
    {
        $page     = empty($page) ? 1 : (int)$page;
        $limit    = 'LIMIT '.(($page - 1) * $limit).",$limit";
        $result   = $cashier->getPendingsUser($user->userId, " = 'pending' ");
    
        return $result;
    }

    /**
     * Get deposits
     *
     * @param \Cashier $cashier Cashier object
     * @param \DbUser  $user    User Object
     * @param Int      $page    Number of the page
     * @param Int      $limit   Limit of results
     * @param String   $from    From where to query
     * 
     * @return Array
     */
    public static function getDeposits(
        $cashier, 
        $user, 
        $page, 
        $limit, 
        $from = '2011-01-01'
    ) {
        $page     = empty($page) ? 1 : (int)$page;
        $limit    = 'LIMIT '.(($page - 1) * $limit).",$limit";
        $result   = $cashier->getDeposits(
            $from, 
            phive()->hisNow(), 
            $user->userId, 
            '', 
            false, 
            $limit
        );
    
        return $result;
    }

    /**
     * Get Everything
     *
     * @param \Cashier $cashier   Cashier object
     * @param \DbUser  $user      User Object
     * @param Int      $page      Number of the page
     * @param Int      $limit     Limit of results
     * @param String   $startDate Timestamp
     * @param String   $from      From where to query
     * 
     * @return Array
     */
    public static function getEverything(
        $cashier, 
        $user, 
        $page, 
        $limit,
        $startDate, 
        $from = '2011-01-01'
    ) {
        $withdrawals  = self::getWithdrawals($cashier, $user, $startDate);
        $transactions = self::getTransactions($cashier, $user);
        $pendings     = self::getPendings($cashier, $user, $page, $limit);
        $deposits     = self::getDeposits($cashier, $user, $page, $limit, $from);

        $result   = array_merge($withdrawals, $pendings, $deposits, $transactions);
        $result   = phive()->sort2d($everything, 'timestamp', 'desc');
    
        return $result;
    }

    /**
     * Get Orchestrator
     *
     * @param String   $action    Action t oexecute
     * @param \Cashier $cashier   Cashier object
     * @param \DbUser  $user      User Object
     * @param Int      $page      Number of the page
     * @param Int      $limit     Limit of results
     * @param String   $startDate Timestamp
     * @param String   $from      From where to query
     * 
     * @return Array
     */
    public static function orchestrator(
        $action,
        $cashier, 
        $user, 
        $page, 
        $limit,
        $startDate, 
        $from = '2011-01-01'
    ) {
        if ($action === 'withdrawals') {
            $result = self::getWithdrawals($cashier, $user, $startDate);
        }

        if ($action === 'transactions') {
            $result = self::getTransactions($cashier, $user); 
        }

        if ($action === 'pendings') {
            $result = self::getPendings($cashier, $user, $page, $limit); 
        }

        if ($action === 'deposits') {
            $result = self::getDeposits($cashier, $user, $page, $limit, $from); 
        }

        if ($action === 'all') {
            $result = self::getDegetEverything(
                $action,
                $cashier, 
                $user, 
                $page, 
                $limit,
                $startDate, 
                $from
            ); 
        }

        return $result;
    }
}
