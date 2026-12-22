<?php

declare(strict_types=1);

namespace Marketplace\Cart\Infrastructure\Repositories;

use App\Models\Product as ProductModel;
use Marketplace\Cart\Core\Domain\Entities\Product;
use Marketplace\Cart\Core\Ports\ProductRepositoryContract;

class ProductRepository implements ProductRepositoryContract
{
    public function getById(int $id): ?Product
    {
        $model = ProductModel::query()->find($id);

        if ($model === null) {
            return null;
        }

        return new Product(
            $model->id,
            $model->price,
            $model->count,
        );
    }
}
