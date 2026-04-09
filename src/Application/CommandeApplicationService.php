<?php
namespace App\Application;

use App\Domain\Repository\CommandeRepositoryInterface;
use App\Domain\Repository\MenuRepositoryInterface;
use App\Domain\Repository\PlatRepositoryInterface;
use App\Domain\Service\PriceCalculatorService;

class CommandeApplicationService {
    private $commandeRepository;
    private $menuRepository;
    private $platRepository;
    private $priceCalculator;

    public function __construct(
        CommandeRepositoryInterface $commandeRepository,
        MenuRepositoryInterface $menuRepository,
        PlatRepositoryInterface $platRepository,
        PriceCalculatorService $priceCalculator
    ) {
        $this->commandeRepository = $commandeRepository;
        $this->menuRepository = $menuRepository;
        $this->platRepository = $platRepository;
        $this->priceCalculator = $priceCalculator;
    }

    public function placeOrder(int $userId, array $menuIds, string $adresse, string $dateLivraison): ?array {
        $allMenus = $this->menuRepository->findAllMenus();
        $allPlats = $this->platRepository->findAllPlats();
        $totalPrice = $this->priceCalculator->calculateTotalPrice($menuIds, $allMenus, $allPlats);

        $commandeData = [
            'utilisateurId' => $userId,
            'menus' => $menuIds,
            'adresse' => $adresse,
            'date_livraison' => $dateLivraison,
            'date_commande' => date('Y-m-d\TH:i:s'),
            'prix_total' => $totalPrice
        ];
        return $this->commandeRepository->saveCommande($commandeData);
    }

    public function getAllCommandes(): ?array {
        return $this->commandeRepository->findAllCommandes();
    }
}
