<?php

use Illuminate\Support\Facades\Log;

if (!function_exists('generateReference')) {
    function generateReference(string $model)
    {
        try {
            do {
                $code = now()->format('YmdHisv') . random_int(100, 999);
            } while ($model::whereReference($code)->exists());
            return $code;
        } catch (\Throwable $th) {
            Log::error($th);
        }
    }
}
if (!function_exists('convertToBaseUnit')) {
    function convertToBaseUnit(string|int $amount)
    {
        return $amount * 100;
    }
}
