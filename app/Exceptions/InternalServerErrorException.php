<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class InternalServerErrorException extends Exception
{
    public function __construct(string $message = 'Internal Server Error')
    {
        parent::__construct($message, 500);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], 500);
    }
}
