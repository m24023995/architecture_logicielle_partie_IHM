<?php
namespace App\Domain\Repository;

interface PlatRepositoryInterface {
    public function findAllPlats(): ?array;
}
