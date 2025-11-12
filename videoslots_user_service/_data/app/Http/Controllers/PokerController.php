<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PokerController extends Controller
{
    const TRANSACTION_TYPE_TO_POKER   = 21; // TODO: Maybe make these constants in phive instead?
    const TRANSACTION_TYPE_FROM_POKER = 22;

    protected $userHandler;
    protected $casino;
    protected $casinoCashier;
    protected $currencer;

    public function __construct()
    {
        $this->userHandler   = phive('UserHandler');
        $this->casino        = phive('Casino');
        $this->casinoCashier = phive('CasinoCashier');
        //$this->currencer     = phive('Currencer');
    }

    public function getVerification(Request $request) {
        $username  = $request->get('username', '');
        if (empty($username)) {
            return ['success' => false, 'errors' => ['No username specified.']];
        }

        $password = $request->get('password', '');

        $r = $this->userHandler->simpleValidation($username, $password);

        if (is_object($r)) {
            $r->userId = intval($r->userId);
            $r->data['id'] = intval($r->data['id']);
        }

        return ['success' => is_object($r) ? true : false, 'user' => is_object($r) ? $r : null];
    }

    public function getBalance(Request $request)
    {
        $user_id = $request->get('user_id', '');
        if (empty($user_id)) {
            return ['success' => false, 'errors' => ['No user_id specified.']];
        }

        $user = cu($user_id);
        if (empty($user)) {
            return ['success' => false, 'errors' => ['User not found.']];
        }

        $balance = $user->getBalance();
        $balance_in_EUR = chg($user, "EUR", $balance, 1.00, '');
        return ['success' => true, 'balance' => intval($balance_in_EUR), 'currency' => 'EUR'];
    }

    public function doTransfer(Request $request)
    {
        $user_id  = $request->get('user_id', '');
        if (empty($user_id)) {
            return ['success' => false, 'errors' => ['No user_id specified.']];
        }

        $amount = $request->get('amount', '');
        if ($amount == 0) {
            return ['success' => false, 'errors' => ['No point transferring 0.']];
        }

        $user = cu($user_id);
        if (empty($user)) {
            return ['success' => false, 'errors' => ['User not found.']];
        }

        //$changed_amount = $this->currencer->changeMoney($user->data['currency'], "EUR", $amount, 1.00, '');
        $changed_amount = chg($user, "EUR", $amount, 1.00, '');
        //$changed_amount = $amount;

        $types = $this->casinoCashier->getTransactionTypes();
        if (empty($types)) {
            return ['success' => false, 'errors' => ['Unable to get transaction types.']];
        }

        $result = null;
        if ($amount > 0) {
            $result = $this->casino->changeBalance($user_id, $changed_amount, $types[$this::TRANSACTION_TYPE_FROM_POKER], $this::TRANSACTION_TYPE_FROM_POKER);
        } else {
            $result = $this->casino->changeBalance($user_id, $changed_amount, $types[$this::TRANSACTION_TYPE_TO_POKER], $this::TRANSACTION_TYPE_TO_POKER);
        }

        return ['success' => true, 'result' => [$result]];
    }
}
