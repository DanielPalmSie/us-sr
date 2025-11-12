<?php

namespace App\Libraries;


class RpcSupplier
{
    public static function getInstance($supplier)
    {
        $class = '\\App\\Libraries\\' . ucfirst($supplier);
        return new $class;
    }

    /**
     * @param string|array $errors
     * @return array
     */
    public function fail($errors)
    {
        if (is_string($errors)) {
            $errors = [$errors];
        }
        return ['success' => false, 'errors' => $errors];
    }

    /**
     * @param array $data
     * @param string $message
     * @return array
     */
    public function success($data, $message = null)
    {
        if (!empty($message)) {
            $data = array_merge($data, ['message' => $message]);
        }
        return ['success' => true, 'result' => $data];
    }
}