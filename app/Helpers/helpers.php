<?php

if (! function_exists('api_success')) {
    /**
     * Return a successful API response
     *
     * @param  mixed  $data
     * @param  int  $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    function api_success($data = [], int $statusCode = 200)
    {
        return response()->json([
            'status' => true,
            'data' => $data,
            'error' => null,
        ], $statusCode);
    }
}

if (! function_exists('api_error')) {
    /**
     * Return an error API response
     *
     * @param  string  $message
     * @param  string|null  $code
     * @param  int  $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    function api_error(string $message, ?string $code = null, int $statusCode = 400)
    {
        return response()->json([
            'status' => false,
            'data' => null,
            'error' => [
                'code' => $code ?? 'ERROR',
                'message' => $message,
            ],
        ], $statusCode);
    }
}
