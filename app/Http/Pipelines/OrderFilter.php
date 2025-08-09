<?php

namespace App\Http\Pipelines;

use Closure;
use Illuminate\Database\Eloquent\Builder;

class OrderFilter
{



    protected $column;

    public function __construct(string $column = null)
    {
        $this->column = $column;
    }


     public function handle(Builder $builder, Closure $next)
    {
        $orderBy = request()->get('order_by');
        $orderType = strtolower(request()->get('order_type', 'asc'));

        if ($orderBy && in_array($orderType, ['asc', 'desc'])) {
            $builder->orderBy($this->column ?? $orderBy, $orderType);
        }

        return $next($builder);
    }
}
