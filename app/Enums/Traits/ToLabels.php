<?php

namespace App\Enums\Traits;

trait ToLabels
{
    public static function labels(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $type) => [$type->value => $type->label()])->toArray();
    }

    public function label(): string
    {
        return trans(static::label.'.'.$this->value);
    }
}
