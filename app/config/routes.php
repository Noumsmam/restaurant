<?php

use app\controllers\BeneficeControlleur;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$app->render('menu');
	});
	$BenefController = new BeneficeControlleur($app);
	$router->get('/benefice/@critere', [$BenefController, 'getBenef']);
	
}, [ SecurityHeadersMiddleware::class ]);