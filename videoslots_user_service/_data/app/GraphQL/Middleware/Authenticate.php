<?php

namespace App\GraphQL\Middleware;

use GraphQL\Type\Definition\ResolveInfo;
use Rebing\GraphQL\Support\Middleware;
use Illuminate\Contracts\Auth\Factory as Auth;
use Laraphive\Contracts\DBUserHandler\DBUserHandlerInterface;
use Route;

class Authenticate extends Middleware
{
    /**
     * @var \Laraphive\Contracts\DBUserHandler\DBUserHandlerInterface
     */
    private DBUserHandlerInterface $userHandler;

    /**
     * @var \Illuminate\Contracts\Auth\Factory $auth
     */
    private Auth $auth;

    /**
     * Create a new middleware instance.
     *
     * @param \Illuminate\Contracts\Auth\Factory $auth
     * @param \Laraphive\Contracts\DBUserHandler\DBUserHandlerInterface $userHandler
     *
     * @return void
     */
    public function __construct(Auth $auth, DBUserHandlerInterface $userHandler)
    {
        $this->auth = $auth;
        $this->userHandler = $userHandler;
    }

    /**
     * Handle an incoming request.
     */
    public function handle($root, array $args, $context, ResolveInfo $info, \Closure $next)
    {
        if (!ud()) {
            $this->setSanctumTokenExpiration(request()->bearerToken() ?? '');
            $this->authenticate(['sanctum']);
            if ($user = request()->user()) {
                $this->userHandler->loginAsUser($user->username);
                $_SESSION['user_id'] = $user->id;
                $_SESSION['mg_id'] = $user->id;
            }
        }
        else {
            auth('web')->loginUsingId(uid());
        }

        return $next($root, $args, $context, $info);
    }

    /**
     * @param string $bearerToken
     *
     * @return void
     */
    private function setSanctumTokenExpiration(string $bearerToken): void
    {
        $tokenData = explode('|', $bearerToken, 3);
        if (isset($tokenData[0])) {
            $userId = (int) $tokenData[0];
            $timeout = $this->userHandler->getLoginSessionTimeout($userId);
            $timeout = is_null($timeout) ? -1 : (int) ($timeout / 60);
            config(['sanctum.expiration' => $timeout]);
        }
    }

    /**
     * Determine if the user is logged in to any of the given guards.
     *
     * @param  array  $guards
     *
     * @return void
     */
    protected function authenticate(array $guards): void
    {
        if (empty($guards)) {
            $guards = [null];
        }

        foreach ($guards as $guard) {
            if ($this->auth->guard($guard)->check()) {
                $this->auth->shouldUse($guard);

                return;
            }
        }
    }
}
