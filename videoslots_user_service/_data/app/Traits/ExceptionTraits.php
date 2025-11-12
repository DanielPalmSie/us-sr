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

/**
 * Handle exceptions for GraphQl
 * 
 * @api 
 * @category Traits
 * @package  App\Traits
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
trait ExceptionTraits
{
    /**
     * Since this method has been designed for WebPhiveQuery and WebPhiveMutation,
     * It is better to write it in a single place
     * to avoid code repetition 
     *
     * @param String $msg Exception message
     * 
     * @throws Exception
     * 
     * @return void
     */
    public function fail(String $msg) 
    {
        throw new \Exception($msg);
    }

    /**
     * Here we trigger a custom exception
     * Which is not an unexpected exception thrown due to a bug
     *
     * We send this exception message as a json to differentiate
     * automatic exceptions from custom messages we want to return
     * 
     * @param Mixed[Array|String] $msg            Error message
     * @param Int                 $httpStatusCode Http Status Code
     * 
     * @return void
     */    
    public function displayGraphQLError($msg, Int $httpStatusCode = 500): void
    {
        $errorAsJsonString                   = [];
        $errorAsJsonString['messages']       = [];
        $errorAsJsonString['httpStatusCode'] = $httpStatusCode;

        if (gettype($msg) === 'string') {
            $errorAsJsonString['messages'][] = $msg;

        } else if (gettype($msg) === 'array') {
            $errorAsJsonString['messages'] = $msg;
        }

        $errorAsJsonString = json_encode($errorAsJsonString);

        throw new \Exception($errorAsJsonString);
    }
}
