<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    protected function successResponse($data, string $message = '', int $code = 200): JsonResponse
{
    if (is_array($data)) {
        // مصفوفة مفاتيح وقيم (مثال show())
        foreach ($data as $key => $value) {
            if (is_null($value) || $value === '') {
                unset($data[$key]);
            }
        }
    } elseif ($data instanceof \Illuminate\Support\Collection) {
        // مجموعة عناصر (مثل index)
        $data = $data->map(function ($item) {
            return collect($item)->filter(function ($value) {
                return !is_null($value) && $value !== '';
            })->all();
        });
    }

    return response()->json([
        'message' => $message,
        'succeeded' => true,
        'data' => $data,
    ], $code);
}


    protected function errorResponse(string $message = 'Something went wrong', int $code = 400): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'succeeded' => false,
            'data' => null,
        ], $code);
    }
}
