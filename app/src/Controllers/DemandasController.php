<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Demanda;

class DemandasController extends Controller
{
    public function index()
    {
        if (!$this->session->get('usuario_id')) {
            $this->redirect('/login');
            return;
        }

        $termoBusca = $_GET['busca'] ?? null;
        $demandaModel = new Demanda($this->db);
        
        if ($termoBusca) {
            $demandas = $demandaModel->buscar($termoBusca);
        } else {
            $demandas = $demandaModel->todas('id', 'ASC');
        }

        $this->render('demandas/index', [
            'demandas' => $demandas,
            'usuario' => $this->session->get('usuario_nome'),
            'termoBusca' => $termoBusca
        ]);
    }

    public function create()
    {
        if (!$this->session->get('usuario_id')) {
            $this->redirect('/login');
            return;
        }

        $this->render('demandas/create');
    }

    public function store()
    {
        if (!$this->session->get('usuario_id')) {
            $this->redirect('/login');
            return;
        }

        $dados = [
            'origem' => $_POST['origem'] ?? '',
            'data_abertura' => $_POST['data_abertura'] ?? date('Y-m-d'),
            'demandante' => $_POST['demandante'] ?? $this->session->get('usuario_nome'),
            'area' => $_POST['area'] ?? '',
            'tipo' => $_POST['tipo'] ?? '',
            'descricao' => $_POST['descricao'] ?? '',
            'diretriz' => $_POST['diretriz'] ?? '',
            'responsavel' => $_POST['responsavel'] ?? null,
            'status' => $_POST['status'] ?? 'Pendente',
            'observacao' => $_POST['observacao'] ?? null
        ];

        $demandaModel = new Demanda($this->db);
        if ($demandaModel->criar($dados)) {
            $this->redirect('/demandas');
        } else {
            $this->render('demandas/create', ['erro' => 'Erro ao criar demanda']);
        }
    }

    public function edit($id)
    {
        $demandaModel = new Demanda($this->db);
        $demanda = $demandaModel->buscarPorId($id);

        if (!$demanda) {
            $this->redirect('/demandas');
            return;
        }

        // Garante que todos os campos estejam presentes
        $camposPadrao = [
            'origem' => '',
            'data_abertura' => date('Y-m-d'),
            'demandante' => $this->session->get('usuario_nome'),
            'area' => '',
            'tipo' => '',
            'descricao' => '',
            'diretriz' => '',
            'responsavel' => null,
            'status' => 'Pendente',
            'observacao' => null
        ];

        $demanda = array_merge($camposPadrao, $demanda);

        $this->render('demandas/edit', ['demanda' => $demanda]);
    }

    public function update($id)
    {
        $dados = [
            'id' => $id,
            'origem' => $_POST['origem'] ?? '',
            'data_abertura' => $_POST['data_abertura'] ?? date('Y-m-d'),
            'demandante' => $_POST['demandante'] ?? '',
            'area' => $_POST['area'] ?? '',
            'tipo' => $_POST['tipo'] ?? '',
            'descricao' => $_POST['descricao'] ?? '',
            'diretriz' => $_POST['diretriz'] ?? '',
            'responsavel' => $_POST['responsavel'] ?? null,
            'status' => $_POST['status'] ?? 'Pendente',
            'observacao' => $_POST['observacao'] ?? null
        ];

        $demandaModel = new Demanda($this->db);
        if ($demandaModel->atualizar($dados)) {
            $this->redirect('/demandas');
        } else {
            $this->render('demandas/edit', [
                'demanda' => $dados,
                'erro' => 'Erro ao atualizar demanda'
            ]);
        }
    }

    public function confirmDelete($id)
    {
        $demandaModel = new Demanda($this->db);
        $demanda = $demandaModel->buscarPorId($id);

        $this->render('demandas/confirm_delete', ['demanda' => $demanda]);
    }

    public function delete($id)
    {
        $demandaModel = new Demanda($this->db);
        if ($demandaModel->excluir($id)) {
            $this->redirect('/demandas');
        } else {
            $this->render('demandas/confirm_delete', [
                'demanda' => $demandaModel->buscarPorId($id),
                'erro' => 'Erro ao excluir demanda'
            ]);
        }
    }

    public function atualizarDemandante($id)
    {
        if (!$this->session->get('usuario_id')) {
            return $this->json(['success' => false, 'message' => 'Não autorizado']);
        }

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (empty($data['demandante'])) {
            return $this->json(['success' => false, 'message' => 'Demandante não pode ser vazio']);
        }

        $demandaModel = new Demanda($this->db);
        $resultado = $demandaModel->atualizar([
            'id' => $id,
            'demandante' => $data['demandante']
        ]);

        return $this->json(['success' => $resultado]);
    }

    private function json($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    public function dashboard() {
    $statusCounts = [
        'Pendente' => 1,
        'Descartado' => 33,
        'Concluído' => 196,
        // ... todos os outros status com seus valores
    ];
    
    $this->render('dashboard', ['statusCounts' => $statusCounts]);
}
}