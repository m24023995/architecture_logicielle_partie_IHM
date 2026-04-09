<?php
require_once __DIR__ . '/../vendor/autoload.php'; // Assuming we use Composer for autoloading

use App\Application\CommandeApplicationService;
use App\Application\MenuApplicationService;
use App\Domain\Repository\PlatRepositoryInterface;
use App\Domain\Repository\UtilisateurRepositoryInterface;
use App\Infrastructure\ApiClient;
use App\Domain\Service\PriceCalculatorService;

// Dependency Injection Container (simple version)
$apiClient = new ApiClient();
$priceCalculator = new PriceCalculatorService();

$menuService = new MenuApplicationService($apiClient);
$commandeService = new CommandeApplicationService($apiClient, $apiClient, $apiClient, $priceCalculator);

$platRepository = $apiClient; // ApiClient implements PlatRepositoryInterface
$utilisateurRepository = $apiClient; // ApiClient implements UtilisateurRepositoryInterface

// Routing (simple version)
$action = $_POST['action'] ?? $_GET['action'] ?? 'view';

if ($action === 'create_menu' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $menuService->createMenu(
        htmlspecialchars($_POST['menu_nom']),
        array_map('intval', $_POST['plats'] ?? []),
        (int)$_POST['utilisateur_id_menu']
    );
    header('Location: index.php');
    exit;
}

if ($action === 'create_commande' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $commandeService->placeOrder(
        (int)$_POST['utilisateur_id'],
        array_map('intval', $_POST['menus'] ?? []),
        htmlspecialchars($_POST['adresse']),
        $_POST['date_livraison']
    );
    header('Location: index.php');
    exit;
}

// Data for the view
$plats = $platRepository->findAllPlats() ?? [];
$utilisateurs = $utilisateurRepository->findAllUtilisateurs() ?? [];
$menus = $menuService->getAllMenus() ?? [];
$commandes = $commandeService->getAllCommandes() ?? [];

// View rendering
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/plats_view.php';
include __DIR__ . '/../templates/create_menu_view.php';
include __DIR__ . '/../templates/menus_view.php';
include __DIR__ . '/../templates/create_commande_view.php';
include __DIR__ . '/../templates/commandes_view.php';
include __DIR__ . '/../templates/footer.php';
