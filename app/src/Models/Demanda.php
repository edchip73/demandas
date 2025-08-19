<?php

namespace App\Models;

class Demanda
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function todas($ordenarPor = 'id', $ordem = 'ASC')
    {
        $stmt = $this->db->prepare("SELECT * FROM demandas ORDER BY $ordenarPor $ordem");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function criar($dados)
    {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO demandas 
                (origem, data_abertura, demandante, area, tipo, descricao, diretriz, responsavel, status, observacao) 
                VALUES (:origem, :data_abertura, :demandante, :area, :tipo, :descricao, :diretriz, :responsavel, :status, :observacao)"
            );

            return $stmt->execute([
                ':origem' => $dados['origem'],
                ':data_abertura' => $dados['data_abertura'] ?? date('Y-m-d'),
                ':demandante' => $dados['demandante'],
                ':area' => $dados['area'],
                ':tipo' => $dados['tipo'],
                ':descricao' => $dados['descricao'],
                ':diretriz' => $dados['diretriz'],
                ':responsavel' => $dados['responsavel'] ?? null,
                ':status' => $dados['status'] ?? 'Pendente',
                ':observacao' => $dados['observacao'] ?? null
            ]);
        } catch (\PDOException $e) {
            error_log("Erro ao criar demanda: " . $e->getMessage());
            return false;
        }
    }

    public function buscarPorId($id)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM demandas WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Erro ao buscar demanda: " . $e->getMessage());
            return false;
        }
    }

    public function atualizar($dados)
    {
        try {
            $sql = "UPDATE demandas SET 
                    origem = :origem,
                    data_abertura = :data_abertura,
                    demandante = :demandante,
                    area = :area,
                    tipo = :tipo,
                    descricao = :descricao,
                    diretriz = :diretriz,
                    responsavel = :responsavel,
                    status = :status,
                    observacao = :observacao
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':origem' => $dados['origem'],
                ':data_abertura' => $dados['data_abertura'],
                ':demandante' => $dados['demandante'],
                ':area' => $dados['area'],
                ':tipo' => $dados['tipo'],
                ':descricao' => $dados['descricao'],
                ':diretriz' => $dados['diretriz'],
                ':responsavel' => $dados['responsavel'] ?? null,
                ':status' => $dados['status'],
                ':observacao' => $dados['observacao'] ?? null,
                ':id' => $dados['id']
            ]);
        } catch (\PDOException $e) {
            error_log("Erro ao atualizar demanda: " . $e->getMessage());
            return false;
        }
    }

    public function excluir($id)
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM demandas WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (\PDOException $e) {
            error_log("Erro ao excluir demanda: " . $e->getMessage());
            return false;
        }
    }

    public function buscar($termo)
    {
        try {
            // Remove caracteres perigosos
            $termo = str_replace(['%', '_'], '', $termo);

            $sql = "SELECT * FROM demandas 
                    WHERE id = :termo_id OR
                          origem LIKE :termo OR
                          demandante LIKE :termo OR
                          area LIKE :termo OR
                          tipo LIKE :termo OR
                          descricao LIKE :termo OR
                          diretriz LIKE :termo OR
                          responsavel LIKE :termo OR
                          status LIKE :termo OR
                          observacao LIKE :termo OR
                          data_abertura = :termo_data
                    ORDER BY id ASC";

            $stmt = $this->db->prepare($sql);

            // Tenta converter para ID (número)
            $termoId = is_numeric($termo) ? (int)$termo : -1;

            // Tenta converter para data (formato YYYY-MM-DD)
            $termoData = preg_match('/\d{2}\/\d{2}\/\d{4}/', $termo) ?
                date('Y-m-d', strtotime(str_replace('/', '-', $termo))) : null;

            $termoTexto = "%$termo%";

            $stmt->execute([
                ':termo_id' => $termoId,
                ':termo' => $termoTexto,
                ':termo_data' => $termoData
            ]);

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Erro ao buscar demandas: " . $e->getMessage());
            return [];
        }
    }
    public function getStatusCounts()
    {
        $query = "SELECT status, COUNT(*) as total FROM demandas GROUP BY status";
        $result = $this->db->query($query);
        return $result->fetchAll(\PDO::FETCH_KEY_PAIR);
    }

    function getStatusColor($status) {
    return match ($status) {
        'Concluído', 'Entregue pela NBS' => 'green',
        'Aguardando Retorno da Área','Aguardando Retorno NBS', 'Aguardando Fornecedor','Em andamento'=> 'yellow',
        'Pendente', 'Interrompido', 'Não iniciado' => 'red',
        'Em Desenvolvimento','Gerência de Mudanças / NBS','Em Homologação da Área' => 'blue',
        'Aberto Chamado em NBS / Fornecedor','Em Teste' => 'orange',
        'Descartado', 'Duplicado' => 'indigo',
        default => 'gray'
    };
}


}
