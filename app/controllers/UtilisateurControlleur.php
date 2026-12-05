<?php

namespace app\controllers;

use app\models\UtilisateurModel;
use flight\Engine;
use Flight;

class UtilisateurControlleur {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

    public function inscriptionPage() {
        Flight::render('inscription');
    }

	public function inscrire() {
        $nom = Flight::request()->data->nom;
        $prenom = Flight::request()->data->prenom;
        $email = Flight::request()->data->email;
        $motDePasse = Flight::request()->data->mot_de_passe;

        $utilisateurModel = new UtilisateurModel();
        $utilisateurExistant = $utilisateurModel->getUtilisateurByEmail($email);

        if ($utilisateurExistant) {
            Flight::render('inscription', ['error' => 'Un utilisateur avec cet email existe déjà.']);
            return;
        }

        $utilisateurModel->createUtilisateur($nom, $prenom, $email, $motDePasse);

        Flight::redirect('/');
    }

    public function loginPage() {
        Flight::render('login');
    }

    public function login() {
        $email = Flight::request()->data->email;
        $motDePasse = Flight::request()->data->mot_de_passe;

        $utilisateurModel = new UtilisateurModel();
        $utilisateur = $utilisateurModel->getUtilisateurByEmail($email);

        if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            Flight::render('login', ['error' => 'Email ou mot de passe incorrect.']);
            return;
        }

        session_start();
        $_SESSION['user'] = [
            'id' => $utilisateur['id'],
            'nom' => $utilisateur['nom'],
            'prenom' => $utilisateur['prenom'],
            'email' => $utilisateur['email'],
            'id_role' => $utilisateur['id_role']
        ];

        Flight::redirect('/home');
    }

    public function logout() {
        session_destroy();
        Flight::redirect('/');
    }
}