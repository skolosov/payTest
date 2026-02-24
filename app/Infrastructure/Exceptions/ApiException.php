<?php

namespace App\Infrastructure\Exceptions;

use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Throwable;

class ApiException extends HttpResponseException
{
    public function __construct(string $message = 'Error', int $code = 500, Throwable $previous = null)
    {
        if (is_null($previous)) {
            $previous = new Exception($message, $code ?? 500);
        }
        parent::__construct(
            response()
                ->json([
                    'errors' => [
                        [
                            'message' => $message,
                            'code' => $code ?? 500,
//                            'trace' => $previous->getTrace(),
                        ],
                    ],
                ],
                    $code ?? 500,
                    [
                        'Content-Type' => 'application/vnd.api+json',
                    ]
                ),
            $previous
        );
    }
}
