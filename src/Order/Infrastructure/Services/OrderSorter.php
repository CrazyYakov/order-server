<?php

declare(strict_types=1);

namespace Marketplace\Order\Infrastructure\Services;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Marketplace\Order\Core\Ports\SorterContract;

class OrderSorter implements SorterContract
{
    public function __construct(
        private OrderSorterEnum $orderColumn,
        private ?string         $direction = null,
    ) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->direction === null) {
            return $builder;
        }

        return $builder->orderBy($this->orderColumn->value, $this->direction);
    }
}
