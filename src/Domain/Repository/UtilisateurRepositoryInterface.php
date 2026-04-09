<?php
namespace App\Domain\Repository;

interface UtilisateurRepositoryInterface {
    public function findAllUtilisateurs(): ?array;
}
