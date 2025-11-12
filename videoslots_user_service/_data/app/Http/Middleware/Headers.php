<?php
namespace App\Http\Middleware;
use Closure;

class Headers
{
    private $removeHeaderList = [
        'Cache-Control'
    ];

    /**
    * handles the request and adding headers to the response
    *
    * @param $request
    * @param $next
    *
    * @return array
    */
    public function handle($request, Closure $next)
    {
        $this->removeUnwantedHeaders($this->removeHeaderList);
        $response = $next($request);

        if($request->operationName == 'FetchLocalizer'){
            $response->header('Cache-Control', 'public, max-age=0, s-maxage=3600, must-revalidate=10');
        }
        return $response;
    }

    /**
    * removes unwanted headers
    *
    * @param $headerList
    *
    * @return void
    */
    private function removeUnwantedHeaders($headerList)
    {
        foreach ($headerList as $header)
            header_remove($header);
    }
}