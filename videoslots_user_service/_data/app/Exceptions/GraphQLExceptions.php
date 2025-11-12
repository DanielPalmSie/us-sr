<?php
/**
 * Exceptions namespace
 *  
 * @category Exceptions
 * @package  App\Exceptions
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
namespace App\Exceptions;

use Illuminate\Support\Facades\Log;
use Rebing\GraphQL\Error\ValidationError;

/**
 * Handle exceptions for GraphQl
 * 
 * @api 
 * @category Exceptions
 * @package  App\Exceptions
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class GraphQLExceptions
{
    /**
     * Format Exception error message for GraphQL
     * GraphQL does not care about not displaying specific message on production
     * Overriding this method tackles this constraint
     * 
     * It will log the exact exception error anyway for development use
     * I added http status codes to send back appropriate status code to front-end
     *
     * @param \Exception $e Exception message
     * 
     * @return void
     */
    public static function formatError(\Exception $e)
    {
        $loggerMessage        = $e->getMessage();
        $playerIdOnLogMessage = (gettype(cu()) === 'object' && cu() !== 'null') ?
          "PlayerId : " .cu()->userId : '' ;

        //If a json has been submitted, it is not an unexpected exception
        //So we take into account the custom http status code
        json_decode($e->getMessage());
        if (json_last_error() == JSON_ERROR_NONE) {
            $jsonMessage        = json_decode($e->getMessage(), true);
            $message            = $jsonMessage['messages'];
            $loggerMessage      = $message;
            $httpStatusCode     = $jsonMessage['httpStatusCode'];

        } else {
            $error = $e->getPrevious() ?: $e;
            $errorType = get_class($error);
            $httpStatusCode = $error->getCode();
            $fileName = $error->getFile();
            $line = $error->getLine();
            $message        = (config('app.debug')) ?
              $error->getMessage() : 'Internal error.';
        }

        if (gettype($message) === 'array') {
            foreach ($message as $key => $val) {
                $errors[$key] = [];
                $errors[$key]['message'] = $val;
            }
        } else {
            $errors = ['message' => $message];
        }

        $errors['type'] = $errorType;
        $errors['httpStatusCode'] = $httpStatusCode;
        $errors['file'] = $fileName;
        $errors['line'] = $line;

        $locations = $e->getLocations();
        if (!empty($locations)) {
            $errors['locations'] = array_map(
              function ($loc) {
                  return $loc->toArray();
              },
              $locations
            );
        }

        //Log error for development use
        $developerError            = $errors;
        $developerError['message'] = $loggerMessage;

        Log::error("GraphQL error message: $playerIdOnLogMessage", $developerError);

        return $errors;
    }
}