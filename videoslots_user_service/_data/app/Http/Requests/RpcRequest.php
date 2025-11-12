<?php

namespace App\Http\Requests;

use Illuminate\Http\Response;
use Log;

class RpcRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $global_fields = [
            'function' => 'required|in:getGames',
        ];

        $suppliers_fields = [
            'getGames' => [
                //'user_id' => 'string',
            ]
        ];

        return $global_fields;

        return array_merge(
            $global_fields,
            isset($suppliers_fields[$this->input('function')]) ? $suppliers_fields[$this->input('function')] : []
        );
    }

    public function response(array $errors)
    {

        Log::error('this is an error');

        return Response::json(['success' => false, 'errors' => current($errors)], 400);
    }
}