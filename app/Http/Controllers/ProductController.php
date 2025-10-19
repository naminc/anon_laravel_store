<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Interfaces\ProductServiceInterface;

class ProductController extends Controller
{
    protected $productService;
    public function __construct(ProductServiceInterface $productService)
    {
        $this->productService = $productService;
    }
    public function detail($id)
    {
        $product = $this->productService->getById($id);
        $relatedProducts = $this->productService->getRelatedProducts($product->category_id, $id, 4);
        return view('products.detail', compact('product', 'relatedProducts'));
    }
}