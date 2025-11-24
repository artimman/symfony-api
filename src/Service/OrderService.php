<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;
use App\Entity\User;
use App\Event\OrderCreatedEvent;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class OrderService
{
    public function __construct(
        private EntityManagerInterface $em,
        private EventDispatcherInterface $dispatcher,
    ) {
    }

    public function find(int $id): ?Order
    {
        return $this->em->getRepository(Order::class)->find($id);
    }

    /**
     * @param array{email: string, amount: string} $data
     */
    public function createOrder(array $data, ?User $user): Order
    {
        if (!$user) {
            throw new \RuntimeException('No users found! User must be logged in to the API.');
        }

        $order = new Order();
        $order->setUser($user);
        $order->setEmail($data['email']);
        $order->setAmount($data['amount']);

        $this->em->persist($order);
        $this->em->flush();

        $this->dispatcher->dispatch(new OrderCreatedEvent($order));

        return $order;
    }

    /**
     * @param array{email?: string, amount?: string, totalPrice?: string} $data
     */
    public function updateOrder(Order $order, array $data): Order
    {
        if (isset($data['email'])) {
            $order->setEmail($data['email']);
        }

        if (isset($data['amount'])) {
            $order->setAmount($data['amount']);
        }

        if (isset($data['totalPrice'])) {
            $order->setTotalPrice($data['totalPrice']);
        }

        $this->em->persist($order);
        $this->em->flush();

        return $order;
    }

    public function deleteOrder(Order $order): void
    {
        $this->em->remove($order);
        $this->em->flush();
    }

    /**
     * Tworzy zamówienie na podstawie koszyka.
     *
     * @param array{
     *   items: non-empty-list<array{
     *     product: array{id: int|null, name: string|null, price: string},
     *     quantity: int,
     *     line_total: string
     *   }>,
     *   total: string
     * } $cartArray
     */
    public function createOrderFromCart(User $user, array $cartArray): Order
    {
        $order = new Order();
        $order->setUser($user);
        $order->setEmail($user->getEmail());

        // total jako string DECIMAL
        $total = '0.00';

        foreach ($cartArray['items'] as $it) {
            $productData = $it['product'];
            $qty = (int) $it['quantity'];
            $price = (string) $productData['price']; // string DECIMAL

            $product = $this->em->getRepository(Product::class)
                ->find((int) $productData['id']);

            if (!$product) {
                throw new \RuntimeException('Product not found: '.$productData['id']);
            }

            $item = new OrderItem();
            $item->setProduct($product);
            $item->setQuantity($qty);
            $item->setPrice($price);

            // line_total - string DECIMAL
            $lineTotal = bcmul($price, (string) $qty, 2);
            $item->setLineTotal($lineTotal);

            $order->addItem($item);
            $this->em->persist($item);

            // sumowanie big-decimal
            $total = bcadd($total, $lineTotal, 2);
        }

        // total w zamówieniu
        $order->setTotalPrice($total);

        $this->em->persist($order);
        $this->em->flush();

        return $order;
    }

    /**
     * @return array<string, mixed>
     */
    public function orderToArray(Order $order): array
    {
        $items = [];
        foreach ($order->getItems() as $it) {
            $prod = $it->getProduct();
            $items[] = [
                'product' => $prod ? ['id' => $prod->getId(), 'name' => $prod->getName()] : null,
                'quantity' => $it->getQuantity(),
                'price' => $it->getPrice(),
            ];
        }

        return [
            'id' => $order->getId(),
            'createdAt' => $order->getCreatedAt()->format('Y-m-d H:i:s'),
            'total' => $order->getTotalPrice(),
            'items' => $items,
        ];
    }

    /**
     * @return array{
     *     items: array<int, Order>,
     *     meta: array{
     *         page: int,
     *         perPage: int,
     *         total: int,
     *         totalPages: int
     *     }
     * }
     */
    public function listPaginated(int $page = 1, int $perPage = 10): array
    {
        $qb = $this->em->getRepository(Order::class)->createQueryBuilder('o')
            ->orderBy('o.createdAt', 'DESC')
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage);

        $paginator = new Paginator($qb);
        $total = count($paginator);
        /** @var array<int, Order> $items */
        $items = iterator_to_array($paginator->getIterator());

        $meta = [
            'page' => $page,
            'perPage' => $perPage,
            'total' => $total,
            'totalPages' => (int) ceil($total / $perPage),
        ];

        return ['items' => $items, 'meta' => $meta];
    }
}
