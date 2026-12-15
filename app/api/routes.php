<?php
    use app\Api\V1\CommandeControllerV1;
    use app\middlewares\AuthMiddleware;
    use app\controllers\api\Response;


    Flight::group('/api/v1', function () {
        Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
        Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
    });

    Flight::map('notFound', function () {
		if (str_starts_with(Flight::request()->url, '/api')) {
			Response::erreur('Route introuvable', 404);
		} else {
			Flight::response()->status(404);
			Flight::render('erreurs/notFound');
		}
	});
?>