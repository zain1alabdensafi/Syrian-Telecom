<?php

namespace App\Traits;

trait CleanEmptyAttributesTrait
{
    public function removeEmpty($array)
    {
        return collect($array)->filter(function ($value) {
            return !is_null($value) && $value !== '' && $value !== [] && $value !== '{}';
        })->toArray();
    }

    public function decodeIfJson($value)
{
    if (!is_string($value)) {
        return $value;
    }

    $decoded = json_decode($value, true);
    return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
}


    public function cleanModelAttributes($model)
    {
        $attributes = $model->toArray();

        foreach (['academic_qualification', 'skills', 'work_experience', 'trainings'] as $jsonField) {
            if (isset($attributes[$jsonField])) {
                $decoded = $this->decodeIfJson($attributes[$jsonField]);
                $attributes[$jsonField] = $decoded;
            }
        }

        if (isset($attributes['media']) && is_array($attributes['media'])) {
            $attributes['media'] = array_values(array_filter($attributes['media'], function ($media) {
                return !empty($media['file']); // أو أي حقل أساسي
            }));
        }

        return $this->removeEmpty($attributes);
    }
}
