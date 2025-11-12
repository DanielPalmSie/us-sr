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


/**
 * Utils traits
 * 
 * List of common reusable functions across the project
 * 
 * @api 
 * @category Traits
 * @package  App\Traits
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
trait UtilsTraits
{
    /**
     * This method will check if data source matches the expected type
     * And pass arguments to a decorator if everything is valid
     *
     * @param mixed[] $dataSource     Data source (User, countries, trophies...)
     * @param String  $dataSourceType Expected data source type
     * @param Array   $args           Arguments sent by front-end
     * @param Int     $httpStatusCode Http status code that GraphQL should send back
     * 
     * @throws Exception
     * 
     * @return mixed[]
     */
    public function resolvingProcessor(
        $dataSource, 
        $dataSourceType,
        Array $args,
        Int $httpStatusCode = 403
    ) {
        (isset($args['lang'])) ? cuLanguage($args['lang']) : cuLanguage();

        $exceptionMessage = (gettype($dataSource) !== strtolower($dataSourceType)) ?
            'object.type.mismatch' : '';

        //Method is defined on parent class
        $result = (empty($exceptionMessage)) ? 
            $this->successResultDecorator($dataSource, $args) :
            $this->displayGraphQLError($exceptionMessage, $httpStatusCode);  

        return $result;
    }


    /**
     * Update or insert any entry from any mutation type
     *
     * @param mixed[] $dataSource Source
     * @param Array   $args       Arguments sent by front-end
     * @param String  $method     Method to execute
     * 
     * @throws Exception
     * 
     * TODO: Create whitelist and handle excpetions
     * 
     * @return mixed[]
     */
    public function populateMutation($dataSource, $args, $method)
    {
        foreach ($args as $key => $arg) {
            //Do not update empty or null values
            if (empty($arg) || $arg === 'null') {
                continue;
            }

            $result = $dataSource->{$method}($key, $arg);
        }

        return $dataSource;
    }
}
