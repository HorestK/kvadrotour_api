<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class RouteFilter extends AbstractFilter
{
    private const NAME = 'name';
    private const CATEGORY_ID = 'category_id';
    private const DIFFICULTY = 'difficulty';
    private const AGE_LIMIT = 'age_limit';

    public function getCallbacks(): array
    {
        return [
            self::NAME => [$this, 'name'],
            self::CATEGORY_ID => [$this, 'categoryId'],
            self::DIFFICULTY => [$this, 'difficulty'],
            self::AGE_LIMIT => [$this, 'ageLimit'],
        ];
    }

    public function name(Builder $builder, $value): void
    {
        $builder->where(self::NAME, 'like', '%' . $value . '%');
    }

    public function categoryId(Builder $builder, $value): void
    {
        $builder->where(self::CATEGORY_ID, $value);
    }

    public function difficulty(Builder $builder, $value): void
    {
        $builder->where(self::DIFFICULTY, 'like', '%' . $value . '%');
    }

    public function ageLimit(Builder $builder, $value): void
    {
        $builder->where(self::AGE_LIMIT, '>=', $value);
    }
}
