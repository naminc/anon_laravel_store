<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{
    public function all()
    {
        return Product::all();
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update($id, array $data)
    {
        $product = Product::findOrFail($id);
        $product->update($data);
        return $product;
    }

    public function find($id)
    {
        return Product::findOrFail($id);
    }

    public function delete($id)
    {
        return Product::destroy($id);
    }
    public function getRelatedProducts($categoryId, $productId, $limit)
    {
        return Product::where('category_id', $categoryId)->where('id', '!=', $productId)->orderBy('created_at', 'desc')->limit($limit)->get();
    }
}
