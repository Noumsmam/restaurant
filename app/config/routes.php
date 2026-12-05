<?php

use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\HomeControlleur;
use app\controllers\CommandeControlleur;
use app\controllers\UtilisateurControlleur;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$utilisateurControlleur = new UtilisateurControlleur($app);
	$authMiddleware = new AuthMiddleware($app, []);
	$adminMiddleware = new AuthMiddleware($app, [1]);

	$router->get('/inscription', [$utilisateurControlleur, 'inscriptionPage']);
	$router->post('/inscription', [$utilisateurControlleur, 'inscrire']);
	$router->get('/', [$utilisateurControlleur, 'loginPage']);
	$router->post('/login', [$utilisateurControlleur, 'login']);
	
	$router->group('', function (Router $router) use ($utilisateurControlleur) {
		$router->get('/logout', [$utilisateurControlleur, 'logout']);
		$router->get('/home', [HomeControlleur::class, 'index']);
		$router->get('/commande', [CommandeControlleur::class, 'create']);
		$router->post('/commande', [CommandeControlleur::class, 'create']);
		$router->get('/commande/@idCommande', [CommandeControlleur::class, 'getCommandeDetails']);
		$router->delete('/commande/@idCommande', [CommandeControlleur::class, 'supprimerCommande']);
    }, [$authMiddleware, 'before']);

	$router->group('', function (Router $router) {
		$router->get('/commande/supprimer/@idCommande', [CommandeControlleur::class, 'supprimerCommande']);
    }, [$adminMiddleware, 'before']);

	$app->map('notFound', function () {
		Flight::response()->status(404);
		Flight::render('erreurs/notFound');
	});
		
}, );