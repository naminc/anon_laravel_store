<?php

namespace App\Services;

use App\Services\Interfaces\ProductServiceInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

/**
 * Class ProductService
 * @package App\Services
 */
class ProductService implements ProductServiceInterface
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }
    public function getAll()
    {
        return Cache::rememberForever('all_products', function () {
            return $this->productRepository->all();
        });
    }
    public function getById($id)
    {
        return $this->productRepository->find($id);
    }
    public function store(array $data)
    {
        Cache::forget('all_products');
        $data = $this->handleImageUpload($data);
        $product = $this->productRepository->create($data);
        $product = $product->fresh();
        $product->sizes()->sync($data['sizes'] ?? []);
        $product->colors()->sync($data['colors'] ?? []);
        return $product;
    }
    public function update($id, array $data)
    {
        Cache::forget('all_products');
        $product = $this->productRepository->find($id);
        $data = $this->handleImageUpload($data, $product->images);
        $updatedProduct = $this->productRepository->update($id, $data);

        $updatedProduct = $updatedProduct->fresh();
        $updatedProduct->sizes()->sync($data['sizes'] ?? []);
        $updatedProduct->colors()->sync($data['colors'] ?? []);
        return $updatedProduct;
    }
    public function delete($id)
    {
        Cache::forget('all_products');
        return $this->productRepository->delete($id);
    }
    private function handleImageUpload(array $data, ?string $oldImage = null): array
    {
        if (isset($data['images']) && $data['images'] instanceof \Illuminate\Http\UploadedFile) {
            if ($oldImage && Storage::disk('public')->exists(str_replace('storage/', '', $oldImage))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $oldImage));
            }
            $filename = time() . '_' . $data['images']->getClientOriginalName();
            $path = $data['images']->storeAs('uploads/products', $filename, 'public');
            $data['images'] = 'storage/' . $path;
        } else {
            unset($data['images']);
        }
        return $data;
    }
    public function getRelatedProducts($categoryId, $productId, $limit)
    {
        return $this->productRepository->getRelatedProducts($categoryId, $productId, $limit);
    }
}