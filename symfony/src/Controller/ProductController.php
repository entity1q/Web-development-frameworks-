<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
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

    #[Route('/products', name: 'get_products', methods: [Request::METHOD_GET])]
    public function getProducts(): JsonResponse
    {
        return new JsonResponse(['data' => self::PRODUCTS], Response::HTTP_OK);
    }

    #[Route('/products/{id}', name: 'get_product_item', methods: [Request::METHOD_GET])]
    public function getProductItem(string $id): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return new JsonResponse(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        return new JsonResponse(['data' => $product], Response::HTTP_OK);
    }

    #[Route('/products', name: 'post_products', methods: [Request::METHOD_POST])]
    public function createProduct(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true);

        if (!is_array($requestData)) {
            return new JsonResponse(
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

        return new JsonResponse(['data' => $newProductData], Response::HTTP_CREATED);
    }

    #[Route('/products/{id}', name: 'update_product', methods: [Request::METHOD_PUT, Request::METHOD_PATCH])]
    public function updateProduct(string $id, Request $request): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return new JsonResponse(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        $requestData = json_decode($request->getContent(), true);

        if (!is_array($requestData)) {
            return new JsonResponse(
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

        return new JsonResponse(['data' => $updatedProduct], Response::HTTP_OK);
    }

    #[Route('/products/{id}', name: 'delete_product', methods: [Request::METHOD_DELETE])]
    public function deleteProduct(string $id): JsonResponse
    {
        $product = $this->getProductItemById(self::PRODUCTS, $id);

        if (!$product) {
            return new JsonResponse(
                ['data' => ['error' => 'Not found product by id ' . $id]],
                Response::HTTP_NOT_FOUND
            );
        }

        // TODO delete from db

        return new JsonResponse(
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
