<?php

namespace App\Models;

use CodeIgniter\Model;

class CongeModel extends Model
{
    protected $table            = 'conges';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'employe_id', 'type_conge_id', 'date_debut', 'date_fin',
        'nb_jours', 'motif', 'statut', 'commentaire_rh', 'created_at', 'traite_par',
    ];
    protected $useTimestamps = false;

    private function baseQuery()
    {
        return $this->db->table('conges c')
            ->select('c.*, e.nom, e.prenom, e.email, tc.libelle AS type_libelle, d.nom AS departement')
            ->join('employes e', 'e.id = c.employe_id', 'left')
            ->join('types_conge tc', 'tc.id = c.type_conge_id', 'left')
            ->join('departements d', 'd.id = e.departement_id', 'left');
    }

    public function getMesConges(int $employeId, int $limit = 0): array
    {
        $q = $this->baseQuery()->where('c.employe_id', $employeId)->orderBy('c.created_at', 'DESC');
        if ($limit > 0) $q->limit($limit);
        return $q->get()->getResultArray();
    }

    public function getDerniersConges(int $limit = 10): array
    {
        return $this->baseQuery()->orderBy('c.created_at', 'DESC')->limit($limit)->get()->getResultArray();
    }

    public function getCongesEnAttente(): array
    {
        return $this->baseQuery()->where('c.statut', 'en_attente')->orderBy('c.date_debut', 'ASC')->get()->getResultArray();
    }

    public function getCongesDuMois(): array
    {
        $debut = date('Y-m-01');
        $fin   = date('Y-m-t');
        return $this->baseQuery()
            ->where('c.date_debut >=', $debut)
            ->where('c.date_fin <=', $fin)
            ->get()->getResultArray();
    }

    public function getAllWithDetails(): array
    {
        return $this->baseQuery()->orderBy('c.created_at', 'DESC')->get()->getResultArray();
    }

    public function getOneWithDetails(int $id): ?array
    {
        $result = $this->baseQuery()->where('c.id', $id)->get()->getRowArray();
        return $result ?: null;
    }

    // Calcul jours ouvrables (sans week-ends)
    public static function calculerJoursOuvrables(string $debut, string $fin): int
    {
        $start   = new \DateTime($debut);
        $end     = new \DateTime($fin);
        $end->modify('+1 day'); // inclure la date de fin
        $jours   = 0;
        $interval = new \DateInterval('P1D');
        $period  = new \DatePeriod($start, $interval, $end);

        foreach ($period as $day) {
            $dow = (int) $day->format('N'); // 1=Lun ... 7=Dim
            if ($dow < 6) { // Lun-Ven
                $jours++;
            }
        }
        return $jours;
    }
}
