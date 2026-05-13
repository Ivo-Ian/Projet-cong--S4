<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\EmployeModel;

class AuthController extends BaseController
{
    protected EmployeModel $employeModel;

    public function __construct()
    {
        $this->employeModel = new EmployeModel();
    }

    // ─── GET /login ────────────────────────────────────────────────
    public function index()
    {
        // Si déjà connecté → redirect dashboard
        if (session()->get('logged_in')) {
            return $this->redirectToDashboard(session()->get('role'));
        }

        return view('auth/login');
    }

    // ─── POST /login ───────────────────────────────────────────────
    public function login()
    {
        // Validation CSRF gérée par le filtre global
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $employe = $this->employeModel->findByEmail($email);

        if (! $employe) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email ou mot de passe incorrect.');
        }

        if (! $employe['actif']) {
            return redirect()->back()
                ->with('error', 'Votre compte est désactivé. Contactez l\'administrateur.');
        }

        if (! password_verify($password, $employe['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email ou mot de passe incorrect.');
        }

        // ─── Création de la session ───────────────────────────────
        session()->set([
            'logged_in'  => true,
            'employe_id' => $employe['id'],
            'nom'        => $employe['nom'],
            'prenom'     => $employe['prenom'],
            'email'      => $employe['email'],
            'role'       => $employe['role'],
        ]);

        return $this->redirectToDashboard($employe['role']);
    }

    // ─── GET /logout ───────────────────────────────────────────────
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Vous avez été déconnecté avec succès.');
    }

    // ─── Helper ───────────────────────────────────────────────────
    private function redirectToDashboard(string $role)
    {
        return match ($role) {
            'admin'   => redirect()->to('/admin/dashboard'),
            'rh'      => redirect()->to('/rh/dashboard'),
            default   => redirect()->to('/employe/dashboard'),
        };
    }
}
