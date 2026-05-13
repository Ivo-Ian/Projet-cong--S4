<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EmployeModel;
use App\Models\CongeModel;
use App\Models\DepartementModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $employeModel    = new EmployeModel();
        $congeModel      = new CongeModel();
        $departementModel = new DepartementModel();

        $data = [
            'title'            => 'Tableau de bord — Administration',
            'total_employes'   => count($employeModel->getActifs()),
            'total_conges'     => $congeModel->countAll(),
            'conges_attente'   => $congeModel->where('statut', 'en_attente')->countAllResults(),
            'total_departements' => $departementModel->countAll(),
            'derniers_conges'  => $congeModel->getDerniersConges(5),
        ];

        return view('admin/dashboard', $data);
    }
}
