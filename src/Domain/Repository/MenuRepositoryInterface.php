<?php
namespace App\Domain\Repository;

interface MenuRepositoryInterface {
    public function findAllMenus(): ?array;
    public function saveMenu(array $menuData): ?array;
}
