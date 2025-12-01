<?php

namespace App\Traits;

trait CleanResponeTrait
{
    protected function successResponse($data = [], $message = 'تم بنجاح', $code = 200)
    {
        return response()->json([
            'message' => $message,
            'succeeded' => true,
            'data' => $this->cleanData($data),
        ], $code);
    }

    protected function errorResponse($message = 'حدث خطأ ما', $code = 400, $data = [])
    {
        return response()->json([
            'message' => $message,
            'succeeded' => false,
            'data' => $this->cleanData($data),
        ], $code);
    }

    private function cleanData($data)
    {
        if (is_array($data)) {
            return array_filter($data, function ($value) {
                return $value !== null && $value !== '';
            });
        }

        if (is_object($data)) {
            $cleaned = collect($data)->filter(function ($value) {
                return $value !== null && $value !== '';
            });

            return $cleaned->toArray();
        }

        return $data;
    }
}
