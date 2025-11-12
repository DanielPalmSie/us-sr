<?php
/**
 * GraphQL namespace
 *
 * @category GraphQL
 * @package  App\GraphQL
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL;

use GraphQL;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Mutation;

/**
 * WebPhiveMutation
 * 
 * @api 
 * @category GraphQL
 * @package  App\GraphQL
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
abstract class WebPhiveMutation extends Mutation
{
    use \App\Traits\ExceptionTraits;
    use \App\Traits\MiddlewareTraits;
    use \App\Traits\UtilsTraits;
}



