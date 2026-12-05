<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

use app\controllers\CategorieControlleur;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$categorieControlleur = new CategorieControlleur($app);
	$router->get('/', [$categorieControlleur, 'getCategories']);
	
}, [ SecurityHeadersMiddleware::class ]);