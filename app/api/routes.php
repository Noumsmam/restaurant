<?php
    use app\middlewares\AuthMiddleware;
    use app\api\Response;
    use app\api\v1\CommandeControllerV1;

    Flight::group('/api/v1', function () {
        Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
        Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
        Flight::route('DELETE /commandes/@id', [CommandeControllerV1::class, 'supprimer']);
        Flight::route('POST /commandes',     [CommandeControllerV1::class, 'creer']);
        Flight::route('PUT /commandes/@id',  [CommandeControllerV1::class, 'modifier']);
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