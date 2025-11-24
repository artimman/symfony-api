<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Dto\Orders\OrderUpdateRequest;
use App\Entity\Order;
use App\Entity\User;
use App\Service\CartService;
use App\Service\OrderService;
use App\Trait\JsonResponseTrait;
use Doctrine\ORM\EntityManagerInterface;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[OA\Tag(
    name: 'Orders',
    description: 'Operacje na zamówieniach'
)]
#[Route('/api/orders')]
final class OrderController extends AbstractController
{
    use JsonResponseTrait;

    public function __construct(
        private readonly OrderService $orderService,
        private readonly CartService $cartService,
    ) {
    }

    #[OA\Get(
        path: '/api/orders',
        summary: 'Lista zamówień użytkownika',
        tags: ['Orders'],
        security: [['Bearer' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(ref: '#/components/schemas/OrderListResponse')
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    #[Route('', name: 'api_orders_list', methods: ['GET'])]
    public function list(
        EntityManagerInterface $entityManager,
        #[CurrentUser] ?User $user,
    ): JsonResponse {
        if (!$user) {
            return $this->jsonError('Brak autoryzacji', [], 401);
        }

        $orders = $entityManager->getRepository(Order::class)
            ->findBy(['user' => $user], ['createdAt' => 'DESC']);

        $data = array_map(
            fn (Order $o) => $this->orderService->orderToArray($o),
            $orders
        );

        return $this->jsonSuccess('Zamówienia użytkownika', ['orders' => $data]);
    }

    #[OA\Get(
        path: '/api/orders/{id}',
        summary: 'Pobierz zamówienie po Id',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [new OA\Response(
            response: 200,
            description: 'Szczegóły zamówienia'
        ),
            new OA\Response(response: 404, description: 'Nie znaleziono'),
        ]
    )]
    #[Route('/{id}', name: 'api_orders_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $order = $this->orderService->find($id);

        if (!$order) {
            return $this->jsonError('Nie znaleziono zamówienia', [], 404);
        }

        return $this->jsonSuccess('Zamówienie po Id', ['order' => $this->mapOrder($order)]);
    }

    #[OA\Post(
        path: '/api/orders',
        summary: 'Tworzy zamówienie z koszyka',
        tags: ['Orders'],
        security: [['Bearer' => []]],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Zamówienie utworzone',
                content: new OA\JsonContent(ref: '#/components/schemas/OrderCreateResponse')
            ),
            new OA\Response(response: 400, description: 'Koszyk jest pusty'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    #[Route('', name: 'api_orders_create', methods: ['POST'])]
    public function create(#[CurrentUser] ?User $user): JsonResponse
    {
        if (!$user) {
            return $this->jsonError('Brak autoryzacji', [], 401);
        }

        $cart = $this->cartService->getOrCreateCartForUser($user);

        /**
         * @var array{
         *   items: list<array{
         *     product: array{id: int|null, name: string|null, price: string},
         *     quantity: int,
         *     line_total: string
         *   }>,
         *   total: string
         * } $payload
         */
        $payload = $this->cartService->cartToArray($cart);

        if (empty($payload['items'])) {
            return $this->jsonError('Koszyk jest pusty', [], 400);
        }

        $order = $this->orderService->createOrderFromCart($user, $payload);

        $this->cartService->clearCart($user);

        return $this->jsonSuccess('Zamówienie utworzone', $this->orderService->orderToArray($order), 201);
    }

    #[OA\Put(
        path: '/api/orders/{id}',
        summary: 'Aktualizuj zamówienie',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/OrderUpdateRequest')
        )
    )]
    #[Route('/{id}', name: 'api_orders_update', methods: ['PUT'])]
    public function update(
        int $id,
        #[MapRequestPayload] OrderUpdateRequest $dto,
    ): JsonResponse {
        $order = $this->orderService->find($id);
        if (!$order) {
            return $this->jsonError('Nie znaleziono zamówienia', [], 404);
        }

        $order = $this->orderService->updateOrder($order, [
            'email' => $dto->email,
            'amount' => $dto->amount,
            'totalPrice' => $dto->totalPrice,
        ]);

        return $this->jsonSuccess('Zamówienie zaktualizowane', ['order' => $this->mapOrder($order)]);
    }

    #[OA\Delete(
        path: '/api/orders/{id}',
        summary: 'Usuń zamówienie'
    )]
    #[Route('/{id}', name: 'api_orders_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $order = $this->orderService->find($id);

        if (!$order) {
            return $this->jsonError('Nie znaleziono zamówienia', [], 404);
        }

        $this->orderService->deleteOrder($order);

        return $this->jsonSuccess('Zamówienie usunięte');
    }

    /**
     * @return array{id: int, email: string, amount: string, totalPrice: string, createdAt: string}
     */
    private function mapOrder(Order $o): array
    {
        return [
            'id' => $o->getId(),
            'email' => $o->getEmail(),
            'amount' => $o->getAmount(),
            'totalPrice' => $o->getTotalPrice(),
            'createdAt' => $o->getCreatedAt()->format(\DateTime::ATOM),
        ];
    }

    /** @phpstan-ignore-next-line */
    private function getRequest(): Request
    {
        return $this->container->get('request_stack')->getCurrentRequest();
    }
}
