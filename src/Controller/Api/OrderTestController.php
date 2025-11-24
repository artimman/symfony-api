<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Dto\Orders\OrderCreateRequest;
use App\Entity\Order;
use App\Entity\User;
use App\Service\OrderService;
use App\Trait\JsonResponseTrait;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[OA\Tag(
    name: 'Orders',
    description: 'Operacje na zamówieniach'
)]
#[Route('/api/orders')]
final class OrderTestController extends AbstractController
{
    use JsonResponseTrait;

    #[OA\Post(
        path: '/api/orders/test',
        summary: 'Tworzy testowe zamówienie',
        description: 'Tworzy przykładowe zamówienie. Wymaga jedynie email oraz amount.',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/OrderCreateRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Zamówienie utworzone',
                content: new OA\JsonContent(ref: '#/components/schemas/OrderCreateResponse')
            ),
            new OA\Response(response: 422, description: 'Błędne dane wejściowe'),
            new OA\Response(response: 500, description: 'Błąd serwera'),
        ]
    )]
    #[Route('/test', name: 'api_orders_test', methods: ['POST'])]
    public function test(
        #[MapRequestPayload] OrderCreateRequest $dto,
        OrderService $orderService,
        #[CurrentUser] ?User $user,
    ): JsonResponse {
        $order = $orderService->createOrder([
            'email' => $dto->email,
            'amount' => $dto->amount,
        ], $user);

        /* @var Order $order */
        return $this->jsonSuccess('Zamówienie utworzone', [
            'id' => $order->getId(),
            'email' => $order->getEmail(),
            'amount' => (float) $order->getAmount(),
        ], 201);
    }
}
