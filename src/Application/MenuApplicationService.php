<?php
namespace App\Application;

use App\Domain\Repository\MenuRepositoryInterface;

class MenuApplicationService {
    private $menuRepository;

    public function __construct(MenuRepositoryInterface $menuRepository) {
        $this->menuRepository = $menuRepository;
    }

    public function createMenu(string $nom, array $platsIds, int $utilisateurId): ?array {
        $menuData = [
            'nom' => $nom,
            'plats' => $platsIds,
            'utilisateurId' => $utilisateurId,
            'date_creation' => date('Y-m-d\TH:i:s')
        ];
        return $this->menuRepository->saveMenu($menuData);
    }

    public function getAllMenus(): ?array {
        return $this->menuRepository->findAllMenus();
    }
}
