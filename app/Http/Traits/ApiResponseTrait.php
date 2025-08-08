<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Validation\ValidationException;
use Exception;

trait ApiResponseTrait
{
    /**
     * Return a standardized JSON response.
     *
     * @param array $data
     * @param int $statusCode
     * @param array $headers
     * @return JsonResponse
     */
    protected function apiResponse(array $data = [], int $statusCode = 200, array $headers = []): JsonResponse
    {
        $responseStructure = [
            'success' => $data['success'] ?? true,
            'message' => $data['message'] ?? null,
            'data' => $data['data'] ?? null,
        ];

        if (isset($data['errors'])) {
            $responseStructure['errors'] = $data['errors'];
        }

        if (isset($data['exception']) && ($data['exception'] instanceof Exception)) {
            if (config('app.env') !== 'production') {
                $responseStructure['exception'] = [
                    'message' => $data['exception']->getMessage(),
                    'file' => $data['exception']->getFile(),
                    'line' => $data['exception']->getLine(),
                    'code' => $data['exception']->getCode(),
                ];
            }
            $statusCode = $statusCode === 200 ? 500 : $statusCode;
        }

        if ($data['success'] === false && !isset($data['error_code'])) {
            $responseStructure['error_code'] = 1;
        } elseif (isset($data['error_code'])) {
            $responseStructure['error_code'] = $data['error_code'];
        }

        return response()->json($responseStructure, $statusCode, $headers);
    }

    /**
     * Respond with a resource.
     *
     * @param JsonResource $resource
     * @param string|null $message
     * @param int $statusCode
     * @param array $headers
     * @return JsonResponse
     */
    protected function respondWithResource(JsonResource $resource, ?string $message = null, int $statusCode = 200, array $headers = []): JsonResponse
    {
        return $this->apiResponse([
            'success' => true,
            'data' => $resource,
            'message' => $message,
        ], $statusCode, $headers);
    }

    /**
     * Respond with a resource collection.
     *
     * @param ResourceCollection $resourceCollection
     * @param string|null $message
     * @param int $statusCode
     * @param array $headers
     * @return JsonResponse
     */
    protected function respondWithResourceCollection(ResourceCollection $resourceCollection, ?string $message = null, int $statusCode = 200, array $headers = []): JsonResponse
    {
        return $this->apiResponse([
            'success' => true,
            'data' => $resourceCollection->response()->getData(),
            'message' => $message,
        ], $statusCode, $headers);
    }

    /**
     * Respond with success message.
     *
     * @param string $message
     * @return JsonResponse
     */
    protected function respondSuccess(string $message = ''): JsonResponse
    {
        return $this->apiResponse(['success' => true, 'message' => $message]);
    }

    /**
     * Respond with created resource.
     *
     * @param array $data
     * @return JsonResponse
     */
    protected function respondCreated(array $data): JsonResponse
    {
        return $this->apiResponse($data, 201);
    }

    /**
     * Respond with no content.
     *
     * @param string $message
     * @return JsonResponse
     */
    protected function respondNoContent(string $message = 'No Content Found'): JsonResponse
    {
        return $this->apiResponse(['success' => false, 'message' => $message], 200);
    }

    /**
     * Respond with unauthorized error.
     *
     * @param string $message
     * @return JsonResponse
     */
    protected function respondUnAuthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return $this->respondError($message, 401);
    }

    /**
     * Respond with forbidden error.
     *
     * @param string $message
     * @return JsonResponse
     */
    protected function respondForbidden(string $message = 'Forbidden'): JsonResponse
    {
        return $this->respondError($message, 403);
    }

    /**
     * Respond with not found error.
     *
     * @param string $message
     * @return JsonResponse
     */
    protected function respondNotFound(string $message = 'Not Found'): JsonResponse
    {
        return $this->respondError($message, 404);
    }

    /**
     * Respond with internal error.
     *
     * @param string $message
     * @param Exception|null $exception
     * @return JsonResponse
     */
    protected function respondInternalError(string $message = 'Internal Error', ?Exception $exception = null): JsonResponse
    {
        return $this->respondError($message, 500, $exception);
    }

    /**
     * Respond with validation errors.
     *
     * @param ValidationException $exception
     * @return JsonResponse
     */
    protected function respondValidationErrors(ValidationException $exception): JsonResponse
    {
        return $this->apiResponse([
            'success' => false,
            'message' => $exception->getMessage(),
            'errors' => $exception->errors(),
        ], 422);
    }

    /**
     * Respond with error.
     *
     * @param string $message
     * @param int $statusCode
     * @param Exception|null $exception
     * @param int $error_code
     * @return JsonResponse
     */
    protected function respondError(string $message, int $statusCode = 400, ?Exception $exception = null, int $error_code = 1): JsonResponse
    {
        return $this->apiResponse([
            'success' => false,
            'message' => $message,
            'exception' => $exception,
            'error_code' => $error_code,
        ], $statusCode);
    }
}
