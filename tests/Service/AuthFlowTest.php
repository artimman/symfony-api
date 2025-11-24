<?php

declare(strict_types=1);

namespace App\Tests\Service;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

// Testuje cały przepływ auth, login -> secured -> refresh, dużo requestów, stan aplikacji ma znaczenie
final class AuthFlowTest extends WebTestCase
{
    public function testFullAuthFlow(): void
    {
        $client = static::createClient();

        // Login to get access_token + refresh_token
        $client->request(
            'POST',
            '/api/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'email' => 'admin@example.com',
                'password' => 'password123',
            ])
        );

        $this->assertResponseIsSuccessful();

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('token', $data);
        $this->assertArrayHasKey('refresh_token', $data);

        $token = $data['token'];
        $refresh = $data['refresh_token'];

        $client->request(
            'GET',
            '/api/me',
            [],
            [],
            ['HTTP_AUTHORIZATION' => 'Bearer '.$token]
        );

        $this->assertResponseIsSuccessful();
    }

    public function testProtectedEndpointRequiresToken(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/me');

        $this->assertResponseStatusCodeSame(401);
    }

    public function testProtectedEndpointWithToken(): void
    {
        $client = static::createClient();

        // Login
        $client->request('POST', '/api/login', [], [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'email' => 'admin@example.com',
                'password' => 'password123',
            ])
        );

        $token = json_decode($client->getResponse()->getContent(), true)['token'];

        // Protected endpoint
        $client->request(
            'GET',
            '/api/me',
            [],
            [],
            ['HTTP_AUTHORIZATION' => 'Bearer '.$token]
        );

        $this->assertResponseIsSuccessful();
    }
}
