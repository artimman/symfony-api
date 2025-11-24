<?php

declare(strict_types=1);

namespace App\Event;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;

class ApiErrorExceptionListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        $request = $event->getRequest();

        // Reagujemy tylko na API
        if (!str_starts_with($request->getPathInfo(), '/api')) {
            return;
        }

        $e = $event->getThrowable();
        $status = 500;
        $errors = null;

        // Obsługa wyjątków walidacji (ValidationFailedException)
        if ($e instanceof ValidationFailedException) {
            $status = 422;
            $violations = $e->getViolations();

            $errors = [];
            foreach ($violations as $violation) {
                $errors[$violation->getPropertyPath()][] = $violation->getMessage();
            }
        }

        // Obsługa HttpException (np. NotFound, AccessDenied, 401)
        elseif ($e instanceof HttpExceptionInterface) {
            $status = $e->getStatusCode();
        }

        $payload = [
            'status' => $status,
            'title' => $e->getMessage(),
        ];

        if ($errors) {
            $payload['errors'] = $errors;
        }

        $event->setResponse(new JsonResponse($payload, $status));
    }
}
