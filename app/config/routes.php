<?php

use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\HomeControlleur;
use app\controllers\CommandeControlleur;
use app\controllers\CorbeilleControlleur;
use app\controllers\UtilisateurControlleur;
use app\controllers\PlatControlleur;
use app\controllers\StockControlleur;
use app\controllers\IngredientApiControlleur;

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
	$router->get('/login', [$utilisateurControlleur, 'loginPage']);
	$router->post('/login', [$utilisateurControlleur, 'login']);
	$router->get('/mot-de-passe-oublie', [$utilisateurControlleur, 'motDePasseOubliePage']);
	$router->post('/mot-de-passe-oublie', [$utilisateurControlleur, 'mdpOublier']);
	$router->get('/nouveau-mot-de-passe', [$utilisateurControlleur, 'nouveauMotDePassePage']);
	$router->post('/nouveau-mot-de-passe', [$utilisateurControlleur, 'updateMotDePasseOublie']);
	$router->get('/', [PlatControlleur::class, 'menuPublic']);
	$router->get('/plat/@id', [PlatControlleur::class, 'detailsPlat']);
	
	$router->group('', function (Router $router) use ($utilisateurControlleur) {
		$router->get('/logout', [$utilisateurControlleur, 'logout']);
		$router->get('/home', [HomeControlleur::class, 'index']);
		$router->get('/profil', [$utilisateurControlleur, 'profil']);
		$router->get('/commande', [CommandeControlleur::class, 'create']);
		$router->post('/commande', [CommandeControlleur::class, 'create']);
		$router->post('/payer', [CommandeControlleur::class, 'payeCommande']);
		$router->get('/commande/modifier/@idCommande', [CommandeControlleur::class, 'modifierCommande']);
		$router->post('/commande/modifier/@idCommande', [CommandeControlleur::class, 'modifierCommande']);
		$router->get('/commande/@idCommande', [CommandeControlleur::class, 'getCommandeDetails']);
		$router->get('/modifier-profil', [$utilisateurControlleur, 'modifierProfil']);
		$router->post('/modifier-profil', [$utilisateurControlleur, 'updateProfil']);
		$router->get('/nouveau-mot-de-passe', [$utilisateurControlleur, 'nouveauMotDePasse']);
		$router->post('/nouveau-mot-de-passe', [$utilisateurControlleur, 'updateMotDePasse']);
    }, [$authMiddleware, 'before']);

	$router->group('', function (Router $router) {
		$router->post('/commande/supprimer/@idCommande', [CommandeControlleur::class, 'supprimerCommande']);
		$router->get('/corbeille', [CorbeilleControlleur::class, 'index']);
		$router->post('/commande/restaurer/@idCommande', [CorbeilleControlleur::class, 'restaurerCommande']);
		$router->post('/plat/restaurer/@id', [CorbeilleControlleur::class, 'restaurerPlat']);
		$router->get('/dashboard', [HomeControlleur::class, 'dashboard']);
		$router->get('/stock/charger', [StockControlleur::class, 'charger']);
		$router->get('/stock', [StockControlleur::class, 'index']);
		$router->get('/historique-mouvements-stock', [StockControlleur::class, 'historiqueMouvements']);
		$router->post('/stock/store', [StockControlleur::class, 'store']);
		$router->get('/api/ingredients/@id/unite', [IngredientApiControlleur::class, 'getUnite']);
		$router->get('/historique-actions-sensibles', [HomeControlleur::class, 'historiqueActionsSensibles']);
		$router->get('/historique-changements-commandes', [HomeControlleur::class, 'historiqueChangementsCommandes']);
		$router->get('/plat', [PlatControlleur::class, 'getPlats']);
		$router->post('/plat', [PlatControlleur::class, 'createPlat']);
		$router->post('/plat/supprimer/@id', [PlatControlleur::class, 'supprimerPlat']);
		$router->get('/plats/ajouter', [PlatControlleur::class, 'ajouterPlat']);
		$router->post('/plats/ajouter', [PlatControlleur::class, 'createPlat']);
		$router->get('/plats/modifier/@id', [PlatControlleur::class, 'modifierPlat']);
		$router->post('/plats/modifier/@id', [PlatControlleur::class, 'updatePlat']);
    }, [$adminMiddleware, 'before']);

	$app->map('notFound', function () {
		Flight::response()->status(404);
		Flight::render('erreurs/notFound');
	});
}, );