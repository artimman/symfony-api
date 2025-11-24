<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\ProductDto;
use App\Dto\Products\ProductUpdateRequest;
use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

class ProductService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ProductRepository $productRepository,
        private readonly TagAwareCacheInterface $cacheProductsList,
        private readonly TagAwareCacheInterface $cacheProductsItem,
    ) {
    }

    /**
     * DTO list - Zwróć tablicę ProductDto.
     *
     * @return ProductDto[]
     */
    public function list(): array
    {
        return $this->cacheProductsList->get('products_list', function (ItemInterface $item) {
            $item->tag(['products']);
            $item->expiresAfter(3600);

            $entities = $this->productRepository->findAllOptimized();

            return array_map(fn (Product $p) => ProductDto::fromEntity($p), $entities);
        });
    }

    /**
     * DTO single.
     */
    public function get(int $id): ?ProductDto
    {
        $product = $this->cacheProductsItem->get("product_$id", function (ItemInterface $item) use ($id) {
            $item->tag(['products', "product_$id"]);
            $item->expiresAfter(3600);

            return $this->productRepository->findOneOptimized($id);
        });

        return $product ? ProductDto::fromEntity($product) : null;
    }

    /**
     * CREATE.
     */
    public function create(string $name, string $price, ?string $description): Product
    {
        $product = (new Product())
            ->setName($name)
            ->setPrice($price)
            ->setDescription($description)
            ->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($product);
        $this->em->flush();

        $this->invalidate();

        return $product;
    }

    /**
     * UPDATE (PUT).
     */
    public function updateFull(Product $product, ProductUpdateRequest $dto): ProductDto
    {
        $product->setName($dto->name);
        $product->setPrice($dto->price);
        $product->setDescription($dto->description);

        $this->em->flush();
        $this->invalidate($product->getId());

        return ProductDto::fromEntity($product);
    }

    /**
     * UPDATE (PATCH).
     *
     * @param array<string, mixed> $data
     */
    public function updateFromArray(Product $product, array $data): ProductDto
    {
        if (isset($data['name'])) {
            $product->setName($data['name']);
        }
        if (isset($data['price'])) {
            $product->setPrice($data['price']);
        }
        if (isset($data['description'])) {
            $product->setDescription($data['description']);
        }

        $this->em->flush();
        $this->invalidate($product->getId());

        return ProductDto::fromEntity($product);
    }

    /**
     * DELETE.
     */
    public function delete(Product $product): void
    {
        $id = $product->getId();

        $this->em->remove($product);
        $this->em->flush();

        $this->invalidate($id);
    }

    /**
     * Entity getter for update/delete.
     */
    public function findEntity(int $id): ?Product
    {
        return $this->productRepository->find($id);
    }

    /**
     * Cache invalidation.
     *
     * REDIS i automatyczna INVALIDACJA.
     * Za każdym create/update/delete: lista produktów jest odświeżana, pojedynczy produkt jest odświeżany,nie ma starych/cachowanych danych po modyfikacji.
     * Prawdziwa optymalizacja kiedy jest dużo danych, relacje, joiny, DTO.
     */
    private function invalidate(?int $id = null): void
    {
        $this->cacheProductsList->invalidateTags(['products']);

        if (null !== $id) {
            $this->cacheProductsItem->invalidateTags(["product_$id"]);
        }
    }
}
