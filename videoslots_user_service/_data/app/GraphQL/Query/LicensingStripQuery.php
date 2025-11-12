<?php
/**
 * Query namespace
 *  
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Henrik <henrik.salvell@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
namespace App\GraphQL\Query;

use App\GraphQL\Middleware\Authenticate;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\Facades\GraphQL;
use Rebing\GraphQL\Support\Query;
use App\GraphQL\WebPhiveQuery;
use App\Repositories\LicenseRepository;

/**
 * PagerQuery
 * 
 * @api 
 * @category Query
 * @package  App\GraphQL\Query
 * @author   Paolo <paolo.zanin@videoslots.com>
 * @license  http://opensource.org/licenses/gpl-license.php GNU Public License
 * @link     http://www.videoslots.com
 */
class LicensingStripQuery extends WebPhiveQuery
{

    protected $attributes = [
        'name' => 'licensingstrip'
    ];

    protected $middleware = [
        Authenticate::class
    ];

    public function type(): Type
    {
        return GraphQL::type('LicensingStrip');
    }

    /**
     * imgType: The color of the image "black|white"
     *
     * @return array
     */
    public function args(): array
    {
        return [
            'imgType' => ['name' => 'imgType', 'type' => Type::string()],
        ];

    }

    /**
     * Returns an array if a regulator strip exist for the current country
     * else return false
     *
     * @param Array $root Currently useless because empty
     * @param Array $args Array of arguments sent by front-end
     *
     * @throws Exception
     *
     * @return mixed[GraphQL|Array]
     */
    public function resolve($root, $args)
    {
        $repo = new LicenseRepository();

        return $repo->getLicensingStrip($args['imgType']);
    }

}
