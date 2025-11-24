<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // INFO: Klasa AppFixtures wykonuje się na początku,
        // więc User musi istnieć przed Product, Order itp.
        $repo = $manager->getRepository(User::class);

        $users = [
            ['admin@example.com', ['ROLE_ADMIN'], 'password123'],
            ['user@example.com', ['ROLE_USER'], 'password123'],
            ['test@example.com', ['ROLE_USER'], 'test123'],
        ];

        foreach ($users as [$email, $roles, $password]) {
            if ($repo->findOneBy(['email' => $email])) {
                continue; // jeśli istnieje - nie dodajemy
            }

            $u = new User();
            $u->setEmail($email);
            $u->setRoles($roles);
            $u->setPassword(
                $this->passwordHasher->hashPassword($u, $password)
            );

            $manager->persist($u);
        }

        $manager->flush();
    }
}
