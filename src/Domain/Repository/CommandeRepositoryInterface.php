<?php
namespace App\Domain\Repository;

interface CommandeRepositoryInterface {
    public function findAllCommandes(): ?array;
    public function saveCommande(array $commandeData): ?array;
}
