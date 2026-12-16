<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class RouteFilter extends AbstractFilter
{
    private const NAME = 'name';
    private const CATEGORY = 'category';
    private const DIFFICULTY = 'difficulty';
    private const AGE_LIMIT = 'age_limit';

    public function getCallbacks(): array
    {
        return [
            self::NAME => [$this, 'name'],
            self::CATEGORY => [$this, 'category'],
            self::DIFFICULTY => [$this, 'difficulty'],
            self::AGE_LIMIT => [$this, 'ageLimit'],
        ];
    }

    public function name(Builder $builder, $value): void
    {
        $builder->where(self::NAME, 'like', '%' . $value . '%');
    }

    public function category(Builder $builder, $value): void
    {
        $builder->whereRelation(self::CATEGORY, 'url', $value);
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
