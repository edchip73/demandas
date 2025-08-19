<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;

class AuthController extends Controller
{
    // Método para exibir o formulário de login (GET)
    public function showLoginForm()
    {
        $erro = $_SESSION['erro_login'] ?? null;
        unset($_SESSION['erro_login']); // Limpa o erro após exibir
        
        $this->render('auth/login', ['erro' => $erro]);
    }

    // Método para processar o login (POST)
    public function handleLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
            return;
        }

        // Validação básica
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha = $_POST['senha'] ?? '';

        if (empty($email) || empty($senha)) {
            $_SESSION['erro_login'] = 'E-mail e senha são obrigatórios';
            $this->redirect('/login');
            return;
        }

        // Verificação das credenciais
        $usuarioModel = new Usuario($this->db);
        
        if (!$usuarioModel->verificarCredenciais($email, $senha)) {
            $_SESSION['erro_login'] = 'Credenciais inválidas';
            $this->redirect('/login');
            return;
        }

        // Login bem-sucedido
        $usuario = $usuarioModel->buscarPorEmail($email);
        
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];
        
        $this->redirect('/demandas');
    }

    // Método para logout
    public function logout()
    {
        // Limpa todos os dados da sessão
        $_SESSION = [];

        // Destrói o cookie de sessão
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), 
                '', 
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Destrói a sessão
        session_destroy();

        $this->redirect('/login');
    }
}