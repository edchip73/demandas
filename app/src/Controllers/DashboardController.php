<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Demanda;

class DashboardController extends Controller
{
    protected $demandaModel;

    public function __construct()
    {
        parent::__construct(); // Chama o construtor pai que configura $db e $session
        $this->demandaModel = new Demanda($this->db);
    }

    public function index()
    {
        // Verifica autenticação
        if (!$this->session->get('usuario_id')) {
            $this->redirect('/login');
            return;
        }

        // Obtém dados para o dashboard
        $statusCounts = $this->demandaModel->getStatusCounts();
        $totalDemandas = array_sum($statusCounts);

        // Renderiza a view com os dados
        $this->render('dashboard/index', [
            'statusCounts' => $statusCounts,
            'totalDemandas' => $totalDemandas
        ]);
    }
}