<?php

declare(strict_types=1);

namespace App\Tests\Service;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class OrderApiTest extends WebTestCase
{
    private \Symfony\Bundle\FrameworkBundle\KernelBrowser $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = static::createClient();
    }

    public function testFullOrderFlow(): void
    {
        // 1. Login
        [$token, $refresh] = $this->login();

        // 2. Create product
        $productId = $this->createProduct($token);

        // 3. Add product to cart
        $this->addToCart($token, $productId, 2);

        // 4. Create order - NO JSON BODY! TODO!
        $this->client->request(
            'POST',
            '/api/orders',
            [],
            [],
            [
                'HTTP_AUTHORIZATION' => "Bearer $token",
            ]
        );

        $this->assertResponseStatusCodeSame(201);

        $data = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
        $this->assertArrayHasKey('id', $data['data']);

        $orderId = (int) $data['data']['id'];

        // 5. GET /api/orders/{id}
        $this->client->request(
            'GET',
            "/api/orders/$orderId",
            [],
            [],
            ['HTTP_AUTHORIZATION' => "Bearer $token"]
        );

        $this->assertResponseIsSuccessful();

        // 6. UPDATE order - MUST SEND: email + amount + totalPrice
        $this->client->request(
            'PUT',
            "/api/orders/$orderId",
            [],
            [],
            [
                'HTTP_AUTHORIZATION' => "Bearer $token",
                'CONTENT_TYPE' => 'application/json',
            ],
            json_encode([
                'email' => 'changed@example.com',
                'amount' => '123.45',
                'totalPrice' => '250.00',
            ])
        );

        $this->assertResponseIsSuccessful();

        // 7. DELETE order - controller returns 200
        $this->client->request(
            'DELETE',
            "/api/orders/$orderId",
            [],
            [],
            ['HTTP_AUTHORIZATION' => "Bearer $token"]
        );

        $this->assertResponseStatusCodeSame(200);

        // 8. GET after delete → 404
        $this->client->request(
            'GET',
            "/api/orders/$orderId",
            [],
            [],
            ['HTTP_AUTHORIZATION' => "Bearer $token"]
        );

        $this->assertResponseStatusCodeSame(404);
    }

    // TODO! Można przenieść do AuthFlowTest.
    public function testRefreshToken(): void
    {
        [$token, $refresh] = $this->login();

        $this->client->jsonRequest(
            'POST',
            '/api/token/refresh',
            ['refreshToken' => $refresh]
        );

        $this->assertResponseIsSuccessful();

        $data = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('token', $data['data']);
        $this->assertArrayHasKey('refresh_token', $data['data']);
    }

    /**
     * @return array{string,string}
     */
    private function login(): array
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

        return [$data['token'], $data['refresh_token']];
    }

    private function createProduct(string $token): int
    {
        $this->client->request(
            'POST',
            '/api/products',
            [],
            [],
            [
                'HTTP_AUTHORIZATION' => "Bearer $token",
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
            ],
            json_encode([
                'name' => 'API Created Product',
                'price' => '10.00',
                'description' => 'test',
            ])
        );

        $this->assertResponseStatusCodeSame(201);

        $data = json_decode($this->client->getResponse()->getContent(), true);

        return (int) $data['data']['id'];
    }

    private function addToCart(string $token, int $productId, int $quantity): void
    {
        $this->client->setServerParameter('HTTP_AUTHORIZATION', "Bearer $token");

        $this->client->jsonRequest('POST', '/api/cart/add', [
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);

        $this->assertResponseIsSuccessful();
    }
}
