<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeModel extends Model
{
    protected $table            = 'employes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'nom', 'prenom', 'email', 'password', 'role',
        'departement_id', 'date_embauche', 'actif',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'nom'    => 'required|min_length[2]|max_length[100]',
        'prenom' => 'required|min_length[2]|max_length[100]',
        'email'  => 'required|valid_email|is_unique[employes.email,id,{id}]',
        'role'   => 'required|in_list[employe,rh,admin]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'Cet email est déjà utilisé.',
        ],
    ];

    // ─── Méthodes utilitaires ──────────────────────────────────────

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    public function getActifs(): array
    {
        return $this->where('actif', 1)->findAll();
    }

    public function getWithDepartement(): array
    {
        return $this->db->table('employes e')
            ->select('e.*, d.nom AS departement_nom')
            ->join('departements d', 'd.id = e.departement_id', 'left')
            ->get()->getResultArray();
    }
}
