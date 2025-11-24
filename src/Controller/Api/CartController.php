<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Dto\Cart\CartAddRequest;
use App\Entity\User;
use App\Service\CartService;
use App\Trait\JsonResponseTrait;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[OA\Tag(
    name: 'Cart',
    description: 'Operacje na koszyku użytkownika'
)]
#[Route('/api/cart')]
final class CartController extends AbstractController
{
    use JsonResponseTrait;

    public function __construct(
        private readonly CartService $cartService,
    ) {
    }

    #[OA\Get(
        path: '/api/cart',
        summary: 'Pobiera koszyk użytkownika',
        tags: ['Cart'],
        security: [['Bearer' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Koszyk użytkownika',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'TODO! Koszyk'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            ref: '#/components/schemas/Cart'
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    #[Route('', name: 'api_cart_get', methods: ['GET'])]
    public function getCart(#[CurrentUser] ?User $user): JsonResponse
    {
        if (!$user) {
            return $this->jsonError('Brak autoryzacji', [], 401);
        }

        $cart = $this->cartService->getOrCreateCartForUser($user);
        $payload = $this->cartService->cartToArray($cart);

        return $this->jsonSuccess('Koszyk', $payload);
    }

    #[OA\Post(
        path: '/api/cart/add',
        summary: 'Dodaje produkt do koszyka',
        tags: ['Cart'],
        security: [['Bearer' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                    new OA\Property(property: 'quantity', type: 'integer', example: 2),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Produkt dodany do koszyka',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Produkt dodany do koszyka'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Produkt nie istnieje'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    #[Route('/add', name: 'api_cart_add', methods: ['POST'])]
    public function addToCart(
        #[MapRequestPayload] CartAddRequest $dto,
        #[CurrentUser] ?User $user,
    ): JsonResponse {
        if (!$user) {
            return $this->jsonError('Brak autoryzacji', [], 401);
        }

        try {
            $cart = $this->cartService->addProduct($user, $dto->product_id, $dto->quantity);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage(), [], 404);
        }

        return $this->jsonSuccess('Produkt dodany do koszyka', $this->cartService->cartToArray($cart));
    }

    #[OA\Delete(
        path: '/api/cart/remove/{productId}',
        summary: 'Usuwa produkt z koszyka',
        tags: ['Cart'],
        security: [['Bearer' => []]],
        parameters: [
            new OA\Parameter(
                name: 'productId',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Produkt usunięty z koszyka',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Produkt usunięty z koszyka'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    #[Route('/remove/{productId}', name: 'api_cart_remove', methods: ['DELETE'])]
    public function removeFromCart(int $productId, #[CurrentUser] ?User $user): JsonResponse
    {
        if (!$user) {
            return $this->jsonError('Brak autoryzacji', [], 401);
        }

        $cart = $this->cartService->removeProduct($user, $productId);

        return $this->jsonSuccess('Produkt usunięty z koszyka', $this->cartService->cartToArray($cart));
    }
}
