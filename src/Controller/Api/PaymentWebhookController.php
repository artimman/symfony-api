<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Dto\Payments\PaymentWebhookRequest;
use App\Trait\JsonResponseTrait;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[OA\Tag(
    name: 'Payments',
    description: 'Webhooki i integracje płatności'
)]
#[Route('/api/payments')]
final class PaymentWebhookController extends AbstractController
{
    use JsonResponseTrait;

    #[OA\Post(
        path: '/api/payments/webhook',
        summary: 'Mock webhook płatności',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/PaymentWebhookRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dane webhooka przyjęte',
                content: new OA\JsonContent(ref: '#/components/schemas/PaymentWebhookResponse')
            ),
        ]
    )]
    #[Route('/webhook', name: 'api_payments_webhook', methods: ['POST'])]
    public function webhook(
        #[MapRequestPayload] PaymentWebhookRequest $dto,
    ): JsonResponse {
        return $this->jsonSuccess('Webhook przyjęty', [
            'order_id' => $dto->order_id,
            'status' => $dto->status,
        ]);
    }
}
