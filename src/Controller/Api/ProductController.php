<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Dto\Products\ProductCreateRequest;
use App\Dto\Products\ProductUpdateRequest;
use App\Service\ProductService;
use App\Trait\JsonResponseTrait;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[OA\Tag(
    name: 'Products',
    description: 'Operacje CRUD na produktach'
)]
#[Route('/api/products')]
final class ProductController extends AbstractController
{
    use JsonResponseTrait;

    public function __construct(
        private readonly ProductService $productService,
    ) {
    }

    // LIST
    #[OA\Get(
        summary: 'Lista produktów',
        description: 'Zwraca pełną listę produktów',
        tags: ['Products'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(ref: '#/components/schemas/ProductListResponse')
            ),
        ]
    )]
    #[Route('', name: 'api_products_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $products = $this->productService->list();

        return $this->jsonSuccess('Lista produktów', [
            'products' => array_map(fn ($dto) => $dto->toArray(), $products),
        ]);
    }

    // CREATE
    #[OA\Post(
        summary: 'Tworzy nowy produkt',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/ProductCreateRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Produkt utworzony'
            ),
            new OA\Response(response: 400, description: 'Nieprawidłowe dane'),
        ]
    )]
    #[Route('', name: 'api_products_create', methods: ['POST'])]
    public function create(
        #[MapRequestPayload] ProductCreateRequest $dto,
    ): JsonResponse {
        $product = $this->productService->create(
            $dto->name,
            $dto->price,
            $dto->description
        );

        return $this->jsonSuccess('Produkt utworzony', [
            'id' => $product->getId(),
        ], 201);
    }

    // SHOW
    #[OA\Get(
        summary: 'Szczegóły produktu',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(ref: '#/components/schemas/ProductSingleResponse')
            ),
            new OA\Response(response: 404, description: 'Produkt nie istnieje'),
        ]
    )]
    #[Route('/{id}', name: 'api_products_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $dto = $this->productService->get($id);

        if (!$dto) {
            return $this->jsonError('Produkt nie istnieje', [], 404);
        }

        return $this->jsonSuccess('Szczegóły produktu', [
            'product' => $dto->toArray(),
        ]);
    }

    // UPDATE (PUT)
    #[OA\Put(
        path: '/api/products/{id}',
        summary: 'Pełna aktualizacja produktu (wszystkie pola wymagane)',
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/ProductUpdateRequest')
        ),
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true),
        ],
    )]
    #[Route('/{id}', name: 'api_products_put', methods: ['PUT'])]
    public function put(
        int $id,
        #[MapRequestPayload] ProductUpdateRequest $dto,
    ): JsonResponse {
        $product = $this->productService->findEntity($id);

        if (!$product) {
            return $this->jsonError('Produkt nie istnieje', [], 404);
        }

        $updated = $this->productService->updateFull($product, $dto);

        return $this->jsonSuccess('Produkt zaktualizowany (PUT)', [
            'product' => $updated->toArray(),
        ]);
    }

    // UPDATE (PATCH)
    #[OA\Patch(
        path: '/api/products/{id}',
        summary: 'Częściowa aktualizacja produktu',
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(ref: '#/components/schemas/ProductPatchRequest')
        ),
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true),
        ],
    )]
    #[Route('/{id}', name: 'api_products_patch', methods: ['PATCH'])]
    public function patch(int $id, Request $request): JsonResponse
    {
        $product = $this->productService->findEntity($id);

        if (!$product) {
            return $this->jsonError('Produkt nie istnieje', [], 404);
        }

        $data = json_decode($request->getContent(), true);

        $updatedDto = $this->productService->updateFromArray($product, $data);

        return $this->jsonSuccess('Produkt zaktualizowany (PATCH)', [
            'product' => $updatedDto->toArray(),
        ]);
    }

    // DELETE
    #[OA\Delete(
        summary: 'Usuwa produkt',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Usunięto'),
            new OA\Response(response: 404, description: 'Produkt nie istnieje'),
        ]
    )]
    #[Route('/{id}', name: 'api_products_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $product = $this->productService->findEntity($id);

        if (!$product) {
            return $this->jsonError('Produkt nie istnieje', [], 404);
        }

        $this->productService->delete($product);

        return $this->jsonSuccess('Produkt usunięty');
        // or return $this->jsonSuccess('Produkt usunięty', [], 204); // no content
    }
}
