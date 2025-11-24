<?php

declare(strict_types=1);

namespace App\Dto\Orders;

use OpenApi\Attributes as OA;

/*
#[OA\Schema(schema: 'OrderListResponse')]
class OrderListResponse
{
    #[OA\Property(type: 'boolean', example: true)]
    public bool $success;

    #[OA\Property(type: 'string', example: 'Zamówienia użytkownika')]
    public string $message;

    /**
     * @var array<string,mixed>
     * /
    #[OA\Property(
        type: 'array',
        items: new OA\Items(ref: '#/components/schemas/Order')
    )]
    public array $orders;
} */

#[OA\Schema(
    schema: 'OrderListResponse',
    description: 'Lista zamówień użytkownika'
)]
class OrderListResponse
{
    public function __construct(
        #[OA\Property(example: true)]
        public bool $success,
        #[OA\Property(example: 'Zamówienia użytkownika')]
        public string $message,

        /** @var array<string,mixed> */
        #[OA\Property(
            type: 'object',
            properties: [
                new OA\Property(
                    property: 'orders',
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/OrderResponse')
                ),
            ]
        )]
        public array $data = [],
    ) {
    }
}
