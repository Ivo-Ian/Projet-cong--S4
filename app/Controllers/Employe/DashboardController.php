<?php

namespace App\Controllers\Employe;

use App\Controllers\BaseController;
use App\Models\CongeModel;
use App\Models\SoldeModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $employeId  = session()->get('employe_id');
        $congeModel = new CongeModel();
        $soldeModel = new SoldeModel();

        $data = [
            'title'          => 'Mon tableau de bord',
            'mes_conges'     => $congeModel->getMesConges($employeId, 5),
            'mes_soldes'     => $soldeModel->getSoldesEmploye($employeId, date('Y')),
            'conge_attente'  => $congeModel->where('employe_id', $employeId)->where('statut', 'en_attente')->countAllResults(),
        ];

        return view('employe/dashboard', $data);
    }
}
