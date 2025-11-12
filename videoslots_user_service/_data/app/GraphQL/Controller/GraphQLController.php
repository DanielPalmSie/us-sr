<?php 
/**
 * GraphQL Controller namespace
 *  
 * @category Controller
 * @package  App\GraphQL\Controller
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Controller;

use \Rebing\GraphQL\GraphQLController as BaseGraphQLController;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * Customize GraphQL Controller
 * 
 * @api 
 * @category Controller
 * @package  App\GraphQL\Controller
 * @author   Edouard Kombo <edouard.kombo@videoslots.com>
 * @license  https://www.videoslots.com Videoslots
 * @link     http://www.videoslots.com
 */
class GraphQLController extends BaseGraphQLController
{
    /**
     * Main GraphQL Query
     *
     * @param Request $request        Laravel request object
     * @param mixed[] $graphql_schema GraphQL Schema
     * 
     * @return void
     */
    public function query(Request $request, $graphql_schema = null): JsonResponse
    {
        $isBatch = !$request->has('query');
        $inputs = $request->all();

        if (is_null($graphql_schema)) {
            $graphql_schema = config('graphql.schema');
        }

        if (!$isBatch) {
            $data = $this->executeQuery($graphql_schema, $inputs);
        } else {
            $data = [];
            foreach ($inputs as $input) {
                $data[] = $this->executeQuery($graphql_schema, $input);
            }
        }

        $headers = config('graphql.headers', []);
        $options = config('graphql.json_encoding_options', 0);

        $errors = !$isBatch ? array_get($data, 'errors', []) : [];
        $httpStatusCode = (!empty($errors)) ? $errors[0]['httpStatusCode'] : 200;

        //Remove http Status Code before displaying content
        unset($data['errors'][0]['httpStatusCode']);

        $authorized = array_reduce(
            $errors, 
            function ($authorized, $error) {
                return !$authorized 
                  || array_get($error, 'message') === 'Unauthorized' ?
                    false : true;
            }, 
            true
        );
        
        if (!$authorized) {
            return response()->json($data, 403, $headers, $options);
        }

        return response()->json($data, $httpStatusCode, $headers, $options);
    }
}
