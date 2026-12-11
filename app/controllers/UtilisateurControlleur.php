<?php

namespace app\controllers;

use app\models\ActionSensibleModel;
use app\models\UtilisateurModel;
use app\models\RoleModel;
use app\models\PasswordResetModel;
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

        Flight::redirect('/login');
    }

    public function loginPage() {
        Flight::render('login');
    }

    public function motDePasseOubliePage() {
        Flight::render('motDePasseOublie');
    }

    public function mdpOublier(){
        $email = Flight::request()->data->email;
        $utilisateurModel = new UtilisateurModel();
        $utilisateur = $utilisateurModel->getUtilisateurByEmail($email);

        $validator = new Validator(['email' => $email], [], 'fr');
        $validator->labels([
            'email' => "L’adresse e-mail",
        ]);
        $validator->rule('required', ['email']);
        $validator->rule('email', 'email');

        if (!$validator->validate()) {
            Flight::render('motDePasseOublie', [
                'errors' => $validator->errors(),
                'values' => ['email' => $email],
            ]);
            return;
        }

        if (!$utilisateur) {
            Flight::render('motDePasseOublie', [
                'error' => 'Aucun utilisateur trouvé avec cet email.',
                'values' => ['email' => $email],
            ]);
            return;
        }

        $jeton = bin2hex(random_bytes(32));
        $expiration = date('Y-m-d H:i:s', time() + 10000);

        $passwordResetModel = new PasswordResetModel();
        $passwordResetModel->createPasswordReset($email, $jeton, $expiration);

        $lien = "http://localhost:8000/nouveau-mot-de-passe?token=$jeton";

        file_put_contents(
            __DIR__ . '/../../storage/password-reset.log',
            $email . ': [' . date('Y-m-d H:i:s') . '] ' . $lien . PHP_EOL,
            FILE_APPEND
        );

        Flight::render('motDePasseOublie', [
            'message' => 'Un lien de réinitialisation a été envoyé à votre adresse e-mail.',
        ]);
    }

    public function nouveauMotDePassePage() {
        $token = Flight::request()->query->token ?? '';
        if (!is_string($token) || $token === '') {
            $this->app->response()->status(400);
            Flight::render('erreurs/invalidToken');
            return;
        }

        $passwordResetModel = new PasswordResetModel();
        $passwordReset = $passwordResetModel->getPasswordResetByToken($token);

        if (!$passwordReset || strtotime($passwordReset['expiration_date']) < time()) {
            $this->app->response()->status(410);
            Flight::render('erreurs/invalidToken');
            return;
        }

        Flight::render('nouveauMotDePasse', ['token' => $token]);
    }

    public function updateMotDePasseOublie() {
        $token = Flight::request()->data->token ?? '';
        $nouveauMotDePasse = Flight::request()->data->nouveau_mot_de_passe ?? '';
        $confirmationMotDePasse = Flight::request()->data->confirmation_mot_de_passe ?? '';

        $validator = new Validator([
            'token' => $token,
            'nouveau_mot_de_passe' => $nouveauMotDePasse,
            'confirmation_mot_de_passe' => $confirmationMotDePasse
        ], [], 'fr');
        $validator->labels([
            'token' => 'Le jeton',
            'nouveau_mot_de_passe' => 'Le nouveau mot de passe',
            'confirmation_mot_de_passe' => 'La confirmation du mot de passe',
        ]);
        $validator->rule('required', ['token', 'nouveau_mot_de_passe', 'confirmation_mot_de_passe']);
        $validator->rule('lengthMin', ['nouveau_mot_de_passe'], 8);
        $validator->rule('equals', 'confirmation_mot_de_passe', 'nouveau_mot_de_passe')->message('La confirmation du mot de passe doit correspondre au nouveau mot de passe.');

        if (!$validator->validate()) {
            Flight::render('nouveauMotDePasse', [
                'errors' => $validator->errors(),
                'token' => $token,
            ]);
            return;
        }

        if (!is_string($token) || $token === '') {
            $this->app->response()->status(400);
            Flight::render('erreurs/invalidToken');
            return;
        }

        $passwordResetModel = new PasswordResetModel();
        $passwordReset = $passwordResetModel->getPasswordResetByToken($token);

        if (!$passwordReset || strtotime($passwordReset['expiration_date']) < time()) {
            $this->app->response()->status(410);
            Flight::render('erreurs/invalidToken');
            return;
        }

        if ($nouveauMotDePasse !== $confirmationMotDePasse) {
            Flight::render('nouveauMotDePasse', [
                'error' => 'La confirmation du mot de passe ne correspond pas.',
                'token' => $token,
            ]);
            return;
        }

        $utilisateurModel = new UtilisateurModel();
        $utilisateur = $utilisateurModel->getUtilisateurByEmail($passwordReset['email']);
        $utilisateurModel->updateUtilisateur($utilisateur['id'], $utilisateur['nom'], $utilisateur['prenom'], $utilisateur['email'], password_hash($nouveauMotDePasse, PASSWORD_DEFAULT), $utilisateur['id_role']);

        $passwordResetModel->deletePasswordResetByToken($token);

        Flight::redirect('/login');
    }

    public function profil() {
        $roleModel = new RoleModel();
        $userRole = $roleModel->getRoleById((int) ($_SESSION['user']['id_role'] ?? 0));
        Flight::render('profil', [
            'user' => $_SESSION['user'] ?? null,
            'role' => $userRole['libelle'] ?? 'Client',
        ]);
    }

    public function modifierProfil() {
        $user = $_SESSION['user'] ?? null;
        Flight::render('modifierProfil', [
            'user' => $user,
        ]);
    }

    public function updateProfil() {
        $user = $_SESSION['user'] ?? null;
        $utilisateurModel = new UtilisateurModel();
        $utilisateurAvant = $utilisateurModel->getUtilisateurByEmail($user['email']);

        $requestData = Flight::request()->data;
        $nom = $requestData->nom ?? '';
        $prenom = $requestData->prenom ?? '';
        $email = $requestData->email ?? '';

        $donnees = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email
        ];

        $validator = new Validator($donnees, [], 'fr');
        $validator->labels([
            'nom' => 'Le nom',
            'prenom' => 'Le prénom',
            'email' => "L’adresse e-mail",
        ]);
        $validator->rule('required', ['nom', 'prenom', 'email']);
        $validator->rule('lengthMin', ['nom', 'prenom'], 2);
        $validator->rule('lengthMax', ['nom', 'prenom'], 100);
        $validator->rule('email', 'email');

        if (!$validator->validate()) {
            Flight::render('modifierProfil', [
                'errors' => $validator->errors(),
                'values' => ['nom' => $nom, 'prenom' => $prenom, 'email' => $email],
                'user' => $user,
            ]);
            return;
        }

        if ($utilisateurModel->utilisateurExists($email, $user['email'])) {
            Flight::redirect('/modifier-profil?error=Un utilisateur avec cet email existe déjà.');
            return;
        }

        $utilisateurModel->updateUtilisateur($utilisateurAvant['id'], $nom, $prenom, $email, $utilisateurAvant['mot_de_passe'], $utilisateurAvant['id_role']);

        $_SESSION['user']['nom'] = $nom;
        $_SESSION['user']['prenom'] = $prenom;
        $_SESSION['user']['email'] = $email;

        Flight::redirect('/profil');
    }

    public function nouveauMotDePasse() {
        Flight::render('modifierMotDePasse');
    }

    public function updateMotDePasse() {
        $user = $_SESSION['user'] ?? null;
        $utilisateurModel = new UtilisateurModel();
        $utilisateurAvant = $utilisateurModel->getUtilisateurByEmail($user['email']);

        $requestData = Flight::request()->data;
        $ancienMotDePasse = $requestData->ancien_mot_de_passe ?? '';
        $nouveauMotDePasse = $requestData->nouveau_mot_de_passe ?? '';
        $confirmationMotDePasse = $requestData->confirmation_mot_de_passe ?? '';

        $donnees = [
            'ancien_mot_de_passe' => $ancienMotDePasse,
            'nouveau_mot_de_passe' => $nouveauMotDePasse,
            'confirmation_mot_de_passe' => $confirmationMotDePasse
        ];

        $validator = new Validator($donnees, [], 'fr');
        $validator->labels([
            'ancien_mot_de_passe' => 'L’ancien mot de passe',
            'nouveau_mot_de_passe' => 'Le nouveau mot de passe',
            'confirmation_mot_de_passe' => 'La confirmation du mot de passe',
        ]);
        $validator->rule('required', ['ancien_mot_de_passe', 'nouveau_mot_de_passe', 'confirmation_mot_de_passe']);
        $validator->rule('lengthMin', ['nouveau_mot_de_passe'], 8);
        $validator->rule('equals', 'confirmation_mot_de_passe', 'nouveau_mot_de_passe')->message('La confirmation du mot de passe doit correspondre au nouveau mot de passe.');

        if (!$validator->validate()) {
            Flight::render('modifierMotDePasse', [
                'errors' => $validator->errors(),
                'values' => $donnees,
                'user' => $user,
            ]);
            return;
        }

        if (!password_verify($ancienMotDePasse, $utilisateurAvant['mot_de_passe'])) {
            Flight::render('modifierMotDePasse', [
                'error' => 'Il faut saisir le mot de passe actuel correct pour faire la modification.',
                'user' => $user,
            ]);
            return;
        }

        $utilisateurModel->updateUtilisateur($utilisateurAvant['id'], $utilisateurAvant['nom'], $utilisateurAvant['prenom'], $utilisateurAvant['email'], password_hash($nouveauMotDePasse, PASSWORD_DEFAULT), $utilisateurAvant['id_role']);

        Flight::redirect('/profil');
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

        (new ActionSensibleModel())->ajouterActionSenssible((int) $utilisateur['id'], 'CONNEXION');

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