<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\User;
use App\Repository\CartRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;

class CartService
{
    public function __construct(
        private EntityManagerInterface $em,
        private CartRepository $cartRepository,
        private ProductRepository $productRepository,
    ) {
    }

    public function getOrCreateCartForUser(User $user): Cart
    {
        $cart = $this->cartRepository->findOneBy(['user' => $user]);
        if (!$cart) {
            $cart = new Cart();
            $cart->setUser($user);
            $this->em->persist($cart);
            $this->em->flush();
        }

        return $cart;
    }

    public function addProduct(User $user, int $productId, int $quantity = 1): Cart
    {
        $product = $this->productRepository->find($productId);
        if (!$product) {
            throw new \InvalidArgumentException('Product not found');
        }

        $cart = $this->getOrCreateCartForUser($user);

        // if item exists, increase qty
        foreach ($cart->getItems() as $item) {
            if ($item->getProduct()->getId() === $productId) {
                $item->setQuantity($item->getQuantity() + $quantity);
                $this->em->flush();

                return $cart;
            }
        }

        $item = new CartItem();
        $item->setProduct($product);
        $item->setQuantity($quantity);
        $cart->addItem($item);
        $this->em->persist($item);
        $this->em->flush();

        return $cart;
    }

    public function removeProduct(User $user, int $productId): Cart
    {
        $cart = $this->getOrCreateCartForUser($user);
        foreach ($cart->getItems() as $item) {
            if ($item->getProduct()->getId() === $productId) {
                $cart->removeItem($item);
                $this->em->remove($item);
                $this->em->flush();
                break;
            }
        }

        return $cart;
    }

    public function clearCart(User $user): void
    {
        $cart = $this->getOrCreateCartForUser($user);
        foreach ($cart->getItems() as $item) {
            $this->em->remove($item);
        }
        $this->em->flush();
    }

    /**
     * @return array{
     *   items: list<array{
     *     product: array{id:int|null, name:string|null, price:float},
     *     quantity:int,
     *     line_total:float
     *   }>,
     *   total: float
     * }
     */
    public function cartToArray(Cart $cart): array
    {
        $items = [];
        $total = 0.0;
        foreach ($cart->getItems() as $item) {
            $prod = $item->getProduct();
            $price = (float) $prod->getPrice();
            $qty = $item->getQuantity();
            $items[] = [
                'product' => [
                    'id' => $prod->getId(),
                    'name' => $prod->getName(),
                    'price' => $price,
                ],
                'quantity' => $qty,
                'line_total' => $price * $qty,
            ];
            $total += $price * $qty;
        }

        return ['items' => $items, 'total' => $total];
    }
}
