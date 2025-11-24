<?php

declare(strict_types=1);

namespace App\Tests\Service;

// use App\DataFixtures\OrderFixtures;
// use Liip\TestFixturesBundle\Services\DatabaseToolCollection;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProductApiTest extends WebTestCase
{
    private \Symfony\Bundle\FrameworkBundle\KernelBrowser $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = static::createClient();

        /* TODO! Automatyczne ładowanie fixtures przed każdym testem
        $this->databaseTool = static::getContainer()
            ->get(DatabaseToolCollection::class)
            ->get();

        $this->databaseTool->loadFixtures([
            OrderFixtures::class
        ]); */
    }

    public function testProductList(): void
    {
        $token = $this->login();

        $this->client->request('GET', '/api/products', server: [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
            'HTTP_ACCEPT' => 'application/json',
        ]);

        $this->assertResponseStatusCodeSame(200);
    }

    public function testProductCreate(): void
    {
        $token = $this->login();

        $this->client->request(
            'POST',
            '/api/products',
            server: [
                'HTTP_AUTHORIZATION' => 'Bearer '.$token,
                'CONTENT_TYPE' => 'application/json',
            ],
            content: json_encode([
                'name' => 'Test Product',
                'price' => '19.99',
                'description' => 'Test opis',
            ])
        );

        $this->assertResponseStatusCodeSame(201);

        $json = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $json);
        $this->assertArrayHasKey('id', $json['data']);
    }

    private function login(): string
    {
        $this->client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'email' => 'test@example.com',
                'password' => 'test123',
            ])
        );

        $this->assertResponseIsSuccessful();
        $data = json_decode($this->client->getResponse()->getContent(), true);

        return $data['token'];
    }
}
