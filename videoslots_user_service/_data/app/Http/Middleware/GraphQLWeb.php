<?php
/**
 * Middleware namespace
 *
 * @category Middleware
 * @package  App\Http\Middleware
 * @author   Henrik Sarvell <henrik.sarvell@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
namespace App\Http\Middleware;

use Closure;
use Config;
use Response;
use GraphQL;
use Illuminate\Support\Facades\Config as laravelConfig;
use Log;

/**
 * Handle exceptions for GraphQl
 *
 * @api
 * @category Middleware
 * @package  App\Http\Middleware
 * @author   Henrik Sarvell <henrik.sarvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class GraphQLWeb
{
    use \App\Traits\ExceptionTraits;
    use \App\Traits\MiddlewareTraits;

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request Request received
     * @param Closure                  $next    Next
     *
     * @return mixed
     */
    public function handle(\Illuminate\Http\Request $request, Closure $next)
    {
//        $content = $request->getContent();
//
//        //Get the requested class by analyzing GraphQL query
//        $contentChunks   = array_slice(explode("\\n", $content), 0, 2);
//        $queryOrMutation = '';
//        $requestedClass  = '';
//
//        foreach ($contentChunks as $key => $chunk) {
//            if ($key === 0) {
//                $chunk = str_replace(array('"','{'), array('',''), $chunk);
//                $chunk = explode(':', $chunk);
//                $queryOrMutation = $chunk[1];
//            }
//
//            //If declaration of query has arguments,
//            //take the word before the opening parenthesis
//            //Eg: localizer (action:"string" ) {
//            //will take only localizer
//            if (strpos($chunk, '(') !== false) {
//                $chunk = explode('(', $chunk);
//
//            } else {
//                //Otherwise, query matches this format
//                //Eg: user {
//                $chunk = explode('{', $chunk);
//            }
//
//            $requestedClass = $chunk[0];
//        }
//
//        $className = ucfirst(trim($requestedClass)) . ucfirst(trim($queryOrMutation));
//
//        $firewall = array_values(
//            laravelConfig::get('graphqlFirewall')['firewall']
//        );
//        $firewallMapping = array_values(
//            laravelConfig::get('graphqlFirewall')['mapping']
//        );
//
//        foreach ($firewall as $key => $area) {
//            $isClassNameInFirewall = preg_grep("/$className/i", $area);
//
//            //If class is under firewall restriction
//            if (!empty($isClassNameInFirewall)) {
//                //If rule is public, just allow access and break anyway
//                //If not, go through middleware
//                if ($firewallMapping[$key] !== 'protected') {
//                    //Allow access only if player is not logged in
//                    $this->middlewareInterceptor(['!auth']);
//                } else {
//                    //Allow access only if player is logged in
//                    $this->middlewareInterceptor(['auth']);
//                }
//            }
//        }

        /*
        $sid = $request->header('phpsessionid');

        Log::info('php sid: ', [$sid]);

        if(!empty($sid)){
            session_destroy();
            $sm = phive()->getSessManager();
            $sm = startByUser(null, $sid);
        }
        */
        
        // If we don't specify the Cache-Control header here, it will default to 'no-cache'
        // So it was Laravel adding this header, or the laravel-graphql package

        $response= $next($request);

        $responseData = collect($response->getData());

        if ($responseData->has('errors')) {
            $errorType = data_get($responseData, 'errors.0.type');
            $errorMessage = data_get($responseData, 'errors.0.message');
            
            if($errorType == 'Exception' || str_contains($errorType, 'Exception')){
                $response->setStatusCode(HTTP_SERVER_ERROR);

            } elseif($errorType == 'GraphQL\Error\Error' && str_contains($errorMessage, 'Unknown')) {
                $response->setStatusCode(HTTP_NOT_FOUND);

            } else {
                $response->setStatusCode(HTTP_BAD_REQUEST);
                
            }

            return $response;
        }

        return $response->header('Cache-Control','public');
    }
}
