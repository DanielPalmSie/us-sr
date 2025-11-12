<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Libraries\RpcSupplier;
use App\Http\Requests\RpcRequest;
use Validator;

class TransferController extends Controller
{
    /**
     * @param RpcRequest $request
     * @return mixed
     */
    public function rpc(Request $request)
    {
        $class = '\\App\\Http\\Controllers\\ApiController';
        $class = new $class;
        $method = $request->input('function');

        $result = [];

        if(method_exists($class,$method)){
            $result =  response()->json(
                $class->{$method}($request->all())
            );
        }

        return $result;
    }


    public function transfer($args, $json = true)
    {
        $class = '\\App\\Http\\Controllers\\'.$args['controller'];
        $class = new $class;
        $method = $args['function'];

        $result = [];



        if(method_exists($class,$method)){
            if($json){
                $result =  response()->json(
                    $class->{$method}($args)
                );
            }else{

                $result =  $class->{$method}($args);
            }

        }

        return $result;
    }


    /**
     * TODO put this in a parent controller to be used in another controllers
     *
     * @param $supplier
     * @param $method
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    private function executeMethod($supplier, $method, Request $request)
    {

        if (method_exists($supplier, $method)) {
            return response()->json(
                $supplier->{$method}($request->all())
            );
        }

        return response()->json(['success' => false, 'error' => 'Method not found'], JsonResponse::HTTP_NOT_FOUND); //todo put this at a response object to be reused
    }
}
