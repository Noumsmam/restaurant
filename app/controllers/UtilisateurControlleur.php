<?php

namespace app\controllers;

use app\models\UtilisateurModel;
use flight\Engine;
use Flight;
use Valitron\Validator;

class UtilisateurControlleur {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

    public function inscriptionPage() {
        Flight::render('inscription');
    }

	public function inscrire() {
        $requestData = Flight::request()->data;
        $nom = $requestData->nom ?? '';
        $prenom = $requestData->prenom ?? '';
        $email = $requestData->email ?? '';
        $motDePasse = $requestData->mot_de_passe ?? '';

        $donnees = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => $motDePasse
        ];

        $validator = new Validator($donnees, [], 'fr');
        $validator->labels([
            'nom' => 'Le nom',
            'prenom' => 'Le prénom',
            'email' => "L’adresse e-mail",
            'mot_de_passe' => 'Le mot de passe',
        ]);
        $validator->rule('required', ['nom', 'prenom', 'email', 'mot_de_passe']);
        $validator->rule('lengthMin', ['nom', 'prenom'], 2);
        $validator->rule('lengthMax', ['nom', 'prenom'], 100);
        $validator->rule('email', 'email');
        $validator->rule('lengthMin', 'mot_de_passe', 8);

        if (!$validator->validate()) {
            Flight::render('inscription', [
                'errors' => $validator->errors(),
                'values' => ['nom' => $nom, 'prenom' => $prenom, 'email' => $email],
            ]);
            return;
        }

        $utilisateurModel = new UtilisateurModel();
        $utilisateurExistant = $utilisateurModel->getUtilisateurByEmail($email);

        if ($utilisateurExistant) {
            Flight::render('inscription', [
                'error' => 'Un utilisateur avec cet email existe déjà.',
                'values' => ['nom' => $nom, 'prenom' => $prenom, 'email' => $email],
            ]);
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

        $validator = new Validator(['email' => $email, 'mot_de_passe' => $motDePasse], [], 'fr');
        $validator->labels([
            'email' => "L’adresse e-mail",
            'mot_de_passe' => 'Le mot de passe',
        ]);
        $validator->rule('required', ['email', 'mot_de_passe']);
        $validator->rule('email', 'email');

        if (!$validator->validate()) {
            Flight::render('login', [
                'errors' => $validator->errors(),
                'values' => ['email' => $email],
            ]);
            return;
        }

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