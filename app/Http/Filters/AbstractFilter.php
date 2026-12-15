<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

abstract class AbstractFilter implements FilterInterface
{
    private $queryParams = [];

    public function __construct(array $queryParams)
    {
        $this->queryParams = $queryParams;
    }

    public abstract function getCallbacks(): array;

    protected function before(Builder $builder) {}

    public function apply(Builder $builder)
    {
        $this->before($builder);

        foreach ($this->getCallbacks() as $name => $callback) {
            if ( isset($this->queryParams[$name]) ) call_user_func($callback, $builder, $this->queryParams[$name]);
        }
    }
}
