<?php
namespace App\Infrastructure;

use App\Domain\Repository\CommandeRepositoryInterface;
use App\Domain\Repository\MenuRepositoryInterface;
use App\Domain\Repository\PlatRepositoryInterface;
use App\Domain\Repository\UtilisateurRepositoryInterface;

class ApiClient implements PlatRepositoryInterface, MenuRepositoryInterface, CommandeRepositoryInterface, UtilisateurRepositoryInterface {
    const API_PLAT_USER_URL = 'http://localhost:3003';
    const API_MENU_URL = 'http://localhost:3004';
    const API_COMMANDE_URL = 'http://localhost:3005';

    private function call_api(string $method, string $url, ?array $data = null): ?array {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data) {
            $payload = json_encode($data);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Content-Length: ' . strlen($payload)]);
        }
        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($http_code >= 200 && $http_code < 300) {
            return json_decode($result, true);
        }
        return null;
    }

    // PlatRepositoryInterface
    public function findAllPlats(): ?array {
        return $this->call_api('GET', self::API_PLAT_USER_URL . '/plats');
    }

    // UtilisateurRepositoryInterface
    public function findAllUtilisateurs(): ?array {
        return $this->call_api('GET', self::API_PLAT_USER_URL . '/utilisateurs');
    }

    // MenuRepositoryInterface
    public function findAllMenus(): ?array {
        return $this->call_api('GET', self::API_MENU_URL . '/menus');
    }
    
    public function saveMenu(array $menuData): ?array {
        return $this->call_api('POST', self::API_MENU_URL . '/menus', $menuData);
    }

    // CommandeRepositoryInterface
    public function findAllCommandes(): ?array {
        return $this->call_api('GET', self::API_COMMANDE_URL . '/commandes');
    }

    public function saveCommande(array $commandeData): ?array {
        return $this->call_api('POST', self::API_COMMANDE_URL . '/commandes', $commandeData);
    }
}
