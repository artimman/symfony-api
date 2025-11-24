<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Entity\Cart;
use App\Entity\Product;
use App\Entity\User;
use App\Repository\CartRepository;
use App\Repository\ProductRepository;
use App\Service\CartService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

final class CartServiceTest extends TestCase
{
    public function testGetOrCreateCartForUser(): void
    {
        $user = new User();
        $product = new Product();
        $cart = new Cart();
        $cart->setUser($user);

        // entity manager mock
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects($this->once())->method('persist');
        $em->expects($this->once())->method('flush');

        // repo mock
        $repo = $this->createMock(CartRepository::class);
        $repo->method('findOneBy')
             ->with(['user' => $user])
             ->willReturn(null);

        // repo mock
        $repoProduct = $this->createMock(ProductRepository::class);
        $repoProduct->method('find')
            ->with($product->getId())
            ->willReturn($product);

        $service = new CartService($em, $repo, $repoProduct);

        $created = $service->getOrCreateCartForUser($user);

        $this->assertInstanceOf(Cart::class, $created);
        $this->assertSame($user, $created->getUser());
    }
}
