<?php
namespace App\Domain\Service;

class PriceCalculatorService {
    public function calculateTotalPrice(array $menuIds, array $allMenus, array $allPlats): float {
        $prix_total = 0;
        $plats_map = array_column($allPlats, 'prix', 'id');
        $menus_map = array_column($allMenus, 'plats', 'id');

        foreach ($menuIds as $menu_id) {
            if (isset($menus_map[$menu_id])) {
                foreach ($menus_map[$menu_id] as $plat_id) {
                    $prix_total += $plats_map[$plat_id] ?? 0;
                }
            }
        }
        return $prix_total;
    }
}
