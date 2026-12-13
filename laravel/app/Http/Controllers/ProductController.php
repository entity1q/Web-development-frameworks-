<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    private const PRODUCTS = [
        [
            'id' => 1,
            'name' => 'Laptop',
            'description' => 'Work laptop 15 inch',
            'price' => 32000,
        ],
        [
            'id' => 2,
            'name' => 'Smartphone',
            'description' => 'Android smartphone 128GB',
            'price' => 15000,
        ],
        [
            'id' => 3,
            'name' => 'Headphones',
            'description' => 'Wireless headphones',
            'price' => 3500,
        ],
    ];

    public function getProducts(): JsonResponse
    {
        return response()->json(['data' => self::PRODUCTS], Response::HTTP_OK);
    }

    public function getProductItem(string $id): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return response()->json(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        return response()->json(['data' => $product], Response::HTTP_OK);
    }

    public function createProduct(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true);

        if (!is_array($requestData)) {
            return response()->json(
                ['data' => ['error' => 'Invalid JSON body']],
                Response::HTTP_BAD_REQUEST
            );
        }

        $productId = random_int(1, 100);

        $newProductData = [
            'id' => $productId,
            'name' => $requestData['name'] ?? '',
            'description' => $requestData['description'] ?? '',
            'price' => $requestData['price'] ?? 0,
        ];

        // TODO insert to db

        return response()->json(['data' => $newProductData], Response::HTTP_CREATED);
    }

    public function updateProduct(string $id, Request $request): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return response()->json(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        $requestData = json_decode($request->getContent(), true);

        if (!is_array($requestData)) {
            return response()->json(
                ['data' => ['error' => 'Invalid JSON body']],
                Response::HTTP_BAD_REQUEST
            );
        }

        $updatedProduct = [
            'id' => $product['id'],
            'name' => $requestData['name'] ?? $product['name'],
            'description' => $requestData['description'] ?? $product['description'],
            'price' => $requestData['price'] ?? $product['price'],
        ];

        // TODO update in db

        return response()->json(['data' => $updatedProduct], Response::HTTP_OK);
    }

    public function deleteProduct(string $id): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return response()->json(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        // TODO delete from db

        return response()->json(
            ['data' => ['message' => 'Product deleted', 'id' => $product['id']]],
            Response::HTTP_OK
        );
    }

    private function getProductItemById(array $products, string $id): ?array
    {
        foreach ($products as $product) {
            if ((string) $product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }
}
