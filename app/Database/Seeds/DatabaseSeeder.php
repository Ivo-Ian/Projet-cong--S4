<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Départements
        $departements = [
            ['nom' => 'Informatique',    'description' => 'Direction des systèmes d\'information'],
            ['nom' => 'Ressources Humaines', 'description' => 'Gestion du personnel'],
            ['nom' => 'Comptabilité',    'description' => 'Direction financière'],
            ['nom' => 'Direction',       'description' => 'Direction générale'],
        ];
        $this->db->table('departements')->insertBatch($departements);

        // 2. Types de congé
        $types = [
            ['libelle' => 'Congé annuel',       'jours_annuels' => 30, 'deductible' => 1],
            ['libelle' => 'Congé maladie',       'jours_annuels' => 15, 'deductible' => 1],
            ['libelle' => 'Congé sans solde',    'jours_annuels' => 0,  'deductible' => 0],
        ];
        $this->db->table('types_conge')->insertBatch($types);

        // 3. Employés (1 admin, 1 rh, 2 employés)
        $employes = [
            [
                'nom'            => 'Admin',
                'prenom'         => 'Système',
                'email'          => 'admin@conge.mg',
                'password'       => password_hash('admin123', PASSWORD_DEFAULT),
                'role'           => 'admin',
                'departement_id' => 4,
                'date_embauche'  => '2020-01-01',
                'actif'          => 1,
            ],
            [
                'nom'            => 'Rakoto',
                'prenom'         => 'Marie',
                'email'          => 'rh@conge.mg',
                'password'       => password_hash('rh123456', PASSWORD_DEFAULT),
                'role'           => 'rh',
                'departement_id' => 2,
                'date_embauche'  => '2021-03-15',
                'actif'          => 1,
            ],
            [
                'nom'            => 'Razafy',
                'prenom'         => 'Jean',
                'email'          => 'employe1@conge.mg',
                'password'       => password_hash('emp123456', PASSWORD_DEFAULT),
                'role'           => 'employe',
                'departement_id' => 1,
                'date_embauche'  => '2022-06-01',
                'actif'          => 1,
            ],
            [
                'nom'            => 'Randria',
                'prenom'         => 'Sophie',
                'email'          => 'employe2@conge.mg',
                'password'       => password_hash('emp123456', PASSWORD_DEFAULT),
                'role'           => 'employe',
                'departement_id' => 3,
                'date_embauche'  => '2023-01-10',
                'actif'          => 1,
            ],
        ];
        $this->db->table('employes')->insertBatch($employes);

        // 4. Soldes initiaux (pour les 2 employés, type congé annuel, année courante)
        $annee = date('Y');
        $soldes = [
            ['employe_id' => 3, 'type_conge_id' => 1, 'annee' => $annee, 'jours_attribues' => 30, 'jours_pris' => 0],
            ['employe_id' => 3, 'type_conge_id' => 2, 'annee' => $annee, 'jours_attribues' => 15, 'jours_pris' => 0],
            ['employe_id' => 4, 'type_conge_id' => 1, 'annee' => $annee, 'jours_attribues' => 30, 'jours_pris' => 0],
            ['employe_id' => 4, 'type_conge_id' => 2, 'annee' => $annee, 'jours_attribues' => 15, 'jours_pris' => 0],
            // RH aussi
            ['employe_id' => 2, 'type_conge_id' => 1, 'annee' => $annee, 'jours_attribues' => 30, 'jours_pris' => 0],
        ];
        $this->db->table('soldes')->insertBatch($soldes);
    }
}
