<?php
namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class BaseApiController extends ResourceController
{
    use ResponseTrait;

    protected function successResponse($data = null, $message = 'Success', $code = 200)
    {
        $response = [
            'status' => $code,
            'message' => $message,
            'data' => $data
        ];

        return $this->respond($response, $code);
    }

    protected function errorResponse($message = 'Error', $code = 400, $errors = null)
    {
        $response = [
            'status' => $code,
            'message' => $message,
            'errors' => $errors
        ];

        return $this->respond($response, $code);
    }

    protected function validateOperationMode($mode)
    {
        $validModes = ['online', 'offline', 'partial', 'partial_offline'];
        return in_array($mode, $validModes);
    }
}