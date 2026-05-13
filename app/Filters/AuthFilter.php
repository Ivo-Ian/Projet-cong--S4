<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Vérifie si l'utilisateur est connecté
        if (! session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Veuillez vous connecter pour accéder à cette page.');
        }

        // Vérification du rôle si spécifié
        if ($arguments !== null) {
            $role = session()->get('role');
            $allowedRole = $arguments[0] ?? null;

            if ($allowedRole && $role !== $allowedRole) {
                // Redirige vers le bon dashboard selon le rôle
                return redirect()->to($this->getDashboardUrl($role))
                    ->with('error', 'Accès non autorisé.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Rien à faire après
    }

    private function getDashboardUrl(string $role): string
    {
        return match ($role) {
            'admin'   => '/admin/dashboard',
            'rh'      => '/rh/dashboard',
            'employe' => '/employe/dashboard',
            default   => '/login',
        };
    }
}
