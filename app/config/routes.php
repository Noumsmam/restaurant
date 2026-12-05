<?php

use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use flight\Engine;
use flight\net\Router;

use app\controllers\CategorieControlleur;
use app\controllers\UtilisateurControlleur;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$categorieControlleur = new CategorieControlleur($app);
	$utilisateurControlleur = new UtilisateurControlleur($app);
	$authMiddleware = new AuthMiddleware($app, [1]);

	$router->get('/inscription', [$utilisateurControlleur, 'inscriptionPage']);
	$router->post('/inscription', [$utilisateurControlleur, 'inscrire']);
	$router->get('/', [$utilisateurControlleur, 'loginPage']);
	$router->post('/login', [$utilisateurControlleur, 'login']);
	
	$router->group('', function (Router $router) use ($categorieControlleur, $utilisateurControlleur) {
        $router->get('/home', [$categorieControlleur, 'getCategories']);
		$router->get('/logout', [$utilisateurControlleur, 'logout']);
    }, [$authMiddleware, 'before']);
	
}, [ SecurityHeadersMiddleware::class ]);