<?php

namespace App\Models;

use CodeIgniter\Model;

class SoldeModel extends Model
{
    protected $table         = 'soldes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['employe_id', 'type_conge_id', 'annee', 'jours_attribues', 'jours_pris'];
    protected $useTimestamps = false;

    public function getSoldesEmploye(int $employeId, int $annee): array
    {
        return $this->db->table('soldes s')
            ->select('s.*, tc.libelle, tc.deductible, (s.jours_attribues - s.jours_pris) AS restant')
            ->join('types_conge tc', 'tc.id = s.type_conge_id', 'left')
            ->where('s.employe_id', $employeId)
            ->where('s.annee', $annee)
            ->get()->getResultArray();
    }

    public function getSolde(int $employeId, int $typeCongeId, int $annee): ?array
    {
        return $this->where('employe_id', $employeId)
            ->where('type_conge_id', $typeCongeId)
            ->where('annee', $annee)
            ->first();
    }

    public function deduire(int $employeId, int $typeCongeId, int $annee, float $nbJours): bool
    {
        $solde = $this->getSolde($employeId, $typeCongeId, $annee);
        if (! $solde) return false;

        $nouveau = $solde['jours_pris'] + $nbJours;
        return $this->update($solde['id'], ['jours_pris' => $nouveau]);
    }

    public function restituer(int $employeId, int $typeCongeId, int $annee, float $nbJours): bool
    {
        $solde = $this->getSolde($employeId, $typeCongeId, $annee);
        if (! $solde) return false;

        $nouveau = max(0, $solde['jours_pris'] - $nbJours);
        return $this->update($solde['id'], ['jours_pris' => $nouveau]);
    }
}
