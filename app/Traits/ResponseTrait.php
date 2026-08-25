<?php

namespace App\Traits;

use Symfony\Component\HttpFoundation\Response;

trait ResponseTrait
{
    /**
     * success
     * @return \Illuminate\Http\JsonResponse
     */
    public function success(array $body = [], ?string $message = null): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'status' => true,
            'status_code' => Response::HTTP_OK,
            'message' => $message ?? 'successful',
            'data' => $body,
        ], Response::HTTP_OK);
    }

    /**
     * forbidden
     *
     * @param  array|null  $body
     * @return \Illuminate\Http\JsonResponse
     */
    public function forbidden(array $body = []): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'status' => false,
            'status_code' => Response::HTTP_FORBIDDEN,
            'message' => 'forbidden',
            'data' => $body,
        ],  Response::HTTP_FORBIDDEN);
    }

    /**
     * notFound
     *
     * @param  array|null  $body
     * @return \Illuminate\Http\JsonResponse
     */
    public function notFound(array $body = []): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'status' => false,
            'status_code' => Response::HTTP_NOT_FOUND,
            'message' => 'Resource Not Found',
            'data' => $body,
        ], Response::HTTP_NOT_FOUND);
    }

    /**
     * badRequest
     *
     * @param  array|null  $body
     * @return \Illuminate\Http\JsonResponse
     */
    public function badRequest(array $body = []): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'status' => false,
            'status_code' => Response::HTTP_BAD_REQUEST,
            'message' => 'Bad Request',
            'data' => $body,
        ],  Response::HTTP_BAD_REQUEST);
    }

    /**
     * created
     *
     * @param  mixed  $body
     * @return \Illuminate\Http\JsonResponse
     */
    public function created(array $body = []): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'status' => true,
            'status_code' => Response::HTTP_CREATED,
            'message' => 'Resource Created',
            'data' => $body,
        ], Response::HTTP_CREATED);
    }

    /**
     * Server Error
     *
     * @param  array|null  $body
     * @return \Illuminate\Http\JsonResponse
     */
    public function serverError(array $body = []): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'status' => false,
            'status_code' => Response::HTTP_INTERNAL_SERVER_ERROR,
            'message' => 'Server Error',
            'data' => $body,
        ],  Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  
     /**
     * Unauthorization Error
     *
     * @param  array|null  $body
     * @return \Illuminate\Http\JsonResponse
     */
    public function unauthorized(array $body = [], $message = null): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'status' => false,
            'status_code' => Response::HTTP_UNAUTHORIZED,
            'message' => $message ??  'Unauthorized access (Invalid partner or key)',
            'data' => $body,
        ],  Response::HTTP_UNAUTHORIZED);
    }

     /**
     * Validation Error
     *
     * @param  mixed  $error
     * @return \Illuminate\Http\JsonResponse
     */
    public function validationError(mixed $error = []): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'status' => false,
            'status_code' => Response::HTTP_UNPROCESSABLE_ENTITY,
            'message' => 'Validation failed',
            'errors' => $error,
        ],  Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Custom Error
     *
     * @param  array  $data
     * @param  int  $statusCode
     * @param  string|null  $message
     * @return \Illuminate\Http\JsonResponse
     */
    public function customError(array $data = [], int $statusCode = 422, $message = null): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'staus' => false,
            'status_code' => $statusCode,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }
}
