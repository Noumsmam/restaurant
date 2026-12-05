<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\HomeControlleur;
use app\controllers\CommandeControlleur;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', [HomeControlleur::class, 'index']);
	$router->get('/commande', [CommandeControlleur::class, 'create']);
	$router->post('/commande', [CommandeControlleur::class, 'create']);
	
}, );