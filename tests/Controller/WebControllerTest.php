<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

// Testuje pojedynczy endpoint, prosty request -> assert -> gotowe
final class WebControllerTest extends WebTestCase
{
    public function testGetIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
    }

    public function testGetOrdersWithAuth(): void
    {
        $client = static::createClient();

        // LOGIN
        $client->request(
            method: 'POST',
            uri: '/api/login',
            server: [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
            ],
            content: json_encode([
                'email' => 'test@example.com', // musi pochodzić z fixtures
                'password' => 'test123',
            ])
        );

        $this->assertSame(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('token', $data);

        $token = $data['token'];

        // REQUEST z poprawnym nagłówkiem
        $client->request('GET', '/api/orders', server: [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        // Jeśli endpoint jest pusty możesz mieć 200 lub 204
        $status = $client->getResponse()->getStatusCode();
        $this->assertTrue(in_array($status, [200, 204]), 'Endpoint returned '.$status);
    }

    public function testCreateProductUnauthorized(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/products', content: json_encode([
            'name' => 'Test',
            'price' => 10,
        ]));

        $this->assertEquals(401, $client->getResponse()->getStatusCode());
    }

    public function testNotFoundRoute(): void
    {
        $client = static::createClient();
        $client->request('GET', '/xxx-not-exist');

        $this->assertEquals(404, $client->getResponse()->getStatusCode());
    }
}
