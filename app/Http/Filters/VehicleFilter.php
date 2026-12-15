<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class VehicleFilter extends AbstractFilter
{
    public const NAME = 'name';
    public const BRAND = 'brand';
    public const CATEGORY_ID = 'category_id';
    public const NUMBER_OF_SEATS = 'number_of_seats';
    public const AGE_LIMIT = 'age_limit';

    public function getCallbacks(): array
    {
        return [
            self::NAME => [$this, 'name'],
            self::BRAND => [$this, 'brand'],
            self::CATEGORY_ID => [$this, 'categoryId'],
            self::NUMBER_OF_SEATS => [$this, 'numberOfSeats'],
            self::AGE_LIMIT => [$this, 'ageLimit'],
        ];
    }

    public function name(Builder $builder, $value): void
    {
        $builder->where(self::NAME, 'like', '%' . $value . '%');
    }

    public function brand(Builder $builder, $value): void
    {
        $builder->where(self::BRAND, 'like', '%' . $value . '%');
    }
    public function categoryId(Builder $builder, $value): void
    {
        $builder->where(self::CATEGORY_ID, $value);
    }

    public function numberOfSeats(Builder $builder, $value): void
    {
        $builder->where(self::NUMBER_OF_SEATS, '=', $value);
    }

    public function ageLimit(Builder $builder, $value): void
    {
        $builder->where(self::AGE_LIMIT, '>=', $value);
    }
}
