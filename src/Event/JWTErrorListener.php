<?php

declare(strict_types=1);

namespace App\Event;

use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTExpiredEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTInvalidEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTNotFoundEvent;
use Symfony\Component\HttpFoundation\JsonResponse;

class JWTErrorListener
{
    public function onJWTInvalid(JWTInvalidEvent $event): void
    {
        $event->setResponse(new JsonResponse([
            'success' => false,
            'message' => 'Token nieprawidłowy',
            'errors' => ['Invalid JWT Token'],
        ], 401));
    }

    public function onJWTNotFound(JWTNotFoundEvent $event): void
    {
        $event->setResponse(new JsonResponse([
            'success' => false,
            'message' => 'Brak tokena uwierzytelniającego',
            'errors' => ['JWT Token not found'],
        ], 401));
    }

    public function onJWTExpired(JWTExpiredEvent $event): void
    {
        $event->setResponse(new JsonResponse([
            'success' => false,
            'message' => 'Token wygasł – odśwież sesję',
            'errors' => ['Expired JWT Token'],
        ], 401));
    }
}
