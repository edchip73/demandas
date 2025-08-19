<?php
namespace App\Core;

class Controller
{
    protected $db;
    protected $session;
    protected $layout = 'default';
    protected $currentSection;
    protected $sections = [];

    public function __construct()
    {
        $database = new \App\Config\Database();
        $this->db = $database->conectar();
        $this->session = new Session();
    }

    protected function render($view, $data = [])
    {
        // Extrai os dados para variáveis disponíveis na view
        extract($data);

        // Define o caminho completo da view
        $viewPath = BASE_PATH . "/templates/{$view}.tpl.php";

        if (!file_exists($viewPath)) {
            throw new \Exception("View {$view} não encontrada em: " . $viewPath);
        }

        // Captura o conteúdo da view
        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        // Inclui o layout
        $layoutPath = BASE_PATH . "/templates/layouts/{$this->layout}.tpl.php";
        if (!file_exists($layoutPath)) {
            throw new \Exception("Layout não encontrado em: " . $layoutPath);
        }

        include $layoutPath;
    }

    protected function redirect($url)
    {
        header("Location: {$url}");
        exit;
    }

    // Métodos para sistema de seções (opcional)
    protected function startSection($name)
    {
        $this->currentSection = $name;
        ob_start();
    }

    protected function endSection()
    {
        if (isset($this->currentSection)) {
            $this->sections[$this->currentSection] = ob_get_clean();
            $this->currentSection = null;
        }
    }

    protected function yield($sectionName)
    {
        echo $this->sections[$sectionName] ?? '';
    }
    function asset($path) {
    return '/' . ltrim($path, '/');
}

}