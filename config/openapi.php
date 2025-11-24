<?php

use OpenApi\Generator;

return function () {
    $openapi = Generator::scan([
        __DIR__ . '/../src/Controller',
        __DIR__ . '/../src/Dto',
    ]);

    file_put_contents(__DIR__ . '/../public/openapi.json', $openapi->toJson());
};
