<?php
    use app\Api\V1\CommandeControllerV1;
    use app\middlewares\AuthMiddleware;

    Flight::group('/api/v1', function () {
        Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
        Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
    });

    
?>