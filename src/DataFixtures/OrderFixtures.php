<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Order;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class OrderFixtures extends Fixture
{
    /**
     * @return array<class-string<Fixture>>
     */
    public function getDependencies(): array
    {
        // [?] Wymusza poprawną kolejność (User musi istnieć przed Order)
        return [
            AppFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $email = 'test@example.com';
        $repo = $manager->getRepository(User::class);
        $user = $repo->findOneBy(['email' => $email]);

        if (!$user) {
            throw new \RuntimeException("User {$email} not found. Run UserFixtures first.");
        }

        for ($i = 1; $i <= 3; ++$i) {
            $order = new Order();
            $order->setUser($user);
            $order->setEmail($user->getEmail());
            $order->setAmount((string) (10.99 + $i));
            $manager->persist($order);
        }

        $manager->flush();
    }
}
