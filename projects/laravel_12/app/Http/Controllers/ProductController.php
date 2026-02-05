<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\Interfaces\ProductServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductServiceInterface $productService
    ) {}

    /**
     * Display the products management page
     */
    public function index(): View
    {
        return view('products.index');
    }

    /**
     * Get all products via AJAX
     */
    public function getProducts(): JsonResponse
    {
        $products = $this->productService->getAllProducts();
        return response()->json($products);
    }

    /**
     * Get a single product via AJAX
     */
    public function show(int $id): JsonResponse
    {
        $product = $this->productService->getProductById($id);
        
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        
        return response()->json($product);
    }

    /**
     * Store a new product via AJAX
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->createProduct($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    /**
     * Update an existing product via AJAX
     */
    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $updated = $this->productService->updateProduct($id, $request->validated());
        
        if (!$updated) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully'
        ]);
    }

    /**
     * Delete a product via AJAX
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->productService->deleteProduct($id);
        
        if (!$deleted) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }

    /**
     * Search products via AJAX
     */
    public function search(Request $request): JsonResponse
    {
        $keyword = $request->input('keyword', '');
        $products = $this->productService->searchProducts($keyword);
        
        return response()->json($products);
    }
}