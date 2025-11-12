<?php
/**
 * Traits namespace
 *  
 * @category Traits
 * @package  App\Traits
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
namespace App\Traits;

use GraphQL;
use Illuminate\Http\JsonResponse;

/**
 * Middleware trait
 * 
 * Trait to use custom middleware
 * 
 * @api 
 * @category Traits
 * @package  App\Traits
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
trait MiddlewareTraits
{
    /**
     * Intercept Laravel Middleware and decide what to do
     * 
     * @param mixed[] $middlewares Specific Middlewares to pass in
     * 
     * @return mixed[]
     */
    public function middlewareInterceptor($middlewares = null)
    {
        $appMiddleware = app()->router->getMiddleware();
        $middlewares   = ($middlewares === null) ? $appMiddleware : $middlewares;

        foreach ($middlewares as $middleware) {
            //Allow access only if player is logged in
            if ($middleware === 'auth') {
                if (!(gettype(cu()) === 'object' && gettype(cu()) !== null)) {
                    $this->displayGraphQLError('player.not.logged.in', 401);
                }
                break;
            }

            //Allow access only if player is not logged in
            if ($middleware === '!auth') {
                if (((gettype(cu()) === 'object' && gettype(cu()) !== null))) {
                    $this->displayGraphQLError('player.already.logged.in', 401);
                }
                break;
            }

            if (isset($appMiddleware[$middleware])) {
                $next = app($appMiddleware[$middleware])->handle(
                    request(), 
                    function () {
                    }
                );

                //Custom logic
                //How to use it
                //$next->getData()->status // $next->getData()->error // $next->getData()->error_message
            }
        }
    }
}
