<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class AsVector implements CastsAttributes
{
    /**
     * @return list<float>|null
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?array
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            return array_map(floatval(...), $value);
        }

        $decoded = json_decode((string) $value, true);

        if (! is_array($decoded)) {
            throw new InvalidArgumentException("Unable to decode vector value for [{$key}].");
        }

        return array_map(floatval(...), $decoded);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if (! is_array($value)) {
            throw new InvalidArgumentException("Vector value for [{$key}] must be an array.");
        }

        return json_encode(array_values(array_map(floatval(...), $value)), JSON_THROW_ON_ERROR);
    }
}
