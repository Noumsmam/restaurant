<?php

namespace app\controllers;

use app\models\ActionSensibleModel;
use app\models\CommandeModel;
use flight\Engine;
use Flight;

class HomeControlleur {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function index() {
        $commandeModel = new CommandeModel();
        $liste = $commandeModel->getCommandeEnAttente();
		$user = $_SESSION['user'];
        Flight::render('home', ['listeCommande' => $liste, 'user' => $user]);
    }

    public function dashboard() {
        $commandeModel = new CommandeModel();
        $today = $commandeModel->getCurrentLocalDate();
        $dateDebutInput = $_GET['date_debut'] ?? $today;
        $dateFinInput = $_GET['date_fin'] ?? $today;
        $dateDebut = \is_string($dateDebutInput) ? $dateDebutInput : '';
        $dateFin = \is_string($dateFinInput) ? $dateFinInput : '';
        $parseDate = static function (string $value): ?string {
            if (\preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
                return null;
            }

            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);

            return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
        };
        $dateDebutValidee = $parseDate($dateDebut);
        $dateFinValidee = $parseDate($dateFin);
        $clotureJournee = ($_GET['cloture'] ?? '') === '1';
        $chiffreAffairesCloture = $clotureJournee
            ? $commandeModel->getPaidRevenueForDate($today)
            : 0.0;
        $erreurDate = null;
        $liste = [];
        $stats = ['nombreCommandes' => 0, 'chiffreAffaires' => 0.0];
        $totalCommandes = 0;
        $nombreParPage = 20;
        $pageInput = $_GET['page'] ?? '1';
        $page = \is_scalar($pageInput) ? filter_var((string) $pageInput, FILTER_VALIDATE_INT) : false;
        $page = $page !== false && $page > 0 ? $page : 1;
        $nombrePages = 1;

        if ($dateDebutValidee === null || $dateFinValidee === null) {
            $erreurDate = 'Veuillez saisir deux dates valides.';
        } elseif ($dateDebutValidee > $dateFinValidee) {
            $erreurDate = 'La date de début doit être antérieure ou égale à la date de fin.';
        } else {
            $dateDebutSql = $dateDebutValidee . ' 00:00:00';
            $dateFinSql = (new \DateTimeImmutable($dateFinValidee))
                ->modify('+1 day')
                ->format('Y-m-d') . ' 00:00:00';
            $totalCommandes = $commandeModel->countCommandesForDateRange($dateDebutSql, $dateFinSql);
            $nombrePages = max(1, (int) ceil($totalCommandes / $nombreParPage));
            $page = min($page, $nombrePages);
            $liste = $commandeModel->getCommandesForDateRange(
                $dateDebutSql,
                $dateFinSql,
                $nombreParPage,
                ($page - 1) * $nombreParPage
            );
            $stats = $commandeModel->getSummaryForDateRange($dateDebutSql, $dateFinSql);
        }

        $user = $_SESSION['user'];
        Flight::render('dashboard', [
            'listeCommande' => $liste,
            'stats' => $stats,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'erreurDate' => $erreurDate,
            'totalCommandes' => $totalCommandes,
            'page' => $page,
            'nombrePages' => $nombrePages,
            'user' => $user,
            'clotureJournee' => $clotureJournee,
            'chiffreAffairesCloture' => $chiffreAffairesCloture,
            'dateCloture' => $today,
        ]);
    }

    public function historiqueActionsSensibles(): void
    {
        $actionSensibleModel = new ActionSensibleModel();
        $nombreParPage = 20;
        $pageInput = $_GET['page'] ?? '1';
        $page = \is_scalar($pageInput) ? filter_var((string) $pageInput, FILTER_VALIDATE_INT) : false;
        $page = $page !== false && $page > 0 ? $page : 1;
        $totalActions = $actionSensibleModel->countActionsSensibles();
        $nombrePages = max(1, (int) ceil($totalActions / $nombreParPage));
        $page = min($page, $nombrePages);
        $actions = $actionSensibleModel->getActionsSensibles(
            $nombreParPage,
            ($page - 1) * $nombreParPage
        );

        Flight::render('historiqueActionsSensibles', [
            'actions' => $actions,
            'totalActions' => $totalActions,
            'page' => $page,
            'nombrePages' => $nombrePages,
            'user' => $_SESSION['user'],
        ]);
    }

    public function historiqueChangementsCommandes(): void
    {
        $commandeModel = new CommandeModel();
        $nombreParPage = 20;
        $pageInput = $_GET['page'] ?? '1';
        $page = \is_scalar($pageInput) ? filter_var((string) $pageInput, FILTER_VALIDATE_INT) : false;
        $page = $page !== false && $page > 0 ? $page : 1;
        $totalChangements = $commandeModel->countHistoriqueChangementsCommandes();
        $nombrePages = max(1, (int) ceil($totalChangements / $nombreParPage));
        $page = min($page, $nombrePages);
        $changements = $commandeModel->getHistoriqueChangementsCommandes(
            $nombreParPage,
            ($page - 1) * $nombreParPage
        );

        Flight::render('historiqueChangementsCommandes', [
            'changements' => $changements,
            'totalChangements' => $totalChangements,
            'page' => $page,
            'nombrePages' => $nombrePages,
            'user' => $_SESSION['user'],
        ]);
    }
}