<?php

namespace App\Controllers\Rh;

use App\Controllers\BaseController;
use App\Models\CongeModel;
use App\Models\EmployeModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $congeModel  = new CongeModel();
        $employeModel = new EmployeModel();

        $data = [
            'title'          => 'Tableau de bord RH',
            'conges_attente' => $congeModel->getCongesEnAttente(),
            'total_employes' => count($employeModel->getActifs()),
            'conges_mois'    => $congeModel->getCongesDuMois(),
        ];

        return view('rh/dashboard', $data);
    }
}
