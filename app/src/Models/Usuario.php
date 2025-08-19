<?php
namespace App\Models;

class Usuario
{
    private $db;
    private $table = 'usuarios';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function buscarPorEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function verificarCredenciais($email, $senha)
    {
        $usuario = $this->buscarPorEmail($email);
        
        if (!$usuario || !isset($usuario['senha_hash'])) {
            return false;
        }

        // Verificação moderna (bcrypt)
        if (password_verify($senha, $usuario['senha_hash'])) {
            return $usuario;
        }

        // Compatibilidade com hashes antigos (SHA256)
        if (hash_equals($usuario['senha_hash'], hash('sha256', $senha))) {
            $this->atualizarSenha($usuario['id'], $senha); // Migra para bcrypt
            return $usuario;
        }

        return false;
    }

    public function atualizarSenha($id, $novaSenha)
    {
        $hash = password_hash($novaSenha, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("UPDATE {$this->table} SET senha_hash = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }
}