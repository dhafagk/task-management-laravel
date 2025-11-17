<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\Response;

if (!function_exists('response_success')) {
    /**
     * Return a success JSON response
     *
     * @param string $message
     * @param mixed $data
     * @param int $status
     * @return JsonResponse
     */
    function response_success(
        string $message = 'Success',
        mixed $data = null,
        int $status = Response::HTTP_OK
    ): JsonResponse {
        $response = [
            'status' => 'success',
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }
}

if (!function_exists('response_error')) {
    /**
     * Return an error JSON response
     *
     * @param string $message
     * @param mixed $errors
     * @param int $status
     * @return JsonResponse
     */
    function response_error(
        string $message = 'Error occurred',
        mixed $errors = null,
        int $status = Response::HTTP_BAD_REQUEST
    ): JsonResponse {
        $response = [
            'error' => true,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }
}

if (!function_exists('response_not_found')) {
    /**
     * Return a not found JSON response
     *
     * @param string $message
     * @return JsonResponse
     */
    function response_not_found(
        string $message = 'Resource not found'
    ): JsonResponse {
        return response_error($message, null, Response::HTTP_NOT_FOUND);
    }
}

if (!function_exists('response_unauthorized')) {
    /**
     * Return an unauthorized JSON response
     *
     * @param string $message
     * @return JsonResponse
     */
    function response_unauthorized(
        string $message = 'Unauthorized'
    ): JsonResponse {
        return response_error($message, null, Response::HTTP_UNAUTHORIZED);
    }
}

if (!function_exists('response_forbidden')) {
    /**
     * Return a forbidden JSON response
     *
     * @param string $message
     * @return JsonResponse
     */
    function response_forbidden(
        string $message = 'Forbidden'
    ): JsonResponse {
        return response_error($message, null, Response::HTTP_FORBIDDEN);
    }
}

if (!function_exists('response_validation_error')) {
    /**
     * Return a validation error JSON response
     *
     * @param array $errors
     * @param string $message
     * @return JsonResponse
     */
    function response_validation_error(
        array $errors,
        string $message = 'Validation failed'
    ): JsonResponse {
        return response_error($message, $errors, Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}